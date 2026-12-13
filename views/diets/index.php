<?php
require_once __DIR__ . '/../layouts/header.php';

$goalLabels = [
    'deficit' => 'Déficit calórico',
    'maintenance' => 'Mantenimiento',
    'hypertrophy' => 'Hipertrofia',
];
?>

<h2>Gestión de Alimentación y Dieta Semanal</h2>

<div class="actions">
    <a href="/index.php?controller=diet&action=create" class="btn btn-primary">➕ Nueva Dieta Semanal</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Miembro</th>
            <th>Nutricionista</th>
            <th>Objetivo</th>
            <th>Calorías / Día</th>
            <th>Plan Lun–Dom</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($diets)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay dietas semanales registradas</td>
            </tr>
        <?php else: ?>
            <?php foreach ($diets as $diet): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string) $diet['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars((string) $diet['member_name'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                        <small><?php echo htmlspecialchars((string) $diet['member_email'], ENT_QUOTES, 'UTF-8'); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars((string) $diet['nutritionist'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <span class="badge badge-success">
                            <?php echo htmlspecialchars($goalLabels[(string) $diet['goal']] ?? (string) $diet['goal'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars((string) $diet['daily_calories'], ENT_QUOTES, 'UTF-8'); ?> kcal</td>
                    <td>
                        <small>
                            <strong>Lun:</strong> <?php echo htmlspecialchars((string) $diet['monday_plan'], ENT_QUOTES, 'UTF-8'); ?><br>
                            <strong>Mar:</strong> <?php echo htmlspecialchars((string) $diet['tuesday_plan'], ENT_QUOTES, 'UTF-8'); ?><br>
                            <strong>Mié:</strong> <?php echo htmlspecialchars((string) $diet['wednesday_plan'], ENT_QUOTES, 'UTF-8'); ?><br>
                            <strong>Jue:</strong> <?php echo htmlspecialchars((string) $diet['thursday_plan'], ENT_QUOTES, 'UTF-8'); ?><br>
                            <strong>Vie:</strong> <?php echo htmlspecialchars((string) $diet['friday_plan'], ENT_QUOTES, 'UTF-8'); ?><br>
                            <strong>Sáb:</strong> <?php echo htmlspecialchars((string) $diet['saturday_plan'], ENT_QUOTES, 'UTF-8'); ?><br>
                            <strong>Dom:</strong> <?php echo htmlspecialchars((string) $diet['sunday_plan'], ENT_QUOTES, 'UTF-8'); ?>
                        </small>
                    </td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=diet&action=edit&id=<?php echo htmlspecialchars((string) $diet['id'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=diet&action=delete&id=<?php echo htmlspecialchars((string) $diet['id'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar esta dieta semanal?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>