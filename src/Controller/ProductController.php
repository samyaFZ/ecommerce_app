<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository,
        CartService $cartService
    ): Response {
        return $this->render('product/index.html.twig', [
            'products' => $productRepository->findAll(),
            'categories' => $categoryRepository->findAll(),
            'cart_count' => count($cartService->getCart()),
        ]);
    }

    #[Route('/product/{id}', name: 'app_product_show', requirements: ['id' => '\d+'])]
    public function show(
        int $id,
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository,
        CartService $cartService
    ): Response {
        $product = $productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Product not found');
        }

        return $this->render('product/show.html.twig', [
            'product' => $product,
            'categories' => $categoryRepository->findAll(),
            'cart_count' => count($cartService->getCart()),
        ]);
    }

    #[Route('/category/{id}', name: 'app_category_products', requirements: ['id' => '\d+'])]
    public function categoryProducts(
        int $id,
        CategoryRepository $categoryRepository,
        ProductRepository $productRepository,
        CartService $cartService
    ): Response {
        $category = $categoryRepository->find($id);

        if (!$category) {
            throw $this->createNotFoundException('Category not found');
        }

        $products = $productRepository->findBy(['category' => $category]);

        return $this->render('product/category.html.twig', [
            'category' => $category,
            'products' => $products,
            'categories' => $categoryRepository->findAll(),
            'cart_count' => count($cartService->getCart()),
        ]);
    }
}
