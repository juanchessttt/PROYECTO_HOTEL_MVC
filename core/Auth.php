<?php
/**
 * Todo lo relacionado con "quién ha iniciado sesión y qué puede ver".
 * Cada página protegida debe llamar a Auth::requireRole([...]) al inicio.
 */
class Auth
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login(array $usuario, string $rol): void
    {
        self::start();
        session_regenerate_id(true); // evita fijación de sesión
        $_SESSION['id_usuario'] = $usuario['id_Usuario'];
        $_SESSION['nombres']    = $usuario['nombres'];
        $_SESSION['email']      = $usuario['email'];
        $_SESSION['rol']        = $rol;
    }

    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        session_destroy();
    }

    public static function isLoggedIn(): bool
    {
        self::start();
        return isset($_SESSION['id_usuario'], $_SESSION['rol']);
    }

    public static function userId(): ?int
    {
        self::start();
        return $_SESSION['id_usuario'] ?? null;
    }

    public static function rol(): ?string
    {
        self::start();
        return $_SESSION['rol'] ?? null;
    }

    public static function nombre(): string
    {
        self::start();
        return $_SESSION['nombres'] ?? '';
    }

    /**
     * Corta la ejecución si el usuario no ha iniciado sesión o no tiene
     * alguno de los roles permitidos. Usar SIEMPRE al inicio de cada
     * controlador/página protegida.
     *
     * @param string[] $rolesPermitidos ej. ['Admin'] o ['Admin', 'Recepcionista']
     */
    public static function requireRole(array $rolesPermitidos): void
    {
        self::start();
        if (!self::isLoggedIn()) {
            redirect(self::loginPathFrom());
        }
        if (!in_array(self::rol(), $rolesPermitidos, true)) {
            http_response_code(403);
            die('No tienes permisos para acceder a esta sección.');
        }
    }

    /**
     * Calcula cuántos niveles hay que subir ('../', '../../', etc.) desde
     * la página actual hasta la raíz de public/, sin importar en qué
     * carpeta del servidor esté instalado el proyecto.
     */
    private static function depthFromPublicRoot(): int
    {
        $script = $_SERVER['SCRIPT_NAME'] ?? '';
        $marker = '/public/';
        $pos = strrpos($script, $marker);

        // Si public/ es la raíz del sitio (document root apunta ahí),
        // no hay marcador '/public/' en la URL: se usa la ruta completa.
        $relativo = ($pos !== false) ? substr($script, $pos + strlen($marker)) : ltrim($script, '/');

        return substr_count(trim($relativo, '/'), '/');
    }

    /**
     * Calcula la ruta relativa hacia login.php según qué tan anidada
     * esté la página que llama (public/, public/admin/usuarios/, etc.).
     */
    private static function loginPathFrom(): string
    {
        return str_repeat('../', self::depthFromPublicRoot()) . 'login.php';
    }

    public static function redirectToDashboard(string $rol): void
    {
        $prefix = str_repeat('../', self::depthFromPublicRoot());
        match ($rol) {
            'Admin' => redirect($prefix . 'admin/dashboard.php'),
            'Recepcionista' => redirect($prefix . 'recepcionista/dashboard.php'),
            'Huesped' => redirect($prefix . 'huesped/dashboard.php'),
            default => redirect($prefix . 'login.php'),
        };
    }
}
