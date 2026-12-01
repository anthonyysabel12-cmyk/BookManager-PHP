<?php

class Titulo
{
    private PDO $db;
    private string $table = 'titulos';

    private string $id_titulo;
    private string $titulo;
    private string $tipo;
    private string $id_pub;
    private ?float $precio;
    private ?float $avance;
    private ?int $total_ventas;
    private string $notas;
    private string $fecha_pub;
    private string $contrato;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = "SELECT t.*, p.nombre_pub 
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id_titulo = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function exists(string $id): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function getPublicadores(): array
    {
        $sql = "SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $datos): bool
    {
        $this->id_titulo = strtoupper(trim($datos['id_titulo'] ?? ''));
        $this->titulo = trim($datos['titulo'] ?? '');
        $this->tipo = trim($datos['tipo'] ?? '');
        $this->id_pub = trim($datos['id_pub'] ?? '');
        $this->precio = ($datos['precio'] !== '' && $datos['precio'] !== null) ? (float)$datos['precio'] : null;
        $this->avance = ($datos['avance'] !== '' && $datos['avance'] !== null) ? (float)$datos['avance'] : null;
        $this->total_ventas = ($datos['total_ventas'] !== '' && $datos['total_ventas'] !== null) ? (int)$datos['total_ventas'] : null;
        $this->notas = trim($datos['notas'] ?? '');
        $fecha = trim($datos['fecha_pub'] ?? date('Y-m-d'));
        $this->fecha_pub = strlen($fecha) === 10 ? $fecha . ' 12:00:00' : str_replace('T', ' ', $fecha);
        $this->contrato = ($datos['contrato'] ?? '1') === '1' ? '1' : '0';

        $sql = "INSERT INTO {$this->table} 
                (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato) 
                VALUES 
                (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_titulo' => $this->id_titulo,
            ':titulo' => $this->titulo,
            ':tipo' => $this->tipo,
            ':id_pub' => $this->id_pub,
            ':precio' => $this->precio,
            ':avance' => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas' => $this->notas,
            ':fecha_pub' => $this->fecha_pub,
            ':contrato' => $this->contrato,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->id_titulo = $id;
        $this->titulo = trim($datos['titulo'] ?? '');
        $this->tipo = trim($datos['tipo'] ?? '');
        $this->id_pub = trim($datos['id_pub'] ?? '');
        $this->precio = ($datos['precio'] !== '' && $datos['precio'] !== null) ? (float)$datos['precio'] : null;
        $this->avance = ($datos['avance'] !== '' && $datos['avance'] !== null) ? (float)$datos['avance'] : null;
        $this->total_ventas = ($datos['total_ventas'] !== '' && $datos['total_ventas'] !== null) ? (int)$datos['total_ventas'] : null;
        $this->notas = trim($datos['notas'] ?? '');
        $fecha = trim($datos['fecha_pub'] ?? date('Y-m-d'));
        $this->fecha_pub = strlen($fecha) === 10 ? $fecha . ' 12:00:00' : str_replace('T', ' ', $fecha);
        $this->contrato = ($datos['contrato'] ?? '1') === '1' ? '1' : '0';

        $sql = "UPDATE {$this->table} SET 
                    titulo = :titulo,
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
            ':titulo' => $this->titulo,
            ':tipo' => $this->tipo,
            ':id_pub' => $this->id_pub,
            ':precio' => $this->precio,
            ':avance' => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas' => $this->notas,
            ':fecha_pub' => $this->fecha_pub,
            ':contrato' => $this->contrato,
            ':id_titulo' => $this->id_titulo,
        ]);
    }

    public function delete(string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function countAll(): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table}");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}