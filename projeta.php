<?php
require_once "../../config/database.php";
require_once "../../modeles/projet.php";

$db     = (new Database())->connect();
$projet = new Projet($db);
?>

<h2>Projets</h2>

<a href="ajoute_projet.php">Ajouter projet</a><br><br>

<?php foreach ($projet->all() as $p): ?>
    <b><?= $p['titre'] ?></b> |
    <?= $p['type_projet'] ?> |
    <?= $p['date_debut'] ?> → <?= $p['date_fin'] ?>

    <a href="../../controllers/projetc.php?action=delete&id=<?= $p['id'] ?>"
       onclick="return confirm('Supprimer ?')">Supprimer</a>
    <br>
<?php endforeach; ?>
