<?php
// src/Cart/SessionCart.php
namespace App\Cart;

use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    private const SESSION_KEY = 'cart';

    public function __construct(private RequestStack $requestStack)
    {
    }

    private function getSession(): \Symfony\Component\HttpFoundation\Session\SessionInterface
    {
        return $this->requestStack->getSession();
    }

    public function add(int $productId, int $quantity): void
    {
        $items = $this->getItems();

        if (isset($items[$productId])) {
            // Si le produit existe déjà, on ajoute la quantité
            $items[$productId] += $quantity;
        } else {
            $items[$productId] = $quantity;
        }

        $this->getSession()->set(self::SESSION_KEY, $items);
    }

    public function getItems(): array
    {
        return $this->getSession()->get(self::SESSION_KEY, []);
    }

    public function remove(int $productId): void
    {
        $items = $this->getItems();
        unset($items[$productId]);
        $this->getSession()->set(self::SESSION_KEY, $items);
    }

    public function clear(): void
    {
        $this->getSession()->remove(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum($this->getItems());
    }
}