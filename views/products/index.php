<?php
require_once __DIR__ . '/../layouts/header.php';

$catLabels = [
    'supplement' => 'Suplemento',
    'beverage' => 'Bebida',
    'accessory' => 'Accesorio',
    'apparel' => 'Indumentaria',
];
?>

<h2>Gestión de Productos del Gimnasio</h2>

<div class="actions">
    <a href="/index.php?controller=product&action=create" class="btn btn-primary">➕ Nuevo Producto</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>SKU</th>
            <th>Producto</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)): ?>
            <tr>
                <td colspan="6" class="text-center">No hay productos registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars((string) $product['sku'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                    <td>
                        <strong><?php echo htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                        <small><?php echo htmlspecialchars((string) ($product['description'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($catLabels[(string) $product['category']] ?? (string) $product['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>$<?php echo htmlspecialchars(number_format((float) $product['price'], 2), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <span class="badge badge-<?php echo (int) $product['stock'] > 5 ? 'success' : 'warning'; ?>">
                            <?php echo htmlspecialchars((string) $product['stock'], ENT_QUOTES, 'UTF-8'); ?> uds
                        </span>
                    </td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=product&action=edit&id=<?php echo htmlspecialchars((string) $product['id'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=product&action=delete&id=<?php echo htmlspecialchars((string) $product['id'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este producto?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>