
<?php

// Obtener la conexión a la base de datos
function db()
{
    global $pdo;
    return $pdo;
}

// Generar las URL del sistema
function url($r, $q = [])
{
    return 'index.php?' . http_build_query(['r' => $r] + $q);
}

// Redireccionar
function go($r, $q = [])
{
    header('Location: ' . url($r, $q));
    exit;
}

// Cargar las vistas
function view($v, $d = [])
{
    extract($d);

    include __DIR__ . '/Views/layout/header.php';
    include __DIR__ . "/Views/$v.php";
    include __DIR__ . '/Views/layout/footer.php';
}
