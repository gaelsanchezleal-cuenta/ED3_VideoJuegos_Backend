document.addEventListener('DOMContentLoaded', () => {
    const userFilter = document.getElementById('filter-carreras');
    const userCards = document.querySelectorAll('.carrera-card');

    if (userFilter) {
        userFilter.addEventListener('input', () => {
            const query = userFilter.value.trim().toLocaleLowerCase();
            userCards.forEach((card) => {
                const name = (card.getAttribute('data-nombre') || '').toLocaleLowerCase();
                card.hidden = !name.includes(query);
            });
        });
    }

    document.querySelectorAll('.btn-carrera-info').forEach((button) => {
        button.addEventListener('click', () => {
            const name = button.getAttribute('data-carrera') || '';
            alert(`Usuario: ${name}`);
        });
    });

    const searchInput = document.getElementById('videogame-search');
    const gameCards = Array.from(document.querySelectorAll('[data-videogame-card]'));
    const resultCount = document.getElementById('catalog-count');
    const noResults = document.getElementById('catalog-no-results');

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLocaleLowerCase();
            let visibleCount = 0;

            gameCards.forEach((card) => {
                const matches = card.dataset.search.includes(query);
                card.hidden = !matches;
                if (matches) visibleCount += 1;
            });

            if (resultCount) resultCount.textContent = String(visibleCount);
            if (noResults) noResults.hidden = visibleCount !== 0;
        });
    }

    const loginForm = document.getElementById('login-form');
    const loginAlert = document.getElementById('login-alert');

    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const userType = document.getElementById('userType').value;
            const username = document.getElementById('username').value;

            const alert = document.createElement('div');
            alert.className = 'alert alert-info mb-0';
            alert.setAttribute('role', 'status');
            alert.textContent = `El acceso de ${username} al portal ${userType} requiere el formulario de inicio de sesión.`;
            loginAlert.replaceChildren(alert);
            loginForm.reset();
        });
    }

    const contactForm = document.getElementById('contact-form');
    const contactFeedback = document.getElementById('contact-feedback');

    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = document.getElementById('contactEmail').value;
            
            contactFeedback.classList.remove('display-none');
            contactFeedback.textContent = `Gracias por comunicarte. Responderemos a ${email} a la brevedad.`;
            
            contactForm.reset();
            setTimeout(() => {
                contactFeedback.classList.add('display-none');
            }, 6000);
        });
    }
});