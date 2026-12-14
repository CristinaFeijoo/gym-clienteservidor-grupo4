<?php

/**
 * Modelo de Productos del Gimnasio (Módulo 6)
 */

require_once __DIR__ . '/../config/database.php';

class Product
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM products ORDER BY name ASC');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * @param int $id
     * @return array<string, mixed>|false
     */
    public function getById(int $id)
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * @param array<string, mixed> $data
     * @return string|false
     */
    public function create(array $data)
    {
        $sql = 'INSERT INTO products (sku, name, category, price, stock, description)
                VALUES (:sku, :name, :category, :price, :stock, :description)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'sku' => strtoupper(trim((string) $data['sku'])),
            'name' => trim((string) $data['name']),
            'category' => (string) $data['category'],
            'price' => (float) $data['price'],
            'stock' => (int) $data['stock'],
            'description' => isset($data['description']) && trim((string) $data['description']) !== ''
                ? trim((string) $data['description'])
                : null,
        ]);

        return $this->db->lastInsertId();
    }

    /**
     * @param int $id
     * @param array<string, mixed> $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE products
                SET sku = :sku,
                    name = :name,
                    category = :category,
                    price = :price,
                    stock = :stock,
                    description = :description
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'sku' => strtoupper(trim((string) $data['sku'])),
            'name' => trim((string) $data['name']),
            'category' => (string) $data['category'],
            'price' => (float) $data['price'],
            'stock' => (int) $data['stock'],
            'description' => isset($data['description']) && trim((string) $data['description']) !== ''
                ? trim((string) $data['description'])
                : null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    public function skuExists(string $sku, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE sku = :sku';
        $params = ['sku' => strtoupper(trim($sku))];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }
}