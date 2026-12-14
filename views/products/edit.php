<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Editar Producto <?php echo htmlspecialchars((string) $product['sku'], ENT_QUOTES, 'UTF-8'); ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="/index.php?controller=product&action=update" class="form">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $product['id'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group">
        <label for="sku">Código SKU *</label>
        <input type="text" id="sku" name="sku" class="form-control" required
               value="<?php echo htmlspecialchars((string) $product['sku'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="name">Nombre del Producto *</label>
        <input type="text" id="name" name="name" class="form-control" required
               value="<?php echo htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="category">Categoría *</label>
        <select id="category" name="category" class="form-control">
            <option value="supplement" <?php if ((string) $product['category'] === 'supplement'): ?>selected<?php endif; ?>>Suplemento</option>
            <option value="beverage" <?php if ((string) $product['category'] === 'beverage'): ?>selected<?php endif; ?>>Bebida</option>
            <option value="accessory" <?php if ((string) $product['category'] === 'accessory'): ?>selected<?php endif; ?>>Accesorio</option>
            <option value="apparel" <?php if ((string) $product['category'] === 'apparel'): ?>selected<?php endif; ?>>Indumentaria</option>
        </select>
    </div>

    <div class="form-group">
        <label for="price">Precio Unitario (USD) *</label>
        <input type="number" step="0.01" min="0" id="price" name="price" class="form-control" required
               value="<?php echo htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="stock">Stock Disponible *</label>
        <input type="number" min="0" id="stock" name="stock" class="form-control" required
               value="<?php echo htmlspecialchars((string) $product['stock'], ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" class="form-control" rows="2"><?php echo htmlspecialchars((string) ($product['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
        <a href="/index.php?controller=product&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>