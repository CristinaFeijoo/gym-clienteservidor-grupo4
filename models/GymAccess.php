<?php

/**
 * Modelo de Control de Accesos (Módulo 5)
 */

require_once __DIR__ . '/../config/database.php';

class GymAccess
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
        $sql = 'SELECT ga.*, m.name AS member_name, m.status AS member_status
                FROM gym_accesses ga
                INNER JOIN members m ON m.id = ga.member_id
                ORDER BY ga.access_time DESC';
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
        $stmt = $this->db->prepare('SELECT * FROM gym_accesses WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * @param array<string, mixed> $data
     * @return string|false
     */
    public function create(array $data)
    {
        $accessTime = !empty($data['access_time'])
            ? str_replace('T', ' ', (string) $data['access_time'])
            : date('Y-m-d H:i:s');
        $sql = 'INSERT INTO gym_accesses (member_id, access_type, zone, access_method, access_time, notes)
                VALUES (:member_id, :access_type, :zone, :access_method, :access_time, :notes)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'member_id' => (int) $data['member_id'],
            'access_type' => (string) $data['access_type'],
            'zone' => trim((string) $data['zone']),
            'access_method' => (string) $data['access_method'],
            'access_time' => $accessTime,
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
        $accessTime = !empty($data['access_time'])
            ? str_replace('T', ' ', (string) $data['access_time'])
            : date('Y-m-d H:i:s');
        $sql = 'UPDATE gym_accesses
                SET member_id = :member_id,
                    access_type = :access_type,
                    zone = :zone,
                    access_method = :access_method,
                    access_time = :access_time,
                    notes = :notes
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'member_id' => (int) $data['member_id'],
            'access_type' => (string) $data['access_type'],
            'zone' => trim((string) $data['zone']),
            'access_method' => (string) $data['access_method'],
            'access_time' => $accessTime,
            'notes' => isset($data['notes']) && trim((string) $data['notes']) !== ''
                ? trim((string) $data['notes'])
                : null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM gym_accesses WHERE id = :id');

        return $stmt->execute(['id' => $id]);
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