<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderLine;
use App\Repository\AddressRepository;
use App\Repository\OrderRepository;
use App\Service\CartService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/order')]
#[IsGranted('ROLE_USER')]
class OrderController extends AbstractController
{
    #[Route('/checkout', name: 'app_order_checkout')]
    public function checkout(CartService $cartService, AddressRepository $addressRepository): Response
    {
        if ($cartService->isEmpty()) {
            $this->addFlash('error', 'Votre panier est vide.');
            return $this->redirectToRoute('app_cart');
        }

        $user = $this->getUser();
        $addresses = $addressRepository->findBy(['user' => $user]);

        return $this->render('order/checkout.html.twig', [
            'cart' => $cartService->getCart(),
            'total' => $cartService->getCartTotal(),
            'addresses' => $addresses,
        ]);
    }

    #[Route('/create', name: 'app_order_create', methods: ['POST'])]
    public function create(
        Request $request,
        CartService $cartService,
        AddressRepository $addressRepository,
        EntityManagerInterface $entityManager
    ): Response {
        if ($cartService->isEmpty()) {
            $this->addFlash('error', 'Votre panier est vide.');
            return $this->redirectToRoute('app_cart');
        }

        $deliveryAddressId = $request->request->get('delivery_address');
        $billingAddressId = $request->request->get('billing_address');

        $deliveryAddress = $addressRepository->find($deliveryAddressId);
        $billingAddress = $addressRepository->find($billingAddressId);

        if (!$deliveryAddress || !$billingAddress) {
            $this->addFlash('error', 'Veuillez sélectionner des adresses valides.');
            return $this->redirectToRoute('app_order_checkout');
        }

        // Vérifier que les adresses appartiennent à l'utilisateur
        if ($deliveryAddress->getUser() !== $this->getUser() || 
            $billingAddress->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $order = new Order();
        $order->setCustomer($this->getUser());
        $order->setDeliveryAddress($deliveryAddress);
        $order->setBillingAddress($billingAddress);

        $total = 0;
        foreach ($cartService->getCart() as $item) {
            $orderLine = new OrderLine();
            $orderLine->setProduct($item['product']);
            $orderLine->setQuantity($item['quantity']);
            $orderLine->setUnitPrice($item['product']->getPrice());
            $order->addOrderLine($orderLine);
            
            $total += $orderLine->getSubTotal();
        }

        $order->setTotalAmount($total);

        $entityManager->persist($order);
        $entityManager->flush();

        $cartService->clearCart();

        $this->addFlash('success', 'Votre commande a été créée avec succès !');
        return $this->redirectToRoute('app_order_show', ['id' => $order->getId()]);
    }

    #[Route('/{id}', name: 'app_order_show')]
    public function show(Order $order): Response
    {
        if ($order->getCustomer() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('order/show.html.twig', [
            'order' => $order,
        ]);
    }

    #[Route('/', name: 'app_order_history')]
    public function history(OrderRepository $orderRepository): Response
    {
        $orders = $orderRepository->findByUser($this->getUser());

        return $this->render('order/history.html.twig', [
            'orders' => $orders,
        ]);
    }
}