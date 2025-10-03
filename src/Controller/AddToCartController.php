<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\Controller;

use Doctrine\DBAL\Exception;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Raketa\BackendTestTask\Service\CartManager;
use Raketa\BackendTestTask\View\CartView;
use Ramsey\Uuid\Uuid;

final readonly class AddToCartController
{
    public function __construct(
        private CartView $cartView,
        private CartManager $cartManager,
    ) {
    }

    /**
     * @throws Exception
     */
    public function post(RequestInterface $request): ResponseInterface
    {
        $rawRequest = json_decode($request->getBody()->getContents(), true);
        $cart = $this->cartManager->addToCart(Uuid::uuid4()->toString(), $rawRequest['quantity']);

        return JsonResponse::create([
            'status' => 'success',
            'cart' => $this->cartView->toArray($cart)
        ]);
    }
}
