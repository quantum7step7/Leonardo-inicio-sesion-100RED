<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion_datos.php';
require_once __DIR__ . '/apoyo_general.php';

exigirAcceso();

$errorTexto = null;
$exitoTexto = null;
$cedulaTexto = $_SESSION['usuario_cedula'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $claveActual = $_POST['password_actual'] ?? '';
    $claveNueva = $_POST['password_nueva'] ?? '';
    $claveCopia = $_POST['password_confirmacion'] ?? '';

    if ($claveActual === '' || $claveNueva === '' || $claveCopia === '') {
        $errorTexto = 'Todos los campos son obligatorios.';
    } elseif ($claveNueva !== $claveCopia) {
        $errorTexto = 'La nueva contrasena y su confirmacion no coinciden.';
    } else {
        $llaveBase = $canalBase->prepare('SELECT password FROM usuarios WHERE cedula = :cedula LIMIT 1');
        $llaveBase->execute(['cedula' => $cedulaTexto]);
        $filaClave = $llaveBase->fetch();

        // Confirma la contrasena actual con password_verify antes de permitir el cambio.
        if (!$filaClave || !password_verify($claveActual, $filaClave['password'])) {
            $errorTexto = 'La contrasena actual es incorrecta.';
        } else {
            // Vuelve a cifrar la nueva contrasena con password_hash antes de guardarla.
            $hashClave = password_hash($claveNueva, PASSWORD_DEFAULT);
            $cambioBase = $canalBase->prepare('UPDATE usuarios SET password = :password WHERE cedula = :cedula');
            $cambioBase->execute([
                'password' => $hashClave,
                'cedula' => $cedulaTexto,
            ]);
            $exitoTexto = 'Contrasena actualizada correctamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clave segura</title>
    <link rel="stylesheet" href="tema_aurora.css">
</head>
<body>
    <main class="board-wrap">
        <section class="profile-shell">
            <div class="hero-line">
                <div>
                    <span class="eyebrow-tag">Control acceso</span>
                    <h1>Clave segura</h1>
                    <p>Actualiza tu contrasena sin cambiar la logica del sistema.</p>
                </div>
                <a class="action-link" href="panel_usuario.php">Volver panel</a>
            </div>

            <?php if ($errorTexto): ?>
                <div class="notice-box notice-error"><?= htmlspecialchars($errorTexto, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <?php if ($exitoTexto): ?>
                <div class="notice-box notice-success"><?= htmlspecialchars($exitoTexto, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="post" class="stack-form">
                <label for="password_actual">Contrasena actual</label>
                <input type="password" id="password_actual" name="password_actual" required>

                <label for="password_nueva">Nueva contrasena</label>
                <input type="password" id="password_nueva" name="password_nueva" required>

                <label for="password_confirmacion">Confirmar contrasena</label>
                <input type="password" id="password_confirmacion" name="password_confirmacion" required>

                <button type="submit">Guardar clave</button>
            </form>
        </section>
    </main>
</body>
</html>
