<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Editar Servicio #<?php echo htmlspecialchars((string) $service['id'], ENT_QUOTES, 'UTF-8'); ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="/index.php?controller=service&action=update" class="form">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $service['id'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group">
        <label for="name">Nombre del Servicio *</label>
        <input type="text" id="name" name="name" class="form-control" required
               value="<?php echo htmlspecialchars((string) $service['name'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="category">Categoría *</label>
        <input type="text" id="category" name="category" class="form-control" required
               value="<?php echo htmlspecialchars((string) $service['category'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="price">Precio (USD) *</label>
        <input type="number" step="0.01" min="0" id="price" name="price" class="form-control" required
               value="<?php echo htmlspecialchars((string) $service['price'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="duration_minutes">Duración (minutos) *</label>
        <input type="number" min="5" id="duration_minutes" name="duration_minutes" class="form-control" required
               value="<?php echo htmlspecialchars((string) $service['duration_minutes'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status" name="status" class="form-control">
            <option value="active" <?php if ((string) $service['status'] === 'active'): ?>selected<?php endif; ?>>Activo</option>
            <option value="inactive" <?php if ((string) $service['status'] === 'inactive'): ?>selected<?php endif; ?>>Inactivo</option>
        </select>
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" class="form-control" rows="3"><?php echo htmlspecialchars((string) ($service['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Servicio</button>
        <a href="/index.php?controller=service&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>