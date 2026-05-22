<?php
// src/Controller/CartController.php
namespace App\Controller;

use App\Cart\CartHandler;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CartController extends AbstractController
{
    public function __construct(private CartHandler $cartHandler)
    {
    }

    #[Route('/cart', name: 'app_cart')]
    public function index(ProductRepository $productRepository): Response
    {
        $cartItems = $this->cartHandler->getCartItems();
        $products = [];
        $total = 0;

        foreach ($cartItems as $productId => $quantity) {
            $product = $productRepository->find($productId);
            if ($product) {
                $subtotal = $product->getPrice() * $quantity;
                $total += $subtotal;
                $products[] = [
                    'product'  => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }
        }

        return $this->render('cart/index.html.twig', [
            'cartProducts' => $products,
            'total'        => $total,
        ]);
    }

    #[Route('/cart/add', name: 'app_cart_add', methods: ['POST'])]
    public function add(Request $request): Response
    {
        $productId = (int) $request->request->get('productId');
        $quantity  = (int) $request->request->get('quantity', 1);

        $this->cartHandler->addToCart($productId, $quantity);

        $this->addFlash('success', 'Produit ajouté au panier !');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function remove(int $id): Response
    {
        $this->cartHandler->removeFromCart($id);

        $this->addFlash('info', 'Produit retiré du panier.');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/clear', name: 'app_cart_clear')]
    public function clear(): Response
    {
        $this->cartHandler->clearCart();

        $this->addFlash('info', 'Panier vidé.');

        return $this->redirectToRoute('app_cart');
    }
}