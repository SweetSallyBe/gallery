<?php

namespace App\Controller\Admin;

use App\Entity\Artist;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ArtistCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Artist::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();
        yield TextField::new('firstName', 'Voornaam');
        yield TextField::new('lastName', 'Naam');
        yield TextField::new('displayName', 'Weergavenaam');
        yield DateTimeField::new('createdAt', 'Aangemaakt op')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Gewijzigd op')->hideOnForm();
    }
}
