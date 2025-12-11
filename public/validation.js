// public/validation.js → Version ALERT simple et efficace
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('form');

    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            let erreurs = [];

            // Vérification de tous les champs requis
            form.querySelectorAll('input[required], textarea[required]').forEach(input => {
                if (!input.value.trim()) {
                    const label = input.previousElementSibling?.textContent || input.name;
                    erreurs.push(`• ${label.replace(':', '')} est obligatoire`);
                }
            });

            // Longueur minimale générique pour champs texte
            form.querySelectorAll('input[type="text"]').forEach(input => {
                const v = input.value.trim();
                if (v && v.length < 2) {
                    const label = input.previousElementSibling?.textContent || input.name;
                    erreurs.push(`• ${label.replace(':', '')} doit contenir au moins 2 caractères`);
                }
            });

            // Spécifique Articles: contenu minimum
            const contenu = form.querySelector('textarea[name="contenu"]');
            if (contenu) {
                const v = contenu.value.trim();
                if (v && v.length < 10) {
                    erreurs.push('• Le contenu de l\'article doit contenir au moins 10 caractères');
                }
            }

            // Vérification URL
            form.querySelectorAll('input[type="url"]').forEach(input => {
                if (input.value.trim() && !isValidUrl(input.value.trim())) {
                    erreurs.push('• Le lien vers la page magasin n\'est pas valide (ex: https://...)');
                }
            });

            // Vérification réduction 0–100
            const reduction = form.querySelector('input[name="reduction"]');
            if (reduction) {
                const val = parseInt(reduction.value);
                if (reduction.value !== '' && (isNaN(val) || val < 0 || val > 100)) {
                    erreurs.push('• La réduction doit être entre 0 et 100 %');
                }
            }

            // S'il y a des erreurs → on affiche un seul alert()
            if (erreurs.length > 0) {
                e.preventDefault();
                alert("Erreurs dans le formulaire :\n\n" + erreurs.join("\n") + "\n\nVeuillez corriger avant de valider.");
            }
        });
    });

    function isValidUrl(str) {
        try { new URL(str); return true; }
        catch { return false; }
    }
});