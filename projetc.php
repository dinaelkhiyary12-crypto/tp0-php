<?php
require_once "../config/database.php";
require_once "../modeles/projet.php";

$db     = (new Database())->connect();
$projet = new Projet($db);

/* ===== AJOUT ===== */
if (isset($_POST['action']) && $_POST['action'] === 'add') {

    $projet->create([
        $_POST['titre'],
        $_POST['type_projet'],
        $_POST['date_debut'],
        $_POST['date_fin'],
        $_POST['description']
    ]);

    header("Location: ../views/authentfication/projeta.php");
    exit;
}

/* ===== SUPPRIMER ===== */
if (isset($_GET['action']) && $_GET['action'] === 'delete') {

    $projet->delete($_GET['id']);
    header("Location: ../views/authentfication/projeta.php");
    exit;
}
