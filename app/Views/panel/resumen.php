
<?php
/**
 * Variables recibidas desde PanelController.php
 *
 * @var array $m Resumen de ventas.
 * @var array $top Productos más vendidos.
 * @var array $dia Ventas por día.
 * @var float|int $mx Valor máximo de ventas.
 */
include __DIR__ . '/_tabs.php';

$total = (float)($m['tot'] ?? 0);
$pedidos = (int)($m['ped'] ?? 0);
$unidades = (int)($m['uni'] ?? 0);
$pendientes = (int)($m['pend'] ?? 0);
?>

<h2>Resumen de tu tienda</h2>

<div class="grid">

    <div class="card">
        <h3>Ventas totales</h3>
        <strong><?= money($total) ?></strong>
    </div>

    <div class="card">
        <h3>Pedidos recibidos</h3>
        <strong><?= $pedidos ?></strong>
    </div>

    <div class="card">
        <h3>Unidades vendidas</h3>
        <strong><?= $unidades ?></strong>
    </div>

    <div class="card">
        <h3>Productos pendientes</h3>
        <strong><?= $pendientes ?></strong>
    </div>

</div>

<h2>Ventas de los últimos 7 días</h2>

<?php if (empty($dia)): ?>

    <p class="muted">Todavía no tienes ventas registradas.</p>

<?php else: ?>

    <div class="card">
        <?php foreach ($dia as $d): ?>

            <?php
            $monto = (float)$d['m'];
            $porcentaje = $mx > 0
                ? min(100, ($monto / $mx) * 100)
                : 0;
            ?>

            <div style="margin-bottom:15px;">
                <div style="display:flex;justify-content:space-between;">
                    <strong><?= e($d['d']) ?></strong>
                    <span><?= money($monto) ?></span>
                </div>

                <div style="background:#e5e7eb;height:12px;border-radius:10px;overflow:hidden;">
                    <div style="
                        width:<?= $porcentaje ?>%;
                        height:12px;
                        background:#2878d0;
                        border-radius:10px;">
                    </div>
                </div>
            </div>

        <?php endforeach; ?>
    </div>

<?php endif; ?>

<h2>Productos más vendidos</h2>

<?php if (empty($top)): ?>

    <p class="muted">Todavía no tienes productos vendidos.</p>

<?php else: ?>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Unidades</th>
                <th>Importe</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($top as $p): ?>
                <tr>
                    <td><?= e($p['name']) ?></td>
                    <td><?= (int)$p['u'] ?></td>
                    <td><?= money($p['m']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>
