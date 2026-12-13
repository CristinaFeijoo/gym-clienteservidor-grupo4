<?php

/**
 * Modelo de Dieta Semanal (Grupo #4)
 *
 * Se ejecuta en el SERVIDOR y gestiona la persistencia en PostgreSQL.
 */

require_once __DIR__ . '/../config/database.php';

class WeeklyDiet
{
    /** @var PDO */
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /**
     * Obtiene todas las dietas semanales con los datos del miembro asociado.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $sql = 'SELECT wd.*, m.name AS member_name, m.email AS member_email
                FROM weekly_diets wd
                INNER JOIN members m ON m.id = wd.member_id
                ORDER BY wd.created_at DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Obtiene una dieta semanal por su ID.
     *
     * @param int $id
     * @return array<string, mixed>|false
     */
    public function getById(int $id)
    {
        $sql = 'SELECT wd.*, m.name AS member_name
                FROM weekly_diets wd
                INNER JOIN members m ON m.id = wd.member_id
                WHERE wd.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * Registra una nueva dieta semanal en PostgreSQL.
     *
     * @param array<string, mixed> $data
     * @return string|false
     */
    public function create(array $data)
    {
        $sql = 'INSERT INTO weekly_diets (
                    member_id, nutritionist, goal, daily_calories,
                    monday_plan, tuesday_plan, wednesday_plan, thursday_plan,
                    friday_plan, saturday_plan, sunday_plan, notes
                ) VALUES (
                    :member_id, :nutritionist, :goal, :daily_calories,
                    :monday_plan, :tuesday_plan, :wednesday_plan, :thursday_plan,
                    :friday_plan, :saturday_plan, :sunday_plan, :notes
                )';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'member_id' => (int) $data['member_id'],
            'nutritionist' => trim((string) $data['nutritionist']),
            'goal' => (string) $data['goal'],
            'daily_calories' => (int) $data['daily_calories'],
            'monday_plan' => trim((string) $data['monday_plan']),
            'tuesday_plan' => trim((string) $data['tuesday_plan']),
            'wednesday_plan' => trim((string) $data['wednesday_plan']),
            'thursday_plan' => trim((string) $data['thursday_plan']),
            'friday_plan' => trim((string) $data['friday_plan']),
            'saturday_plan' => trim((string) $data['saturday_plan']),
            'sunday_plan' => trim((string) $data['sunday_plan']),
            'notes' => isset($data['notes']) && trim((string) $data['notes']) !== ''
                ? trim((string) $data['notes'])
                : null,
        ]);

        return $this->db->lastInsertId();
    }

    /**
     * Actualiza una dieta semanal existente.
     *
     * @param int $id
     * @param array<string, mixed> $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE weekly_diets
                SET member_id = :member_id,
                    nutritionist = :nutritionist,
                    goal = :goal,
                    daily_calories = :daily_calories,
                    monday_plan = :monday_plan,
                    tuesday_plan = :tuesday_plan,
                    wednesday_plan = :wednesday_plan,
                    thursday_plan = :thursday_plan,
                    friday_plan = :friday_plan,
                    saturday_plan = :saturday_plan,
                    sunday_plan = :sunday_plan,
                    notes = :notes
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'member_id' => (int) $data['member_id'],
            'nutritionist' => trim((string) $data['nutritionist']),
            'goal' => (string) $data['goal'],
            'daily_calories' => (int) $data['daily_calories'],
            'monday_plan' => trim((string) $data['monday_plan']),
            'tuesday_plan' => trim((string) $data['tuesday_plan']),
            'wednesday_plan' => trim((string) $data['wednesday_plan']),
            'thursday_plan' => trim((string) $data['thursday_plan']),
            'friday_plan' => trim((string) $data['friday_plan']),
            'saturday_plan' => trim((string) $data['saturday_plan']),
            'sunday_plan' => trim((string) $data['sunday_plan']),
            'notes' => isset($data['notes']) && trim((string) $data['notes']) !== ''
                ? trim((string) $data['notes'])
                : null,
        ]);
    }

    /**
     * Elimina una dieta semanal por su ID.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM weekly_diets WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    /**
     * Lista los miembros disponibles para asignarles una dieta.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getMembers(): array
    {
        $stmt = $this->db->query('SELECT id, name, email FROM members ORDER BY name ASC');

        return $stmt !== false ? $stmt->fetchAll() : [];
    }
}