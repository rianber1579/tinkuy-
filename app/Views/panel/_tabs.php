
<?php
/**
 * Variables recibidas desde PanelController.php
 *
 * @var array  $st Datos de la tienda del vendedor.
 * @var string $t  Pestaña activa del panel.
 */
?>

<h1><?= e($st['name']) ?></h1>

<div class="tabs">
    <?php
    $pestanas = [
        'resumen'   => 'Métricas',
        'productos' => 'Productos',
        'pedidos'   => 'Pedidos',
        'tienda'    => 'Mi tienda'
    ];

    foreach ($pestanas as $k => $v):
    ?>
        <a
            class="<?= $t === $k ? 'on' : '' ?>"
            href="<?= e(url('panel/index', ['t' => $k])) ?>"
        >
            <?= e($v) ?>
        </a>
    <?php endforeach; ?>
</div>
