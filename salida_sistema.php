<?php
declare(strict_types=1);

require_once __DIR__ . '/conexion_datos.php';
require_once __DIR__ . '/apoyo_general.php';

session_unset();
session_destroy();

session_start();
guardarAviso('success', 'Sesion finalizada correctamente.');
enviarRuta('acceso_panel.php');
