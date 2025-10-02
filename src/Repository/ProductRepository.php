<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Repository;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;
use Raketa\BackendTestTask\Repository\Entity\Product;

final class ProductRepository
{
    private Connection $connection;

    public function __construct(Connection $connection)
    {
        $this->connection = $connection;
    }

    /**
     * @throws Exception
     */
    public function getByUuid(string $uuid): Product
    {
        $stmt = $this->connection->prepare('SELECT * FROM products WHERE uuid = :uuid');
        $stmt->bindValue('uuid', $uuid);

        $row = $stmt->executeQuery()->fetchAssociative();
        if (!$row) {
            throw new \RuntimeException('Product not found');
        }

        return $this->make($row);
    }

    /**
     * @return Product[]
     * @throws Exception
     */
    public function getByCategory(string $category): array
    {
        $stmt = $this->connection->prepare('SELECT * FROM products WHERE is_active = 1 AND category = :category');
        $stmt->bindValue('category', $category);
        $rows = $stmt->executeQuery()->fetchAllAssociative();

        return array_map(fn(array $row): Product => $this->make($row), $rows);
    }

    public function make(array $row): Product
    {
        return new Product(
            $row['id'],
            $row['uuid'],
            (bool) $row['is_active'],
            $row['category'],
            $row['name'],
            $row['description'] ?? '',
            $row['thumbnail'] ?? '',
            (float) $row['price']
        );
    }
}
