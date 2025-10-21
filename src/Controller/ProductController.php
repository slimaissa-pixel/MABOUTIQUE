<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    // src/Controller/ProductController.php
#[Route('/products', name: 'app_products_index')]
public function index(ProductRepository $productRepository): Response
{
    $products = [
        ['id' => 0, 'name' => 'ball', 'price' => 1200, 'description' => 'koura nike.', 'image' => 'images/ball.jpeg'],
        ['id' => 1, 'name' => 'ecran', 'price' => 150, 'description' => 'msi 4k ', 'image' => 'images/ecran.jpg'],
        ['id' => 2, 'name' => 'parfum', 'price' => 80, 'description' => 'Haute  qualité', 'image' => 'images/parfum.jpeg'],
        ['id' => 3, 'name' => 'phone', 'price' => 750, 'description' => 'Iphone 13', 'image' => 'images/phone.jpeg']
    ];

    return $this->render('product/index.html.twig', [
        'products_list' => $products,
    ]);
}

#[Route('/product/{id<\d+>}', name: 'app_product_show')]
public function show(int $id): Response
{
    $products = [
        ['id' => 0, 'name' => 'ball', 'price' => 1200, 'description' => 'koura nike.', 'image' => 'images/ball.jpeg'],
        ['id' => 1, 'name' => 'ecran', 'price' => 150, 'description' => 'msi 4k ', 'image' => 'images/ecran.jpg'],
        ['id' => 2, 'name' => 'parfum', 'price' => 80, 'description' => 'Haute  qualité', 'image' => 'images/parfum.jpeg'],
        ['id' => 3, 'name' => 'phone', 'price' => 750, 'description' => 'Iphone 13', 'image' => 'images/phone.jpeg']
    ];
        

        // On recherche le produit correspondant à l'id.
        $foundProduct = null;
    foreach ($products as $product) {
        if ($product['id'] === $id) {
            $foundProduct = $product;
            break;
        }
    }

    if (!$foundProduct) {
        throw $this->createNotFoundException('Le produit demandé n\'existe pas !');
    }

    return $this->render('product/show.html.twig', [
        'product_item' => $foundProduct,
    ]);

}
// src/Controller/ProductController.php

#[Route('/product/new', name: 'app_product_new')]
public function newProducts(): Response
{
    return new Response('<h1>Voici nos derniers produits !</h1>');
}

// src/Controller/ProductController.php


}   
