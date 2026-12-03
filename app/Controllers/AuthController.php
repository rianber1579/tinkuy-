
<?php

class AuthController
{
    // INICIAR SESIÓN
    function login()
    {
        $err = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            chk();

            $u = Usuario::porEmail(trim($_POST['email']));

            if ($u && password_verify($_POST['password'], $u['password'])) {

                // Guardar datos del usuario en la sesión
                $_SESSION['u'] = [
                    'id' => $u['id'],
                    'name' => $u['name'],
                    'role' => $u['role']
                ];

                // Redirigir según el tipo de usuario
                if ($u['role'] === 'seller') {
                    go('panel/index');
                }

                go('catalogo/index');
            }

            $err = 'Correo o contraseña incorrectos.';
        }

        view('auth/form', [
            'title' => 'Ingresar',
            'reg' => false,
            'err' => $err
        ]);
    }

    // REGISTRAR USUARIO
    function registro()
    {
        $err = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            chk();

            $nm = trim($_POST['name']);
            $em = trim($_POST['email']);
            $pw = $_POST['password'];
            $role = $_POST['role'] === 'seller' ? 'seller' : 'buyer';

            // Validar los datos
            if (
                !$nm ||
                !filter_var($em, FILTER_VALIDATE_EMAIL) ||
                strlen($pw) < 6
            ) {
                $err = 'Completa el nombre, un correo válido y una contraseña de 6+ caracteres.';
            }

            // Comprobar si el correo ya existe
            elseif (Usuario::porEmail($em)) {
                $err = 'Ese correo ya tiene una cuenta. Ingresa en su lugar.';
            }

            else {
                // Crear la cuenta
                $id = Usuario::crear($nm, $em, $pw, $role);

                // Guardar los datos en la sesión
                $_SESSION['u'] = [
                    'id' => $id,
                    'name' => $nm,
                    'role' => $role
                ];

                // Mostrar mensaje de bienvenida
                flash('Cuenta creada. ¡Bienvenido a Tinkuy!');

                // Redirigir según el tipo de usuario
                if ($role === 'seller') {
                    go('panel/index');
                }

                go('catalogo/index');
            }
        }

        view('auth/form', [
            'title' => 'Crear cuenta',
            'reg' => true,
            'err' => $err
        ]);
    }

    // CERRAR SESIÓN
    function salir()
    {
        session_destroy();

        header('Location: index.php');
        exit;
    }
}
