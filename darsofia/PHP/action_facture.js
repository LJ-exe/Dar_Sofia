/* ================= MODIFIER FACTURE ================= */
function modifierFacture(id) {
    fetch(`action_facture.php?action=charger&id=${id}`)
        .then(res => res.json())
        .then(f => {
            factureStatut.value = f.statut;

            document.getElementById('facture-modif').action =
                `action_facture.php?action=modifier&id=${id}`;

            overlayFactureModif.style.display = "block";
            modalFactureModif.style.display = "block";
        });
}

function fermerModifFacture() {
    overlayFactureModif.style.display = "none";
    modalFactureModif.style.display = "none";
}

/* ================= CONSULTER FACTURE ================= */
function consulterFacture(id) {
    fetch(`action_facture.php?action=consulter&id=${id}`)
        .then(res => res.json())
        .then(f => {

            vClientF.textContent = f.client_nom;
            vEmailF.textContent = f.client_email;
            vStatutF.textContent = f.statut_facture;
            vTotalF.textContent = f.total_ttc;

            const tbody = document.getElementById("vProduitsF");
            tbody.innerHTML = "";

            f.produits.forEach(p => {
                tbody.innerHTML += `
                <tr>
                    <td>${p.nom}</td>
                    <td>${p.reference}</td>
                    <td>${p.largeur}x${p.longeur}</td>
                    <td>${p.quantite}</td>
                    <td>${p.prix}</td>
                </tr>`;
            });

            overlayFactureView.style.display = "block";
            modalFactureView.style.display = "block";
        });
}

function fermerConsultFacture() {
    overlayFactureView.style.display = "none";
    modalFactureView.style.display = "none";
}

/* ================= SUPPRIMER FACTURE ================= */
function confirmerSuppressionFacture(id) {
    if (confirm("⚠️ Voulez-vous vraiment supprimer cette facture ?")) {
        window.location = `action_facture.php?action=supprimer&id=${id}`;
    }
    return false;
}
