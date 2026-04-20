/* ================= MODIFIER COMMANDE ================= */
function modifierCommande(id) {
    fetch(`action_commande.php?action=charger&id=${id}`)
        .then(res => res.json())
        .then(c => {
            commandeStatut.value = c.statut;

            document.getElementById('commande-modif').action =
                `action_commande.php?action=modifier&id=${id}`;

            overlayCommandeModif.style.display = "block";
            modalCommandeModif.style.display = "block";
        });
}

function fermerModifCommande() {
    overlayCommandeModif.style.display = "none";
    modalCommandeModif.style.display = "none";
}

/* ================= CONSULTER COMMANDE ================= */
function consulterCommande(id) {
    fetch(`action_commande.php?action=consulter&id=${id}`)
        .then(res => res.json())
        .then(c => {

            vClientC.textContent = c.client_nom;
            vEmailC.textContent = c.client_email;
            vStatutC.textContent = c.statut;
            vDateC.textContent = c.date_commande;
            vTotalC.textContent = c.total_ttc;

            const tbody = document.getElementById("vProduitsC");
            tbody.innerHTML = "";

            c.produits.forEach(p => {
                tbody.innerHTML += `
                <tr>
                    <td>${p.nom}</td>
                    <td>${p.reference}</td>
                    <td>${p.largeur}x${p.longeur}</td>
                    <td>${p.quantite}</td>
                    <td>${p.prix}</td>
                </tr>`;
            });

            overlayCommandeView.style.display = "block";
            modalCommandeView.style.display = "block";
        });
}

function fermerConsultCommande() {
    overlayCommandeView.style.display = "none";
    modalCommandeView.style.display = "none";
}

/* ================= SUPPRIMER COMMANDE ================= */
function confirmerSuppressionCommande(id) {
    if (confirm("⚠️ Voulez-vous vraiment supprimer cette commande ?")) {
        window.location = `action_commande.php?action=supprimer&id=${id}`;
    }
    return false;
}
