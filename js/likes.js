// US14 (Mathis) : actualisation du compteur et du bouton
function actualiserLike(recette, donnees) {
    recette.querySelector('.compteur-likes').textContent =
        donnees.nombreLikes + ' like(s)';

    const bouton = recette.querySelector('.bouton-like');

    if (bouton) {
        bouton.textContent = donnees.aDejaLike
            ? '♥ Retirer mon like'
            : "♡ J'aime";

        bouton.classList.toggle('actif', donnees.aDejaLike);

        bouton.title = donnees.aDejaLike
            ? 'Retirer mon like'
            : "J'aime";

        bouton.setAttribute('aria-label', bouton.title);

        bouton.form.action = donnees.aDejaLike
            ? 'index.php?module=recettes&action=supprimerLike'
            : 'index.php?module=recettes&action=ajouterLike';

        bouton.disabled = false;
    }
}


// US14 (Mathis) : récupération des likes
async function afficherLikes() {
    const recettes = document.querySelectorAll('.likes');

    for (const recette of recettes) {
        const id = recette.dataset.id;

        try {
            const reponse = await fetch(
                'index.php?module=recettes&action=consulterLikes&id=' + id,
                { cache: 'no-store' }
            );

            if (!reponse.ok) {
                throw new Error('Impossible de récupérer les likes.');
            }

            const donnees = await reponse.json();

            actualiserLike(recette, donnees);

        } catch (erreur) {
            recette.querySelector('.compteur-likes').textContent =
                'Likes indisponibles';

            console.error(erreur);
        }
    }
}


// US14 (Mathis) : modification du like sans recharger la page
function gererLikes() {
    const boutons = document.querySelectorAll('.bouton-like');

    for (const bouton of boutons) {
        const formulaire = bouton.form;
        const recette = bouton.closest('.likes');

        formulaire.addEventListener('submit', async function(event) {
            event.preventDefault();

            if (bouton.disabled) {
                return;
            }

            bouton.disabled = true;

            try {
                const reponse = await fetch(formulaire.action, {
                    method: 'POST',
                    body: new FormData(formulaire)
                });

                if (!reponse.ok) {
                    throw new Error('Impossible de modifier le like.');
                }

                const donnees = await reponse.json();

                actualiserLike(recette, donnees);

            } catch (erreur) {
                console.error(erreur);
                alert('Impossible de modifier le like.');
            } finally {
                bouton.disabled = false;
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    gererLikes();
    afficherLikes();
});