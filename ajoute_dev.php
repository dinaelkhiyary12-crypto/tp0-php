<form method="POST" action="../../controllers/devc.php">
    <input type="hidden" name="action" value="add">

    <input name="nom" placeholder="Nom" required><br>
    <input name="email" type="email" placeholder="Email" required><br>
    <input name="password" type="password" placeholder="Mot de passe" required><br>
    <input name="specialite" placeholder="Spécialité" required><br>

    <button type="submit">Ajouter</button>
</form>
