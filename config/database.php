<?php
/**
 * Configuración de conexión a la base de datos.
 * Todo el proyecto se conecta a través de este archivo, así que si cambias
 * de servidor, usuario o contraseña, solo lo editas aquí.
 */

// --- Datos de conexión ---
// En un entorno real estos valores deberían venir de variables de entorno,
// nunca quedar escritos en el código fuente ni subirse a un repositorio público.
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hotelgolden_proyect');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    // No revelamos el error real de mysqli al usuario final, solo lo registramos.
    error_log('Error de conexión a la base de datos: ' . mysqli_connect_error());
    die('No se pudo conectar a la base de datos. Intenta más tarde.');
}

// Fuerza UTF-8 real para que tildes, "ñ" y caracteres especiales se guarden bien.
mysqli_set_charset($conn, 'utf8mb4');
