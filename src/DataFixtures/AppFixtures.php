<?php
// src/DataFixtures/AppFixtures.php
namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Créer les catégories
        $electronics = new Category();
        $electronics->setName('Électronique');
        $electronics->setDescription('Tous les gadgets électroniques');
        $manager->persist($electronics);

        $fashion = new Category();
        $fashion->setName('Mode');
        $fashion->setDescription('Vêtements et accessoires');
        $manager->persist($fashion);

        $sports = new Category();
        $sports->setName('Sport');
        $sports->setDescription('Équipements sportifs');
        $manager->persist($sports);

        // Créer les produits
        $products = [
            ['Casque Sans Fil',       79.99,  $electronics],
            ['Veste en Cuir',         149.99, $fashion],
            ['Tapis de Yoga Premium', 34.99,  $sports],
            ['Souris Bluetooth',      45.00,  $electronics],
            ['Sneakers Running',      89.99,  $sports],
        ];

        foreach ($products as [$name, $price, $category]) {
            $product = new Product();
            $product->setName($name);
            $product->setPrice($price);
            $product->setCategory($category);
            $manager->persist($product);
        }

        $manager->flush();
    }
}