<?php

namespace App\Controller\Admin;

use App\Entity\Comment;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class CommentCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Comment::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('authorName', 'Nom de l\'auteur (si non inscrit)'),
            AssociationField::new('author', 'Utilisateur inscrit'),
            TextareaField::new('content', 'Contenu'),
            AssociationField::new('news', 'Article')->setRequired(false),
            AssociationField::new('product', 'Produit')->setRequired(false),
            DateTimeField::new('createdAt', 'Créé le')->hideOnForm(),
            BooleanField::new('isApproved', 'Approuvé'),
        ];
    }
}
