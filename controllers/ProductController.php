<?php

/**
 * Controlador de Productos del Gimnasio (Módulo 6)
 */

require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private const REDIRECT_INDEX = 'Location: /index.php?controller=product&action=index';

    /** @var Product */
    private $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    public function index(): void
    {
        $products = $this->productModel->getAll();
        require_once __DIR__ . '/../views/products/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $old = $_POST;
        require_once __DIR__ . '/../views/products/create.php';
    }

    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (empty($errors)) {
            $this->productModel->create($_POST);
            header(self::REDIRECT_INDEX . '&success=created');
            exit;
        }

        $old = $_POST;
        require_once __DIR__ . '/../views/products/create.php';
    }

    public function edit(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $product = $this->productModel->getById($id);

        if ($product === false) {
            header(self::REDIRECT_INDEX . '&error=not_found');
            exit;
        }

        $errors = [];
        require_once __DIR__ . '/../views/products/edit.php';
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
            $this->productModel->update($id, $_POST);
            header(self::REDIRECT_INDEX . '&success=updated');
            exit;
        }

        $product = array_merge(['id' => $id], $_POST);
        require_once __DIR__ . '/../views/products/edit.php';
    }

    public function delete(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id > 0) {
            $this->productModel->delete($id);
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
        $sku = trim((string) ($data['sku'] ?? ''));

        if ($sku === '') {
            $errors['sku'] = 'El código SKU es requerido';
        } elseif ($this->productModel->skuExists($sku, $excludeId)) {
            $errors['sku'] = 'Ese código SKU ya existe';
        }

        if (empty(trim((string) ($data['name'] ?? '')))) {
            $errors['name'] = 'El nombre del producto es requerido';
        }

        if (!isset($data['price']) || $data['price'] === '' || (float) $data['price'] < 0) {
            $errors['price'] = 'El precio debe ser mayor o igual a 0';
        }

        if (!isset($data['stock']) || $data['stock'] === '' || (int) $data['stock'] < 0) {
            $errors['stock'] = 'El stock no puede ser negativo';
        }

        return $errors;
    }
}