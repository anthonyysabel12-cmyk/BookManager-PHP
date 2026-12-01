<?php

class Database
{
    private string $host = 'TU_HOST_MYSQL';
    private string $dbname = 'TU_BASE_DE_DATOS';
    private string $user = 'TU_USUARIO_MYSQL';
    private string $password = 'TU_CONTRASEÑA_MYSQL';
    private ?PDO $conn = null;

    public function getConnection(): PDO
    {
        // Copia este archivo como database.php y coloca tus credenciales reales
        return $this->conn;
    }
}