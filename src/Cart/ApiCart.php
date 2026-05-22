<?php
// src/Cart/ApiCart.php
namespace App\Cart;

class ApiCart implements CartInterface
{
    public function add(int $productId, int $quantity): void
    {
        // Simulation : dans un vrai projet, on ferait un appel API
        dd('ApiCart::add() appelé', ['productId' => $productId, 'quantity' => $quantity]);
    }

    public function getItems(): array
    {
        dd('ApiCart::getItems() appelé');
    }

    public function remove(int $productId): void
    {
        dd('ApiCart::remove() appelé', ['productId' => $productId]);
    }

    public function clear(): void
    {
        dd('ApiCart::clear() appelé');
    }

    public function count(): int
    {
        dd('ApiCart::count() appelé');
    }
}