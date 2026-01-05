<?php

namespace App\Service;

use App\Entity\Product;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class CartService
{
    private SessionInterface $session;

    public function __construct(RequestStack $requestStack)
    {
        $this->session = $requestStack->getSession();
    }

    public function addToCart(Product $product, int $quantity = 1): void
    {
        $cart = $this->getCart();
        $productId = $product->getId();

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'product' => $product,
                'quantity' => $quantity
            ];
        }

        $this->session->set('cart', $cart);
    }

    public function removeFromCart(int $productId): void
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        $this->session->set('cart', $cart);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $cart = $this->getCart();
        
        if ($quantity <= 0) {
            $this->removeFromCart($productId);
            return;
        }

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            $this->session->set('cart', $cart);
        }
    }

    public function getCart(): array
    {
        return $this->session->get('cart', []);
    }

    public function getCartTotal(): float
    {
        $total = 0;
        foreach ($this->getCart() as $item) {
            $total += $item['product']->getPrice() * $item['quantity'];
        }
        return $total;
    }

    public function getCartItemsCount(): int
    {
        $count = 0;
        foreach ($this->getCart() as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }

    public function clearCart(): void
    {
        $this->session->remove('cart');
    }

    public function isEmpty(): bool
    {
        return empty($this->getCart());
    }
}