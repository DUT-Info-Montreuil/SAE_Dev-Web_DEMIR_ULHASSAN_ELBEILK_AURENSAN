const champ = document.getElementById('nom');
const suggestions = document.getElementById('suggestions');

champ.addEventListener('input', async function () {
    const nom = champ.value.trim();
    suggestions.replaceChildren();
    if (nom === '') {
        return;
    }

    try {
        const url = 'index.php?module=recettes&action=suggestions&nom=' + encodeURIComponent(nom);
        const reponse = await fetch(url);
        if (!reponse.ok) {
            return;
        }
        const titres = await reponse.json();
        // La réponse peut arriver après la saisie d'un autre mot.
        if (champ.value.trim() !== nom) {
            return;
        }
        suggestions.replaceChildren();
        for (const titre of titres) {
            const option = document.createElement('option');
            option.value = titre;
            suggestions.appendChild(option);
        }
    } catch {
        // Si les suggestions sont indisponibles, le formulaire reste utilisable.
    }
});
