<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: views/authentfication/login.php");
    exit;
}
?>

<h2>hello<?= $_SESSION['user']['nom'] ?></h2>

<a href="views/authentfication/deva.php">Développeurs</a><br>
<a href="views/authentfication/projeta.php">Projets</a><br>
<a href="views/authentfication/technologie.php">Technologies</a><br>
<a href="views/authentfication/affectation.php">Affectations</a><br>

<a href="controllers/authc.php?action=logout">Logout</a>
