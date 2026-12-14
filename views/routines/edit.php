<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Editar Rutina #<?php echo htmlspecialchars((string) $routine['id'], ENT_QUOTES, 'UTF-8'); ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="/index.php?controller=routine&action=update" class="form">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $routine['id'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group">
        <label for="member_id">Miembro *</label>
        <select id="member_id" name="member_id" class="form-control" required>
            <?php foreach ($members as $member): ?>
                <option value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>" <?php if ((int) $routine['member_id'] === (int) $member['id']): ?>selected<?php endif; ?>>
                    <?php echo htmlspecialchars((string) $member['name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="instructor_name">Instructor *</label>
        <input type="text" id="instructor_name" name="instructor_name" class="form-control" required
               value="<?php echo htmlspecialchars((string) $routine['instructor_name'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="name">Nombre de la Rutina *</label>
        <input type="text" id="name" name="name" class="form-control" required
               value="<?php echo htmlspecialchars((string) $routine['name'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="level">Nivel *</label>
        <select id="level" name="level" class="form-control">
            <option value="beginner" <?php if ((string) $routine['level'] === 'beginner'): ?>selected<?php endif; ?>>Principiante</option>
            <option value="intermediate" <?php if ((string) $routine['level'] === 'intermediate'): ?>selected<?php endif; ?>>Intermedio</option>
            <option value="advanced" <?php if ((string) $routine['level'] === 'advanced'): ?>selected<?php endif; ?>>Avanzado</option>
        </select>
    </div>

    <div class="form-group">
        <label for="goal">Objetivo *</label>
        <input type="text" id="goal" name="goal" class="form-control" required
               value="<?php echo htmlspecialchars((string) $routine['goal'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="days_per_week">Días por Semana (1-7) *</label>
        <input type="number" min="1" max="7" id="days_per_week" name="days_per_week" class="form-control" required
               value="<?php echo htmlspecialchars((string) $routine['days_per_week'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="exercises">Detalle de Ejercicios *</label>
        <textarea id="exercises" name="exercises" class="form-control" rows="4" required><?php echo htmlspecialchars((string) $routine['exercises'], ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Rutina</button>
        <a href="/index.php?controller=routine&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>