<form method="POST" action="../../controllers/projetc.php">
    <input type="hidden" name="action" value="add">

    <input name="titre" placeholder="Titre" required><br>
    <input name="type_projet" placeholder="Type projet" required><br>
    <input type="date" name="date_debut" required><br>
    <input type="date" name="date_fin" required><br>
    <textarea name="description" placeholder="Description"></textarea><br>

    <button type="submit">Ajouter</button>
</form>
