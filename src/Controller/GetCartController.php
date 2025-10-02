<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Controller;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Raketa\BackendTestTask\Repository\CartManager;
use Raketa\BackendTestTask\View\CartView;

final readonly class GetCartController
{
    public function __construct(
        public CartView $cartView,
        public CartManager $cartManager
    ) {
    }

    public function get(): ResponseInterface
    {
        $cart = $this->cartManager->getCart();
        if (!$cart) {
            return JsonResponse::create(
                ['message' => 'Cart not found'],
                404
            );
        }

        return JsonResponse::create($this->cartView->toArray($cart));
    }
}
