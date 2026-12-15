// US13 (Mathis) : ajout et suppression des champs d'ingrédients
const ingredients = document.getElementById('ingredients');
const modeleIngredient = ingredients.firstElementChild.cloneNode(true);
let indice = 1;

document.getElementById('ajouter-ingredient').addEventListener('click', function() {
    const ligne = modeleIngredient.cloneNode(true);

    for (const champ of ligne.querySelectorAll('input, select')) {
        champ.name = champ.name.replace('[0]', '[' + indice + ']');
    }

    ingredients.appendChild(ligne);
    indice++;
});

ingredients.addEventListener('click', function(event) {
    if (event.target.classList.contains('supprimer-ingredient')) {
        if (ingredients.children.length > 1) {
            event.target.closest('.ingredient').remove();
        }
    }
});