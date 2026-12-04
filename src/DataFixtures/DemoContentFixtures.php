<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Announcement;
use App\Entity\BlogMedia;
use App\Entity\BlogPost;
use App\Entity\FaqItem;
use App\Entity\HomeSlide;
use App\Entity\NewsArticle;
use App\Entity\Page;
use App\Entity\SiteSetting;
use App\Enum\AnnouncementLevel;
use App\Enum\BlogMediaKind;
use App\Enum\NewsCategory;
use App\Enum\PageSection;
use App\Enum\PublicationStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Jeu de données local pour tester le site.
 * Chargement : php bin/console doctrine:fixtures:load --no-interaction --group=base --group=demo
 */
class DemoContentFixtures extends Fixture implements DependentFixtureInterface, FixtureGroupInterface
{
    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    public static function getGroups(): array
    {
        return ['demo'];
    }

    public function getDependencies(): array
    {
        return [AppFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $this->fillSettings($manager);
        $this->loadPages($manager);
        $this->loadNews($manager);
        $this->loadFaq($manager);
        $this->loadAnnouncement($manager);
        $this->loadSlides($manager);
        $this->loadBlog($manager);
        $manager->flush();
    }

    private function fillSettings(ObjectManager $manager): void
    {
        $values = [
            'address' => '17, rue Cadi Ben Hamadi Senhadj',
            'postal_box' => 'BP 365',
            'city' => 'Rabat, Royaume du Maroc',
            'phones' => "+212 537 75 41 71\n+212 537 63 91 63",
            'email' => 'contact@ambassade-test.local',
            'hours' => 'Du lundi au vendredi, 9h–16h (données de test).',
            'notification_email' => 'admin@ambassade.local',
            'map_query' => '17 Cadi Ben Hamadi Senhadj Rabat',
            'home_title' => 'L’Ambassade du Sénégal au Royaume du Maroc',
            'home_lead' => 'Portail de test : informations de la mission diplomatique à Rabat.',
            'contact_subjects' => "Demande d’information\nCoopération\nPresse\nAutre",
            'legal_notice' => "Mentions légales de test.\n\nÉditeur : Ambassade de la République du Sénégal au Royaume du Maroc.\nAdresse : 17, rue Cadi Ben Hamadi Senhadj, Rabat.",
            'privacy_notice' => "Notice de confidentialité de test.\n\nLe formulaire de contact collecte le nom, l’adresse électronique, l’objet et le message.\nLes formulaires de dérogation et d’authentification collectent les pièces nécessaires à l’instruction.",
        ];

        foreach ($manager->getRepository(SiteSetting::class)->findAll() as $setting) {
            $key = $setting->getSettingKey();
            if (isset($values[$key])) {
                $setting->setValue($values[$key]);
            }
        }
    }

    private function loadPages(ObjectManager $manager): void
    {
        $pages = [
            [PageSection::Embassy, 'Le mot de l’Ambassadeur', 'mot-de-l-ambassadeur', 1, 'Message de bienvenue de la mission à Rabat.', "Bienvenue sur le portail de l’Ambassade du Sénégal au Maroc.\n\nCe texte de test présente les priorités de la mission diplomatique et le renforcement des liens avec le Royaume du Maroc."],
            [PageSection::Embassy, 'Missions', 'missions', 2, 'Représentation, coopération et information.', "L’Ambassade représente la République du Sénégal auprès du Royaume du Maroc.\n\nSes missions couvrent la représentation de l’État, la coopération bilatérale et l’information du public."],
            [PageSection::Embassy, 'Organisation', 'organisation', 3, 'Services de la chancellerie.', "L’organisation comprend la chancellerie diplomatique et les activités de coopération.\n\nLes circuits internes sont présentés ici à titre de test."],
            [PageSection::Embassy, 'Repères historiques', 'reperes-historiques', 4, 'Une relation ancienne entre le Sénégal et le Maroc.', "Les relations entre le Sénégal et le Maroc s’inscrivent dans une histoire longue d’échanges et de coopération.\n\nCette page de test accueille une chronologie indicative."],
            [PageSection::Relations, 'Coopération bilatérale', 'cooperation-bilaterale', 1, 'Domaines de coopération suivis par l’Ambassade.', "La coopération touche notamment la formation, l’économie, la culture et les échanges humains.\n\nLes contenus publiés ici servent à valider l’affichage du site."],
            [PageSection::Relations, 'Visites et partenariats', 'visites-et-partenariats', 2, 'Rencontres officielles et partenariats.', "Les visites officielles et partenariats feront l’objet de notes datées.\n\nCet article de test vérifie la rubrique Sénégal–Maroc."],
            [PageSection::Senegal, 'Le pays', 'le-pays', 1, 'Repères généraux sur le Sénégal.', "Le Sénégal est un État d’Afrique de l’Ouest. Sa devise est « Un Peuple – Un But – Une Foi ».\n\nPage de test pour la rubrique Le Sénégal."],
            [PageSection::Senegal, 'Institutions', 'institutions', 2, 'Cadre institutionnel.', "Présentation de test du cadre républicain du Sénégal.\n\nLes liens vers les institutions officielles pourront être ajoutés ensuite."],
            [PageSection::Senegal, 'Économie et investissement', 'economie-et-investissement', 3, 'Informations pour les opérateurs.', "Cette page de test oriente les opérateurs vers une information vérifiée sur l’économie sénégalaise."],
            [PageSection::Senegal, 'Tourisme et culture', 'tourisme-et-culture', 4, 'Culture, patrimoine et hospitalité.', "Le Sénégal dispose d’un patrimoine culturel et naturel reconnu.\n\nContenu de test pour la rubrique tourisme et culture."],
        ];

        foreach ($pages as [$section, $title, $slug, $position, $excerpt, $content]) {
            $page = new Page();
            $page->setSection($section);
            $page->setTitle($title);
            $page->setSlug($slug);
            $page->setPosition($position);
            $page->setExcerpt($excerpt);
            $page->setContent($content);
            $page->setMetaDescription($excerpt);
            $page->setStatus(PublicationStatus::Published);
            $page->setPublishedAt(new \DateTimeImmutable());
            $manager->persist($page);
        }
    }

    private function loadNews(ObjectManager $manager): void
    {
        $articles = [
            [NewsCategory::Statement, 'Communiqué de test', 'communique-de-test', true, 'Premier communiqué pour vérifier la rubrique Actualités.', "Ceci est un communiqué de test.\n\nIl permet de contrôler l’affichage sur l’accueil et la page Actualités."],
            [NewsCategory::Cooperation, 'Note de coopération Sénégal–Maroc', 'note-cooperation-test', false, 'Note bilatérale de démonstration.', "Cette note de test décrit un exemple de coopération suivie par la mission à Rabat."],
        ];

        foreach ($articles as $index => [$category, $title, $slug, $highlighted, $excerpt, $content]) {
            $article = new NewsArticle();
            $article->setCategory($category);
            $article->setTitle($title);
            $article->setSlug($slug);
            $article->setHighlighted($highlighted);
            $article->setExcerpt($excerpt);
            $article->setContent($content);
            $article->setAuthorName('Service de communication');
            $article->setStatus(PublicationStatus::Published);
            $article->setPublishedAt(new \DateTimeImmutable('-'.($index + 1).' days'));
            $manager->persist($article);
        }
    }

    private function loadFaq(ObjectManager $manager): void
    {
        $items = [
            ['L’Ambassade', 'Que publie ce site ?', 'Les informations de la mission diplomatique à Rabat : présentation, relations Sénégal–Maroc, actualités, blog et contact.'],
            ['Contact', 'À quoi sert le formulaire de l’Ambassade ?', 'Il sert à une question diplomatique, de coopération ou de presse. Il ne convient pas à une urgence.'],
            ['Urgence', 'Qui appeler en cas d’urgence ?', 'Utilisez le téléphone de l’Ambassade publié sur la page Contact. Le formulaire du site n’est pas un canal d’urgence.'],
            ['Étudiants', 'Où déposer une demande de dérogation ?', 'Les demandes de dérogation sont adressées à l’Ambassade à Rabat via le formulaire du site, avec les pièces demandées.'],
            ['Diplômes', 'Où déposer une authentification de diplôme ?', 'Depuis le Maroc, la demande se dépose auprès de l’Ambassade à Rabat via le formulaire dédié.'],
        ];

        foreach ($items as $position => [$theme, $question, $answer]) {
            $item = new FaqItem();
            $item->setTheme($theme);
            $item->setQuestion($question);
            $item->setAnswer($answer);
            $item->setPosition($position + 1);
            $item->setPublished(true);
            $manager->persist($item);
        }
    }

    private function loadAnnouncement(ObjectManager $manager): void
    {
        $announcement = new Announcement();
        $announcement->setTitle('Environnement de test');
        $announcement->setLevel(AnnouncementLevel::Info);
        $announcement->setBody('Cette annonce confirme que les bandeaux d’accueil fonctionnent correctement.');
        $announcement->setActive(true);
        $announcement->setStartsAt(new \DateTimeImmutable('-1 day'));
        $announcement->setEndsAt(new \DateTimeImmutable('+90 days'));
        $announcement->setLinkLabel('Voir le contact');
        $announcement->setLinkUrl('/contact');
        $manager->persist($announcement);
    }

    private function loadSlides(ObjectManager $manager): void
    {
        $items = [
            ['Côte sénégalaise', 'public/images/slider/senegal.jpg', 'Côte sénégalaise au soleil couchant.', 1],
            ['Remparts face à l’océan', 'public/images/slider/maroc.jpg', 'Remparts de pierre face à l’océan.', 2],
            ['Salle de réunion', 'public/images/slider/accueil.jpg', 'Grande salle de réunion lumineuse.', 3],
        ];

        foreach ($items as [$title, $source, $alt, $position]) {
            $slide = new HomeSlide();
            $slide->setTitle($title);
            $slide->setKind(BlogMediaKind::Photo);
            $slide->setFileName($this->copyIllustration($source));
            $slide->setAltText($alt);
            $slide->setPosition($position);
            $slide->setPublished(true);
            $manager->persist($slide);
        }
    }

    private function loadBlog(ObjectManager $manager): void
    {
        $post = new BlogPost();
        $post->setTitle('Billet de test');
        $post->setSlug('billet-de-test');
        $post->setExcerpt('Billet pour vérifier le blog, la couverture et la galerie.');
        $post->setContent("Ceci est un billet de test.\n\nIl contient une image de couverture et une image de galerie pour contrôler l’affichage.");
        $post->setAuthorName('Service de communication');
        $post->setCoverFileName($this->copyIllustration('public/images/slider/accueil.jpg'));
        $post->setCoverAlt('Illustration de test — salle de réunion.');
        $post->setStatus(PublicationStatus::Published);
        $post->setPublishedAt(new \DateTimeImmutable());

        $image = new BlogMedia();
        $image->setKind(BlogMediaKind::Photo);
        $image->setFileName($this->copyIllustration('public/images/slider/maroc.jpg'));
        $image->setAltText('Illustration de test — remparts.');
        $image->setCaption('Image de galerie de test.');
        $image->setPosition(1);
        $post->addMedia($image);

        $manager->persist($post);
    }

    private function copyIllustration(string $relative): string
    {
        $source = $this->projectDir.'/'.$relative;
        $directory = $this->projectDir.'/var/uploads';
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new \RuntimeException('Impossible de créer var/uploads.');
        }

        $name = bin2hex(random_bytes(16)).'.jpg';
        if (!is_file($source) || !copy($source, $directory.'/'.$name)) {
            throw new \RuntimeException(sprintf('Impossible de copier %s.', $relative));
        }

        return $name;
    }
}
