<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\Repository;

use Raketa\BackendTestTask\Domain\Cart;
use Raketa\BackendTestTask\Infrastructure\ConnectorFacade;
use Raketa\BackendTestTask\Infrastructure\Connector;
use Raketa\BackendTestTask\Infrastructure\ConnectorException;

final readonly class CartRepository
{
    private Connector $connector;

    /**
     * @throws ConnectorException
     */
    public function __construct(
        string $host,
        int $port,
        ?string $password = null,
        ?int $dbIndex = 1
    ) {
        $facade = new ConnectorFacade($host, $port, $password, $dbIndex);
        $this->connector = $facade->build();
    }

    /**
     * @throws ConnectorException
     */
    public function find(string $key): ?Cart
    {
        return $this->connector->get($key);
    }

    /**
     * @throws ConnectorException
     */
    public function save(string $key, Cart $cart, ?int $ttlSeconds = null): void
    {
        $this->connector->set($key, $cart, $ttlSeconds);
    }

    public function has(string $key): bool
    {
        return $this->connector->has($key);
    }
}
