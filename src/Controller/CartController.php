<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'cart_show')]
    public function show(CartService $cartService, ProductRepository $productRepository): Response
    {
        $cart = $cartService->getCart();
        $cartWithProducts = [];
        $total = 0;

        foreach ($cart as $key => $item) {
            $product = $productRepository->find($item['productId']);
            if ($product) {
                $subtotal = $product->getPrice() * $item['quantity'];
                $cartWithProducts[$key] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'color' => $item['color'],
                    'subtotal' => $subtotal
                ];
                $total += $subtotal;
            }
        }

        return $this->render('cart/show.html.twig', [
            'cart' => $cartWithProducts,
            'total' => $total,
        ]);
    }

    #[Route('/cart/remove/{key}', name: 'cart_remove')]
    public function remove(string $key, CartService $cartService): Response
    {
        $cartService->remove($key);
        $this->addFlash('success', 'Produit retiré du panier.');
        return $this->redirectToRoute('cart_show');
    }

    #[Route('/cart/clear', name: 'cart_clear')]
    public function clear(CartService $cartService): Response
    {
        $cartService->clear();
        $this->addFlash('success', 'Panier vidé.');
        return $this->redirectToRoute('cart_show');
    }
}
