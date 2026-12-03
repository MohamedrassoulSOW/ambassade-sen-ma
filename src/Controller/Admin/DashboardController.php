<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Announcement;
use App\Entity\AuditLog;
use App\Entity\ContactMessage;
use App\Entity\FaqItem;
use App\Entity\MediaItem;
use App\Entity\NewsArticle;
use App\Entity\Page;
use App\Repository\BlogPostRepository;
use App\Entity\SiteSetting;
use App\Entity\User;
use App\Controller\Admin\AnnouncementCrudController;
use App\Controller\Admin\BlogPostCrudController;
use App\Controller\Admin\ContactMessageCrudController;
use App\Controller\Admin\DerogationRequestCrudController;
use App\Controller\Admin\DiplomaRequestCrudController;
use App\Controller\Admin\FaqItemCrudController;
use App\Controller\Admin\HomeSlideCrudController;
use App\Controller\Admin\MediaItemCrudController;
use App\Controller\Admin\NewsArticleCrudController;
use App\Controller\Admin\PageCrudController;
use App\Controller\Admin\SiteSettingCrudController;
use App\Controller\Admin\UserCrudController;
use App\Content\SiteContentProvisioner;
use App\Enum\PublicationStatus;
use App\Repository\AnnouncementRepository;
use App\Repository\ContactMessageRepository;
use App\Repository\DerogationRequestRepository;
use App\Repository\DiplomaRequestRepository;
use App\Repository\FaqItemRepository;
use App\Repository\HomeSlideRepository;
use App\Repository\MediaItemRepository;
use App\Repository\NewsArticleRepository;
use App\Repository\PageRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\UserMenu;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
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
        $areas = [];
        $areas[] = [
            'title' => 'Dérogations étudiants',
            'count' => $this->derogations->countOpen(),
            'detail' => 'à suivre',
            'text' => 'Demandes de dérogation pour le titre de séjour étudiant.',
            'manage' => $this->crudIndex(DerogationRequestCrudController::class),
            'public' => $this->generateUrl('derogation_request'),
        ];
        $areas[] = [
            'title' => 'Authentifications de diplômes',
            'count' => $this->diplomas->countOpen(),
            'detail' => 'à suivre',
            'text' => 'Demandes d’authentification de diplômes déposées depuis le site.',
            'manage' => $this->crudIndex(DiplomaRequestCrudController::class),
            'public' => $this->generateUrl('diploma_request'),
        ];
        if ($this->isGranted('ROLE_EDITOR')) {
            $areas[] = [
                'title' => 'Pages',
                'count' => $this->pages->count([]),
                'detail' => $this->pages->count(['status' => PublicationStatus::Draft]).' brouillon(s)',
                'text' => 'Textes de l’Ambassade, des relations Sénégal–Maroc et de la découverte du Sénégal.',
                'manage' => $this->crudIndex(PageCrudController::class),
                'public' => $this->generateUrl('embassy_index'),
            ];
            $areas[] = [
                'title' => 'Actualités',
                'count' => $this->news->countByStatus(PublicationStatus::Published),
                'detail' => $this->news->countByStatus(PublicationStatus::Draft).' brouillon(s)',
                'text' => 'Communiqués et annonces publiés sur l’accueil et la rubrique Actualités.',
                'manage' => $this->crudIndex(NewsArticleCrudController::class),
                'public' => $this->generateUrl('news_index'),
            ];
            $areas[] = [
                'title' => 'Blog',
                'count' => $this->blog->countByStatus(PublicationStatus::Published),
                'detail' => $this->blog->countByStatus(PublicationStatus::Draft).' brouillon(s)',
                'text' => 'Billets avec photographies et vidéos publiés sur la page Blog.',
                'manage' => $this->crudIndex(BlogPostCrudController::class),
                'public' => $this->generateUrl('blog_index'),
            ];
            $areas[] = [
                'title' => 'Diaporama',
                'count' => count($this->slides->findPublished()),
                'detail' => 'visible(s)',
                'text' => 'Photos et vidéos du bandeau défilant de l’accueil.',
                'manage' => $this->crudIndex(HomeSlideCrudController::class),
                'public' => $this->generateUrl('home'),
            ];
            $areas[] = [
                'title' => 'Annonces',
                'count' => $this->announcements->count(['active' => true]),
                'detail' => 'actives',
                'text' => 'Bandeaux affichés sur l’accueil pendant la période choisie.',
                'manage' => $this->crudIndex(AnnouncementCrudController::class),
                'public' => $this->generateUrl('home'),
            ];
            $areas[] = [
                'title' => 'FAQ',
                'count' => $this->faq->count(['published' => true]),
                'detail' => 'publiée(s)',
                'text' => 'Questions et réponses visibles dans la foire aux questions.',
                'manage' => $this->crudIndex(FaqItemCrudController::class),
                'public' => $this->generateUrl('faq'),
            ];
            $areas[] = [
                'title' => 'Médiathèque',
                'count' => $this->media->count([]),
                'detail' => 'fichier(s)',
                'text' => 'Photos, documents et vidéos proposés au public.',
                'manage' => $this->crudIndex(MediaItemCrudController::class),
                'public' => $this->generateUrl('media_index'),
            ];
            $areas[] = [
                'title' => 'Textes et coordonnées',
                'count' => null,
                'detail' => 'accueil, contact, mentions',
                'text' => 'Adresse de l’Ambassade, objets du formulaire, mentions légales et confidentialité.',
                'manage' => $this->crudIndex(SiteSettingCrudController::class),
                'public' => $this->generateUrl('home'),
            ];
        }
        if ($this->isGranted('ROLE_AGENT')) {
            $areas[] = [
                'title' => 'Messages',
                'count' => $this->messages->countUnhandled(),
                'detail' => 'non traité(s)',
                'text' => 'Messages reçus par le formulaire de contact de l’Ambassade.',
                'manage' => $this->crudIndex(ContactMessageCrudController::class),
                'public' => $this->generateUrl('contact'),
            ];
        }
        if ($this->isGranted('ROLE_ADMIN')) {
            $areas[] = [
                'title' => 'Comptes',
                'count' => null,
                'detail' => 'éditeurs et agents',
                'text' => 'Comptes autorisés à modifier le site ou à lire les messages.',
                'manage' => $this->crudIndex(UserCrudController::class),
                'public' => null,
            ];
        }

        return $this->render('admin/dashboard.html.twig', [
            'areas' => $areas,
        ]);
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

        yield MenuItem::section('Contenus')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(PageCrudController::class, 'Pages', 'fa fa-file-lines')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(HomeSlideCrudController::class, 'Diaporama', 'fa fa-images')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(NewsArticleCrudController::class, 'Actualités', 'fa fa-newspaper')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(BlogPostCrudController::class, 'Blog', 'fa fa-pen-to-square')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(AnnouncementCrudController::class, 'Annonces', 'fa fa-bullhorn')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(FaqItemCrudController::class, 'FAQ', 'fa fa-circle-question')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(MediaItemCrudController::class, 'Médiathèque', 'fa fa-photo-film')->setPermission('ROLE_EDITOR');
        yield MenuItem::linkTo(SiteSettingCrudController::class, 'Textes et coordonnées', 'fa fa-location-dot')->setPermission('ROLE_EDITOR');

        yield MenuItem::section('Démarches');
        yield MenuItem::linkTo(DerogationRequestCrudController::class, 'Dérogations', 'fa fa-graduation-cap');
        yield MenuItem::linkTo(DiplomaRequestCrudController::class, 'Authentifications', 'fa fa-certificate');

        yield MenuItem::section('Messages')->setPermission('ROLE_AGENT');
        yield MenuItem::linkTo(ContactMessageCrudController::class, 'Messages', 'fa fa-envelope')->setPermission('ROLE_AGENT');

        yield MenuItem::section('Technique')->setPermission('ROLE_ADMIN');
        yield MenuItem::linkTo(UserCrudController::class, 'Comptes', 'fa fa-users')->setPermission('ROLE_ADMIN');
        yield MenuItem::linkTo(AuditLogCrudController::class, 'Journal', 'fa fa-clipboard-list')->setPermission('ROLE_ADMIN');
    }

    public function configureUserMenu(UserInterface $user): UserMenu
    {
        $name = $user instanceof \App\Entity\User ? $user->getFullName() : $user->getUserIdentifier();

        return parent::configureUserMenu($user)
            ->setName($name)
            ->addMenuItems([
                MenuItem::linkToRoute('Mon compte', 'fa fa-id-card', 'admin_account_index'),
            ]);
    }
}
