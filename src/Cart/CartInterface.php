<?php
// src/Cart/CartInterface.php
namespace App\Cart;

interface CartInterface
{
    /**
     * Ajouter un produit au panier
     * @param int $productId
     * @param int $quantity
     */
    public function add(int $productId, int $quantity): void;

    /**
     * Retourner tous les articles du panier
     * @return array
     */
    public function getItems(): array;

    /**
     * Supprimer un article du panier
     * @param int $productId
     */
    public function remove(int $productId): void;

    /**
     * Vider complètement le panier
     */
    public function clear(): void;

    /**
     * Retourner le nombre total d'articles
     * @return int
     */
    public function count(): int;
}