<?php

namespace App\Controller\Admin;

use App\Entity\Event;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class EventCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Event::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Evenement')
            ->setEntityLabelInPlural('Evenements')
            ->setSearchFields(['title', 'description', 'location', 'city'])
            ->setDefaultSort(['startAt' => 'DESC'])
            ->showEntityActionsInlined()
            ->setPageTitle(Crud::PAGE_INDEX, 'Gestion des Événements')
            ->setPageTitle(Crud::PAGE_NEW, 'Créer un événement')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modifier l\'événement')
            ->setPageTitle(Crud::PAGE_DETAIL, 'Détail de l\'événement');
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id', 'ID')->hideOnForm(),
            TextField::new('title', 'Titre')->setColumns('col-12'),
            TextEditorField::new('description', 'Description')->hideOnIndex()->setColumns('col-12'),
            DateTimeField::new('startAt', 'Debut')->setColumns('col-md-6'),
            DateTimeField::new('endAt', 'Fin')->setRequired(false)->setColumns('col-md-6'),
            TextField::new('location', 'Lieu')->setColumns('col-md-6'),
            TextField::new('city', 'Ville')->setColumns('col-md-6'),
            IntegerField::new('capacity', 'Capacite')->setColumns('col-md-6'),
            MoneyField::new('price', 'Prix')
                ->setCurrency('EUR')
                ->setStoredAsCents(false)
                ->setRequired(false)
                ->setColumns('col-md-6'),
            AssociationField::new('creator', 'Createur')->setColumns('col-md-6'),
            AssociationField::new('category', 'Categorie')->setColumns('col-md-6'),
            TextField::new('image', 'Image')->setRequired(false)->setColumns('col-12'),
            AssociationField::new('users', 'Participants')->hideOnIndex()->setColumns('col-12'),
        ];
    }
}
