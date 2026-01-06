<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\CategoryRepository;
use App\Repository\BrandRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TestController extends AbstractController
{
    #[Route('/test/create-product', name: 'app_test_create_product')]
    public function createProduct(
        EntityManagerInterface $entityManager,
        CategoryRepository $categoryRepository,
        BrandRepository $brandRepository
    ): Response {
        // Créer un produit de test directement
        $product = new Product();
        $product->setName('Produit de Test');
        $product->setDescription('Description de test');
        $product->setPrice(25.500);
        $product->setStock(5);
        
        // Récupérer la première catégorie
        $category = $categoryRepository->findOneBy([]);
        if ($category) {
            $product->setCategory($category);
        }
        
        // Récupérer la première marque
        $brand = $brandRepository->findOneBy([]);
        if ($brand) {
            $product->setBrand($brand);
        }

        try {
            $entityManager->persist($product);
            $entityManager->flush();
            
            return new Response('Produit créé avec succès ! ID: ' . $product->getId());
        } catch (\Exception $e) {
            return new Response('Erreur: ' . $e->getMessage());
        }
    }
}