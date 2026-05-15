<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion_datos.php';
require_once __DIR__ . '/apoyo_general.php';

if (sesionActiva()) {
    enviarRuta('panel_usuario.php');
}

$errorTexto = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correoTexto = pulirTexto($_POST['correo'] ?? '');
    $claveTexto = $_POST['password'] ?? '';

    if ($correoTexto === '' || $claveTexto === '') {
        $errorTexto = 'Todos los campos son obligatorios.';
    } elseif (!validarCorreo($correoTexto)) {
        $errorTexto = 'Ingresa un correo valido.';
    } else {
        $consultaBase = $canalBase->prepare(
            'SELECT cedula, nombre, correo, password FROM usuarios WHERE correo = :correo LIMIT 1'
        );
        $consultaBase->execute(['correo' => $correoTexto]);
        $filaUsuario = $consultaBase->fetch();

        // Verifica el hash guardado y, si coincide, crea la sesion del usuario autenticado.
        if (!$filaUsuario || !password_verify($claveTexto, $filaUsuario['password'])) {
            $errorTexto = 'Credenciales incorrectas.';
        } else {
            session_regenerate_id(true);
            $_SESSION['usuario_cedula'] = $filaUsuario['cedula'];
            $_SESSION['usuario_nombre'] = $filaUsuario['nombre'];
            $_SESSION['usuario_correo'] = $filaUsuario['correo'];
            enviarRuta('panel_usuario.php');
        }
    }
}

$alertaError = leerAviso('error');
$alertaExito = leerAviso('success');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso privado</title>
    <link rel="stylesheet" href="tema_aurora.css">
</head>
<body>
    <main class="scene-wrap">
        <section class="glass-panel">
            <div class="brand-zone">
                <span class="eyebrow-tag">Portal seguro</span>
                <h1>Acceso privado</h1>
                <p>Ingresa con tu cuenta para revisar y editar tu perfil.</p>
            </div>

            <?php if ($alertaError): ?>
                <div class="notice-box notice-error"><?= htmlspecialchars($alertaError, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <?php if ($alertaExito): ?>
                <div class="notice-box notice-success"><?= htmlspecialchars($alertaExito, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <?php if ($errorTexto): ?>
                <div class="notice-box notice-error"><?= htmlspecialchars($errorTexto, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="post" class="stack-form">
                <label for="correo">Correo electronico</label>
                <input type="email" id="correo" name="correo" value="<?= datoPrevio('correo') ?>" required>

                <label for="password">Clave personal</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Abrir panel</button>
            </form>

            <p class="switch-text">Si aun no tienes cuenta, <a href="alta_cuenta.php">creala aqui</a>.</p>
        </section>
    </main>
</body>
</html>
