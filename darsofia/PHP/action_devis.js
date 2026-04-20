/* ================= MODIFIER DEVIS ================= */
function modifierDevis(id) {
    fetch(`action_devis.php?action=charger&id=${id}`)
        .then(res => res.json())
        .then(d => {

            devisStatut.value = d.statut;
            devisTva.value = d.tva;
            devisRemise.value = d.remise;

            const container = document.getElementById("lignesDevisModif");
            container.innerHTML = "";

            d.produits.forEach(p => {
                container.innerHTML += `
                <div class="ligne-devis">
                    <select name="carrelage_id[]">
                        <option value="${p.carrelage_id}" selected>${p.nom}</option>
                    </select>
                    <input type="number" name="quantite[]" value="${p.quantite}">
                    <button type="button" onclick="this.parentElement.remove()">−</button>
                </div>`;
            });

            document.getElementById("devis-modif").action =
                `action_devis.php?action=modifier&id=${id}`;

            overlayDevisModif.style.display = "block";
            modalDevisModif.style.display = "block";
        });
}

function ajouterProduitModif() {
    document.getElementById("lignesDevisModif").innerHTML += `
    <div class="ligne-devis">
        <select name="carrelage_id[]">
            ${window.listeProduits}
        </select>
        <input type="number" name="quantite[]" value="1">
        <button type="button" onclick="this.parentElement.remove()">−</button>
    </div>`;
}

function fermerModifDevis() {
    overlayDevisModif.style.display = "none";
    modalDevisModif.style.display = "none";
}

/* ================= CONSULTER ================= */
function consulterDevis(id) {
    window.open(`devis-view.php?id=${id}`, '_blank');
}

function fermerConsultDevis() {
    overlayDevisView.style.display = "none";
    modalDevisView.style.display = "none";
}

/* ================= SUPPRIMER DEVIS ================= */
function confirmerSuppressionDevis(id) {
    if (!confirm("Supprimer ce devis ?")) return false;
    window.location.href = `action_devis.php?action=supprimer&id=${id}`;
    return false;
}
