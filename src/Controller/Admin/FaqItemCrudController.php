<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\FaqItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class FaqItemCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return FaqItem::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Question')
            ->setEntityLabelInPlural('Questions fréquentes')
            ->setEntityPermission('ROLE_EDITOR')
            ->setDefaultSort(['theme' => 'ASC', 'position' => 'ASC'])
            ->setSearchFields(['theme', 'question', 'answer']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('theme', 'Thème');
        yield TextField::new('question', 'Question');
        yield TextareaField::new('answer', 'Réponse')->setNumOfRows(6)->hideOnIndex();
        yield IntegerField::new('position', 'Ordre');
        yield ChoiceField::new('locale', 'Langue')->setChoices(['Français' => 'fr'])->hideOnIndex();
        yield BooleanField::new('published', 'Publiée');
    }
}
