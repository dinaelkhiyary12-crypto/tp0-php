<?php
class Technologie {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function all() {
        return $this->db->query("SELECT * FROM technologies")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($nom, $description) {
        $sql = "INSERT INTO technologies (nom, description) VALUES (?,?)";
        $this->db->prepare($sql)->execute([$nom, $description]);
    }

    public function delete($id) {
        $this->db->prepare("DELETE FROM technologies WHERE id=?")->execute([$id]);
    }
}
