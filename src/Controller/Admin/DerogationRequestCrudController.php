<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Admin\AdminChoices;
use App\Entity\DerogationRequest;
use App\Enum\DerogationKind;
use App\Enum\DerogationStatus;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class DerogationRequestCrudController extends AbstractCrudController
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/var/uploads/derogations')]
        private readonly string $uploadDir,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return DerogationRequest::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Dérogation')
            ->setEntityLabelInPlural('Dérogations étudiants')
            ->setDefaultSort(['createdAt' => 'DESC'])
            ->setSearchFields(['reference', 'lastName', 'firstName', 'email', 'passportNumber', 'institution'])
            ->overrideTemplate('crud/edit', 'admin/derogation_edit.html.twig')
            ->setHelp(Crud::PAGE_INDEX, 'Demandes de dérogation pour le titre de séjour étudiant. Le dépôt en ligne ne vaut pas délivrance.')
            ->setHelp(Crud::PAGE_EDIT, 'Mettez à jour le suivi. Les pièces jointes se téléchargent au-dessus du formulaire.');
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->disable(Action::NEW)
            ->setPermission(Action::DELETE, 'ROLE_ADMIN');
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('reference', 'Référence')->onlyOnIndex();
        yield DateTimeField::new('createdAt', 'Reçue le')->onlyOnIndex();
        yield TextField::new('fullName', 'Étudiant')->onlyOnIndex();
        yield ChoiceField::new('kind', 'Type')->setChoices(AdminChoices::fromEnum(DerogationKind::class))->onlyOnIndex();
        yield ChoiceField::new('status', 'Suivi')->setChoices(AdminChoices::fromEnum(DerogationStatus::class));
        yield IntegerField::new('documentCount', 'Pièces')->onlyOnIndex()->setSortable(false);
        yield EmailField::new('email', 'Courriel')->onlyOnIndex();
        yield TextareaField::new('internalNote', 'Note interne')->hideOnIndex()->setNumOfRows(4)
            ->setHelp('Visible uniquement dans l’espace de gestion.');
    }

    public function deleteEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        if ($entityInstance instanceof DerogationRequest) {
            foreach ($entityInstance->getDocuments() as $document) {
                $path = $this->uploadDir.'/'.$document->getStoredName();
                if (is_file($path)) {
                    unlink($path);
                }
            }
        }

        parent::deleteEntity($entityManager, $entityInstance);
    }
}
