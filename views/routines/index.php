<?php
require_once __DIR__ . '/../layouts/header.php';

$levelLabels = ['beginner' => 'Principiante', 'intermediate' => 'Intermedio', 'advanced' => 'Avanzado'];
?>

<h2>Gestión de Rutinas de Ejercicios</h2>

<div class="actions">
    <a href="/index.php?controller=routine&action=create" class="btn btn-primary">➕ Nueva Rutina</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Miembro</th>
            <th>Rutina</th>
            <th>Instructor</th>
            <th>Nivel / Frecuencia</th>
            <th>Ejercicios</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($routines)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay rutinas registradas</td>
            </tr>
        <?php else: ?>
            <?php foreach ($routines as $routine): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string) $routine['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) $routine['member_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars((string) $routine['name'], ENT_QUOTES, 'UTF-8'); ?></strong><br>
                        <small>Objetivo: <?php echo htmlspecialchars((string) $routine['goal'], ENT_QUOTES, 'UTF-8'); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars((string) $routine['instructor_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <span class="badge badge-success">
                            <?php echo htmlspecialchars($levelLabels[(string) $routine['level']] ?? (string) $routine['level'], ENT_QUOTES, 'UTF-8'); ?>
                        </span><br>
                        <small><?php echo htmlspecialchars((string) $routine['days_per_week'], ENT_QUOTES, 'UTF-8'); ?> días/sem</small>
                    </td>
                    <td><small><?php echo htmlspecialchars((string) $routine['exercises'], ENT_QUOTES, 'UTF-8'); ?></small></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=routine&action=edit&id=<?php echo htmlspecialchars((string) $routine['id'], ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=routine&action=delete&id=<?php echo htmlspecialchars((string) $routine['id'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar esta rutina?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>