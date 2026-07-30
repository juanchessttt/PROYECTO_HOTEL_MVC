<?php
/**
 * Acceso a datos de la tabla `usuario` (+ su rol en `usuariorol`/`Rol`).
 */
class Usuario
{
    public function __construct(private Database $db) {}

    public function buscarPorEmail(string $email): ?array
    {
        return $this->db->selectOne(
            'SELECT * FROM usuario WHERE email = ? LIMIT 1',
            's',
            [$email]
        );
    }

    public function obtenerRol(int $idUsuario): ?string
    {
        $fila = $this->db->selectOne(
            'SELECT Rol.rol
               FROM usuariorol
               INNER JOIN Rol ON usuariorol.id_rol = Rol.id_Rol
              WHERE usuariorol.id_usuario = ?
              LIMIT 1',
            'i',
            [$idUsuario]
        );
        return $fila['rol'] ?? null;
    }

    public function listar(string $filtroRol = '', string $filtroNombre = ''): array
    {
        $sql = 'SELECT u.id_Usuario, u.nombres, u.apellidos, td.tipoDocumento, u.n_Documento,
                       c.ciudad, u.email, r.rol AS nombreRol
                  FROM usuario u
                  INNER JOIN TipoDocumento td ON u.id_TipoDocumento = td.id_TipoDocumento
                  INNER JOIN Ciudad c ON u.id_Ciudad = c.id_Ciudad
                  INNER JOIN usuariorol ur ON u.id_Usuario = ur.id_usuario
                  INNER JOIN Rol r ON ur.id_rol = r.id_Rol
                 WHERE 1=1';
        $tipos = '';
        $params = [];

        if ($filtroRol !== '') {
            $sql .= ' AND r.rol = ?';
            $tipos .= 's';
            $params[] = $filtroRol;
        }
        if ($filtroNombre !== '') {
            $sql .= ' AND u.nombres LIKE ?';
            $tipos .= 's';
            $params[] = '%' . $filtroNombre . '%';
        }
        $sql .= ' ORDER BY u.nombres';

        return $this->db->select($sql, $tipos, $params);
    }

    public function buscarPorId(int $id): ?array
    {
        return $this->db->selectOne(
            'SELECT u.*, td.tipoDocumento, c.ciudad, r.rol AS nombreRol
               FROM usuario u
               INNER JOIN TipoDocumento td ON u.id_TipoDocumento = td.id_TipoDocumento
               INNER JOIN Ciudad c ON u.id_Ciudad = c.id_Ciudad
               INNER JOIN usuariorol ur ON u.id_Usuario = ur.id_usuario
               INNER JOIN Rol r ON ur.id_rol = r.id_Rol
              WHERE u.id_Usuario = ?',
            'i',
            [$id]
        );
    }

    /** Crea un usuario nuevo y le asigna un rol. Devuelve el id creado. */
    public function crear(array $datos, string $rol): ?int
    {
        $hash = password_hash($datos['password'], PASSWORD_DEFAULT);

        $id = $this->db->insertAndGetId(
            'INSERT INTO usuario (nombres, apellidos, id_TipoDocumento, n_Documento, id_Ciudad, email, contraseña)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            'ssisiss',
            [
                $datos['nombres'], $datos['apellidos'], (int) $datos['id_tipoDocumento'],
                $datos['n_documento'], (int) $datos['id_ciudad'], $datos['email'], $hash,
            ]
        );

        if ($id !== null) {
            $this->asignarRol($id, $rol);
        }
        return $id;
    }

    public function actualizar(int $id, array $datos): bool
    {
        $ok = $this->db->execute(
            'UPDATE usuario
                SET nombres = ?, apellidos = ?, id_TipoDocumento = ?, n_Documento = ?, id_Ciudad = ?, email = ?
              WHERE id_Usuario = ?',
            'ssisisi',
            [
                $datos['nombres'], $datos['apellidos'], (int) $datos['id_tipoDocumento'],
                $datos['n_documento'], (int) $datos['id_ciudad'], $datos['email'], $id,
            ]
        );
        if (!empty($datos['rol'])) {
            $this->asignarRol($id, $datos['rol']);
        }
        return $ok;
    }

    public function asignarRol(int $idUsuario, string $rol): bool
    {
        $rolFila = $this->db->selectOne('SELECT id_Rol FROM Rol WHERE rol = ? LIMIT 1', 's', [$rol]);
        if (!$rolFila) {
            return false;
        }
        $idRol = (int) $rolFila['id_Rol'];

        $existente = $this->db->selectOne(
            'SELECT id_usuario FROM usuariorol WHERE id_usuario = ? LIMIT 1',
            'i',
            [$idUsuario]
        );

        if ($existente) {
            return $this->db->execute(
                'UPDATE usuariorol SET id_rol = ? WHERE id_usuario = ?',
                'ii',
                [$idRol, $idUsuario]
            );
        }
        return $this->db->execute(
            'INSERT INTO usuariorol (id_usuario, id_rol) VALUES (?, ?)',
            'ii',
            [$idUsuario, $idRol]
        );
    }
}
