<?php

/**
 * Modelo de Rutinas de Ejercicios (Módulo 3)
 */

require_once __DIR__ . '/../config/database.php';

class WorkoutRoutine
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
        $sql = 'SELECT wr.*, m.name AS member_name
                FROM workout_routines wr
                INNER JOIN members m ON m.id = wr.member_id
                ORDER BY wr.created_at DESC';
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
        $stmt = $this->db->prepare('SELECT * FROM workout_routines WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * @param array<string, mixed> $data
     * @return string|false
     */
    public function create(array $data)
    {
        $sql = 'INSERT INTO workout_routines (
                    member_id, instructor_name, name, level, goal, days_per_week, exercises
                ) VALUES (
                    :member_id, :instructor_name, :name, :level, :goal, :days_per_week, :exercises
                )';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'member_id' => (int) $data['member_id'],
            'instructor_name' => trim((string) $data['instructor_name']),
            'name' => trim((string) $data['name']),
            'level' => (string) $data['level'],
            'goal' => trim((string) $data['goal']),
            'days_per_week' => (int) $data['days_per_week'],
            'exercises' => trim((string) $data['exercises']),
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
        $sql = 'UPDATE workout_routines
                SET member_id = :member_id,
                    instructor_name = :instructor_name,
                    name = :name,
                    level = :level,
                    goal = :goal,
                    days_per_week = :days_per_week,
                    exercises = :exercises
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'member_id' => (int) $data['member_id'],
            'instructor_name' => trim((string) $data['instructor_name']),
            'name' => trim((string) $data['name']),
            'level' => (string) $data['level'],
            'goal' => trim((string) $data['goal']),
            'days_per_week' => (int) $data['days_per_week'],
            'exercises' => trim((string) $data['exercises']),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM workout_routines WHERE id = :id');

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