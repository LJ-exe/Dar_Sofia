<?php
session_start();
require_once __DIR__ . '/db.php';
$conn = db_mysqli();

$message = "";

/* ================= TRAITEMENT FORM ================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* ========= CONNEXION ========= */
    if (isset($_POST['action']) && $_POST['action'] === "login") {

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $sql = "SELECT * FROM client WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $client = $stmt->get_result()->fetch_assoc();

        if ($client && !empty($client['mdp']) && password_verify($password, $client['mdp'])) {
            $_SESSION['client_id'] = $client['id'];
            header("Location: Profil.php");
            exit;
        } else {
            $message = "Email ou mot de passe incorrect";
        }
    }

    /* ========= INSCRIPTION ========= */
    if (isset($_POST['action']) && $_POST['action'] === "signup") {

        if ($_POST['password'] !== $_POST['confirm_password']) {
            $message = "Les mots de passe ne correspondent pas";
        } else {

            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $sql = "INSERT INTO client (type, nm_rs, email, phone, ville, adresse, mdp)
                    VALUES ('particulier', ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "ssssss",
                $_POST['nm_rs'],
                $_POST['email'],
                $_POST['phone'],
                $_POST['ville'],
                $_POST['adresse'],
                $password
            );

            if ($stmt->execute()) {
                $message = "Compte créé avec succès. Connectez-vous.";
            } else {
                $message = "Erreur lors de la création du compte";
            }
        }
    }
}


if ( isset($_POST['email']) && isset($_POST['password']) ) {
if ($_POST['email'] == 'admin@admin' && $_POST['password'] == 'admin') {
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="login-signup.css">
<script src="script.js" defer></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <title>DARSOFIA -Contact</title>
</head>
<body>
    <header>
        <div class="menu">
            <button class="menu-btn" aria-label="Ouvrir le menu">☰</button>
            <nav class="nav-menu">
                <ul>
                    <li><a href="Acceuille.php">Accueil</a></li>
                    <li><a href="Catalogue.php">Catalogue</a></li>
                    <li><a href="DmDevis.php">Demande de devis</a></li>
                    <li><a href="Contact.php">Support</a></li>
                    <li><a href="Profil.php">Profil</a></li>
                </ul>
            </nav>
        </div>
        <div class="logo"><a href="Acceuille.php"><img src="logo.png" alt="logo"></a></div>
        <div class="nav-droite">
            <a href="Profil.php"><img src="iconProfil.jpg" alt="Profil"></a>
            <a href="Panier.php"><img src="iconPanier.jpg" alt="Panier"></a>
        </div>
    </header>
<body>

<div class="auth-box">

    <div class="tabs">
        <button id="btnLogin" class="active">Connexion</button>
        <button id="btnSignup">Inscription</button>
    </div>

    <?php if($message): ?>
        <p class="msg"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- ================= CONNEXION ================= -->
    <form class="form active" id="login" method="POST">
        <input type="hidden" name="action" value="login">

        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>

        <button type="submit">Se connecter</button>
    </form>

    <!-- ================= INSCRIPTION ================= -->
    <form class="form" id="signup" method="POST">
        <input type="hidden" name="action" value="signup">

        <input type="text" name="nm_rs" placeholder="Nom / Raison sociale" required>
        <input type="text" name="phone" placeholder="Téléphone" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="ville" placeholder="Ville" required>
        <input type="text" name="adresse" placeholder="Adresse" required>

        <input type="password" name="password" placeholder="Mot de passe" required>
        <input type="password" name="confirm_password" placeholder="Confirmer mot de passe" required>

        <button type="submit">Créer le compte</button>
    </form>

</div>

<script>
const btnLogin = document.getElementById("btnLogin");
const btnSignup = document.getElementById("btnSignup");
const login = document.getElementById("login");
const signup = document.getElementById("signup");

btnLogin.onclick = () => {
    btnLogin.classList.add("active");
    btnSignup.classList.remove("active");
    login.classList.add("active");
    signup.classList.remove("active");
};

btnSignup.onclick = () => {
    btnSignup.classList.add("active");
    btnLogin.classList.remove("active");
    signup.classList.add("active");
    login.classList.remove("active");
};
</script>
<footer>
        <p>
            &copy;DARSOFIA, Tout droits réserver.
        </p>
    </footer>
</body>
</html>
