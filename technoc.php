<?php
require_once "../config/database.php";
require_once "../modeles/techno.php";

$db   = (new Database())->connect();
$tech = new Technologie($db);

/* ===== AJOUT ===== */
if (isset($_POST['action']) && $_POST['action'] === 'add') {

    $tech->create($_POST['nom'], $_POST['description']);
    header("Location: ../views/authentfication/technologie.php");
    exit;
}

/* ===== SUPPRIMER ===== */
if (isset($_GET['action']) && $_GET['action'] === 'delete') {

    $tech->delete($_GET['id']);
    header("Location: ../views/authentfication/technologie.php");
    exit;
}
