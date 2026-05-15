<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion_datos.php';
require_once __DIR__ . '/apoyo_general.php';

exigirAcceso();

$cedulaTexto = $_SESSION['usuario_cedula'];
$errorTexto = null;
$exitoTexto = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreTexto = pulirTexto($_POST['nombre'] ?? '');
    $correoTexto = pulirTexto($_POST['correo'] ?? '');

    // Revalida nombre y correo en el servidor antes de actualizar el perfil.
    if ($nombreTexto === '' || $correoTexto === '') {
        $errorTexto = 'Nombre y correo son obligatorios.';
    } elseif (!validarCorreo($correoTexto)) {
        $errorTexto = 'Debes ingresar un correo valido.';
    } else {
        $revisionBase = $canalBase->prepare(
            'SELECT cedula FROM usuarios WHERE correo = :correo AND cedula <> :cedula LIMIT 1'
        );
        $revisionBase->execute([
            'correo' => $correoTexto,
            'cedula' => $cedulaTexto,
        ]);

        if ($revisionBase->fetch()) {
            $errorTexto = 'El correo ya pertenece a otro usuario.';
        } else {
            // Actualiza los datos del perfil y sincroniza la informacion guardada en $_SESSION.
            $edicionBase = $canalBase->prepare(
                'UPDATE usuarios SET nombre = :nombre, correo = :correo WHERE cedula = :cedula'
            );
            $edicionBase->execute([
                'nombre' => $nombreTexto,
                'correo' => $correoTexto,
                'cedula' => $cedulaTexto,
            ]);

            $_SESSION['usuario_nombre'] = $nombreTexto;
            $_SESSION['usuario_correo'] = $correoTexto;
            $exitoTexto = 'Datos actualizados correctamente.';
        }
    }
}

$perfilBase = $canalBase->prepare(
    'SELECT cedula, nombre, correo, fecha_registro FROM usuarios WHERE cedula = :cedula LIMIT 1'
);
$perfilBase->execute(['cedula' => $cedulaTexto]);
$datosPerfil = $perfilBase->fetch();

if (!$datosPerfil) {
    session_unset();
    session_destroy();
    enviarRuta('acceso_panel.php');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel usuario</title>
    <link rel="stylesheet" href="tema_aurora.css">
</head>
<body>
    <main class="board-wrap">
        <section class="profile-shell">
            <div class="hero-line">
                <div>
                    <span class="eyebrow-tag">Zona protegida</span>
                    <h1>Panel personal</h1>
                    <p>Bienvenido, <?= htmlspecialchars($datosPerfil['nombre'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <a class="action-link action-danger" href="salida_sistema.php">Cerrar sesion</a>
            </div>

            <?php if ($errorTexto): ?>
                <div class="notice-box notice-error"><?= htmlspecialchars($errorTexto, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <?php if ($exitoTexto): ?>
                <div class="notice-box notice-success"><?= htmlspecialchars($exitoTexto, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <div class="metric-grid">
                <article class="metric-card">
                    <span>Cedula</span>
                    <strong><?= htmlspecialchars($datosPerfil['cedula'], ENT_QUOTES, 'UTF-8') ?></strong>
                </article>
                <article class="metric-card">
                    <span>Fecha registro</span>
                    <strong><?= htmlspecialchars($datosPerfil['fecha_registro'], ENT_QUOTES, 'UTF-8') ?></strong>
                </article>
            </div>

            <form method="post" class="stack-form">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" maxlength="100" value="<?= htmlspecialchars($datosPerfil['nombre'], ENT_QUOTES, 'UTF-8') ?>" required>

                <label for="correo">Correo electronico</label>
                <input type="email" id="correo" name="correo" maxlength="150" value="<?= htmlspecialchars($datosPerfil['correo'], ENT_QUOTES, 'UTF-8') ?>" required>

                <button type="submit">Actualizar perfil</button>
            </form>

            <div class="footer-row">
                <a class="action-link" href="clave_segura.php">Cambiar contrasena</a>
            </div>
        </section>
    </main>
</body>
</html>
