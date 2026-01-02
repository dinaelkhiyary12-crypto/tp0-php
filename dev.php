<?php
class Developpeur {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function all() {
        return $this->db->query("SELECT * FROM developpeurs")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM developpeurs WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO developpeurs (nom,email,mot_de_passe,specialite,image)
                VALUES (?,?,?,?,?)";
        $this->db->prepare($sql)->execute($data);
    }

    public function delete($id) {
        $this->db->prepare("DELETE FROM developpeurs WHERE id=?")->execute([$id]);
    }
}
