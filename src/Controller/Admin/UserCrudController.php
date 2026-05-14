<?php

namespace App\Controller\Admin;

use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class UserCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Utilisateur')
            ->setEntityLabelInPlural('Utilisateurs')
            ->setSearchFields(['email', 'firstname', 'lastname', 'address'])
            ->setDefaultSort(['createdAt' => 'DESC'])
            ->showEntityActionsInlined()
            ->setPageTitle(Crud::PAGE_INDEX, 'Gestion des Utilisateurs')
            ->setPageTitle(Crud::PAGE_NEW, 'Créer un utilisateur')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modifier l\'utilisateur')
            ->setPageTitle(Crud::PAGE_DETAIL, 'Détail de l\'utilisateur');
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id', 'ID')->hideOnForm(),
            TextField::new('email', 'Email')->setColumns('col-md-6'),
            ArrayField::new('roles', 'Roles')->setColumns('col-md-6'),
            TextField::new('firstname', 'Prenom')->setColumns('col-md-6'),
            TextField::new('lastname', 'Nom')->setColumns('col-md-6'),
            TextField::new('address', 'Adresse')->setColumns('col-12'),
            DateTimeField::new('createdAt', 'Cree le')->setColumns('col-md-6')->hideOnForm(),
            AssociationField::new('events', 'Evenements crees')->hideOnIndex()->setColumns('col-12'),
            AssociationField::new('participe', 'Participations')->hideOnIndex()->setColumns('col-12'),
        ];
    }
}
