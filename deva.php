<?php
require_once "../../config/database.php";
require_once "../../modeles/dev.php";

$db  = (new Database())->connect();
$dev = new Developpeur($db);
?>

<h2>Développeurs</h2>

<a href="ajoute_dev.php">Ajouter</a><br><br>

<?php foreach ($dev->all() as $d): ?>
    <?= $d['nom'] ?> -
    <?= $d['email'] ?> -
    <?= $d['specialite'] ?>

    <a href="details_dev.php?id=<?= $d['id'] ?>">Détails</a>
    <a href="../../controllers/devc.php?action=delete&id=<?= $d['id'] ?>"
       onclick="return confirm('Supprimer ?')">Supprimer</a>
    <br>
<?php endforeach; ?>
