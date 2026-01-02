<?php
require_once "../../config/database.php";
require_once "../../modeles/techno.php";

$db   = (new Database())->connect();
$tech = new Technologie($db);
?>

<h2>Technologies</h2>

<form method="POST" action="../../controllers/technoc.php">
    <input type="hidden" name="action" value="add">
    <input name="nom" placeholder="Nom technologie" required>
    <input name="description" placeholder="Description">
    <button>Ajouter</button>
</form>

<hr>

<?php foreach ($tech->all() as $t): ?>
    <?= $t['nom'] ?> -
    <?= $t['description'] ?>

    <a href="../../controllers/technoc.php?action=delete&id=<?= $t['id'] ?>"
       onclick="return confirm('Supprimer ?')">Supprimer</a>
    <br>
<?php endforeach; ?>
