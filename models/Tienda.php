<?php
declare(strict_types=1);

class Tienda
{
    private PDO $db;
    private string $table = 'tiendas';

    private string $idTienda = '';
    private string $nombreTienda = '';
    private string $direccTienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = 'USA';
    private string $codPostal = '';
    private string $terminos = 'Net 30';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                FROM {$this->table}
                ORDER BY nombre_tienda ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                FROM {$this->table}
                WHERE id_tienda = :id_tienda
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_tienda' => trim($id)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $datos): bool
    {
        $this->hydrate($datos);

        $sql = "INSERT INTO {$this->table}
                    (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                    (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tienda' => $this->idTienda,
            ':nombre_tienda' => $this->nombreTienda,
            ':direcc_tienda' => $this->direccTienda,
            ':ciudad' => $this->ciudad,
            ':estado' => $this->estado,
            ':pais' => $this->pais,
            ':cod_postal' => $this->codPostal,
            ':terminos' => $this->terminos,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->hydrate($datos);

        $sql = "UPDATE {$this->table}
                SET nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais,
                    cod_postal = :cod_postal,
                    terminos = :terminos
                WHERE id_tienda = :id_tienda";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tienda' => trim($id),
            ':nombre_tienda' => $this->nombreTienda,
            ':direcc_tienda' => $this->direccTienda,
            ':ciudad' => $this->ciudad,
            ':estado' => $this->estado,
            ':pais' => $this->pais,
            ':cod_postal' => $this->codPostal,
            ':terminos' => $this->terminos,
        ]);
    }

    public function delete(string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id_tienda = :id_tienda";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id_tienda' => trim($id)]);
    }

    private function hydrate(array $datos): void
    {
        $this->idTienda = substr(trim((string)($datos['id_tienda'] ?? '')), 0, 4);
        $this->nombreTienda = substr(trim((string)($datos['nombre_tienda'] ?? '')), 0, 40);
        $this->direccTienda = substr(trim((string)($datos['direcc_tienda'] ?? '')), 0, 40);
        $this->ciudad = substr(trim((string)($datos['ciudad'] ?? '')), 0, 15);
        $this->estado = strtoupper(substr(trim((string)($datos['estado'] ?? '')), 0, 2));
        $this->pais = strtoupper(substr(trim((string)($datos['pais'] ?? 'USA')), 0, 3));
        $this->codPostal = substr(trim((string)($datos['cod_postal'] ?? '')), 0, 5);
        $this->terminos = substr(trim((string)($datos['terminos'] ?? 'Net 30')), 0, 6);
    }
}