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
            [NewsCategory::Statement, 'Communiqué sur la rentrée consulaire', 'communique-rentree-consulaire', true, 'Organisation des permanences et des services à la chancellerie pour la rentrée.', "L’Ambassade informe le public de l’organisation des permanences à la rentrée.\n\nLes horaires et les modalités d’accueil restent disponibles sur la page Contact."],
            [NewsCategory::Cooperation, 'Renforcement de la coopération Sénégal–Maroc', 'renforcement-cooperation-senegal-maroc', false, 'Échanges sur la formation, l’économie et la culture entre Dakar et Rabat.', "La mission diplomatique suit plusieurs axes de coopération bilatérale.\n\nCette note présente les priorités partagées pour l’année en cours."],
            [NewsCategory::Event, 'Journée culturelle sénégalaise à Rabat', 'journee-culturelle-senegalaise-rabat', true, 'Rencontres artistiques et échanges autour du patrimoine sénégalais.', "Une journée culturelle réunira artistes, étudiants et partenaires à Rabat.\n\nLe programme détaillé sera publié prochainement sur ce portail."],
            [NewsCategory::Notice, 'Mise à jour des procédures de contact', 'mise-a-jour-procedures-contact', false, 'Précisions sur les formulaires en ligne et les délais de traitement.', "Les demandes d’information passent désormais prioritairement par les formulaires du site.\n\nLes urgences restent traitées par téléphone aux numéros publiés."],
            [NewsCategory::Statement, 'Message de l’Ambassade pour la diaspora', 'message-ambassade-diaspora', false, 'Appel à rester informé des annonces officielles publiées sur ce portail.', "L’Ambassade invite la diaspora sénégalaise au Maroc à consulter régulièrement les actualités.\n\nLes communiqués officiels sont publiés dans cette rubrique."],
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
        $covers = [
            'public/images/slider/accueil.jpg',
            'public/images/slider/maroc.jpg',
            'public/images/slider/senegal.jpg',
        ];
        $posts = [
            ['Regards croisés Sénégal–Maroc', 'regards-croises-senegal-maroc', 'Chronique sur les liens humains et culturels entre les deux pays.', "Ce billet évoque les échanges quotidiens entre Sénégalais et Marocains.\n\nIl sert aussi à vérifier l’affichage du blog sur l’accueil."],
            ['La chancellerie au quotidien', 'la-chancellerie-au-quotidien', 'Portrait des services d’accueil et d’information de la mission.', "La chancellerie accueille le public et oriente les démarches.\n\nCe texte de démonstration illustre un billet éditorial."],
            ['Étudier au Sénégal depuis le Maroc', 'etudier-au-senegal-depuis-le-maroc', 'Pistes d’information pour les étudiants et leurs familles.', "Les demandes liées aux études passent par les circuits publiés sur le site.\n\nCe billet rappelle les pages utiles de la rubrique étudiants."],
            ['Patrimoine et hospitalité', 'patrimoine-et-hospitalite', 'Invitation à découvrir la culture sénégalaise et marocaine.', "Culture, patrimoine et hospitalité restent au cœur des échanges.\n\nUne galerie photo accompagne ce billet de test."],
            ['Suivre les publications de l’Ambassade', 'suivre-publications-ambassade', 'Comment rester informé des communiqués et notes officielles.', "Les actualités et le blog complètent les pages institutionnelles.\n\nAbonnez-vous aux annonces publiées sur le portail."],
        ];

        foreach ($posts as $index => [$title, $slug, $excerpt, $content]) {
            $cover = $covers[$index % count($covers)];
            $post = new BlogPost();
            $post->setTitle($title);
            $post->setSlug($slug);
            $post->setExcerpt($excerpt);
            $post->setContent($content);
            $post->setAuthorName('Service de communication');
            $post->setCoverFileName($this->copyIllustration($cover));
            $post->setCoverAlt('Illustration — '.$title.'.');
            $post->setStatus(PublicationStatus::Published);
            $post->setPublishedAt(new \DateTimeImmutable('-'.$index.' days'));

            $image = new BlogMedia();
            $image->setKind(BlogMediaKind::Photo);
            $image->setFileName($this->copyIllustration($covers[($index + 1) % count($covers)]));
            $image->setAltText('Galerie — '.$title.'.');
            $image->setCaption('Image de galerie.');
            $image->setPosition(1);
            $post->addMedia($image);

            $manager->persist($post);
        }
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
