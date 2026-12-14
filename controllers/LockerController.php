<?php

/**
 * Controlador de Casilleros (Módulo 2)
 */

require_once __DIR__ . '/../models/Locker.php';

class LockerController
{
    private const REDIRECT_INDEX = 'Location: /index.php?controller=locker&action=index';

    /** @var Locker */
    private $lockerModel;

    public function __construct()
    {
        $this->lockerModel = new Locker();
    }

    public function index(): void
    {
        $lockers = $this->lockerModel->getAll();
        require_once __DIR__ . '/../views/lockers/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $members = $this->lockerModel->getMembers();
        $old = $_POST;
        require_once __DIR__ . '/../views/lockers/create.php';
    }

    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->lockerModel->create($_POST);
            header(self::REDIRECT_INDEX . '&success=created');
            exit;
        }

        $members = $this->lockerModel->getMembers();
        $old = $_POST;
        require_once __DIR__ . '/../views/lockers/create.php';
    }

    public function edit(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $locker = $this->lockerModel->getById($id);

        if ($locker === false) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $errors = [];
        $members = $this->lockerModel->getMembers();
        require_once __DIR__ . '/../views/lockers/edit.php';
    }

    public function update(): void
    {
        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id <= 0) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $errors = $this->validate($_POST, $id);

        if (empty($errors)) {
            $this->lockerModel->update($id, $_POST);
            header(self::REDIRECT_INDEX . '&success=updated');
            exit;
        }

        $locker = array_merge(['id' => $id], $_POST);
        $members = $this->lockerModel->getMembers();
        require_once __DIR__ . '/../views/lockers/edit.php';
    }

    public function delete(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->lockerModel->delete($id);
            header(self::REDIRECT_INDEX . '&success=deleted');
        } else {
            header(self::REDIRECT_INDEX . '&error=delete_failed');
        }
        exit;
    }

    /**
     * @param array<string, mixed> $data
     * @param int|null $excludeId
     * @return array<string, string>
     */
    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];
        $number = trim((string) ($data['locker_number'] ?? ''));

        if ($number === '') {
            $errors['locker_number'] = 'El número de casillero es requerido';
        } elseif ($this->lockerModel->numberExists($number, $excludeId)) {
            $errors['locker_number'] = 'Ese número de casillero ya está registrado';
        }

        if (empty(trim((string) ($data['zone'] ?? '')))) {
            $errors['zone'] = 'La zona o vestidor es requerida';
        }

        $status = (string) ($data['status'] ?? '');
        $memberId = isset($data['member_id']) ? (int) $data['member_id'] : 0;

        if ($status === 'occupied' && $memberId <= 0) {
            $errors['member_id'] = 'Debe seleccionar un miembro si el casillero está ocupado';
        }

        return $errors;
    }
}