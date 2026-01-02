<?php
require_once "../config/database.php";
require_once "../modeles/dev.php";

$db  = (new Database())->connect();
$dev = new Developpeur($db);

/* ===== AJOUT ===== */
if (isset($_POST['action']) && $_POST['action'] === 'add') {

    $dev->create([
        $_POST['nom'],
        $_POST['email'],
        password_hash($_POST['password'], PASSWORD_DEFAULT),
        $_POST['specialite'],
        ""
    ]);

    header("Location: ../views/authentfication/deva.php");
    exit;
}

/* ===== SUPPRIMER ===== */
if (isset($_GET['action']) && $_GET['action'] === 'delete') {

    $dev->delete($_GET['id']);
    header("Location: ../views/authentfication/deva.php");
    exit;
}
