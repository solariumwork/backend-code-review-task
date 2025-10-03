<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Infrastructure;

use Raketa\BackendTestTask\Domain\Cart;
use Redis;
use RedisException;

final readonly class Connector
{
    private const DEFAULT_TTL = 86400; // 24 часа

    public function __construct(
        private Redis $redis
    ) {
    }

    /**
     * @throws ConnectorException
     */
    public function get(string $key): ?object
    {
        try {
            $data = $this->redis->get($key);
            return $data !== false ? unserialize($data) : null;
        } catch (RedisException $e) {
            throw new ConnectorException('Failed to read from Redis', $e->getCode(), $e);
        }
    }

    /**
     * @throws ConnectorException
     */
    public function set(string $key, object $value, ?int $ttlSeconds = null): void
    {
        try {
            $this->redis->setex($key, $ttlSeconds ?? self::DEFAULT_TTL, serialize($value))
                ?: throw new ConnectorException('Failed to write to Redis');
        } catch (\RedisException $e) {
            throw new ConnectorException('Failed to write to Redis', 0, $e);
        }
    }

    public function has(string $key): bool
    {
        return $this->redis->exists($key);
    }
}
