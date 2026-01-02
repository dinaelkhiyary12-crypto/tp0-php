<?php
class Database {

    private $host = "localhost";
    private $port = 3307;
    private $db   = "gestion_projets";
    private $user = "root";
    private $pass = "";

    public function connect() {
        try {
            return new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->db};charset=utf8mb4",
                $this->user,
                $this->pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            die("Erreur DB : " . $e->getMessage());
        }
    }
}
