<?php

namespace App\Controller\Admin;

use App\Entity\Photo;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Vich\UploaderBundle\Form\Type\VichImageType;

class PhotoCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Photo::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();
        yield TextField::new('title');
        yield TextareaField::new('description')->hideOnIndex();
        yield ImageField::new('image', 'foto')
            ->setFormType(VichImageType::class)
            ->setBasePath('/uploads/works')
            ->onlyOnIndex();
        yield TextareaField::new('imageFile', 'foto')->setFormType(VichImageType::class)->onlyOnForms();

        yield DateField::new('createdAt')->onlyOnIndex();
        yield DateField::new('updatedAt')->onlyOnIndex();
    }
}
