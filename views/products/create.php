<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Registrar Producto del Gimnasio</h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="/index.php?controller=product&action=store" class="form">
    <div class="form-group">
        <label for="sku">Código SKU *</label>
        <input type="text" id="sku" name="sku" class="form-control" placeholder="Ej: PROD-004" required
               value="<?php echo htmlspecialchars((string) ($old['sku'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="name">Nombre del Producto *</label>
        <input type="text" id="name" name="name" class="form-control" required
               value="<?php echo htmlspecialchars((string) ($old['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="category">Categoría *</label>
        <select id="category" name="category" class="form-control">
            <option value="supplement" <?php if (($old['category'] ?? 'supplement') === 'supplement'): ?>selected<?php endif; ?>>Suplemento</option>
            <option value="beverage" <?php if (($old['category'] ?? '') === 'beverage'): ?>selected<?php endif; ?>>Bebida</option>
            <option value="accessory" <?php if (($old['category'] ?? '') === 'accessory'): ?>selected<?php endif; ?>>Accesorio</option>
            <option value="apparel" <?php if (($old['category'] ?? '') === 'apparel'): ?>selected<?php endif; ?>>Indumentaria</option>
        </select>
    </div>

    <div class="form-group">
        <label for="price">Precio Unitario (USD) *</label>
        <input type="number" step="0.01" min="0" id="price" name="price" class="form-control" required
               value="<?php echo htmlspecialchars((string) ($old['price'] ?? '0.00'), ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="stock">Stock Disponible *</label>
        <input type="number" min="0" id="stock" name="stock" class="form-control" required
               value="<?php echo htmlspecialchars((string) ($old['stock'] ?? '10'), ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" class="form-control" rows="2"><?php echo htmlspecialchars((string) ($old['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar Producto</button>
        <a href="/index.php?controller=product&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>