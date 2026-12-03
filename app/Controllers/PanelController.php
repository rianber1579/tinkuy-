
<?php
// Controlador del panel del vendedor.
class PanelController
{
    private $tienda;

    public function __construct()
    {
        need('seller');

        $this->tienda = Tienda::delUsuario(user()['id']);

        if (!$this->tienda) {
            flash('No se encontró tu tienda.', 'err');
            go('catalogo/index');
        }
    }

    // Muestra las pestañas del panel.
    public function index()
    {
        $t = $_GET['t'] ?? 'resumen';

        if (!in_array($t, ['resumen', 'productos', 'pedidos', 'tienda'], true)) {
            $t = 'resumen';
        }

        $sid = (int)$this->tienda['id'];

        $datos = [
            'title' => 'Panel del vendedor',
            'st' => $this->tienda,
            't' => $t
        ];

        if ($t === 'resumen') {
            $dia = VentasTienda::porDia($sid);
            $montos = array_map('floatval', array_column($dia, 'm'));

            $datos += [
                'm' => VentasTienda::resumen($sid),
                'top' => VentasTienda::masVendidos($sid),
                'dia' => $dia,
                'mx' => max(1, $montos ? max($montos) : 1)
            ];
        }

        if ($t === 'productos') {
            $datos += [
                'cats' => Producto::categorias(),
                'ps' => ProductoVendedor::deTienda($sid)
            ];
        }

        if ($t === 'pedidos') {
            $datos += [
                'o' => VentasTienda::pedidos($sid)
            ];
        }

        view('panel/' . $t, $datos);
    }

    // Actualiza los datos de la tienda.
    public function guardarTienda()
    {
        $this->validarPost();

        $nombre = trim($_POST['name'] ?? '');
        $region = trim($_POST['region'] ?? '');
        $descripcion = trim($_POST['description'] ?? '');

        if (
            $nombre === '' ||
            !in_array($region, REGIONES, true)
        ) {
            flash('Ingresa un nombre y selecciona una región válida.', 'err');
            go('panel/index', ['t' => 'tienda']);
        }

        Tienda::actualizar(
            $this->tienda['id'],
            $nombre,
            $region,
            $descripcion
        );

        flash('Tienda actualizada correctamente.');
        go('panel/index', ['t' => 'tienda']);
    }

    // Publica un producto nuevo.
    public function publicar()
    {
        $this->validarPost();

        $nombre = trim($_POST['name'] ?? '');
        $descripcion = trim($_POST['description'] ?? '');
        $precioTexto = $_POST['price'] ?? '';
        $categoria = (int)($_POST['cat'] ?? 0);
        $stockTexto = $_POST['stock'] ?? '0';

        $categorias = Producto::categorias();
        $ids = array_map('intval', array_column($categorias, 'id'));

        $precioValido = is_numeric($precioTexto)
            && is_finite((float)$precioTexto)
            && (float)$precioTexto > 0;

        $stockValido = filter_var(
            $stockTexto,
            FILTER_VALIDATE_INT
        ) !== false && (int)$stockTexto >= 0;

        if (
            $nombre === '' ||
            $descripcion === '' ||
            !$precioValido ||
            !$stockValido ||
            !in_array($categoria, $ids, true)
        ) {
            flash('Revisa el nombre, descripción, categoría, precio y stock.', 'err');
            go('panel/index', ['t' => 'productos']);
        }

        $foto = $this->guardarFoto();

        if ($foto === false) {
            flash('La foto debe ser JPG, PNG o WEBP y pesar menos de 3 MB.', 'err');
            go('panel/index', ['t' => 'productos']);
        }

        ProductoVendedor::crear(
            $this->tienda['id'],
            $categoria,
            $nombre,
            $descripcion,
            (float)$precioTexto,
            (int)$stockTexto,
            $foto
        );

        flash('Producto publicado correctamente.');
        go('panel/index', ['t' => 'productos']);
    }

    // Elimina un producto o lo oculta si ya tiene ventas.
    public function eliminar()
    {
        $this->validarPost();

        $id = (int)($_POST['delp'] ?? 0);

        if ($id <= 0) {
            flash('Producto no válido.', 'err');
            go('panel/index', ['t' => 'productos']);
        }

        $eliminado = ProductoVendedor::eliminar(
            $id,
            $this->tienda['id']
        );

        if ($eliminado) {
            flash('Producto eliminado correctamente.');
        } else {
            flash('El producto tiene ventas o no pudo eliminarse. Si tiene ventas, se ocultará del catálogo.');
        }

        go('panel/index', ['t' => 'productos']);
    }

    // Cambia el estado de un producto vendido.
    public function estado()
    {
        $this->validarPost();

        $item = (int)($_POST['item'] ?? 0);
        $estado = $_POST['status'] ?? '';

        $estadosPermitidos = [
            'pendiente',
            'enviado',
            'entregado'
        ];

        if (
            $item <= 0 ||
            !in_array($estado, $estadosPermitidos, true)
        ) {
            flash('El pedido o el estado no son válidos.', 'err');
            go('panel/index', ['t' => 'pedidos']);
        }

        $actualizado = VentasTienda::cambiarEstado(
            $item,
            $this->tienda['id'],
            $estado
        );

        if (!$actualizado) {
            flash('No se encontró ese pedido en tu tienda.', 'err');
        } else {
            flash('Estado del pedido actualizado correctamente.');
        }

        go('panel/index', ['t' => 'pedidos']);
    }

    // Comprueba que la solicitud sea POST y que el token sea válido.
    private function validarPost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido.');
        }

        chk();
    }

    // Sube y valida la fotografía del producto.
    private function guardarFoto()
    {
        if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $f = $_FILES['image'];

        if ($f['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        if (
            !is_uploaded_file($f['tmp_name']) ||
            $f['size'] <= 0 ||
            $f['size'] >= 3 * 1024 * 1024
        ) {
            return false;
        }

        $imagen = @getimagesize($f['tmp_name']);

        if (!$imagen) {
            return false;
        }

        $tipos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        $mime = $imagen['mime'] ?? '';

        if (!isset($tipos[$mime])) {
            return false;
        }

        $directorio = dirname(__DIR__, 2) . '/uploads';

        if (!is_dir($directorio)) {
            if (!mkdir($directorio, 0755, true)) {
                return false;
            }
        }

        if (!is_writable($directorio)) {
            return false;
        }

        $nombre = bin2hex(random_bytes(16)) . '.' . $tipos[$mime];
        $destino = $directorio . '/' . $nombre;

        if (!move_uploaded_file($f['tmp_name'], $destino)) {
            return false;
        }

        return $nombre;
    }
}
