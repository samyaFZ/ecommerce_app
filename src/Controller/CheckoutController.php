<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Form\OrderType;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CheckoutController extends AbstractController
{
    #[Route('/checkout', name: 'app_checkout')]
    public function index(Request $request, CartService $cartService): Response
    {
        $cart = $cartService->getCartItems();
        $total = $cartService->getTotal();

        if (empty($cart)) {
            return $this->redirectToRoute('app_cart');
        }

        $order = new Order();
        $form = $this->createForm(OrderType::class, $order);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $this->getDoctrine()->getManager();

            $order->setTotalPrice($total);
            $order->setStatus('pending');
            $order->setCreatedAt(new \DateTime());

            foreach ($cart as $item) {
                $orderItem = new OrderItem();
                $orderItem->setOrder($order);
                $orderItem->setProduct($item['product']);
                $orderItem->setQuantity($item['quantity']);
                $orderItem->setPrice($item['product']->getPrice());

                $entityManager->persist($orderItem);
            }

            $entityManager->persist($order);
            $entityManager->flush();

            $cartService->empty();

            return $this->redirectToRoute('app_checkout_success', ['id' => $order->getId()]);
        }

        return $this->render('checkout/index.html.twig', [
            'form' => $form,
            'cart' => $cart,
            'total' => $total,
        ]);
    }

    #[Route('/checkout/success/{id}', name: 'app_checkout_success')]
    public function success(Order $order): Response
    {
        return $this->render('checkout/success.html.twig', [
            'order' => $order,
        ]);
    }
}
