<?php

/**
 * Modelo de Casilleros (Módulo 2)
 */

require_once __DIR__ . '/../config/database.php';

class Locker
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
        $sql = 'SELECT l.*, m.name AS member_name
                FROM lockers l
                LEFT JOIN members m ON m.id = l.member_id
                ORDER BY l.locker_number ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * @param int $id
     * @return array<string, mixed>|false
     */
    public function getById(int $id)
    {
        $stmt = $this->db->prepare('SELECT * FROM lockers WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * @param array<string, mixed> $data
     * @return string|false
     */
    public function create(array $data)
    {
        $memberId = isset($data['member_id']) && (int) $data['member_id'] > 0
            ? (int) $data['member_id']
            : null;
        $sql = 'INSERT INTO lockers (locker_number, zone, size, member_id, status, notes)
                VALUES (:locker_number, :zone, :size, :member_id, :status, :notes)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'locker_number' => trim((string) $data['locker_number']),
            'zone' => trim((string) $data['zone']),
            'size' => (string) $data['size'],
            'member_id' => $memberId,
            'status' => (string) $data['status'],
            'notes' => isset($data['notes']) && trim((string) $data['notes']) !== ''
                ? trim((string) $data['notes'])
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
        $memberId = isset($data['member_id']) && (int) $data['member_id'] > 0
            ? (int) $data['member_id']
            : null;
        $sql = 'UPDATE lockers
                SET locker_number = :locker_number,
                    zone = :zone,
                    size = :size,
                    member_id = :member_id,
                    status = :status,
                    notes = :notes
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'locker_number' => trim((string) $data['locker_number']),
            'zone' => trim((string) $data['zone']),
            'size' => (string) $data['size'],
            'member_id' => $memberId,
            'status' => (string) $data['status'],
            'notes' => isset($data['notes']) && trim((string) $data['notes']) !== ''
                ? trim((string) $data['notes'])
                : null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM lockers WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    public function numberExists(string $lockerNumber, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM lockers WHERE locker_number = :locker_number';
        $params = ['locker_number' => trim($lockerNumber)];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getMembers(): array
    {
        $stmt = $this->db->prepare('SELECT id, name, email FROM members ORDER BY name ASC');
        $stmt->execute();

        return $stmt->fetchAll();
    }
}