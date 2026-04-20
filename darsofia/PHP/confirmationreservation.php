<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>/* Style pour la page de confirmation */
body {
    background-color: #f0f7ff; /* Fond bleu très clair et apaisant */
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh; /* Centre la carte verticalement */
    margin: 0;
}

.confirm-container {
    background: #ffffff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    text-align: center;
    max-width: 500px;
    width: 90%;
    border-top: 8px solid #27ae60; /* Barre verte de succès en haut */
}

.success-icon {
    font-size: 80px;
    color: #27ae60;
    margin-bottom: 20px;
    display: inline-block;
}

h1 {
    color: #2c3e50;
    font-size: 1.8rem;
    margin-bottom: 15px;
}

p {
    color: #7f8c8d;
    line-height: 1.6;
    margin-bottom: 30px;
}

/* Style du bouton Retour au catalogue */
.btn-home {
    display: inline-block;
    background-color: #0056b3;
    color: white;
    padding: 12px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 86, 179, 0.3);
}

.btn-home:hover {
    background-color: #003d82;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0, 86, 179, 0.4);
}

/* Animation d'entrée */
.confirm-container {
    animation: fadeInUp 0.6s ease-out;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}</style>
    <title>Confirmation - DARSOFIA</title>
</head>
<body>

<div class="confirm-container">
    <div class="success-icon">
        <i class="fas fa-check-circle"></i>
    </div>

    <h1>Demande de devis confirmée</h1>

    <p>
        Merci ! Votre demande a bien été envoyée.<br>
        Notre équipe analyse votre projet et vous contactera <strong>rapidement</strong> par e-mail ou téléphone.
    </p>

    <a href="Catalogue.php" class="btn-home">
        <i class="fas fa-arrow-left"></i> Retour au catalogue
    </a>
</div>

</body>
</html>