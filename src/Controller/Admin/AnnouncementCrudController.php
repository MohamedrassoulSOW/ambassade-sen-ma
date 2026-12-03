<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Admin\AdminChoices;
use App\Entity\Announcement;
use App\Enum\AnnouncementLevel;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class AnnouncementCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Announcement::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Annonce')
            ->setEntityLabelInPlural('Annonces')
            ->setEntityPermission('ROLE_EDITOR')
            ->setDefaultSort(['startsAt' => 'DESC'])
            ->setHelp(Crud::PAGE_NEW, 'Une annonce urgente s’affiche aussi en bandeau sur les pages du site, pendant les dates choisies.');
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('title', 'Titre');
        yield ChoiceField::new('level', 'Niveau')->setChoices(AdminChoices::fromEnum(AnnouncementLevel::class));
        yield BooleanField::new('active', 'Active');
        yield DateTimeField::new('startsAt', 'Visible à partir du');
        yield DateTimeField::new('endsAt', 'Visible jusqu’au');
        yield TextareaField::new('body', 'Texte')->setNumOfRows(4);
        yield TextField::new('linkLabel', 'Libellé du lien')->hideOnIndex()->setRequired(false);
        yield TextField::new('linkUrl', 'Lien')->hideOnIndex()->setRequired(false)->setHelp('Adresse absolue https://… ou chemin du site commençant par /.');
    }
}
