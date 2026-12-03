
<?php
/**
 * Variables recibidas desde PanelController.php
 *
 * @var array $cats Categorías disponibles.
 * @var array $ps Productos de la tienda.
 */
include __DIR__ . '/_tabs.php';
?>

<h2>Publicar producto</h2>

<form
    method="POST"
    action="<?= e(url('panel/publicar')) ?>"
    enctype="multipart/form-data"
    class="card"
>
    <input type="hidden" name="t" value="<?= e(csrf()) ?>">

    <h3>Nuevo producto</h3>

    <label>
        Nombre
        <input type="text" name="name" required maxlength="150">
    </label>

    <label>
        Descripción
        <textarea name="description" required></textarea>
    </label>

    <label>
        Categoría
        <select name="cat" required>
            <option value="">Selecciona una categoría</option>

            <?php foreach ($cats as $c): ?>
                <option value="<?= (int)$c['id'] ?>">
                    <?= e($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Precio (S/)
        <input
            type="number"
            step="0.01"
            min="0.01"
            name="price"
            required
        >
    </label>

    <label>
        Stock
        <input
            type="number"
            name="stock"
            value="1"
            min="0"
            required
        >
    </label>

    <label>
        Fotografía del producto
        <input
            type="file"
            name="image"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
        >
    </label>

    <button type="submit" class="btn">
        Publicar producto
    </button>
</form>

<h2>Mis productos publicados</h2>

<?php if (empty($ps)): ?>

    <p class="muted">Todavía no has publicado productos.</p>

<?php else: ?>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($ps as $p): ?>
                <tr>
                    <td><?= e($p['name']) ?></td>

                    <td><?= money($p['price']) ?></td>

                    <td><?= (int)$p['stock'] ?></td>

                    <td>
                        <form
                            method="POST"
                            action="<?= e(url('panel/eliminar')) ?>"
                            onsubmit="return confirm('¿Eliminar este producto?');"
                        >
                            <input
                                type="hidden"
                                name="t"
                                value="<?= e(csrf()) ?>"
                            >

                            <button
                                type="submit"
                                name="delp"
                                value="<?= (int)$p['id'] ?>"
                                class="link"
                            >
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>
