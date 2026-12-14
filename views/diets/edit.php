<?php
require_once __DIR__ . '/../layouts/header.php';

$days = [
    'monday_plan' => 'Lunes',
    'tuesday_plan' => 'Martes',
    'wednesday_plan' => 'Miércoles',
    'thursday_plan' => 'Jueves',
    'friday_plan' => 'Viernes',
    'saturday_plan' => 'Sábado',
    'sunday_plan' => 'Domingo',
];
?>

<h2>Editar Dieta Semanal #<?php echo htmlspecialchars((string) $diet['id'], ENT_QUOTES, 'UTF-8'); ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="/index.php?controller=diet&action=update" class="form">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $diet['id'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group">
        <label for="member_id">Miembro *</label>
        <select id="member_id" name="member_id" class="form-control" required>
            <?php foreach ($members as $member): ?>
                <option value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>" <?php if ((int) $diet['member_id'] === (int) $member['id']): ?>selected<?php endif; ?>>
                    <?php echo htmlspecialchars((string) $member['name'] . ' (' . $member['email'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="nutritionist">Nutricionista / Especialista *</label>
        <input type="text" id="nutritionist" name="nutritionist" class="form-control" required
               value="<?php echo htmlspecialchars((string) $diet['nutritionist'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="goal">Objetivo Nutricional *</label>
        <select id="goal" name="goal" class="form-control" required>
            <option value="deficit" <?php if ((string) $diet['goal'] === 'deficit'): ?>selected<?php endif; ?>>Déficit calórico</option>
            <option value="maintenance" <?php if ((string) $diet['goal'] === 'maintenance'): ?>selected<?php endif; ?>>Mantenimiento</option>
            <option value="hypertrophy" <?php if ((string) $diet['goal'] === 'hypertrophy'): ?>selected<?php endif; ?>>Hipertrofia</option>
        </select>
    </div>

    <div class="form-group">
        <label for="daily_calories">Meta Calórica Diaria (kcal) *</label>
        <input type="number" id="daily_calories" name="daily_calories" class="form-control" min="800" max="6000" required
               value="<?php echo htmlspecialchars((string) $diet['daily_calories'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <?php foreach ($days as $field => $label): ?>
        <div class="form-group">
            <label for="<?php echo htmlspecialchars($field, ENT_QUOTES, 'UTF-8'); ?>">Plan alimenticio - <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?> *</label>
            <textarea id="<?php echo htmlspecialchars($field, ENT_QUOTES, 'UTF-8'); ?>" name="<?php echo htmlspecialchars($field, ENT_QUOTES, 'UTF-8'); ?>" class="form-control" rows="2" required><?php echo htmlspecialchars((string) $diet[$field], ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>
    <?php endforeach; ?>

    <div class="form-group">
        <label for="notes">Observaciones / Alergias</label>
        <textarea id="notes" name="notes" class="form-control" rows="2"><?php echo htmlspecialchars((string) ($diet['notes'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Dieta</button>
        <a href="/index.php?controller=diet&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>