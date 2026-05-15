<?php
declare(strict_types=1);

function pulirTexto(string $valorTexto): string
{
    return trim($valorTexto);
}

function validarCorreo(string $correoTexto): bool
{
    return filter_var($correoTexto, FILTER_VALIDATE_EMAIL) !== false;
}

function enviarRuta(string $destinoRuta): void
{
    header("Location: {$destinoRuta}");
    exit;
}

function sesionActiva(): bool
{
    return isset($_SESSION['usuario_cedula']);
}

function exigirAcceso(): void
{
    // Bloquea el acceso a paginas privadas si no existe una sesion activa.
    if (!sesionActiva()) {
        $_SESSION['flash_error'] = 'Debes iniciar sesion para acceder.';
        enviarRuta('acceso_panel.php');
    }
}

function guardarAviso(string $tipoTexto, string $mensajeTexto): void
{
    $_SESSION["flash_{$tipoTexto}"] = $mensajeTexto;
}

function leerAviso(string $tipoTexto): ?string
{
    $claveTexto = "flash_{$tipoTexto}";
    if (!isset($_SESSION[$claveTexto])) {
        return null;
    }

    $mensajeTexto = $_SESSION[$claveTexto];
    unset($_SESSION[$claveTexto]);

    return $mensajeTexto;
}

function datoPrevio(string $campoTexto): string
{
    return htmlspecialchars($_POST[$campoTexto] ?? '', ENT_QUOTES, 'UTF-8');
}
