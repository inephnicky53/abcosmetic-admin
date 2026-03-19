<?php

namespace App\Controller\Admin;

use App\Entity\News;
use App\Entity\Product;
use App\Entity\User;
use App\Entity\Testimonial;
use App\Entity\Comment;
use App\Controller\Admin\ProductCrudController;
use App\Controller\Admin\NewsCrudController;
use App\Controller\Admin\UserCrudController;
use App\Controller\Admin\TestimonialCrudController;
use App\Controller\Admin\CommentCrudController;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]  
class DashboardController extends AbstractDashboardController
{
    private EntityManagerInterface $entityManager;
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(EntityManagerInterface $entityManager, AdminUrlGenerator $adminUrlGenerator)
    {
        $this->entityManager = $entityManager;
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    public function index(): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        $totalProducts = $this->entityManager->getRepository(Product::class)->count([]);
        $totalNews = $this->entityManager->getRepository(News::class)->count([]);
        $totalTestimonials = $this->entityManager->getRepository(Testimonial::class)->count([]);
        $totalUsers = $this->entityManager->getRepository(User::class)->count([]);

        $latestNews = $this->entityManager->getRepository(News::class)->findBy([], ['publishedAt' => 'DESC'], 5);
        $latestTestimonials = $this->entityManager->getRepository(Testimonial::class)->findBy([], ['createdAt' => 'DESC'], 5);

        $newProductUrl = $this->adminUrlGenerator
            ->setController(ProductCrudController::class)
            ->setAction('new')
            ->generateUrl();

        $newNewsUrl = $this->adminUrlGenerator
            ->setController(NewsCrudController::class)
            ->setAction('new')
            ->generateUrl();

        return $this->render('admin/dashboard.html.twig', [
            'user' => $user,
            'totalProducts' => $totalProducts,
            'totalNews' => $totalNews,
            'totalTestimonials' => $totalTestimonials,
            'totalUsers' => $totalUsers,
            'latestNews' => $latestNews,
            'latestTestimonials' => $latestTestimonials,
            'newProductUrl' => $newProductUrl,
            'newNewsUrl' => $newNewsUrl,
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('AB Cosmetic Admin')
            ->setFaviconPath('favicon.svg')
            ->setTranslationDomain('messages')
            ->setLocales(['fr', 'en']);
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');
        yield MenuItem::section('E-commerce');
        yield MenuItem::linkTo(ProductCrudController::class, 'Produits', 'fas fa-shopping-cart');
        yield MenuItem::section('Publications');
        yield MenuItem::linkTo(NewsCrudController::class, 'Actualités', 'fas fa-newspaper');
        yield MenuItem::section('Communication');
        yield MenuItem::linkTo(TestimonialCrudController::class, 'Témoignages', 'fas fa-quote-left');
        yield MenuItem::linkTo(CommentCrudController::class, 'Commentaires', 'fas fa-comments');
        yield MenuItem::section('Utilisateurs');
        yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fas fa-user');
    }
}
