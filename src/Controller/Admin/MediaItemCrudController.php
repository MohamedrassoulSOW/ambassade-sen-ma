<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Admin\AdminChoices;
use App\Entity\MediaItem;
use App\Enum\MediaKind;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FileField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;

final class MediaItemCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return MediaItem::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Média')
            ->setEntityLabelInPlural('Médiathèque')
            ->setEntityPermission('ROLE_EDITOR')
            ->setHelp(Crud::PAGE_NEW, 'PDF, JPEG, PNG ou WebP, 5 Mo au plus. Le texte alternatif est obligatoire pour une photo.');
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('title', 'Titre');
        yield ChoiceField::new('kind', 'Type')->setChoices(AdminChoices::fromEnum(MediaKind::class));
        yield TextField::new('altText', 'Texte alternatif')->hideOnIndex();
        yield TextareaField::new('caption', 'Légende')->setNumOfRows(3)->hideOnIndex();
        yield FileField::new('fileName', 'Fichier')
            ->setBasePath('fichiers')
            ->setUploadDir('var/uploads')
            ->setUploadedFileNamePattern('[uuid].[extension]')
            ->mimeTypes('application/pdf,image/jpeg,image/png,image/webp')
            ->maxSize('5M')
            ->hideOnIndex();
        yield UrlField::new('videoUrl', 'Lien HTTPS de la vidéo')->hideOnIndex()->setRequired(false);
        yield BooleanField::new('published', 'Publié');
    }
}
