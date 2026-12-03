<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Admin\AdminChoices;
use App\Entity\BlogPost;
use App\Enum\PublicationStatus;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FileField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class BlogPostCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return BlogPost::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Billet')
            ->setEntityLabelInPlural('Blog')
            ->setEntityPermission('ROLE_EDITOR')
            ->setDefaultSort(['publishedAt' => 'DESC'])
            ->setSearchFields(['title', 'excerpt', 'content'])
            ->setHelp(Crud::PAGE_NEW, 'Ajoutez une image de couverture, puis d’autres images ou des vidéos dans le bloc « Images et vidéos ». Une vidéo peut être un fichier MP4 ou WebM, ou un lien YouTube / Vimeo.')
            ->setHelp(Crud::PAGE_EDIT, 'Ajoutez une image de couverture, puis d’autres images ou des vidéos dans le bloc « Images et vidéos ». Une vidéo peut être un fichier MP4 ou WebM, ou un lien YouTube / Vimeo.');
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('title', 'Titre');
        yield TextField::new('slug', 'Lien')->setHelp('Laissé vide, il est créé à partir du titre.');
        yield ChoiceField::new('status', 'Statut')->setChoices(AdminChoices::fromEnum(PublicationStatus::class));
        yield ChoiceField::new('locale', 'Langue')->setChoices(['Français' => 'fr']);
        yield TextField::new('authorName', 'Service ou auteur');
        yield TextareaField::new('excerpt', 'Chapô')->setNumOfRows(3);
        yield TextareaField::new('content', 'Texte')->setNumOfRows(14)->hideOnIndex();
        yield FileField::new('coverFileName', 'Image de couverture')
            ->setBasePath('blog/medias')
            ->setUploadDir('var/uploads')
            ->setUploadedFileNamePattern('[uuid].[extension]')
            ->mimeTypes('image/jpeg,image/png,image/webp')
            ->maxSize('8M')
            ->setRequired(false)
            ->setHelp('JPEG, PNG ou WebP, 8 Mo au plus.')
            ->hideOnIndex();
        yield TextField::new('coverAlt', 'Texte alternatif de la couverture')
            ->setHelp('Obligatoire si une image de couverture est déposée.')
            ->hideOnIndex();
        yield CollectionField::new('media', 'Images et vidéos')
            ->useEntryCrudForm(BlogMediaCrudController::class)
            ->setEntryIsComplex()
            ->renderExpanded()
            ->setColumns(12)
            ->setHelp('Chaque ligne est une image ou une vidéo. Pour une vidéo en ligne, choisissez « Vidéo » et collez le lien YouTube ou Vimeo.')
            ->hideOnIndex();
        yield DateTimeField::new('publishedAt', 'Publié le')->hideOnForm();
    }
}
