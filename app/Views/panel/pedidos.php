
<?php
include __DIR__ . '/_tabs.php';
?>

<h2>Pedidos recibidos</h2>

<?php if (empty($o)): ?>

    <p class="muted">Aún no tienes pedidos.</p>

<?php else: ?>

    <table>
        <thead>
            <tr>
                <th>Pedido</th>
                <th>Producto y comprador</th>
                <th>Importe</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($o as $x): ?>
                <tr>
                    <td>#<?= (int)$x['oid'] ?></td>

                    <td>
                        <strong><?= e($x['name']) ?></strong>
                        × <?= (int)$x['qty'] ?>

                        <br>

                        <small class="muted">
                            Comprador: <?= e($x['buyer']) ?>
                            <br>
                            Dirección: <?= e($x['address']) ?>
                        </small>
                    </td>

                    <td>
                        <?= money($x['qty'] * $x['price']) ?>
                    </td>

                    <td>
                        <form method="POST" action="<?= e(url('panel/estado')) ?>">
                            <input type="hidden" name="t" value="<?= e(csrf()) ?>">
                            <input type="hidden" name="item" value="<?= (int)$x['id'] ?>">

                            <select name="status" onchange="this.form.submit()">
                                <?php foreach (['pendiente', 'enviado', 'entregado'] as $s): ?>
                                    <option
                                        value="<?= e($s) ?>"
                                        <?= $x['status'] === $s ? 'selected' : '' ?>
                                    >
                                        <?= ucfirst(e($s)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>
