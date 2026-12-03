<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Admin\AdminChoices;
use App\Entity\BlogMedia;
use App\Enum\BlogMediaKind;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FileField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;

final class BlogMediaCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return BlogMedia::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Média du billet')
            ->setEntityLabelInPlural('Médias du blog')
            ->setEntityPermission('ROLE_EDITOR');
    }

    public function configureFields(string $pageName): iterable
    {
        yield ChoiceField::new('kind', 'Type')->setChoices(AdminChoices::fromEnum(BlogMediaKind::class));
        yield TextField::new('altText', 'Texte alternatif')
            ->setHelp('Obligatoire pour une image. Décrivez ce que l’on voit.')
            ->hideOnIndex();
        yield TextareaField::new('caption', 'Légende')->setNumOfRows(2)->hideOnIndex();
        yield FileField::new('fileName', 'Fichier')
            ->setBasePath('blog/medias')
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
        yield IntegerField::new('position', 'Ordre');
    }
}
