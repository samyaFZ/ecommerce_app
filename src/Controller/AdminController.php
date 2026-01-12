<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Order;
use App\Entity\Product;
use App\Form\ProductType;
use App\Repository\CategoryRepository;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('/', name: 'admin_dashboard')]
    public function dashboard(ProductRepository $productRepository, OrderRepository $orderRepository, CategoryRepository $categoryRepository, \App\Service\CartService $cartService): Response
    {
        $products = $productRepository->findAll();
        $orders = $orderRepository->findAll();
        $categories = $categoryRepository->findAll();

        $totalRevenue = 0;
        foreach ($orders as $order) {
            $totalRevenue += $order->getTotalPrice();
        }

        $recentOrders = $orderRepository->findBy([], ['createdAt' => 'DESC'], 10);

        return $this->render('admin/dashboard.html.twig', [
            'products' => $products,
            'orders' => $orders,
            'categories' => $categories,
            'totalRevenue' => $totalRevenue,
            'recentOrders' => $recentOrders,
            'all_categories' => $categories,
            'cart_count' => count($cartService->getCart()),
        ]);
    }

    #[Route('/products', name: 'admin_product_index')]
    public function productIndex(ProductRepository $productRepository): Response
    {
        return $this->render('admin/product/index.html.twig', [
            'products' => $productRepository->findAll(),
        ]);
    }

    #[Route('/products/new', name: 'admin_product_new')]
    public function productNew(Request $request, ProductRepository $productRepository): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $productRepository->save($product, true);

            return $this->redirectToRoute('admin_product_index');
        }

        return $this->render('admin/product/new.html.twig', [
            'product' => $product,
            'form' => $form,
        ]);
    }

    #[Route('/products/{id}/edit', name: 'admin_product_edit')]
    public function productEdit(Request $request, Product $product, ProductRepository $productRepository): Response
    {
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $productRepository->save($product, true);

            return $this->redirectToRoute('admin_product_index');
        }

        return $this->render('admin/product/edit.html.twig', [
            'product' => $product,
            'form' => $form,
        ]);
    }

    #[Route('/products/{id}', name: 'admin_product_delete', methods: ['POST'])]
    public function productDelete(Request $request, Product $product, ProductRepository $productRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$product->getId(), $request->request->get('_token'))) {
            $productRepository->remove($product, true);
        }

        return $this->redirectToRoute('admin_product_index');
    }

    #[Route('/categories', name: 'admin_category_index')]
    public function categoryIndex(CategoryRepository $categoryRepository): Response
    {
        return $this->render('admin/category/index.html.twig', [
            'categories' => $categoryRepository->findAll(),
        ]);
    }

    #[Route('/categories/new', name: 'admin_category_new')]
    public function categoryNew(Request $request, CategoryRepository $categoryRepository): Response
    {
        $category = new Category();
        $form = $this->createForm(\Symfony\Component\Form\Extension\Core\Type\TextType::class, null, [
            'label' => 'Category Name',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $category->setName($form->getData());
            $categoryRepository->save($category, true);

            return $this->redirectToRoute('admin_category_index');
        }

        return $this->render('admin/category/new.html.twig', [
            'category' => $category,
            'form' => $form,
        ]);
    }

    #[Route('/categories/{id}/edit', name: 'admin_category_edit')]
    public function categoryEdit(Request $request, Category $category, CategoryRepository $categoryRepository): Response
    {
        $form = $this->createForm(\Symfony\Component\Form\Extension\Core\Type\TextType::class, $category->getName(), [
            'label' => 'Category Name',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $category->setName($form->getData());
            $categoryRepository->save($category, true);

            return $this->redirectToRoute('admin_category_index');
        }

        return $this->render('admin/category/edit.html.twig', [
            'category' => $category,
            'form' => $form,
        ]);
    }

    #[Route('/categories/{id}', name: 'admin_category_delete', methods: ['POST'])]
    public function categoryDelete(Request $request, Category $category, CategoryRepository $categoryRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$category->getId(), $request->request->get('_token'))) {
            $categoryRepository->remove($category, true);
        }

        return $this->redirectToRoute('admin_category_index');
    }

    #[Route('/orders', name: 'admin_order_index')]
    public function orderIndex(OrderRepository $orderRepository): Response
    {
        return $this->render('admin/order/index.html.twig', [
            'orders' => $orderRepository->findAll(),
        ]);
    }

    #[Route('/orders/{id}', name: 'admin_order_show')]
    public function orderShow(Order $order): Response
    {
        return $this->render('admin/order/show.html.twig', [
            'order' => $order,
        ]);
    }
}
