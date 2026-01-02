<?php
session_start();

require_once "../config/database.php";

$db = (new Database())->connect();

/* ===== LOGIN ===== */
if (isset($_POST['action']) && $_POST['action'] === 'login') {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM developpeurs WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user'] = $user;
        header("Location: ../index.php");
        exit;
    } else {
        header("Location: ../views/authentfication/login.php?error=1");
        exit;
    }
}

/* ===== LOGOUT ===== */
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: ../views/authentfication/login.php");
    exit;
}
