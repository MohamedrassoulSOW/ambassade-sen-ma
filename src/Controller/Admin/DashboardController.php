<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Content\SiteContentProvisioner;
use App\Entity\AuditLog;
use App\Entity\User;
use App\Enum\PublicationStatus;
use App\Repository\AnnouncementRepository;
use App\Repository\BlogPostRepository;
use App\Repository\ContactMessageRepository;
use App\Repository\DerogationRequestRepository;
use App\Repository\DiplomaRequestRepository;
use App\Repository\FaqItemRepository;
use App\Repository\HomeSlideRepository;
use App\Repository\MediaItemRepository;
use App\Repository\NewsArticleRepository;
use App\Repository\PageRepository;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\UserMenu;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\User\UserInterface;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
final class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly AdminUrlGenerator $adminUrlGenerator,
        private readonly PageRepository $pages,
        private readonly NewsArticleRepository $news,
        private readonly BlogPostRepository $blog,
        private readonly HomeSlideRepository $slides,
        private readonly AnnouncementRepository $announcements,
        private readonly FaqItemRepository $faq,
        private readonly MediaItemRepository $media,
        private readonly ContactMessageRepository $messages,
        private readonly DerogationRequestRepository $derogations,
        private readonly DiplomaRequestRepository $diplomas,
        private readonly SiteContentProvisioner $content,
    ) {
    }

    public function index(): Response
    {
        $this->content->ensure();

        $sections = [];

        $todo = [];
        $todo[] = $this->card(
            'Dérogations',
            $this->derogations->countOpen(),
            'en attente',
            'Demandes étudiants',
            DerogationRequestCrudController::class,
            'derogation_request',
            $this->derogations->countOpen() > 0,
        );
        $todo[] = $this->card(
            'Authentifications',
            $this->diplomas->countOpen(),
            'en attente',
            'Demandes de diplômes',
            DiplomaRequestCrudController::class,
            'diploma_request',
            $this->diplomas->countOpen() > 0,
        );
        if ($this->isGranted('ROLE_AGENT')) {
            $todo[] = $this->card(
                'Messages',
                $this->messages->countUnhandled(),
                'non traités',
                'Formulaire de contact',
                ContactMessageCrudController::class,
                'contact',
                $this->messages->countUnhandled() > 0,
            );
        }
        $sections[] = [
            'title' => 'À traiter',
            'intro' => 'Demandes et messages reçus depuis le site.',
            'cards' => $todo,
        ];

        if ($this->isGranted('ROLE_EDITOR')) {
            $sections[] = [
                'title' => 'Contenus du site',
                'intro' => 'Tout ce qui s’affiche au public. Un brouillon reste invisible tant qu’il n’est pas publié.',
                'cards' => [
                    $this->card('Pages', $this->pages->count(['status' => PublicationStatus::Published]), 'publiées · '.$this->pages->count(['status' => PublicationStatus::Draft]).' brouillon(s)', 'Ambassade, Sénégal–Maroc, Le Sénégal', PageCrudController::class, 'embassy_index'),
                    $this->card('Diaporama', count($this->slides->findPublished()), 'visible(s)', 'Images de l’accueil', HomeSlideCrudController::class, 'home'),
                    $this->card('Actualités', $this->news->countByStatus(PublicationStatus::Published), 'publiées · '.$this->news->countByStatus(PublicationStatus::Draft).' brouillon(s)', 'Communiqués', NewsArticleCrudController::class, 'news_index'),
                    $this->card('Blog', $this->blog->countByStatus(PublicationStatus::Published), 'publiés · '.$this->blog->countByStatus(PublicationStatus::Draft).' brouillon(s)', 'Billets et médias', BlogPostCrudController::class, 'blog_index'),
                    $this->card('Annonces', $this->announcements->count(['active' => true]), 'active(s)', 'Bandeaux d’accueil', AnnouncementCrudController::class, 'home'),
                    $this->card('FAQ', $this->faq->count(['published' => true]), 'publiée(s)', 'Questions fréquentes', FaqItemCrudController::class, 'faq'),
                    $this->card('Médiathèque', $this->media->count([]), 'fichier(s)', 'Photos et documents', MediaItemCrudController::class, 'media_index'),
                ],
            ];

            $sections[] = [
                'title' => 'Coordonnées',
                'intro' => 'Adresse, téléphones, accueil, mentions légales et confidentialité.',
                'cards' => [
                    $this->card('Textes et coordonnées', null, 'Modifier', 'Pied de page, contact, mentions', SiteSettingCrudController::class, 'contact'),
                ],
            ];
        }

        if ($this->isGranted('ROLE_ADMIN')) {
            $sections[] = [
                'title' => 'Administration',
                'intro' => 'Comptes et journal technique.',
                'cards' => [
                    $this->card('Comptes', null, 'Gérer', 'Éditeurs et agents', UserCrudController::class, null),
                    $this->card('Journal', null, 'Consulter', 'Historique des actions', AuditLogCrudController::class, null),
                ],
            ];
        }

        return $this->render('admin/dashboard.html.twig', [
            'sections' => $sections,
        ]);
    }

    /**
     * @return array{title: string, count: int|null, detail: string, text: string, manage: string, public: string|null, alert: bool}
     */
    private function card(
        string $title,
        ?int $count,
        string $detail,
        string $text,
        string $controller,
        ?string $publicRoute,
        bool $alert = false,
    ): array {
        return [
            'title' => $title,
            'count' => $count,
            'detail' => $detail,
            'text' => $text,
            'manage' => $this->crudIndex($controller),
            'public' => $publicRoute ? $this->generateUrl($publicRoute) : null,
            'alert' => $alert,
        ];
    }

    private function crudIndex(string $controller): string
    {
        return $this->adminUrlGenerator
            ->unsetAll()
            ->setController($controller)
            ->setAction(Action::INDEX)
            ->generateUrl();
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('<span class="ea-brand"><img src="/images/flag.svg" alt="" width="32" height="22"><span><strong>Ambassade</strong><small>Sénégal au Maroc</small></span></span>')
            ->setFaviconPath('favicon.svg')
            ->setLocales(['fr']);
    }

    public function configureAssets(): Assets
    {
        return Assets::new()
            ->addCssFile('css/admin.css')
            ->addJsFile('js/password-toggle.js');
    }

    public function configureCrud(): Crud
    {
        return Crud::new()
            ->setTimezone('Africa/Casablanca')
            ->setDateFormat('dd/MM/yyyy')
            ->setTimeFormat('HH:mm')
            ->setDateTimeFormat('dd/MM/yyyy HH:mm')
            ->setPaginatorPageSize(20)
            ->showEntityActionsInlined();
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');
        yield MenuItem::linkToUrl('Voir le site', 'fa fa-external-link', '/');

        yield MenuItem::section('Publier')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(PageCrudController::class, 'Pages', 'fa fa-file-lines')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(HomeSlideCrudController::class, 'Diaporama', 'fa fa-images')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(NewsArticleCrudController::class, 'Actualités', 'fa fa-newspaper')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(BlogPostCrudController::class, 'Blog', 'fa fa-pen-to-square')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(AnnouncementCrudController::class, 'Annonces', 'fa fa-bullhorn')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(FaqItemCrudController::class, 'FAQ', 'fa fa-circle-question')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(MediaItemCrudController::class, 'Médiathèque', 'fa fa-photo-film')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(SiteSettingCrudController::class, 'Coordonnées', 'fa fa-location-dot')->setPermission('ROLE_EDITOR');

        yield MenuItem::section('Demandes');
        yield MenuItem::linkTo(DerogationRequestCrudController::class, 'Dérogations', 'fa fa-graduation-cap');
        yield MenuItem::linkTo(DiplomaRequestCrudController::class, 'Authentifications', 'fa fa-certificate');

        yield MenuItem::section('Messages')->setPermission('ROLE_AGENT');
        yield MenuItem::linkTo(ContactMessageCrudController::class, 'Messages', 'fa fa-envelope')->setPermission('ROLE_AGENT');

        yield MenuItem::section('Comptes')->setPermission('ROLE_ADMIN');
        yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fa fa-users')->setPermission('ROLE_ADMIN');
        yield MenuItem::linkTo(AuditLogCrudController::class, 'Journal', 'fa fa-clipboard-list')->setPermission('ROLE_ADMIN');
    }

    public function configureUserMenu(UserInterface $user): UserMenu
    {
        $name = $user instanceof User ? $user->getFullName() : $user->getUserIdentifier();

        return parent::configureUserMenu($user)
            ->setName($name)
            ->addMenuItems([
                MenuItem::linkToRoute('Mon compte', 'fa fa-id-card', 'admin_account_index'),
            ]);
    }
}
