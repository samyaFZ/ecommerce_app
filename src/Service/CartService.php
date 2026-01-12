<?php

namespace App\Service;

use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    private RequestStack $requestStack;
    private ProductRepository $productRepository;

    public function __construct(RequestStack $requestStack, ProductRepository $productRepository)
    {
        $this->requestStack = $requestStack;
        $this->productRepository = $productRepository;
    }

    private function getSession()
    {
        return $this->requestStack->getSession();
    }

    public function getCart(): array
    {
        return $this->getSession()->get('cart', []);
    }

    /** ✅ NEW: total number of items in cart */
    public function getCartCount(): int
    {
        return array_sum($this->getCart());
    }

    public function add(int $id): void
    {
        $cart = $this->getCart();

        $cart[$id] = ($cart[$id] ?? 0) + 1;

        $this->getSession()->set('cart', $cart);
    }

    public function remove(int $id): void
    {
        $cart = $this->getCart();

        if (!isset($cart[$id])) {
            return;
        }

        if ($cart[$id] > 1) {
            $cart[$id]--;
        } else {
            unset($cart[$id]);
        }

        $this->getSession()->set('cart', $cart);
    }

    public function empty(): void
    {
        $this->getSession()->remove('cart');
    }

    public function getTotal(): float
    {
        $total = 0;

        foreach ($this->getCart() as $id => $quantity) {
            $product = $this->productRepository->find($id);
            if ($product) {
                $total += $product->getPrice() * $quantity;
            }
        }

        return $total;
    }

    public function getCartItems(): array
    {
        $items = [];

        foreach ($this->getCart() as $id => $quantity) {
            $product = $this->productRepository->find($id);
            if ($product) {
                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                ];
            }
        }

        return $items;
    }
}
