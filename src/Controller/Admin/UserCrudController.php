<?php

namespace App\Controller\Admin;

use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class UserCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();
        yield EmailField::new('email', 'E-mailadres');
        yield ChoiceField::new('roles', 'Rollen')
            ->setChoices(User::getDefaultRoles())
            ->allowMultipleChoices()
            ->setPermission(User::ROLE_ADMIN);
        yield DateTimeField::new('createdAt', 'Aangemaakt op')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Gewijzigd op')->hideOnForm();
    }
}
