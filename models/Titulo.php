<?php
declare(strict_types=1);

class Titulo
{
    private PDO $db;
    private string $table = 'titulos';

    private string $idTitulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private string $idPub = '';
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $totalVentas = null;
    private string $notas = '';
    private string $fechaPub = '';
    private string $contrato = '1';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getPublicadores(): array
    {
        $sql = "SELECT id_pub, nombre_pub, ciudad, estado
                FROM publicadores
                ORDER BY nombre_pub ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAll(): array
    {
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, p.nombre_pub,
                       t.precio, t.avance, t.total_ventas, t.notas, t.fecha_pub, t.contrato
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $sql = "SELECT id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato
                FROM {$this->table}
                WHERE id_titulo = :id_titulo
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_titulo' => trim($id)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $datos): bool
    {
        $this->hydrate($datos);

        $sql = "INSERT INTO {$this->table}
                    (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES
                    (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_titulo' => $this->idTitulo,
            ':titulo' => $this->titulo,
            ':tipo' => $this->tipo,
            ':id_pub' => $this->idPub,
            ':precio' => $this->precio,
            ':avance' => $this->avance,
            ':total_ventas' => $this->totalVentas,
            ':notas' => $this->notas,
            ':fecha_pub' => $this->fechaPub,
            ':contrato' => $this->contrato,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->hydrate($datos);

        $sql = "UPDATE {$this->table}
                SET titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    avance = :avance,
                    total_ventas = :total_ventas,
                    notas = :notas,
                    fecha_pub = :fecha_pub,
                    contrato = :contrato
                WHERE id_titulo = :id_titulo";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_titulo' => trim($id),
            ':titulo' => $this->titulo,
            ':tipo' => $this->tipo,
            ':id_pub' => $this->idPub,
            ':precio' => $this->precio,
            ':avance' => $this->avance,
            ':total_ventas' => $this->totalVentas,
            ':notas' => $this->notas,
            ':fecha_pub' => $this->fechaPub,
            ':contrato' => $this->contrato,
        ]);
    }

    public function delete(string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id_titulo = :id_titulo";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id_titulo' => trim($id)]);
    }

    private function hydrate(array $datos): void
    {
        $this->idTitulo = strtoupper(substr(trim((string)($datos['id_titulo'] ?? '')), 0, 6));
        $this->titulo = substr(trim((string)($datos['titulo'] ?? '')), 0, 60);
        $this->tipo = substr(trim((string)($datos['tipo'] ?? 'business')), 0, 15);
        $this->idPub = substr(trim((string)($datos['id_pub'] ?? '')), 0, 4);

        $precioRaw = $datos['precio'] ?? '';
        $this->precio = ($precioRaw === '' || $precioRaw === null) ? null : max(0.0, (float)$precioRaw);

        $avanceRaw = $datos['avance'] ?? '';
        $this->avance = ($avanceRaw === '' || $avanceRaw === null) ? null : max(0.0, (float)$avanceRaw);

        $ventasRaw = $datos['total_ventas'] ?? '';
        $this->totalVentas = ($ventasRaw === '' || $ventasRaw === null) ? null : max(0, (int)$ventasRaw);

        $this->notas = substr(trim((string)($datos['notas'] ?? '')), 0, 255);

        $fechaRaw = trim((string)($datos['fecha_pub'] ?? ''));
        if ($fechaRaw === '') {
            $this->fechaPub = date('Y-m-d H:i:s');
        } else {
            $ts = strtotime($fechaRaw);
            $this->fechaPub = $ts ? date('Y-m-d H:i:s', $ts) : date('Y-m-d H:i:s');
        }

        $contratoRaw = trim((string)($datos['contrato'] ?? '1'));
        $this->contrato = ($contratoRaw === '0') ? '0' : '1';
    }
}