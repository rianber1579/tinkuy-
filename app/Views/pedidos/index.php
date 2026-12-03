
<?php
/**
 * @var array $r Pedidos realizados por el comprador.
 */
?>

<h1>Mis pedidos</h1>

<?php if (empty($r)): ?>

    <p class="muted">
        Aún no compraste nada.
        <a href="index.php">Ver catálogo</a>
    </p>

<?php else: ?>

    <table>
        <thead>
            <tr>
                <th>Pedido</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Importe</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($r as $x): ?>

                <tr>
                    <td>#<?= (int)$x['id'] ?></td>

                    <td>
                        <a href="<?= e(url('catalogo/detalle', ['id' => $x['pid']])) ?>">
                            <?= e($x['name']) ?>
                        </a>
                    </td>

                    <td><?= (int)$x['qty'] ?></td>

                    <td><?= money($x['price'] * $x['qty']) ?></td>

                    <td>
                        <span class="tag <?= e($x['status']) ?>">
                            <?= e(ucfirst($x['status'])) ?>
                        </span>
                    </td>
                </tr>

            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>
