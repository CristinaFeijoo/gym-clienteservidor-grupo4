<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Registrar Rutina de Ejercicios</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="/index.php?controller=routine&action=store" class="form">
    <div class="form-group">
        <label for="member_id">Miembro *</label>
        <select id="member_id" name="member_id" class="form-control" required>
            <option value="">-- Seleccione un miembro --</option>
            <?php foreach ($members as $member): ?>
                <option value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>" <?php if ((int) ($old['member_id'] ?? 0) === (int) $member['id']): ?>selected<?php endif; ?>>
                    <?php echo htmlspecialchars((string) $member['name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="instructor_name">Instructor *</label>
        <input type="text" id="instructor_name" name="instructor_name" class="form-control" required
               value="<?php echo htmlspecialchars((string) ($old['instructor_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="name">Nombre de la Rutina *</label>
        <input type="text" id="name" name="name" class="form-control" required
               value="<?php echo htmlspecialchars((string) ($old['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="level">Nivel *</label>
        <select id="level" name="level" class="form-control">
            <option value="beginner" <?php if (($old['level'] ?? '') === 'beginner'): ?>selected<?php endif; ?>>Principiante</option>
            <option value="intermediate" <?php if (($old['level'] ?? 'intermediate') === 'intermediate'): ?>selected<?php endif; ?>>Intermedio</option>
            <option value="advanced" <?php if (($old['level'] ?? '') === 'advanced'): ?>selected<?php endif; ?>>Avanzado</option>
        </select>
    </div>

    <div class="form-group">
        <label for="goal">Objetivo *</label>
        <input type="text" id="goal" name="goal" class="form-control" placeholder="Ej: Resistencia, Hipertrofia, Pérdida de peso" required
               value="<?php echo htmlspecialchars((string) ($old['goal'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="days_per_week">Días por Semana (1-7) *</label>
        <input type="number" min="1" max="7" id="days_per_week" name="days_per_week" class="form-control" required
               value="<?php echo htmlspecialchars((string) ($old['days_per_week'] ?? '4'), ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="exercises">Detalle de Ejercicios, Series y Repeticiones *</label>
        <textarea id="exercises" name="exercises" class="form-control" rows="4" required><?php echo htmlspecialchars((string) ($old['exercises'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar Rutina</button>
        <a href="/index.php?controller=routine&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>