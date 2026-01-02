<?php
class Projet {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function all() {
        return $this->db->query("SELECT * FROM projets")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $s = $this->db->prepare("SELECT * FROM projets WHERE id=?");
        $s->execute([$id]);
        return $s->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO projets (titre,type_projet,date_debut,date_fin,description)
                VALUES (?,?,?,?,?)";
        $this->db->prepare($sql)->execute($data);
    }

    public function delete($id) {
        $this->db->prepare("DELETE FROM projets WHERE id=?")->execute([$id]);
    }
}
