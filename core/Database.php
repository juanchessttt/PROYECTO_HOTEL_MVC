<?php
/**
 * Envuelve mysqli con métodos que SIEMPRE usan consultas preparadas.
 * Los modelos no deberían construir SQL con concatenación de strings;
 * deberían pasar por aquí.
 */
class Database
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    /**
     * Ejecuta un SELECT y devuelve un arreglo de filas asociativas.
     * $types es la cadena de tipos de mysqli ("s", "i", "si", etc.)
     */
    public function select(string $sql, string $types = '', array $params = []): array
    {
        $stmt = $this->prepareAndBind($sql, $types, $params);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $rows;
    }

    /** Igual que select() pero devuelve solo la primera fila (o null). */
    public function selectOne(string $sql, string $types = '', array $params = []): ?array
    {
        $rows = $this->select($sql, $types, $params);
        return $rows[0] ?? null;
    }

    /** INSERT / UPDATE / DELETE. Devuelve true/false según éxito. */
    public function execute(string $sql, string $types = '', array $params = []): bool
    {
        $stmt = $this->prepareAndBind($sql, $types, $params);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** Igual que execute() pero además devuelve el ID autogenerado (para INSERT). */
    public function insertAndGetId(string $sql, string $types = '', array $params = []): ?int
    {
        $stmt = $this->prepareAndBind($sql, $types, $params);
        $ok = $stmt->execute();
        $id = $ok ? $this->conn->insert_id : null;
        $stmt->close();
        return $id;
    }

    public function lastError(): string
    {
        return $this->conn->error;
    }

    private function prepareAndBind(string $sql, string $types, array $params): mysqli_stmt
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Error preparando la consulta: ' . $this->conn->error);
        }
        if ($types !== '' && !empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        return $stmt;
    }
}
