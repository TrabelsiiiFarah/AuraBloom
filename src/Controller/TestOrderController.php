<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderLine;
use App\Repository\ProductRepository;
use App\Repository\UserRepository;
use App\Repository\AddressRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TestOrderController extends AbstractController
{
    #[Route('/test/create-order', name: 'app_test_create_order')]
    public function createTestOrder(
        EntityManagerInterface $entityManager,
        UserRepository $userRepository,
        ProductRepository $productRepository,
        AddressRepository $addressRepository
    ): Response {
        try {
            // Récupérer l'utilisateur test
            $user = $userRepository->findOneBy(['email' => 'user@test.com']);
            if (!$user) {
                return new Response('Utilisateur test non trouvé');
            }

            // Récupérer une adresse
            $address = $addressRepository->findOneBy(['user' => $user]);
            if (!$address) {
                return new Response('Aucune adresse trouvée pour l\'utilisateur');
            }

            // Récupérer un produit
            $product = $productRepository->findOneBy([]);
            if (!$product) {
                return new Response('Aucun produit trouvé');
            }

            // Créer la commande
            $order = new Order();
            $order->setCustomer($user);
            $order->setDeliveryAddress($address);
            $order->setBillingAddress($address);

            // Créer une ligne de commande
            $orderLine = new OrderLine();
            $orderLine->setProduct($product);
            $orderLine->setQuantity(1);
            $orderLine->setUnitPrice($product->getPrice());
            $order->addOrderLine($orderLine);

            // Calculer le total
            $order->setTotalAmount($order->calculateTotal());

            $entityManager->persist($order);
            $entityManager->flush();

            return new Response('Commande de test créée avec succès ! ID: ' . $order->getId() . ' - Référence: ' . $order->getReference());

        } catch (\Exception $e) {
            return new Response('Erreur: ' . $e->getMessage());
        }
    }
}