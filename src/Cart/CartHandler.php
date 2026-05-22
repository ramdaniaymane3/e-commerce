<?php
// src/Cart/CartHandler.php 
namespace App\Cart;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private CartInterface $cart
    ) {
    }

    public function addToCart(int $productId, int $quantity): void
    {
        $this->cart->add($productId, $quantity);
    }

    public function getCartItems(): array
    {
        return $this->cart->getItems();
    }

    public function removeFromCart(int $productId): void
    {
        $this->cart->remove($productId);
    }

    public function clearCart(): void
    {
        $this->cart->clear();
    }

    public function getTotalItems(): int
    {
        return $this->cart->count();
    }
}