<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Admin\AdminChoices;
use App\Entity\NewsArticle;
use App\Enum\NewsCategory;
use App\Enum\PublicationStatus;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class NewsArticleCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return NewsArticle::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Actualité')
            ->setEntityLabelInPlural('Actualités')
            ->setEntityPermission('ROLE_EDITOR')
            ->setDefaultSort(['publishedAt' => 'DESC'])
            ->setSearchFields(['title', 'excerpt', 'content']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('title', 'Titre');
        yield TextField::new('slug', 'Lien')->setHelp('Laissé vide, il est créé à partir du titre.');
        yield ChoiceField::new('category', 'Catégorie')->setChoices(AdminChoices::fromEnum(NewsCategory::class));
        yield ChoiceField::new('status', 'Statut')->setChoices(AdminChoices::fromEnum(PublicationStatus::class));
        yield ChoiceField::new('locale', 'Langue')->setChoices(['Français' => 'fr']);
        yield TextField::new('authorName', 'Service ou auteur');
        yield BooleanField::new('highlighted', 'Mettre en avant');
        yield TextareaField::new('excerpt', 'Chapô')->setNumOfRows(3);
        yield TextareaField::new('content', 'Texte')->setNumOfRows(14)->hideOnIndex();
        yield DateTimeField::new('publishedAt', 'Publié le')->hideOnForm();
    }
}
