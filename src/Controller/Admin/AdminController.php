<?php

namespace App\Controller\Admin;

use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('/', name: 'app_admin_dashboard')]
    public function dashboard(
        OrderRepository $orderRepository,
        ProductRepository $productRepository,
        UserRepository $userRepository
    ): Response {
        $orderStats = $orderRepository->getOrderStats();
        $recentOrders = $orderRepository->findRecentOrders(5);
        $totalProducts = $productRepository->count([]);
        $totalUsers = $userRepository->count([]);

        return $this->render('admin/dashboard.html.twig', [
            'orderStats' => $orderStats,
            'recentOrders' => $recentOrders,
            'totalProducts' => $totalProducts,
            'totalUsers' => $totalUsers,
        ]);
    }
}