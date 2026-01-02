<?php if (isset($_GET['error'])): ?>
    <p style="color:red">Email ou mot de passe incorrect</p>
<?php endif; ?>

<form method="POST" action="../../controllers/authc.php">
    <input type="hidden" name="action" value="login">

    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br>

    <button type="submit">Connexion</button>
</form>
