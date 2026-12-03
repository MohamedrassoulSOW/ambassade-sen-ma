<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Content\SiteContentProvisioner;
use App\Entity\SiteSetting;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class SiteSettingCrudController extends AbstractCrudController
{
    public function __construct(private readonly SiteContentProvisioner $content)
    {
    }

    public static function getEntityFqcn(): string
    {
        return SiteSetting::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        $this->content->ensure();
        return $crud
            ->setEntityLabelInSingular('Coordonnée')
            ->setEntityLabelInPlural('Textes et coordonnées')
            ->setHelp(Crud::PAGE_INDEX, 'Ces valeurs sont publiées sur le site : accueil, pied de page, formulaire de contact, mentions légales et confidentialité.')
            ->setHelp(Crud::PAGE_EDIT, 'La modification est visible sur le site public dès l’enregistrement.')
            ->setEntityPermission('ROLE_EDITOR')
            ->setDefaultSort(['label' => 'ASC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions->disable(Action::NEW, Action::DELETE);
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('label', 'Libellé')->setDisabled();
        yield TextField::new('settingKey', 'Clé')->onlyOnIndex();
        yield TextareaField::new('value', 'Valeur')->setNumOfRows(4);
    }
}
