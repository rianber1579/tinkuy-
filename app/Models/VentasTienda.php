
<?php

// Modelo de ventas y pedidos de cada tienda.
class VentasTienda
{
    // Resumen de ventas.
    public static function resumen($sid)
    {
        $sql = "SELECT
                    COALESCE(SUM(qty * price), 0) AS tot,
                    COUNT(DISTINCT order_id) AS ped,
                    COALESCE(SUM(qty), 0) AS uni,
                    COALESCE(SUM(status = 'pendiente'), 0) AS pend
                FROM order_items
                WHERE store_id = ?";

        $s = db()->prepare($sql);
        $s->execute([$sid]);

        return $s->fetch();
    }

    // Los cinco productos más vendidos.
    public static function masVendidos($sid)
    {
        $sql = "SELECT
                    p.name,
                    SUM(oi.qty) AS u,
                    SUM(oi.qty * oi.price) AS m
                FROM order_items oi
                JOIN products p ON p.id = oi.product_id
                WHERE oi.store_id = ?
                GROUP BY p.id, p.name
                ORDER BY u DESC
                LIMIT 5";

        $s = db()->prepare($sql);
        $s->execute([$sid]);

        return $s->fetchAll();
    }

    // Ventas de los últimos siete días.
    public static function porDia($sid)
    {
        $sql = "SELECT
                    DATE(o.created_at) AS d,
                    SUM(oi.qty * oi.price) AS m
                FROM order_items oi
                JOIN orders o ON o.id = oi.order_id
                WHERE oi.store_id = ?
                  AND o.created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                GROUP BY DATE(o.created_at)
                ORDER BY d";

        $s = db()->prepare($sql);
        $s->execute([$sid]);

        return $s->fetchAll();
    }

    // Pedidos recibidos por la tienda.
    public static function pedidos($sid)
    {
        $sql = "SELECT
                    oi.id,
                    oi.qty,
                    oi.price,
                    oi.status,
                    o.id AS oid,
                    o.address,
                    u.name AS buyer,
                    p.name AS name
                FROM order_items oi
                JOIN orders o ON o.id = oi.order_id
                JOIN users u ON u.id = o.user_id
                JOIN products p ON p.id = oi.product_id
                WHERE oi.store_id = ?
                ORDER BY o.id DESC";

        $s = db()->prepare($sql);
        $s->execute([$sid]);

        return $s->fetchAll();
    }

    // Cambia el estado solo si el artículo pertenece a esa tienda.
    public static function cambiarEstado($item, $sid, $estado)
    {
        $permitidos = [
            'pendiente',
            'enviado',
            'entregado'
        ];

        if (!in_array($estado, $permitidos, true)) {
            return false;
        }

        $pdo = db();

        $sql = "UPDATE order_items
                SET status = ?
                WHERE id = ?
                  AND store_id = ?";

        $s = $pdo->prepare($sql);
        $s->execute([$estado, $item, $sid]);

        if ($s->rowCount() > 0) {
            return true;
        }

        // rowCount puede ser cero si el estado ya era el mismo.
        $verificar = $pdo->prepare(
            "SELECT id FROM order_items
             WHERE id = ? AND store_id = ?"
        );

        $verificar->execute([$item, $sid]);

        return (bool)$verificar->fetch();
    }
}
