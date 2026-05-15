<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$servidorBase = '127.0.0.1';
$puertoBase = '3306';
$nombreBase = 'sistema_perfil_usuario';
$usuarioBase = 'root';
$accesoBase = 'Qedazcwxs123@';

try {
    $motorBase = new PDO(
        "mysql:host={$servidorBase};port={$puertoBase};charset=utf8mb4",
        $usuarioBase,
        $accesoBase,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $motorBase->exec(
        "CREATE DATABASE IF NOT EXISTS {$nombreBase} CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"
    );

    $canalBase = new PDO(
        "mysql:host={$servidorBase};port={$puertoBase};dbname={$nombreBase};charset=utf8mb4",
        $usuarioBase,
        $accesoBase,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $canalBase->exec(
        'CREATE TABLE IF NOT EXISTS usuarios (
            cedula VARCHAR(10) NOT NULL,
            nombre VARCHAR(100) NOT NULL,
            correo VARCHAR(150) NOT NULL,
            password VARCHAR(255) NOT NULL,
            fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (cedula),
            UNIQUE KEY uq_correo (correo)
        )'
    );
} catch (PDOException $errorBase) {
    exit('Error de conexion con la base de datos: ' . htmlspecialchars($errorBase->getMessage(), ENT_QUOTES, 'UTF-8'));
}
