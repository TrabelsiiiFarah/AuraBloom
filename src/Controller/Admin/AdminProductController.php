<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use App\Form\ProductType;
use App\Repository\ProductRepository;
use App\Service\FileUploadService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/product')]
#[IsGranted('ROLE_ADMIN')]
class AdminProductController extends AbstractController
{
    #[Route('/', name: 'app_admin_product_index')]
    public function index(ProductRepository $productRepository): Response
    {
        return $this->render('admin/product/index.html.twig', [
            'products' => $productRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_product_new')]
    public function new(Request $request, EntityManagerInterface $entityManager, FileUploadService $fileUploadService): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($request->isMethod('POST')) {
            if ($form->isSubmitted()) {
                if ($form->isValid()) {
                    // Handle file upload
                    $imageFile = $form->get('imageFile')->getData();
                    if ($imageFile) {
                        try {
                            $imageFileName = $fileUploadService->upload($imageFile);
                            $product->setImage($imageFileName);
                        } catch (\Exception $e) {
                            $this->addFlash('error', 'Erreur lors de l\'upload de l\'image: ' . $e->getMessage());
                            return $this->render('admin/product/new.html.twig', [
                                'product' => $product,
                                'form' => $form,
                            ]);
                        }
                    }

                    try {
                        $entityManager->persist($product);
                        $entityManager->flush();

                        $this->addFlash('success', 'Produit créé avec succès !');
                        return $this->redirectToRoute('app_admin_product_index');
                    } catch (\Exception $e) {
                        $this->addFlash('error', 'Erreur lors de la sauvegarde: ' . $e->getMessage());
                    }
                } else {
                    // Debug: afficher les erreurs de validation
                    $errors = [];
                    foreach ($form->getErrors(true) as $error) {
                        $errors[] = $error->getMessage();
                    }
                    $this->addFlash('error', 'Erreurs de validation: ' . implode(', ', $errors));
                }
            }
        }

        return $this->render('admin/product/new.html.twig', [
            'product' => $product,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_product_show')]
    public function show(Product $product): Response
    {
        return $this->render('admin/product/show.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_product_edit')]
    public function edit(Request $request, Product $product, EntityManagerInterface $entityManager, FileUploadService $fileUploadService): Response
    {
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle file upload
            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile) {
                try {
                    $imageFileName = $fileUploadService->upload($imageFile);
                    $product->setImage($imageFileName);
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload de l\'image: ' . $e->getMessage());
                    return $this->render('admin/product/edit.html.twig', [
                        'product' => $product,
                        'form' => $form,
                    ]);
                }
            }

            $entityManager->flush();

            $this->addFlash('success', 'Produit modifié avec succès !');
            return $this->redirectToRoute('app_admin_product_index');
        }

        return $this->render('admin/product/edit.html.twig', [
            'product' => $product,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_product_delete', methods: ['POST'])]
    public function delete(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$product->getId(), $request->request->get('_token'))) {
            $entityManager->remove($product);
            $entityManager->flush();
            $this->addFlash('success', 'Produit supprimé avec succès !');
        }

        return $this->redirectToRoute('app_admin_product_index');
    }
}