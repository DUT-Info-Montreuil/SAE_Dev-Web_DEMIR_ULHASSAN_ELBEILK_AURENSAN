// US11 (Mathis) : filtrage des recettes par durée
const formulaire = document.getElementById('filtre-temps');
const recettes = document.querySelectorAll('.recettes li[data-duree]');

formulaire.addEventListener('submit', function(event) {
    event.preventDefault();

    const duree = Number(document.getElementById('duree').value);

    for (const recette of recettes) {
        recette.hidden = Number(recette.dataset.duree) > duree;
    }
});

formulaire.addEventListener('reset', function() {
    for (const recette of recettes) {
        recette.hidden = false;
    }
});