<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\Infrastructure;

use Redis;
use RedisException;

final class ConnectorFacade
{
    protected ?Connector $connector = null;

    public function __construct(
        protected readonly string $host,
        protected readonly int $port,
        protected readonly ?string $password = null,
        protected readonly ?int $dbIndex = null
    ) {
    }

    /**
     * @throws ConnectorException
     */
    public function build(): Connector
    {
        $redis = new Redis();

        try {
            $this->connect($redis);
            $this->authenticate($redis);
            $this->selectDatabase($redis);
            $this->ensureRedisIsAlive($redis);

            return $this->connector = new Connector($redis);
        } catch (RedisException $e) {
            throw new ConnectorException('Failed to establish a Redis connection. Please check host, port, and Redis server status.', 0, $e);
        }
    }

    private function connect(Redis $redis): void
    {
        if (!$redis->connect($this->host, $this->port)) {
            throw new RedisException('Unable to connect to Redis server. Check host and port.');
        }
    }

    private function authenticate(Redis $redis): void
    {
        if ($this->password === null) {
            return;
        }

        if (!$redis->auth($this->password)) {
            throw new RedisException('Redis authentication failed. Please check credentials.');
        }
    }

    private function selectDatabase(Redis $redis): void
    {
        if ($this->dbIndex === null) {
            return;
        }

        if (!$redis->select($this->dbIndex)) {
            throw new RedisException(sprintf('Unable to select Redis database index %d.', $this->dbIndex));
        }
    }

    private function ensureRedisIsAlive(Redis $redis, string $pingMessage = 'ping'): void
    {
        $response = $redis->ping($pingMessage);
        if ($response !== $pingMessage) {
            throw new RedisException('Redis server did not respond to PING. Ensure the server is running and accessible.');
        }
    }
}
