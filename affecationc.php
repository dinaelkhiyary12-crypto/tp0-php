<?php
require_once "../config/database.php";
require_once "../modeles/affectation.php";

$db = (new Database())->connect();
$aff = new Affectation($db);

/* ===== AJOUT ===== */
if (isset($_POST['action']) && $_POST['action'] === 'add') {

    $aff->create(
        $_POST['developpeur_id'],
        $_POST['projet_id'],
        $_POST['role']
    );

    header("Location: ../views/authentfication/affectations.php");
    exit;
}

/* ===== MODIFIER ===== */
if (isset($_POST['action']) && $_POST['action'] === 'update') {

    $aff->update(
        $_POST['id'],
        $_POST['developpeur_id'],
        $_POST['projet_id'],
        $_POST['role']
    );

    header("Location: ../views/authentfication/affectations.php");
    exit;
}

/* ===== SUPPRIMER ===== */
if (isset($_GET['action']) && $_GET['action'] === 'delete') {

    $aff->delete($_GET['id']);
    header("Location: ../views/authentfication/affectations.php");
    exit;
}
