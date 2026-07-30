<?php
/**
 * Funciones de apoyo usadas en toda la aplicación.
 */

/** Escapa texto para imprimirlo seguro en HTML (evita XSS). Úsala en TODAS las vistas. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Redirige a otra URL relativa a public/ y detiene la ejecución. */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit();
}

/** Genera (o reutiliza) un token CSRF para el formulario actual. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Imprime el <input hidden> con el token CSRF. Se usa dentro de cada <form>. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Verifica el token CSRF recibido por POST. Si no coincide, corta la ejecución. */
function csrf_verify(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(419);
        die('Token de seguridad inválido. Vuelve a la página anterior e inténtalo de nuevo.');
    }
}

/** Trae un valor de $_POST/$_GET ya recortado, o el valor por defecto. */
function input(array $source, string $key, string $default = ''): string
{
    return isset($source[$key]) ? trim((string) $source[$key]) : $default;
}
