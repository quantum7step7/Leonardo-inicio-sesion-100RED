<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion_datos.php';
require_once __DIR__ . '/apoyo_general.php';

if (sesionActiva()) {
    enviarRuta('panel_usuario.php');
}

$errorTexto = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedulaTexto = pulirTexto($_POST['cedula'] ?? '');
    $nombreTexto = pulirTexto($_POST['nombre'] ?? '');
    $correoTexto = pulirTexto($_POST['correo'] ?? '');
    $claveTexto = $_POST['password'] ?? '';

    // Valida en servidor que ningun campo del formulario de registro llegue vacio.
    if ($cedulaTexto === '' || $nombreTexto === '' || $correoTexto === '' || $claveTexto === '') {
        $errorTexto = 'Todos los campos son obligatorios.';
    } elseif (!validarCorreo($correoTexto)) {
        $errorTexto = 'El correo no tiene un formato valido.';
    } else {
        // Comprueba que el correo no exista antes de insertar un nuevo usuario.
        $controlBase = $canalBase->prepare('SELECT correo FROM usuarios WHERE correo = :correo LIMIT 1');
        $controlBase->execute(['correo' => $correoTexto]);

        if ($controlBase->fetch()) {
            $errorTexto = 'Ese correo ya esta registrado.';
        } else {
            // Guarda la contrasena cifrada con password_hash para no almacenarla en texto plano.
            $hashClave = password_hash($claveTexto, PASSWORD_DEFAULT);
            $registroBase = $canalBase->prepare(
                'INSERT INTO usuarios (cedula, nombre, correo, password) VALUES (:cedula, :nombre, :correo, :password)'
            );

            try {
                $registroBase->execute([
                    'cedula' => $cedulaTexto,
                    'nombre' => $nombreTexto,
                    'correo' => $correoTexto,
                    'password' => $hashClave,
                ]);
                guardarAviso('success', 'Registro completado. Ya puedes iniciar sesion.');
                enviarRuta('acceso_panel.php');
            } catch (PDOException $falloBase) {
                if ((int) $falloBase->getCode() === 23000) {
                    $errorTexto = 'La cedula o el correo ya existen.';
                } else {
                    $errorTexto = 'No se pudo registrar el usuario.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear acceso</title>
    <link rel="stylesheet" href="tema_aurora.css">
</head>
<body>
    <main class="scene-wrap">
        <section class="glass-panel">
            <div class="brand-zone">
                <span class="eyebrow-tag">Nuevo usuario</span>
                <h1>Crear acceso</h1>
                <p>Registra tus datos para ingresar al sistema.</p>
            </div>

            <?php if ($errorTexto): ?>
                <div class="notice-box notice-error"><?= htmlspecialchars($errorTexto, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="post" class="stack-form">
                <label for="cedula">Cedula</label>
                <input type="text" id="cedula" name="cedula" maxlength="10" value="<?= datoPrevio('cedula') ?>" required>

                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" maxlength="100" value="<?= datoPrevio('nombre') ?>" required>

                <label for="correo">Correo electronico</label>
                <input type="email" id="correo" name="correo" maxlength="150" value="<?= datoPrevio('correo') ?>" required>

                <label for="password">Clave personal</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Guardar cuenta</button>
            </form>

            <p class="switch-text">Si ya tienes una cuenta, <a href="acceso_panel.php">entra desde aqui</a>.</p>
        </section>
    </main>
</body>
</html>
