function ouvrirModalAjout() {
    modalAjout.style.display = "block";
    overlayAjout.style.display = "block";
}
function fermerModalAjout() {
    modalAjout.style.display = "none";
    overlayAjout.style.display = "none";
}


function ajouterLigneDevis() {
    const container = document.getElementById("lignesDevis");

    // Récupérer la première ligne comme modèle
    const ligneModele = container.querySelector(".ligne-devis");

    // Cloner la ligne
    const nouvelleLigne = ligneModele.cloneNode(true);

    // Vider les champs
    nouvelleLigne.querySelectorAll("input").forEach(input => {
        input.value = "";
    });

    nouvelleLigne.querySelectorAll("select").forEach(select => {
        select.selectedIndex = 0;
    });

    // Changer le bouton + en bouton -
    const bouton = nouvelleLigne.querySelector("button");
    bouton.textContent = "−";
    bouton.onclick = () => supprimerLigneDevis(bouton);

    // Ajouter la ligne au container
    container.appendChild(nouvelleLigne);
}

function supprimerLigneDevis(bouton) {
    const ligne = bouton.closest(".ligne-devis");
    ligne.remove();
}

/* ===== MENU MOBILE ADMIN ===== */
(function () {
    const header = document.querySelector('header');
    if (!header) return;

    // 1. Barre top mobile (logo + hamburger), injectée dans body hors du header
    const topbar = document.createElement('div');
    topbar.className = 'admin-topbar';
    topbar.innerHTML = `
        <img class="admin-topbar-logo" src="logo.png" alt="logo">
        <button class="admin-hamburger" id="adminHamburger" aria-label="Menu">&#9776;</button>
    `;
    document.body.insertBefore(topbar, document.body.firstChild);

    // 2. Overlay foncé
    const overlay = document.createElement('div');
    overlay.className = 'admin-nav-overlay';
    document.body.appendChild(overlay);

    const hamburger = document.getElementById('adminHamburger');

    function openMenu() {
        header.classList.add('open');
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function closeMenu() {
        header.classList.remove('open');
        overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    hamburger.addEventListener('click', openMenu);
    overlay.addEventListener('click', closeMenu);

    // Ferme sur clic lien menu
    header.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));

    // Supprime le bouton qui était dans le header (devenu inutile)
    const oldBtn = document.getElementById('adminMenuBtn');
    if (oldBtn) oldBtn.remove();
})();

