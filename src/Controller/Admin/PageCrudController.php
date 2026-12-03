<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Admin\AdminChoices;
use App\Entity\Page;
use App\Enum\PageSection;
use App\Enum\PublicationStatus;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class PageCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Page::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Page')
            ->setEntityLabelInPlural('Pages')
            ->setEntityPermission('ROLE_EDITOR')
            ->setDefaultSort(['section' => 'ASC', 'position' => 'ASC'])
            ->setSearchFields(['title', 'excerpt', 'content']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('title', 'Titre');
        yield TextField::new('slug', 'Lien')->setHelp('Laissé vide, il est créé à partir du titre.');
        yield ChoiceField::new('section', 'Rubrique')->setChoices(AdminChoices::fromEnum(PageSection::class));
        yield ChoiceField::new('status', 'Statut')->setChoices(AdminChoices::fromEnum(PublicationStatus::class));
        yield ChoiceField::new('locale', 'Langue')->setChoices(['Français' => 'fr']);
        yield IntegerField::new('position', 'Ordre');
        yield TextareaField::new('excerpt', 'Résumé')->setNumOfRows(3);
        yield TextareaField::new('content', 'Contenu')->setNumOfRows(14)->hideOnIndex();
        yield TextField::new('metaDescription', 'Description pour les moteurs de recherche')->hideOnIndex();
        yield DateTimeField::new('publishedAt', 'Publié le')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Mis à jour')->hideOnForm();
    }
}
