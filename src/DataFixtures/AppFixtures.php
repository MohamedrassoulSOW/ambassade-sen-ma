<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Content\SiteContentCatalog;
use App\Entity\Announcement;
use App\Entity\FaqItem;
use App\Entity\NewsArticle;
use App\Entity\Page;
use App\Entity\SiteSetting;
use App\Entity\User;
use App\Enum\AnnouncementLevel;
use App\Enum\NewsCategory;
use App\Enum\PageSection;
use App\Enum\PublicationStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $this->loadUsers($manager);
        $this->loadSettings($manager);
        $this->loadPages($manager);
        $this->loadNews($manager);
        $this->loadFaq($manager);
        $this->loadAnnouncement($manager);
        $manager->flush();
    }

    private function loadUsers(ObjectManager $manager): void
    {
        $accounts = [
            ['Awa', 'Ndiaye', 'admin@ambassade.local', 'Changez-Moi-Admin-2026', ['ROLE_ADMIN']],
            ['Moussa', 'Sarr', 'editeur@ambassade.local', 'Changez-Moi-Editeur-2026', ['ROLE_EDITOR']],
            ['Fatou', 'Diallo', 'agent@ambassade.local', 'Changez-Moi-Agent-2026', ['ROLE_AGENT']],
        ];

        foreach ($accounts as [$firstName, $lastName, $email, $password, $roles]) {
            $user = new User();
            $user->setFirstName($firstName);
            $user->setLastName($lastName);
            $user->setEmail($email);
            $user->setRoles($roles);
            $user->setPassword($this->passwordHasher->hashPassword($user, $password));
            $manager->persist($user);
        }
    }

    private function loadSettings(ObjectManager $manager): void
    {
        $settings = [
            ['address', 'Adresse', '17, rue Cadi Ben Hamadi Senhadj'],
            ['postal_box', 'Boîte postale', 'BP 365'],
            ['city', 'Ville', 'Rabat, Royaume du Maroc'],
            ['phones', 'Téléphones', "+212 537 75 41 71\n+212 537 63 91 63"],
            ['email', 'Courriel public', 'À confirmer par l’Ambassade'],
            ['hours', 'Horaires', 'Les horaires d’accueil du public seront confirmés par l’Ambassade avant la mise en service.'],
            ['notification_email', 'Courriel de notification interne', ''],
            ['map_query', 'Recherche du plan', '17 Cadi Ben Hamadi Senhadj Rabat'],
        ];
        $settings = array_merge($settings, SiteContentCatalog::settings());

        foreach ($settings as [$key, $label, $value]) {
            $setting = new SiteSetting();
            $setting->setSettingKey($key);
            $setting->setLabel($label);
            $setting->setValue($value);
            $manager->persist($setting);
        }
    }

    private function loadPages(ObjectManager $manager): void
    {
        $pages = [
            [PageSection::Embassy, 'Le mot de l’Ambassadeur', 'mot-de-l-ambassadeur', 1, 'La page qui accueillera le message de l’Ambassadeur après validation.', "Cette page est prête à recevoir le mot de l’Ambassadeur.\n\nLe texte définitif présentera les priorités de la mission diplomatique à Rabat et le lien avec le Royaume du Maroc.\n\nAucun message n’est attribué ici à une personne tant que l’Ambassade ne l’a pas relu et approuvé."],
            [PageSection::Embassy, 'Missions', 'missions', 2, 'Représentation, coopération et information.', "L’Ambassade représente la République du Sénégal auprès du Royaume du Maroc.\n\nSes missions recouvrent, dans leur principe, la représentation de l’État, le développement de la coopération et l’information du public. Le détail du mandat et l’organigramme nominatif seront précisés par la chancellerie."],
            [PageSection::Embassy, 'Organisation', 'organisation', 3, 'Repères sur les services, à confirmer par la chancellerie.', "L’organisation indicative comprend la chancellerie diplomatique et les activités de coopération.\n\nLes noms, fonctions et circuits internes de validation seront ajoutés lorsque l’Ambassade les aura désignés."],
            [PageSection::Embassy, 'Repères historiques', 'reperes-historiques', 4, 'Une relation ancienne entre le Sénégal et le Maroc.', "Les relations entre le Sénégal et le Maroc s’inscrivent dans une histoire longue de voisinage, d’échanges humains et de coopération.\n\nCette page pourra accueillir une chronologie validée : établissement de la mission, visites officielles et temps forts diplomatiques. Aucune date historique n’est présentée ici comme une source officielle tant qu’elle n’a pas été relue."],
            [PageSection::Relations, 'Coopération bilatérale', 'cooperation-bilaterale', 1, 'Domaines de coopération suivis par l’Ambassade.', "La coopération entre le Sénégal et le Maroc touche notamment la formation, l’économie, la culture et les échanges humains.\n\nLes accords, programmes et chiffres seront publiés uniquement lorsqu’ils auront été confirmés. Cette page sert de structure éditoriale pour ces contenus."],
            [PageSection::Relations, 'Visites et partenariats', 'visites-et-partenariats', 2, 'Rencontres officielles et partenariats.', "Les visites officielles, forums et partenariats feront l’objet de notes distinctes, datées et signées par le service émetteur.\n\nTant qu’un contenu reste en brouillon, il n’apparaît pas sur le site public. La publication vaut validation éditoriale."],
            [PageSection::Senegal, 'Le pays', 'le-pays', 1, 'Quelques repères généraux sur le Sénégal.', "Le Sénégal est un État d’Afrique de l’Ouest, membre de l’Union africaine et de la CEDEAO. Sa devise est « Un Peuple – Un But – Une Foi ».\n\nLa présentation institutionnelle détaillée, la carte et les données officielles seront celles validées par l’Ambassade, de préférence à partir de sources de l’État sénégalais."],
            [PageSection::Senegal, 'Institutions', 'institutions', 2, 'Le cadre institutionnel, à présenter avec des sources officielles.', "La page des institutions présentera le cadre républicain du Sénégal à partir de textes et de formulations approuvés.\n\nElle ne se substitue pas aux sites des institutions sénégalaises, vers lesquels le public pourra être orienté."],
            [PageSection::Senegal, 'Économie et investissement', 'economie-et-investissement', 3, 'Orienter les opérateurs vers une information vérifiée.', "Les opérateurs intéressés par le Sénégal trouveront ici, après validation, les grands secteurs, les cadres d’accueil de l’investissement et les points de contact.\n\nAucun avantage fiscal, aucun chiffre et aucune procédure d’agrément ne sont affichés tant qu’ils ne sont pas confirmés."],
            [PageSection::Senegal, 'Tourisme et culture', 'tourisme-et-culture', 4, 'Culture, patrimoine et hospitalité.', "Le Sénégal dispose d’un patrimoine culturel et naturel reconnu, de Dakar à Saint-Louis, de la Casamance au Sahel.\n\nLes informations pratiques de voyage seront reprises de sources officielles avant publication."],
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
            [NewsCategory::Statement, 'Exemple de communiqué', 'exemple-de-communique', true, 'Modèle de communiqué, à remplacer par un texte validé.', "Ce communiqué est un exemple de présentation.\n\nUn communiqué réel indiquera la date, le service émetteur et le texte approuvé. Il pourra être retiré ou archivé depuis l’administration lorsque l’information n’est plus d’actualité."],
            [NewsCategory::Cooperation, 'Coopération Sénégal–Maroc : page ouverte aux contenus validés', 'cooperation-contenus-valides', false, 'La rubrique relations est prête à publier des notes datées.', "Les notes de coopération seront classées, datées et associées à un service.\n\nTant qu’un texte est en brouillon, il reste invisible du public. L’aperçu est réservé aux comptes éditoriaux."],
        ];

        foreach ($articles as [$category, $title, $slug, $highlighted, $excerpt, $content]) {
            $article = new NewsArticle();
            $article->setCategory($category);
            $article->setTitle($title);
            $article->setSlug($slug);
            $article->setHighlighted($highlighted);
            $article->setExcerpt($excerpt);
            $article->setContent($content);
            $article->setAuthorName('Service de communication');
            $article->setStatus(PublicationStatus::Published);
            $article->setPublishedAt(new \DateTimeImmutable('-'.(count($articles)).' days'));
            $manager->persist($article);
        }
    }

    private function loadFaq(ObjectManager $manager): void
    {
        $items = [
            ['L’Ambassade', 'Que publie ce site ?', 'Les informations de la mission diplomatique à Rabat : présentation, relations Sénégal–Maroc, actualités, blog et contact.'],
            ['Contact', 'À quoi sert le formulaire de l’Ambassade ?', 'Il sert à une question diplomatique, de coopération ou de presse. Il ne convient pas à une urgence.'],
            ['Urgence', 'Qui appeler en cas d’urgence ?', 'Utilisez le téléphone de l’Ambassade publié sur la page Contact. Le formulaire du site n’est pas un canal d’urgence.'],
            ['Étudiants', 'Où déposer une demande de dérogation pour un titre de séjour étudiant ?', 'Les demandes de dérogation sont adressées à l’Ambassade du Sénégal à Rabat, par le formulaire du site. Le formulaire demande le passeport (page d’identité et tampon d’entrée au Maroc), le certificat d’inscription, le contrat de bail et la lettre de prise en charge. Le Consulat général de Casablanca indique un délai qui varie généralement entre 2 et 12 semaines. Les attestations consulaires se demandent sur le site du Consulat général.'],
            ['Diplômes', 'Où déposer une demande d’authentification de diplôme ?', 'Les personnes qui résident à l’étranger déposent le dossier auprès de l’Ambassade ou du Consulat du Sénégal de leur pays de résidence. Depuis le Maroc, la demande se dépose auprès de l’Ambassade à Rabat, par le formulaire du site. Le dépôt ne vaut pas authentification. Le formulaire demande le document à authentifier, le passeport et la carte consulaire.'],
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
        $announcement->setTitle('Portail en cours de validation');
        $announcement->setLevel(AnnouncementLevel::Info);
        $announcement->setBody('Les textes et horaires de cette version doivent être validés par l’Ambassade avant une ouverture officielle.');
        $announcement->setActive(true);
        $announcement->setStartsAt(new \DateTimeImmutable('-1 day'));
        $announcement->setEndsAt(new \DateTimeImmutable('+90 days'));
        $announcement->setLinkLabel('Lire les mentions');
        $announcement->setLinkUrl('/mentions-legales');
        $manager->persist($announcement);
    }
}
