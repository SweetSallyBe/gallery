<?php

namespace App\Controller\Admin;

use App\Entity\Artist;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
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
        yield FormField::addPanel('User details')->collapsible();
        yield TextField::new('firstName', 'Voornaam');
        yield TextField::new('lastName', 'Naam');
        yield TextField::new('displayName', 'Weergavenaam');
        yield TextField::new('mail');
        yield CollectionField::new('photos', 'Photos')->useEntryCrudForm(PhotoCrudController::class);
        yield FormField::addPanel('Contact details')->collapsible()->renderCollapsed();
        yield TextField::new('contactAddressStreet')->hideOnIndex();
        yield TextField::new('contactAddressNumber')->hideOnIndex();
        yield TextField::new('contactAddressZip')->hideOnIndex();
        yield TextField::new('contactAddressCity')->hideOnIndex();
        yield TextField::new('contactAddressCountry')->hideOnIndex();
        yield TextField::new('contactPhoneHome')->hideOnIndex();
        yield TextField::new('contactPhoneMobile')->hideOnIndex();
        yield FormField::addPanel('Works')->collapsible()->renderCollapsed()->hideOnIndex();
        yield CollectionField::new('works', 'Werken')->useEntryCrudForm(WorkCrudController::class);
        yield DateTimeField::new('createdAt', 'Aangemaakt op')->hideOnForm();
        yield DateTimeField::new('updatedAt', 'Gewijzigd op')->hideOnForm();
    }
}
