<?php
$status = null; // success | error
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $to = "test@gmail.com";
    $subject = "Message depuis le formulaire de contact";

    $message = "Nom : " . $_POST['name'] . "\n";
    $message .= "Email : " . $_POST['email'] . "\n";
    $message .= "Message :\n" . $_POST['message'];

    $headers = "From: " . $_POST['email'] . "\r\n";
    $headers .= "Reply-To: " . $_POST['email'] . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    mail($to, $subject, $message, $headers);
    if (mail($to, $subject, $message, $headers)) {
            $status = "success";
        } else {
            $status = "error";
        }

    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" href="logotitle.png" type="logotitle">
    <link rel="stylesheet" href="contact.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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
   
<main class="contact-container">

    <!-- TITRE -->
    <section class="contact-hero">
        <h1>Contactez-nous</h1>
        <p>
            Une question ou une demande ? Notre équipe vous répond rapidement.
        </p>
    </section>

    <!-- FORMULAIRE SUPPORT (AVANT CONTACT) -->
    <section class="contact-form-section">
        <h2>Envoyer un message</h2>

        <form class="contact-form" method="POST" action="Contact.php">

    <div class="form-group">
        <label for="name">Nom complet</label>
        <input type="text" id="name" name="name" placeholder="Votre nom" required>
    </div>

    <div class="form-group">
        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email" placeholder="Votre email" required>
    </div>

    <div class="form-group">
        <label for="message">Message</label>
        <textarea id="message" name="message" placeholder="Votre message..." required></textarea>
    </div>

    <button type="submit">Envoyer</button>
</form>

    </section>

    <!-- BOX CONTACT -->
    <section class="contact-box">

        <div class="contact-item">
            <i class="fa-solid fa-envelope gmail"></i>
            <h3>Email</h3>
            <p>support@darsofia.ma</p>
        </div>

        <div class="divider"></div>

        <div class="contact-item">
            <i class="fa-brands fa-whatsapp whatsapp"></i>
            <h3>WhatsApp</h3>
            <p>+212 6 61 44 77 10</p>
        </div>

        <div class="divider"></div>

        <div class="contact-item">
    <i class="fa-solid fa-location-dot address"></i>
    <h3>Adresse</h3>
    <p>Casablanca, Maroc</p>
</div>

    </section>
<div id="modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>

        <?php if ($status === "success"): ?>
            <h2 class="success">✅ Message envoyé</h2>
            <p>Votre message a été envoyé avec succès.</p>
        <?php elseif ($status === "error"): ?>
            <h2 class="error">❌ Erreur</h2>
            <p>Une erreur est survenue. Veuillez réessayer.</p>
        <?php endif; ?>

    </div>
</div>

</main>


    <footer>
        <p>
            &copy;DARSOFIA, Tout droits réserver.
        </p>
    </footer>
    <script>document.addEventListener("DOMContentLoaded", () => {
    const status = "<?php echo $status; ?>";
    const modal = document.getElementById("modal");

    if (status === "success" || status === "error") {
        modal.style.display = "flex";
    }

    document.querySelector(".close")?.addEventListener("click", () => {
        modal.style.display = "none";
    });

    window.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.style.display = "none";
        }
    });
});
</script>
</body>
</html>