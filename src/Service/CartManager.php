<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Service;

use Exception;
use Psr\Log\LoggerInterface;
use Raketa\BackendTestTask\Controller\JsonResponse;
use Raketa\BackendTestTask\Domain\Cart;
use Raketa\BackendTestTask\Domain\CartItem;
use Raketa\BackendTestTask\Repository\CartRepository;
use Raketa\BackendTestTask\Repository\ProductRepository;
use Ramsey\Uuid\Uuid;

final readonly class CartManager
{
    public function __construct(
        private CartRepository $cartRepository,
        private ProductRepository $productRepository,
        private LoggerInterface $logger
    ) {
    }

    /**
     * @return ?Cart
     */
    public function getCart(): ?Cart
    {
        try {
            return $this->cartRepository->find(session_id());
        } catch (Exception $e) {
            $this->logger->error(
                'Failed to get cart from Redis',
                [
                    'session_id' => session_id(),
                    'exception_message' => $e->getMessage(),
                    'exception_code' => $e->getCode(),
                    'exception_trace' => $e->getTraceAsString(),
                ]
            );
            return null;
        }
    }

    /**
     * @throws \Doctrine\DBAL\Exception
     */
    public function addToCart(string $productUuid, int $quantity): Cart
    {
        $product = $this->productRepository->getByUuid($productUuid);

        $cart = $this->getCart();
        if (!$cart) {
            throw new \RuntimeException('Cart not found');
        }

        $cart->addItem(new CartItem(
            Uuid::uuid4()->toString(),
            $product->getUuid(),
            $product->getPrice(),
            $quantity
        ));

        $this->saveCart($cart);

        return $cart;
    }

    /**
     * @inheritdoc
     */
    private function saveCart(Cart $cart): void
    {
        try {
            $this->cartRepository->save(session_id(), $cart);
        } catch (Exception $e) {
            $this->logger->error(
                'Failed to save cart to Redis',
                [
                    'cart_uuid' => $cart->getUuid(),
                    'session_id' => session_id(),
                    'exception_message' => $e->getMessage(),
                    'exception_code' => $e->getCode(),
                    'exception_trace' => $e->getTraceAsString(),
                ]
            );
        }
    }
}
