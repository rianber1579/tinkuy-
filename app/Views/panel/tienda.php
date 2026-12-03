
<?php
/**
 * @var array $st Datos de la tienda del vendedor.
 */
include __DIR__ . '/_tabs.php';
?>

<h2>Configuración de mi tienda</h2>

<form method="POST"
      action="<?= e(url('panel/guardarTienda')) ?>"
      class="card">

    <input type="hidden" name="t" value="<?= e(csrf()) ?>">

    <label>
        Nombre de la tienda

        <input
            type="text"
            name="name"
            value="<?= e($st['name'] ?? '') ?>"
            maxlength="150"
            required
        >
    </label>

    <label>
        Región

        <select name="region" required>
            <?php foreach (REGIONES as $region): ?>
                <option
                    value="<?= e($region) ?>"
                    <?= ($st['region'] ?? '') === $region ? 'selected' : '' ?>
                >
                    <?= e($region) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Historia y descripción de la tienda

        <textarea name="description" rows="6"><?= e($st['description'] ?? '') ?></textarea>
    </label>

    <button type="submit" class="btn">
        Guardar cambios
    </button>

</form>
