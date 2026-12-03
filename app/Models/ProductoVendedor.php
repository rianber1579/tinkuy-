
<?php

class ProductoVendedor
{
    // Listar productos de una tienda.
    public static function deTienda($sid)
    {
        $s = db()->prepare(
            'SELECT * FROM products WHERE store_id = ? ORDER BY id DESC'
        );

        $s->execute([$sid]);

        return $s->fetchAll();
    }

    // Registrar un producto.
    public static function crear($sid, $cat, $nombre, $desc, $precio, $stock, $foto)
    {
        $sql = "INSERT INTO products
                (store_id, category_id, name, description, price, stock, image)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        db()->prepare($sql)->execute([
            $sid,
            $cat,
            $nombre,
            $desc,
            $precio,
            $stock,
            $foto
        ]);
    }

    // Eliminar un producto o esconderlo si tiene ventas.
    public static function eliminar($id, $sid)
    {
        $pdo = db();

        // Comprobar que el producto pertenece a la tienda.
        $buscar = $pdo->prepare(
            'SELECT id FROM products WHERE id = ? AND store_id = ?'
        );

        $buscar->execute([$id, $sid]);

        if (!$buscar->fetch()) {
            return false;
        }

        // Comprobar si el producto tiene ventas.
        $ventas = $pdo->prepare(
            'SELECT COUNT(*) FROM order_items WHERE product_id = ?'
        );

        $ventas->execute([$id]);

        if ((int)$ventas->fetchColumn() > 0) {
            // No se elimina: se oculta del catálogo.
            $actualizar = $pdo->prepare(
                'UPDATE products SET stock = 0 WHERE id = ? AND store_id = ?'
            );

            $actualizar->execute([$id, $sid]);

            return false;
        }

        // Si no tiene ventas, se elimina.
        $eliminar = $pdo->prepare(
            'DELETE FROM products WHERE id = ? AND store_id = ?'
        );

        $eliminar->execute([$id, $sid]);

        return $eliminar->rowCount() > 0;
    }
}
