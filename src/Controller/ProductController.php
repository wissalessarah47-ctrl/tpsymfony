<?php

namespace App\Controller;

use App\Entity\Product;
use App\Form\AddToCartType;
use App\Repository\ProductRepository;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    #[Route('/products', name: 'product_list')]
    public function list(ProductRepository $productRepository): Response
    {
        $products = $productRepository->findAll();
        
        return $this->render('product/list.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/product/{id}', name: 'product_show')]
    public function show(
        Product $product, 
        Request $request, 
        CartService $cartService
    ): Response {
        $form = $this->createForm(AddToCartType::class, null, [
            'colors' => $product->getColors()
        ]);
        
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            
            if ($data['quantity'] > $product->getStock()) {
                $this->addFlash('warning', 'Stock insuffisant ! Seulement ' . $product->getStock() . ' disponibles.');
            } else {
                $cartService->add($product->getId(), $data['quantity'], $data['color']);
                $this->addFlash('success', 'Produit ajouté au panier avec succès !');
                return $this->redirectToRoute('product_show', ['id' => $product->getId()]);
            }
        }

        return $this->render('product/show.html.twig', [
            'product' => $product,
            'form' => $form->createView(),
        ]);
    }
}
