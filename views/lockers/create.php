<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Registrar Casillero</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="/index.php?controller=locker&action=store" class="form">
    <div class="form-group">
        <label for="locker_number">Número de Casillero *</label>
        <input type="text" id="locker_number" name="locker_number" class="form-control" placeholder="Ej: C-301" required
               value="<?php echo htmlspecialchars((string) ($old['locker_number'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="zone">Zona / Vestidor *</label>
        <input type="text" id="zone" name="zone" class="form-control" placeholder="Ej: Vestidor Principal" required
               value="<?php echo htmlspecialchars((string) ($old['zone'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="size">Tamaño *</label>
        <select id="size" name="size" class="form-control">
            <option value="small" <?php if (($old['size'] ?? '') === 'small'): ?>selected<?php endif; ?>>Pequeño</option>
            <option value="medium" <?php if (($old['size'] ?? 'medium') === 'medium'): ?>selected<?php endif; ?>>Mediano</option>
            <option value="large" <?php if (($old['size'] ?? '') === 'large'): ?>selected<?php endif; ?>>Grande</option>
        </select>
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status" name="status" class="form-control">
            <option value="available" <?php if (($old['status'] ?? 'available') === 'available'): ?>selected<?php endif; ?>>Disponible</option>
            <option value="occupied" <?php if (($old['status'] ?? '') === 'occupied'): ?>selected<?php endif; ?>>Ocupado</option>
            <option value="maintenance" <?php if (($old['status'] ?? '') === 'maintenance'): ?>selected<?php endif; ?>>Mantenimiento</option>
        </select>
    </div>

    <div class="form-group">
        <label for="member_id">Miembro Asignado (opcional si está disponible)</label>
        <select id="member_id" name="member_id" class="form-control">
            <option value="">-- Sin asignar --</option>
            <?php foreach ($members as $member): ?>
                <option value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>" <?php if ((int) ($old['member_id'] ?? 0) === (int) $member['id']): ?>selected<?php endif; ?>>
                    <?php echo htmlspecialchars((string) $member['name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="notes">Observaciones</label>
        <textarea id="notes" name="notes" class="form-control" rows="2"><?php echo htmlspecialchars((string) ($old['notes'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar Casillero</button>
        <a href="/index.php?controller=locker&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>