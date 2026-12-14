<?php
require_once __DIR__ . '/../layouts/header.php';

$methodLabels = ['card' => 'Tarjeta RFID', 'qr' => 'Código QR', 'biometric' => 'Biométrico', 'manual' => 'Manual'];
?>

<h2>Control de Accesos al Gimnasio</h2>

<div class="actions">
    <a href="/index.php?controller=access&action=create" class="btn btn-primary">➕ Registrar Acceso</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Miembro</th>
            <th>Movimiento</th>
            <th>Zona</th>
            <th>Método</th>
            <th>Fecha y Hora</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($accesses)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay accesos registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($accesses as $access): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string) $access['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) $access['member_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $access['access_type'] === 'entry' ? 'success' : 'warning'; ?>">
                            <?php echo htmlspecialchars($access['access_type'] === 'entry' ? 'Entrada' : 'Salida', ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars((string) $access['zone'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($methodLabels[(string) $access['access_method']] ?? (string) $access['access_method'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) $access['access_time'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=access&action=edit&id=<?php echo htmlspecialchars((string) $access['id'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=access&action=delete&id=<?php echo htmlspecialchars((string) $access['id'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este registro de acceso?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>