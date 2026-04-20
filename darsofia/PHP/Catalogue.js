document.addEventListener('DOMContentLoaded', () => {
    // Animation d'apparition des cartes une par une
    const cards = document.querySelectorAll('.card-produit');
    
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.5s ease';
        
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100 * index); // Délai progressif pour chaque carte
    });

    // Optionnel : Message si le panier est cliqué (exemple d'interaction)
    const actionButtons = document.querySelectorAll('.btn-detail');
    actionButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            console.log("Produit sélectionné : " + btn.parentElement.querySelector('h3').innerText);
        });
    });
});