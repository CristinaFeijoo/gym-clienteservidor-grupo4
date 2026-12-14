<?php

/**
 * Modelo de Servicios del Gimnasio (Módulo 1)
 */

require_once __DIR__ . '/../config/database.php';

class Service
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
        $stmt = $this->db->prepare('SELECT * FROM services ORDER BY created_at DESC');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * @param int $id
     * @return array<string, mixed>|false
     */
    public function getById(int $id)
    {
        $stmt = $this->db->prepare('SELECT * FROM services WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * @param array<string, mixed> $data
     * @return string|false
     */
    public function create(array $data)
    {
        $sql = 'INSERT INTO services (name, category, price, duration_minutes, description, status)
                VALUES (:name, :category, :price, :duration_minutes, :description, :status)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name' => trim((string) $data['name']),
            'category' => trim((string) $data['category']),
            'price' => (float) $data['price'],
            'duration_minutes' => (int) $data['duration_minutes'],
            'description' => isset($data['description']) && trim((string) $data['description']) !== ''
                ? trim((string) $data['description'])
                : null,
            'status' => (string) ($data['status'] ?? 'active'),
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
        $sql = 'UPDATE services
                SET name = :name,
                    category = :category,
                    price = :price,
                    duration_minutes = :duration_minutes,
                    description = :description,
                    status = :status
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'name' => trim((string) $data['name']),
            'category' => trim((string) $data['category']),
            'price' => (float) $data['price'],
            'duration_minutes' => (int) $data['duration_minutes'],
            'description' => isset($data['description']) && trim((string) $data['description']) !== ''
                ? trim((string) $data['description'])
                : null,
            'status' => (string) ($data['status'] ?? 'active'),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM services WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}