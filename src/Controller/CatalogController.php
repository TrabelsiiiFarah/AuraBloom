<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Product;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Repository\BrandRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CatalogController extends AbstractController
{
    #[Route('/catalog', name: 'app_catalog')]
    public function index(
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository,
        BrandRepository $brandRepository,
        Request $request
    ): Response {
        $category = $request->query->get('category');
        $brand = $request->query->get('brand');
        $search = $request->query->get('search');

        $queryBuilder = $productRepository->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->leftJoin('p.brand', 'b');

        if ($category) {
            $queryBuilder->andWhere('c.id = :category')
                ->setParameter('category', $category);
        }

        if ($brand) {
            $queryBuilder->andWhere('b.id = :brand')
                ->setParameter('brand', $brand);
        }

        if ($search) {
            $queryBuilder->andWhere('p.name LIKE :search OR p.description LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        $products = $queryBuilder->getQuery()->getResult();

        return $this->render('catalog/index.html.twig', [
            'products' => $products,
            'categories' => $categoryRepository->findAll(),
            'brands' => $brandRepository->findAll(),
            'currentCategory' => $category,
            'currentBrand' => $brand,
            'currentSearch' => $search,
        ]);
    }

    #[Route('/product/{id}', name: 'app_product_show')]
    public function show(Product $product): Response
    {
        return $this->render('catalog/product.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/category/{id}', name: 'app_category_show')]
    public function category(Category $category): Response
    {
        return $this->render('catalog/category.html.twig', [
            'category' => $category,
            'products' => $category->getProducts(),
        ]);
    }
}