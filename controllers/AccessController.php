<?php

/**
 * Controlador de Accesos al Gimnasio (Módulo 5)
 */

require_once __DIR__ . '/../models/GymAccess.php';

class AccessController
{
    private const REDIRECT_INDEX = 'Location: /index.php?controller=access&action=index';

    /** @var GymAccess */
    private $accessModel;

    public function __construct()
    {
        $this->accessModel = new GymAccess();
    }

    public function index(): void
    {
        $accesses = $this->accessModel->getAll();
        require_once __DIR__ . '/../views/accesses/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $members = $this->accessModel->getMembers();
        $old = $_POST;
        require_once __DIR__ . '/../views/accesses/create.php';
    }

    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->accessModel->create($_POST);
            header(self::REDIRECT_INDEX . '&success=created');
            exit;
        }

        $members = $this->accessModel->getMembers();
        $old = $_POST;
        require_once __DIR__ . '/../views/accesses/create.php';
    }

    public function edit(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $access = $this->accessModel->getById($id);

        if ($access === false) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $errors = [];
        $members = $this->accessModel->getMembers();
        require_once __DIR__ . '/../views/accesses/edit.php';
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
            $this->accessModel->update($id, $_POST);
            header(self::REDIRECT_INDEX . '&success=updated');
            exit;
        }

        $access = array_merge(['id' => $id], $_POST);
        $members = $this->accessModel->getMembers();
        require_once __DIR__ . '/../views/accesses/edit.php';
    }

    public function delete(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->accessModel->delete($id);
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

        if (!in_array((string) ($data['access_type'] ?? ''), ['entry', 'exit'], true)) {
            $errors['access_type'] = 'Seleccione si es entrada o salida';
        }

        if (empty(trim((string) ($data['zone'] ?? '')))) {
            $errors['zone'] = 'La zona o puerta de acceso es requerida';
        }

        $methods = ['card', 'qr', 'biometric', 'manual'];
        if (!in_array((string) ($data['access_method'] ?? ''), $methods, true)) {
            $errors['access_method'] = 'Seleccione un método de acceso válido';
        }

        return $errors;
    }
}