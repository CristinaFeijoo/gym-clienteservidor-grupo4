<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Gestión de Servicios del Gimnasio</h2>

<div class="actions">
    <a href="/index.php?controller=service&action=create" class="btn btn-primary">➕ Nuevo Servicio</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Servicio</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Duración</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($services)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay servicios registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($services as $service): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string) $service['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars((string) $service['name'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                        <small><?php echo htmlspecialchars((string) ($service['description'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars((string) $service['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>$<?php echo htmlspecialchars(number_format((float) $service['price'], 2), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) $service['duration_minutes'], ENT_QUOTES, 'UTF-8'); ?> min</td>
                    <td>
                        <span class="badge badge-<?php echo $service['status'] === 'active' ? 'success' : 'warning'; ?>">
                            <?php echo htmlspecialchars($service['status'] === 'active' ? 'Activo' : 'Inactivo', ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=service&action=edit&id=<?php echo htmlspecialchars((string) $service['id'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=service&action=delete&id=<?php echo htmlspecialchars((string) $service['id'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este servicio?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>