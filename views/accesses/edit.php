<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Editar Registro de Acceso #<?php echo htmlspecialchars((string) $access['id'], ENT_QUOTES, 'UTF-8'); ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="/index.php?controller=access&action=update" class="form">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $access['id'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group">
        <label for="member_id">Miembro *</label>
        <select id="member_id" name="member_id" class="form-control" required>
            <?php foreach ($members as $member): ?>
                <option value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>" <?php if ((int) $access['member_id'] === (int) $member['id']): ?>selected<?php endif; ?>>
                    <?php echo htmlspecialchars((string) $member['name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="access_type">Tipo de Movimiento *</label>
        <select id="access_type" name="access_type" class="form-control">
            <option value="entry" <?php if ((string) $access['access_type'] === 'entry'): ?>selected<?php endif; ?>>Entrada</option>
            <option value="exit" <?php if ((string) $access['access_type'] === 'exit'): ?>selected<?php endif; ?>>Salida</option>
        </select>
    </div>

    <div class="form-group">
        <label for="zone">Zona / Área *</label>
        <input type="text" id="zone" name="zone" class="form-control" required
               value="<?php echo htmlspecialchars((string) $access['zone'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="access_method">Método de Validación *</label>
        <select id="access_method" name="access_method" class="form-control">
            <option value="qr" <?php if ((string) $access['access_method'] === 'qr'): ?>selected<?php endif; ?>>Código QR</option>
            <option value="card" <?php if ((string) $access['access_method'] === 'card'): ?>selected<?php endif; ?>>Tarjeta RFID</option>
            <option value="biometric" <?php if ((string) $access['access_method'] === 'biometric'): ?>selected<?php endif; ?>>Biométrico</option>
            <option value="manual" <?php if ((string) $access['access_method'] === 'manual'): ?>selected<?php endif; ?>>Manual</option>
        </select>
    </div>

    <div class="form-group">
        <label for="notes">Observaciones</label>
        <textarea id="notes" name="notes" class="form-control" rows="2"><?php echo htmlspecialchars((string) ($access['notes'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Acceso</button>
        <a href="/index.php?controller=access&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>