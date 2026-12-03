<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Admin\AdminChoices;
use App\Entity\HomeSlide;
use App\Enum\BlogMediaKind;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FileField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;

final class HomeSlideCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return HomeSlide::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Diapositive')
            ->setEntityLabelInPlural('Diaporama')
            ->setEntityPermission('ROLE_EDITOR')
            ->setDefaultSort(['position' => 'ASC'])
            ->setSearchFields(['title', 'altText'])
            ->setHelp(Crud::PAGE_NEW, 'Une diapositive est une photo (JPEG, PNG ou WebP) ou une vidéo (fichier MP4 / WebM, ou lien YouTube / Vimeo). L’ordre décide de la succession sur l’accueil.')
            ->setHelp(Crud::PAGE_EDIT, 'Une diapositive est une photo (JPEG, PNG ou WebP) ou une vidéo (fichier MP4 / WebM, ou lien YouTube / Vimeo). L’ordre décide de la succession sur l’accueil.');
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('title', 'Nom');
        yield ChoiceField::new('kind', 'Type')->setChoices(AdminChoices::fromEnum(BlogMediaKind::class));
        yield IntegerField::new('position', 'Ordre');
        yield BooleanField::new('published', 'Visible sur l’accueil');
        yield TextField::new('altText', 'Texte alternatif')
            ->setHelp('Obligatoire pour une image. Décrivez ce que l’on voit.')
            ->hideOnIndex();
        yield FileField::new('fileName', 'Fichier')
            ->setBasePath('diaporama')
            ->setUploadDir('var/uploads')
            ->setUploadedFileNamePattern('[uuid].[extension]')
            ->mimeTypes('image/jpeg,image/png,image/webp,video/mp4,video/webm')
            ->maxSize('40M')
            ->setRequired(false)
            ->setHelp('Image JPEG, PNG ou WebP, ou vidéo MP4 / WebM. 40 Mo au plus.')
            ->hideOnIndex();
        yield UrlField::new('videoUrl', 'Lien HTTPS de la vidéo')
            ->setRequired(false)
            ->setHelp('YouTube ou Vimeo. Laissez vide si vous déposez le fichier.')
            ->hideOnIndex();
    }
}
