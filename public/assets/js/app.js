// JavaScript de Reviweo : filtrage dynamique + likes en AJAX
document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    // ---- 1. Filtrage dynamique de la liste (sans recharger la page)
    const form = document.getElementById('filter-form');
    const liste = document.getElementById('critiques-list');

    if (form && liste) {
        let minuteur;
        const rafraichir = async () => {
            const params = new URLSearchParams(new FormData(form));
            const reponse = await fetch(form.dataset.endpoint + '?' + params);
            if (reponse.ok) {
                liste.innerHTML = await reponse.text();
            }
        };
        // "debounce" : on attend 250 ms après la dernière frappe
        form.addEventListener('input', () => {
            clearTimeout(minuteur);
            minuteur = setTimeout(rafraichir, 250);
        });
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            rafraichir();
        });
    }

    // ---- 2. Like / unlike en AJAX (délégation d'événement : marche aussi
    //         sur les cartes ajoutées dynamiquement par le filtrage)
    document.addEventListener('click', async (e) => {
        const bouton = e.target.closest('.btn-like');
        if (!bouton) return;
        e.preventDefault();

        if (bouton.dataset.login) { // visiteur non connecté
            window.location.href = bouton.dataset.login;
            return;
        }

        const reponse = await fetch(bouton.dataset.url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-Token': csrf,
            },
            body: 'id=' + encodeURIComponent(bouton.dataset.id),
        });
        if (!reponse.ok) return;

        const data = await reponse.json();
        bouton.classList.toggle('btn-danger', data.liked);
        bouton.classList.toggle('btn-outline-danger', !data.liked);
        bouton.querySelector('.count').textContent = data.count;
    });
});
