/* ================= MODIFIER PRODUIT ================= */
function modifierProduit(id) {
    fetch(`action_produit.php?action=charger&id=${id}`)
        .then(res => res.json())
        .then(p => {
            document.getElementById('prodNom').value = p.nom;
            document.getElementById('prodMarque').value = p.marque;
            document.getElementById('prodRef').value = p.reference;
            document.getElementById('prodLong').value = p.longeur;
            document.getElementById('prodLarg').value = p.largeur;
            document.getElementById('prodPrix').value = p.prix;
            document.getElementById('prodStatut').value = p.statut;
            document.getElementById('prodDesc').value = p.description;

            document.getElementById('produit-modif').action =
                `action_produit.php?action=modifier&id=${id}`;

            document.getElementById('overlayProduitModif').style.display = 'block';
            document.getElementById('modalProduitModif').style.display = 'block';
        });
}

function fermerModifProduit() {
    document.getElementById('overlayProduitModif').style.display = 'none';
    document.getElementById('modalProduitModif').style.display = 'none';
}

/* ================= CONSULTER PRODUIT ================= */
function consulterProduit(id) {
    fetch(`action_produit.php?action=consulter&id=${id}`)
        .then(res => res.json())
        .then(p => {
            document.getElementById('vNomP').textContent = p.nom;
            document.getElementById('vMarqueP').textContent = p.marque;
            document.getElementById('vRefP').textContent = p.reference;
            document.getElementById('vFormatP').textContent = p.largeur + 'x' + p.longeur;
            document.getElementById('vPrixP').textContent = p.prix + ' dh';
            document.getElementById('vStatutP').textContent = p.statut;
            document.getElementById('vDescP').textContent = p.description;

            document.getElementById('overlayProduitView').style.display = 'block';
            document.getElementById('modalProduitView').style.display = 'block';
        });
}

function fermerConsultProduit() {
    document.getElementById('overlayProduitView').style.display = 'none';
    document.getElementById('modalProduitView').style.display = 'none';
}

/* ================= SUPPRIMER PRODUIT ================= */
function confirmerSuppressionProduit(id) {
    if (confirm("⚠️ Voulez-vous vraiment supprimer ce produit ?")) {
        window.location = `action_produit.php?action=supprimer&id=${id}`;
    }
    return false;
}
