<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Repository;

use Exception;
use Psr\Log\LoggerInterface;
use Raketa\BackendTestTask\Domain\Cart;
use Raketa\BackendTestTask\Infrastructure\ConnectorFacade;

final class CartManager extends ConnectorFacade
{
    public LoggerInterface $logger;

    public function __construct(
        string $host,
        string $port,
        string $password,
        LoggerInterface $logger
    ) {
        parent::__construct($host, $port, $password, 1);
        parent::build();

        $this->logger = $logger;
    }

    /**
     * @inheritdoc
     */
    public function saveCart(Cart $cart)
    {
        try {
            $this->connector->set($cart, session_id());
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

    /**
     * @return ?Cart
     */
    public function getCart(): ?Cart
    {
        try {
            return $this->connector->get(session_id());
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
}
