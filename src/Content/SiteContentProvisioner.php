<?php

declare(strict_types=1);

namespace App\Content;

use App\Entity\BlogMedia;
use App\Entity\BlogPost;
use App\Entity\FaqItem;
use App\Entity\HomeSlide;
use App\Entity\SiteSetting;
use App\Enum\BlogMediaKind;
use App\Enum\PublicationStatus;
use App\Repository\BlogPostRepository;
use App\Repository\HomeSlideRepository;
use App\Repository\SiteSettingRepository;
use App\Repository\UserRepository;
use Doctrine\DBAL\Exception\TableNotFoundException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Process\Process;

final class SiteContentProvisioner
{
    private bool $bootstrapped = false;

    public function __construct(
        private readonly SiteSettingRepository $settings,
        private readonly BlogPostRepository $posts,
        private readonly HomeSlideRepository $slides,
        private readonly UserRepository $users,
        private readonly EntityManagerInterface $entityManager,
        private readonly KernelInterface $kernel,
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    public function ensure(): void
    {
        $this->bootstrapDatabaseIfNeeded();

        $existing = [];
        foreach ($this->settings->findAll() as $setting) {
            $existing[$setting->getSettingKey()] = true;
        }

        $created = false;
        foreach (SiteContentCatalog::settings() as [$key, $label, $value]) {
            if (isset($existing[$key])) {
                continue;
            }
            $setting = new SiteSetting();
            $setting->setSettingKey($key);
            $setting->setLabel($label);
            $setting->setValue($value);
            $this->entityManager->persist($setting);
            $created = true;
        }

        foreach ($this->settings->findAll() as $setting) {
            if (str_starts_with($setting->getSettingKey(), 'consulate_') || $setting->getSettingKey() === 'demo_banner') {
                $this->entityManager->remove($setting);
                $created = true;
            }
        }

        $created = $this->ensureBlogExample() || $created;
        $created = $this->ensureSlides() || $created;
        $created = $this->mentionBlogInFaq() || $created;
        $created = $this->ensureDerogationFaq() || $created;
        $created = $this->mentionDerogationInPrivacy() || $created;
        $created = $this->ensureDiplomaFaq() || $created;
        $created = $this->mentionDiplomaInPrivacy() || $created;

        if ($created) {
            $this->entityManager->flush();
        }
    }

    private function bootstrapDatabaseIfNeeded(): void
    {
        if ($this->bootstrapped) {
            return;
        }
        $this->bootstrapped = true;

        $this->ensureStorageDirectories();

        if (!$this->tableExists('site_setting')) {
            $this->runConsole([
                'command' => 'doctrine:migrations:migrate',
                '--no-interaction' => true,
                '--allow-no-migration' => true,
            ]);
            $this->entityManager->clear();
        }

        if (!$this->tableExists('site_setting')) {
            throw new \RuntimeException('La base de données n’a pas pu être initialisée. Vérifiez que le dossier var/ est accessible en écriture.');
        }

        if ($this->users->count([]) === 0) {
            $this->runConsole([
                'command' => 'doctrine:fixtures:load',
                '--no-interaction' => true,
            ]);
            $this->entityManager->clear();
        }
    }

    private function tableExists(string $table): bool
    {
        try {
            $this->entityManager->getConnection()->executeQuery(sprintf('SELECT 1 FROM %s LIMIT 1', $table));

            return true;
        } catch (TableNotFoundException) {
            return false;
        } catch (\Throwable $exception) {
            $message = strtolower($exception->getMessage());
            if (str_contains($message, 'no such table') || str_contains($message, 'table introuvable') || str_contains($message, 'doesn\'t exist') || str_contains($message, 'base table or view not found')) {
                return false;
            }

            throw $exception;
        }
    }

    /** @param array<string, scalar|null> $input */
    private function runConsole(array $input): void
    {
        $application = new Application($this->kernel);
        $application->setAutoExit(false);
        $code = $application->run(new ArrayInput($input), new NullOutput());
        if ($code !== 0) {
            throw new \RuntimeException(sprintf('La commande %s a échoué.', (string) ($input['command'] ?? 'console')));
        }
    }

    private function ensureStorageDirectories(): void
    {
        foreach (['var', 'var/cache', 'var/log', 'var/uploads'] as $relative) {
            $directory = $this->projectDir.'/'.$relative;
            if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
                throw new \RuntimeException(sprintf('Impossible de créer le dossier %s.', $relative));
            }
        }
    }

    private function ensureBlogExample(): bool
    {
        if ($this->posts->count([]) > 0) {
            return false;
        }

        $post = new BlogPost();
        $post->setTitle('Exemple de billet');
        $post->setSlug('exemple-de-billet');
        $post->setExcerpt('Modèle de billet, à remplacer par un texte validé par l’Ambassade. Les images sont des illustrations de démonstration.');
        $post->setContent("Ce billet est un exemple de présentation.\n\nDepuis l’espace de gestion, un éditeur peut rédiger un texte, déposer une image de couverture, puis ajouter d’autres images et des vidéos. Une vidéo peut être un fichier MP4 ou WebM, ou un lien YouTube ou Vimeo.\n\nRien de ce billet ne constitue une publication officielle tant que l’Ambassade ne l’a pas remplacé.");
        $post->setAuthorName('Service de communication');
        $post->setCoverFileName($this->copyIllustration('public/images/slider/accueil.jpg'));
        $post->setCoverAlt('Illustration de démonstration : salle de réunion lumineuse, à remplacer par une photographie validée.');
        $post->setStatus(PublicationStatus::Published);
        $post->setPublishedAt(new \DateTimeImmutable());

        $image = new BlogMedia();
        $image->setKind(BlogMediaKind::Photo);
        $image->setFileName($this->copyIllustration('public/images/slider/maroc.jpg'));
        $image->setAltText('Illustration de démonstration : remparts de pierre face à l’océan, à remplacer par une photographie validée.');
        $image->setCaption('Illustration de démonstration, à remplacer.');
        $image->setPosition(1);
        $post->addMedia($image);

        $videoName = $this->demoVideo();
        if ($videoName !== null) {
            $video = new BlogMedia();
            $video->setKind(BlogMediaKind::Video);
            $video->setFileName($videoName);
            $video->setCaption('Vidéo de démonstration, à remplacer par un fichier validé.');
            $video->setPosition(2);
            $post->addMedia($video);
        }

        $this->entityManager->persist($post);

        return true;
    }

    private function ensureSlides(): bool
    {
        if ($this->slides->count([]) > 0) {
            return false;
        }

        $items = [
            ['Côte sénégalaise', 'public/images/slider/senegal.jpg', 'Côte sénégalaise au soleil couchant, avec des baobabs le long de la plage.', 1],
            ['Remparts face à l’océan', 'public/images/slider/maroc.jpg', 'Remparts de pierre face à l’océan, jardins au premier plan.', 2],
            ['Salle de réunion', 'public/images/slider/accueil.jpg', 'Grande salle de réunion lumineuse, table en bois et plantes.', 3],
        ];

        foreach ($items as [$title, $source, $alt, $position]) {
            $slide = new HomeSlide();
            $slide->setTitle($title);
            $slide->setKind(BlogMediaKind::Photo);
            $slide->setFileName($this->copyIllustration($source));
            $slide->setAltText($alt);
            $slide->setPosition($position);
            $slide->setPublished(true);
            $this->entityManager->persist($slide);
        }

        return true;
    }

    private function mentionBlogInFaq(): bool
    {
        $item = $this->entityManager->getRepository(FaqItem::class)->findOneBy([
            'question' => 'Que publie ce site ?',
        ]);
        $previous = 'Les informations de la mission diplomatique à Rabat : présentation, relations Sénégal–Maroc, actualités et contact.';
        if (!$item instanceof FaqItem || $item->getAnswer() !== $previous) {
            return false;
        }

        $item->setAnswer('Les informations de la mission diplomatique à Rabat : présentation, relations Sénégal–Maroc, actualités, blog et contact.');

        return true;
    }

    private function ensureDerogationFaq(): bool
    {
        $question = 'Où déposer une demande de dérogation pour un titre de séjour étudiant ?';
        $answer = 'Les demandes de dérogation sont adressées à l’Ambassade du Sénégal à Rabat, par le formulaire du site. Le formulaire demande le passeport (page d’identité et tampon d’entrée au Maroc), le certificat d’inscription, le contrat de bail et la lettre de prise en charge. Le Consulat général de Casablanca indique un délai qui varie généralement entre 2 et 12 semaines. Les attestations consulaires se demandent sur le site du Consulat général.';
        $item = $this->entityManager->getRepository(FaqItem::class)->findOneBy(['question' => $question]);
        if ($item instanceof FaqItem) {
            if ($item->getAnswer() === $answer) {
                return false;
            }
            $item->setAnswer($answer);

            return true;
        }

        $item = new FaqItem();
        $item->setTheme('Étudiants');
        $item->setQuestion($question);
        $item->setAnswer($answer);
        $item->setPosition(10);
        $item->setPublished(true);
        $this->entityManager->persist($item);

        return true;
    }

    private function mentionDerogationInPrivacy(): bool
    {
        $setting = $this->settings->findOneBy(['settingKey' => 'privacy_notice']);
        if (!$setting instanceof SiteSetting) {
            return false;
        }
        $sentence = 'Le formulaire de dérogation pour titre de séjour étudiant collecte l’identité, les coordonnées, les informations d’études et les pièces jointes, afin d’instruire la demande.';
        if (str_contains($setting->getValue(), $sentence)) {
            return false;
        }

        $setting->setValue(rtrim($setting->getValue())."\n\n".$sentence);

        return true;
    }

    private function ensureDiplomaFaq(): bool
    {
        $question = 'Où déposer une demande d’authentification de diplôme ?';
        $answer = 'Les personnes qui résident à l’étranger déposent le dossier auprès de l’Ambassade ou du Consulat du Sénégal de leur pays de résidence. Depuis le Maroc, la demande se dépose auprès de l’Ambassade à Rabat, par le formulaire du site. Le dépôt ne vaut pas authentification. Le formulaire demande le document à authentifier, le passeport et la carte consulaire.';
        $item = $this->entityManager->getRepository(FaqItem::class)->findOneBy(['question' => $question]);
        if ($item instanceof FaqItem) {
            if ($item->getAnswer() === $answer) {
                return false;
            }
            $item->setAnswer($answer);

            return true;
        }

        $item = new FaqItem();
        $item->setTheme('Diplômes');
        $item->setQuestion($question);
        $item->setAnswer($answer);
        $item->setPosition(11);
        $item->setPublished(true);
        $this->entityManager->persist($item);

        return true;
    }

    private function mentionDiplomaInPrivacy(): bool
    {
        $setting = $this->settings->findOneBy(['settingKey' => 'privacy_notice']);
        if (!$setting instanceof SiteSetting) {
            return false;
        }
        $sentence = 'Le formulaire d’authentification des diplômes collecte l’identité, les coordonnées, les informations du diplôme et les pièces jointes, afin d’instruire la demande.';
        if (str_contains($setting->getValue(), $sentence)) {
            return false;
        }

        $setting->setValue(rtrim($setting->getValue())."\n\n".$sentence);

        return true;
    }

    private function copyIllustration(string $relative): string
    {
        $source = $this->projectDir.'/'.$relative;
        $name = bin2hex(random_bytes(16)).'.jpg';
        $directory = $this->projectDir.'/var/uploads';
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new \RuntimeException('Le dossier des fichiers du blog est introuvable.');
        }
        if (!is_file($source) || !copy($source, $directory.'/'.$name)) {
            throw new \RuntimeException('L’illustration de démonstration n’a pas pu être copiée.');
        }

        return $name;
    }

    private function demoVideo(): ?string
    {
        $ffmpeg = $this->ffmpegBinary();
        if ($ffmpeg === null) {
            return null;
        }

        $directory = $this->projectDir.'/var/uploads';
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            return null;
        }

        $name = bin2hex(random_bytes(16)).'.mp4';
        $target = $directory.'/'.$name;
        $process = new Process([
            $ffmpeg,
            '-y',
            '-f', 'lavfi',
            '-i', 'color=c=0x0b5c32:s=640x360:d=2',
            '-f', 'lavfi',
            '-i', 'anullsrc=r=44100:cl=mono',
            '-shortest',
            '-pix_fmt', 'yuv420p',
            '-c:v', 'libx264',
            '-c:a', 'aac',
            $target,
        ]);
        $process->setTimeout(20);
        $process->run();

        if (!$process->isSuccessful() || !is_file($target)) {
            if (is_file($target)) {
                unlink($target);
            }

            return null;
        }

        return $name;
    }

    private function ffmpegBinary(): ?string
    {
        $finder = new Process(['where.exe', 'ffmpeg']);
        $finder->run();
        if (!$finder->isSuccessful()) {
            return null;
        }

        $path = trim(strtok($finder->getOutput(), "\r\n") ?: '');

        return $path !== '' && is_file($path) ? $path : null;
    }
}
