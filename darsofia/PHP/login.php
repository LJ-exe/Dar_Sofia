
<?php
session_start();
if ( isset($_POST['login']) && isset($_POST['password']) ) {
if ($_POST['login'] == 'admin' && $_POST['password'] == 'admin') {
    $_SESSION['loggedIN'] = true;
if ( isset($_SESSION['landingURL']) ) {
header('Location: ' . $_SESSION['landingURL']);
}
else {
header('Location: home.php');
}
exit();
}
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="icon" href="logotitle.png" type="logotitle">
    <link rel="stylesheet" href="stylelogin.css">
</head>
<body>

<div class="login-container">
    <form action="login.php" method="post" name="submitStory" id="submitStory">
        <h2>Connexion</h2><br>

        <div class="input-group">
            <label for="login">Login</label>
            <input type="text" id="login" name="login" required>
        </div>

        <div class="input-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit">Se connecter</button>
    </form>
</div>

</body>
</html>
