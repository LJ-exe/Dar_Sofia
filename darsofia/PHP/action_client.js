/* ================= MODIFIER ================= */
function modifierClient(id) {
    fetch(`action.php?action=charger&id=${id}`)
    .then(res => res.json())
    .then(c => {
        clientId.value = id;
        typeClient.value = c.type;
        nomClient.value = c.nm_rs;
        emailClient.value = c.email;
        telephoneClient.value = c.phone;
        villeClient.value = c.ville;
        adresseClient.value = c.adresse;

        document.getElementById('client-modif').action =
            `action.php?action=modifier&id=${id}`;

        overlayClientModif.style.display = "block";
        modalClientModif.style.display = "block";
    });
}

function fermerModif() {
    overlayClientModif.style.display = "none";
    modalClientModif.style.display = "none";
}

/* ================= CONSULTER ================= */
function consulterClient(id) {
    fetch(`action.php?action=consulter&id=${id}`)
    .then(res => res.json())
    .then(c => {
        vType.textContent = c.type;
        vNom.textContent = c.nm_rs;
        vEmail.textContent = c.email;
        vPhone.textContent = c.phone;
        vVille.textContent = c.ville;
        vAdresse.textContent = c.adresse;

        overlayView.style.display = "block";
        modalView.style.display = "block";
    });
}

function fermerConsultation() {
    overlayView.style.display = "none";
    modalView.style.display = "none";
}

/* ================= SUPPRIMER ================= */
function supprimerClient(id) {
    if (confirm("Supprimer ce client ?")) {
        window.location = `action.php?action=supprimer&id=${id}`;
    }
}
