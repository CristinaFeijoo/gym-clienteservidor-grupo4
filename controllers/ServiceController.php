<?php

/**
 * Controlador de Servicios del Gimnasio (Módulo 1)
 */

require_once __DIR__ . '/../models/Service.php';

class ServiceController
{
    private const REDIRECT_INDEX = 'Location: /index.php?controller=service&action=index';

    /** @var Service */
    private $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new Service();
    }

    public function index(): void
    {
        $services = $this->serviceModel->getAll();
        require_once __DIR__ . '/../views/services/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $old = $_POST;
        require_once __DIR__ . '/../views/services/create.php';
    }

    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->serviceModel->create($_POST);
            header(self::REDIRECT_INDEX . '&success=created');
            exit;
        }

        $old = $_POST;
        require_once __DIR__ . '/../views/services/create.php';
    }

    public function edit(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $service = $this->serviceModel->getById($id);

        if ($service === false) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $errors = [];
        require_once __DIR__ . '/../views/services/edit.php';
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
            $this->serviceModel->update($id, $_POST);
            header(self::REDIRECT_INDEX . '&success=updated');
            exit;
        }

        $service = array_merge(['id' => $id], $_POST);
        require_once __DIR__ . '/../views/services/edit.php';
    }

    public function delete(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->serviceModel->delete($id);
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

        if (empty(trim((string) ($data['name'] ?? '')))) {
            $errors['name'] = 'El nombre del servicio es requerido';
        }

        if (empty(trim((string) ($data['category'] ?? '')))) {
            $errors['category'] = 'La categoría es requerida';
        }

        if (!isset($data['price']) || $data['price'] === '' || (float) $data['price'] < 0) {
            $errors['price'] = 'El precio debe ser mayor o igual a 0';
        }

        if (empty($data['duration_minutes']) || (int) $data['duration_minutes'] <= 0) {
            $errors['duration_minutes'] = 'La duración debe ser mayor a 0 minutos';
        }

        return $errors;
    }
}