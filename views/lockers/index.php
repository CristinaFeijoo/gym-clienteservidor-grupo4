<?php
require_once __DIR__ . '/../layouts/header.php';

$sizeLabels = ['small' => 'Pequeño', 'medium' => 'Mediano', 'large' => 'Grande'];
$statusLabels = ['available' => 'Disponible', 'occupied' => 'Ocupado', 'maintenance' => 'Mantenimiento'];
?>

<h2>Gestión de Casilleros</h2>

<div class="actions">
    <a href="/index.php?controller=locker&action=create" class="btn btn-primary">➕ Nuevo Casillero</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Número</th>
            <th>Zona</th>
            <th>Tamaño</th>
            <th>Miembro Asignado</th>
            <th>Estado</th>
            <th>Observaciones</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($lockers)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay casilleros registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($lockers as $locker): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars((string) $locker['locker_number'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                    <td><?php echo htmlspecialchars((string) $locker['zone'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($sizeLabels[(string) $locker['size']] ?? (string) $locker['size'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) ($locker['member_name'] ?? 'Sin asignar'), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $locker['status'] === 'available' ? 'success' : 'warning'; ?>">
                            <?php echo htmlspecialchars($statusLabels[(string) $locker['status']] ?? (string) $locker['status'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars((string) ($locker['notes'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=locker&action=edit&id=<?php echo htmlspecialchars((string) $locker['id'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=locker&action=delete&id=<?php echo htmlspecialchars((string) $locker['id'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este casillero?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>