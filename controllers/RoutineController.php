<?php

/**
 * Controlador de Rutinas de Ejercicios (Módulo 3)
 */

require_once __DIR__ . '/../models/WorkoutRoutine.php';

class RoutineController
{
    private const REDIRECT_INDEX = 'Location: /index.php?controller=routine&action=index';

    /** @var WorkoutRoutine */
    private $routineModel;

    public function __construct()
    {
        $this->routineModel = new WorkoutRoutine();
    }

    public function index(): void
    {
        $routines = $this->routineModel->getAll();
        require_once __DIR__ . '/../views/routines/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $members = $this->routineModel->getMembers();
        $old = $_POST;
        require_once __DIR__ . '/../views/routines/create.php';
    }

    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->routineModel->create($_POST);
            header(self::REDIRECT_INDEX . '&success=created');
            exit;
        }

        $members = $this->routineModel->getMembers();
        $old = $_POST;
        require_once __DIR__ . '/../views/routines/create.php';
    }

    public function edit(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $routine = $this->routineModel->getById($id);

        if ($routine === false) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $errors = [];
        $members = $this->routineModel->getMembers();
        require_once __DIR__ . '/../views/routines/edit.php';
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
            $this->routineModel->update($id, $_POST);
            header(self::REDIRECT_INDEX . '&success=updated');
            exit;
        }

        $routine = array_merge(['id' => $id], $_POST);
        $members = $this->routineModel->getMembers();
        require_once __DIR__ . '/../views/routines/edit.php';
    }

    public function delete(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->routineModel->delete($id);
            header(self::REDIRECT_INDEX . '&success=deleted');
        } else {
            header(self::REDIRECT_INDEX . '&error=delete_failed');
        }
        exit;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    private function validate(array $data): array
    {
        $errors = [];

        if (empty($data['member_id']) || (int) $data['member_id'] <= 0) {
            $errors['member_id'] = 'Debe seleccionar un miembro';
        }

        if (empty(trim((string) ($data['instructor_name'] ?? '')))) {
            $errors['instructor_name'] = 'El nombre del instructor es requerido';
        }

        if (empty(trim((string) ($data['name'] ?? '')))) {
            $errors['name'] = 'El nombre de la rutina es requerido';
        }

        if (empty(trim((string) ($data['goal'] ?? '')))) {
            $errors['goal'] = 'El objetivo de la rutina es requerido';
        }

        $days = isset($data['days_per_week']) ? (int) $data['days_per_week'] : 0;
        if ($days < 1 || $days > 7) {
            $errors['days_per_week'] = 'Los días por semana deben estar entre 1 y 7';
        }

        if (empty(trim((string) ($data['exercises'] ?? '')))) {
            $errors['exercises'] = 'Debe detallar los ejercicios de la rutina';
        }

        return $errors;
    }
}