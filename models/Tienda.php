<?php

class Tienda
{
    private PDO $db;
    private string $table = 'tiendas';

    private string $id_tienda;
    private string $nombre_tienda;
    private string $direcc_tienda;
    private string $ciudad;
    private string $estado;
    private string $pais;
    private string $cod_postal;
    private string $terminos;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY nombre_tienda ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE id_tienda = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function exists(string $id): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE id_tienda = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $datos): bool
    {
        $this->id_tienda = trim($datos['id_tienda'] ?? '');
        $this->nombre_tienda = trim($datos['nombre_tienda'] ?? '');
        $this->direcc_tienda = trim($datos['direcc_tienda'] ?? '');
        $this->ciudad = trim($datos['ciudad'] ?? '');
        $this->estado = strtoupper(trim($datos['estado'] ?? ''));
        $this->pais = strtoupper(trim($datos['pais'] ?? ''));
        $this->cod_postal = trim($datos['cod_postal'] ?? '');
        $this->terminos = trim($datos['terminos'] ?? '');

        $sql = "INSERT INTO {$this->table} 
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos) 
                VALUES 
                (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tienda' => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad' => $this->ciudad,
            ':estado' => $this->estado,
            ':pais' => $this->pais,
            ':cod_postal' => $this->cod_postal,
            ':terminos' => $this->terminos,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $this->id_tienda = $id;
        $this->nombre_tienda = trim($datos['nombre_tienda'] ?? '');
        $this->direcc_tienda = trim($datos['direcc_tienda'] ?? '');
        $this->ciudad = trim($datos['ciudad'] ?? '');
        $this->estado = strtoupper(trim($datos['estado'] ?? ''));
        $this->pais = strtoupper(trim($datos['pais'] ?? ''));
        $this->cod_postal = trim($datos['cod_postal'] ?? '');
        $this->terminos = trim($datos['terminos'] ?? '');

        $sql = "UPDATE {$this->table} SET 
                    nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais,
                    cod_postal = :cod_postal,
                    terminos = :terminos
                WHERE id_tienda = :id_tienda";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad' => $this->ciudad,
            ':estado' => $this->estado,
            ':pais' => $this->pais,
            ':cod_postal' => $this->cod_postal,
            ':terminos' => $this->terminos,
            ':id_tienda' => $this->id_tienda,
        ]);
    }

    public function delete(string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id_tienda = :id";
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