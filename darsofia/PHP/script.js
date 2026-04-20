
    const menuBtn = document.querySelector('.menu-btn');
    const navMenu = document.querySelector('.nav-menu');

    menuBtn.addEventListener('click', () => {
        navMenu.classList.toggle('active');

        // Change l’icône
        if (navMenu.classList.contains('active')) {
            menuBtn.textContent = '✖';
        } else {
            menuBtn.textContent = '☰';
        }
    });

