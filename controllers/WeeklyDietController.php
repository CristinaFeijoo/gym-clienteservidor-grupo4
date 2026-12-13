<?php

/**
 * Controlador de Alimentación y Dieta Semanal (Grupo #4)
 *
 * Coordina las peticiones HTTP del CLIENTE con el MODELO en el SERVIDOR.
 */

require_once __DIR__ . '/../models/WeeklyDiet.php';

class WeeklyDietController
{
    private const REDIRECT_INDEX = 'Location: /index.php?controller=diet&action=index';

    /** @var WeeklyDiet */
    private $dietModel;

    public function __construct()
    {
        $this->dietModel = new WeeklyDiet();
    }

    public function index(): void
    {
        $diets = $this->dietModel->getAll();
        require_once __DIR__ . '/../views/diets/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $members = $this->dietModel->getMembers();
        $old = $_POST;
        require_once __DIR__ . '/../views/diets/create.php';
    }

    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->dietModel->create($_POST);
            header(self::REDIRECT_INDEX . '&success=created');
            exit;
        }

        $members = $this->dietModel->getMembers();
        $old = $_POST;
        require_once __DIR__ . '/../views/diets/create.php';
    }

    public function edit(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $diet = $this->dietModel->getById($id);

        if ($diet === false) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $errors = [];
        $members = $this->dietModel->getMembers();
        require_once __DIR__ . '/../views/diets/edit.php';
    }

    public function update(): void
    {
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id <= 0) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->dietModel->update($id, $_POST);
            header(self::REDIRECT_INDEX . '&success=updated');
            exit;
        }

        $diet = array_merge(['id' => $id], $_POST);
        $members = $this->dietModel->getMembers();
        require_once __DIR__ . '/../views/diets/edit.php';
    }

    public function delete(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->dietModel->delete($id);
            header(self::REDIRECT_INDEX . '&success=deleted');
        } else {
            header(self::REDIRECT_INDEX . '&error=delete_failed');
        }
        exit;
    }

    /**
     * Valida los datos enviados desde el formulario del CLIENTE.
     *
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    private function validate(array $data): array
    {
        $errors = [];
        $allowedGoals = ['deficit', 'maintenance', 'hypertrophy'];

        if (empty($data['member_id']) || (int) $data['member_id'] <= 0) {
            $errors['member_id'] = 'Debe seleccionar un miembro válido';
        }

        if (empty(trim((string) ($data['nutritionist'] ?? '')))) {
            $errors['nutritionist'] = 'El nombre del nutricionista o entrenador es requerido';
        }

        if (empty($data['goal']) || !in_array((string) $data['goal'], $allowedGoals, true)) {
            $errors['goal'] = 'Seleccione un objetivo nutricional válido';
        }

        if (empty($data['daily_calories']) || (int) $data['daily_calories'] <= 0) {
            $errors['daily_calories'] = 'Las calorías diarias deben ser mayores a 0';
        }

        $days = [
            'monday_plan' => 'Lunes',
            'tuesday_plan' => 'Martes',
            'wednesday_plan' => 'Miércoles',
            'thursday_plan' => 'Jueves',
            'friday_plan' => 'Viernes',
            'saturday_plan' => 'Sábado',
            'sunday_plan' => 'Domingo',
        ];

        foreach ($days as $field => $label) {
            if (empty(trim((string) ($data[$field] ?? '')))) {
                $errors[$field] = 'El plan alimenticio del día ' . $label . ' es obligatorio';
            }
        }

        return $errors;
    }
}