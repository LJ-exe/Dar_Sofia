<?php   require_once('session_cookie.php'); ?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="Accueille.css">
    <script src="accuille.js" defer></script>
    <script src="script.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" href="logotitle.png" type="logotitle">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DARSOFIA</title>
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
     <section class="hero">
            <h1>Sublimez votre Intérieur</h1>
            <p>Découvrez notre collection exclusive de carrelages pour sols, murs et extérieurs.</p>
            <button class="btn-hero" onclick="window.location.href='Catalogue.php'">Voir le Catalogue</button>
     </section>
    <!-- SECTION À PROPOS -->
<section class="section about-alt">
  <div class="about-wrapper">

    <!-- TITRE -->
    <h2>À propos de notre entreprise</h2>

    <!-- TEXTE 1 -->
    <p class="about-intro">
      Depuis plusieurs années, notre entreprise accompagne particuliers et professionnels
      dans la réalisation de projets de carrelage haut de gamme, en neuf comme en rénovation.
    </p>

    <!-- IMAGE -->
    <div class="about-image">
      <img src="aproposAccueille.png" alt="Entreprise de carrelage professionnelle">
    </div>

    <!-- TEXTE 2 -->
    <p class="about-text">
      Grâce à une équipe qualifiée et à des matériaux soigneusement sélectionnés,
      nous garantissons un travail précis, durable et conforme aux normes,
      avec une attention particulière portée aux finitions.
    </p>

  </div>
</section>

<!-- SECTION SERVICES -->
<section class="section slider-services" id="sliderSection">
  <h2>Nos domaines d’intervention</h2>

  <div class="slider-container">

    <button class="arrow left">&#10094;</button>

    <div class="slider">
      <div class="slide active" style="background-image:url('cuisineAcceuille.png')">
        <div class="slide-content">
          <h3>Cuisine</h3>
          <p>Carrelage moderne, résistant et facile d’entretien.</p>
        </div>
      </div>

      <div class="slide" style="background-image:url('salledebainAcceuille.png')">
        <div class="slide-content">
          <h3>Salle de bain</h3>
          <p>Solutions étanches et antidérapantes.</p>
        </div>
      </div>

      <div class="slide" style="background-image:url('exterieurAcceuille.png')">
        <div class="slide-content">
          <h3>Extérieur</h3>
          <p>Terrasses et balcons résistants.</p>
        </div>
      </div>

      <div class="slide" style="background-image:url('chambreAcceuille.png')">
        <div class="slide-content">
          <h3>Chambre</h3>
          <p>Ambiance chaleureuse et élégante.</p>
        </div>
      </div>
    </div>

    <button class="arrow right">&#10095;</button>

  </div>
</section>


<section class="section why-us">
  <h2>Pourquoi nous choisir</h2>

  <div class="reasons-grid">
    <div class="reason">
      <i class="fa-solid fa-award"></i>
      <h4>Expertise reconnue</h4>
    </div>

    <div class="reason">
      <i class="fa-solid fa-gem"></i>
      <h4>Qualité premium</h4>
    </div>

    <div class="reason">
      <i class="fa-solid fa-clock"></i>
      <h4>Respect des délais</h4>
    </div>

    <div class="reason">
      <i class="fa-solid fa-user-check"></i>
      <h4>Service personnalisé</h4>
    </div>

    <div class="reason">
      <i class="fa-solid fa-file-invoice-dollar"></i>
      <h4>Devis gratuit</h4>
    </div>

    <div class="reason">
      <i class="fa-solid fa-thumbs-up"></i>
      <h4>Satisfaction garantie</h4>
    </div>
  </div>
</section>
<!-- SECTION NOS SERVICES -->
<section class="section services-home">
  <h2>Nos services</h2>
  <p class="description">
    Nous vous accompagnons à chaque étape de votre projet, de la sélection
    des matériaux à la réalisation finale.
  </p>

  <div class="services-grid-home">

    <!-- SERVICE 1 -->
    <div class="service-card-home">
      <div class="service-image">
        <img src="vente.jpg" alt="Vente de carrelage">
      </div>
      <h3>Vente de carrelage</h3>
      <p>
        Large sélection de carrelages haut de gamme, adaptés à tous les styles
        et à tous les espaces intérieurs et extérieurs.
      </p>
    </div>

    <!-- SERVICE 2 -->
    <div class="service-card-home">
      <div class="service-image">
        <img src="installation.png" alt="Installation de carrelage">
      </div>
      <h3>Installation</h3>
      <p>
        Pose professionnelle réalisée par des experts qualifiés,
        garantissant durabilité, précision et finitions parfaites.
      </p>
    </div>

    <!-- SERVICE 3 -->
    <div class="service-card-home">
      <div class="service-image">
        <img src="design.jpg" alt="Design intérieur">
      </div>
      <h3>Design</h3>
      <p>
        Accompagnement personnalisé pour concevoir des espaces esthétiques,
        modernes et adaptés à vos envies.
      </p>
    </div>

  </div>
</section>

<section class="section flagship-stores">
  <h2>Nottre magasin</h2>

  <div class="store-grid">

    <!-- Store Casablanca -->
    <div class="store-card">
      <div class="store-img" style="background-image: url('mapAccueille.png');"></div>
      <div class="store-info">
        <h3>Casablanca</h3>
        <p>184 Boulevard Ghandi, Casablanca, Morocco 20100</p>
        <p>Adresse : Casablanca, Maroc</p>
        <p>Téléphone : 06 61 44 77 10</p>
      </div>
    </div>

  </div>
</section>

    
    <footer>
        <p>
            &copy;DARSOFIA, Tout droits réserver.
        </p>
    </footer>
</body>
</html>