/**
 * Scripts dynamiques et requêtes AJAX pour l'application ITIKA
 */

document.addEventListener("DOMContentLoaded", function () {
    
    // =========================================================================
    // 1. CHARGEMENT DYNAMIQUE DES OPTIONS ET CLASSES (FILTRES EN CASCADE)
    // =========================================================================
    const selectPromotion = document.getElementById("filter_promotion");
    const selectOption = document.getElementById("filter_option");
    const selectClasse = document.getElementById("filter_classe");

    if (selectPromotion) {
        selectPromotion.addEventListener("change", function () {
            const promotionId = this.value;
            
            // Réinitialiser les menus suivants
            selectOption.innerHTML = '<option value="">Chargement...</option>';
            selectClasse.innerHTML = '<option value="">-- Choisir la classe --</option>';

            // Requête AJAX pour récupérer les options liées à cette promotion
            fetch(`../prefet/getOptionsByPromotion/${promotionId}`)
                .then(response => response.json())
                .then(data => {
                    selectOption.innerHTML = '<option value="">-- Choisir l\'option --</option>';
                    data.forEach(opt => {
                        selectOption.innerHTML += `<option value="${opt.id}">${opt.nom_option}</option>`;
                    });
                })
                .catch(error => {
                    console.error("Erreur AJAX:", error);
                    selectOption.innerHTML = '<option value="">Erreur de chargement</option>';
                });
        });
    }

    // =========================================================================
    // 2. ENCODAGE ET CALCULS AUTOMATIQUES DES NOTES EN TEMPS RÉEL
    // =========================================================================
    const inputsNotes = document.querySelectorAll(".input-note");

    inputsNotes.forEach(input => {
        input.addEventListener("input", function () {
            const row = this.closest("tr"); // Récupérer la ligne du tableau concernée
            
            // Récupérer les maxima de la ligne depuis les attributs "data"
            const maxTJ = parseFloat(row.getAttribute("data-max-tj")) || 0;
            const maxEX = parseFloat(row.getAttribute("data-max-ex")) || 0;
            
            // Récupérer les valeurs saisies par le prof/préfet
            let tj1 = parseFloat(row.querySelector(".tj1").value) || 0;
            let ex1 = parseFloat(row.querySelector(".ex1").value) || 0;
            let tj2 = parseFloat(row.querySelector(".tj2").value) || 0;
            let ex2 = parseFloat(row.querySelector(".ex2").value) || 0;

            // --- Bloc de Sécurité : Bloquer si la note dépasse le maximum autorisé ---
            if (this.classList.contains("tj1") || this.classList.contains("tj2")) {
                if (this.value > maxTJ) { alert(`Attention ! La note de TJ ne peut pas dépasser ${maxTJ}`); this.value = ""; return; }
            }
            if (this.classList.contains("ex1") || this.classList.contains("ex2")) {
                if (this.value > maxEX) { alert(`Attention ! La note d'examen ne peut pas dépasser ${maxEX}`); this.value = ""; return; }
            }

            // --- Calculs automatiques à l'écran ---
            let total1 = tj1 + ex1;
            let total2 = tj2 + ex2;
            let totalGeneral = total1 + total2;
            let maxGeneral = (maxTJ * 2) + (maxEX * 2);
            let pourcentage = (totalGeneral / maxGeneral) * 100;

            // Mettre à jour l'affichage dans le tableau en temps réel
            row.querySelector(".total1").textContent = total1;
            row.querySelector(".total2").textContent = total2;
            row.querySelector(".total_general").textContent = totalGeneral;
            row.querySelector(".pourcentage").textContent = pourcentage.toFixed(1) + "%";
        });

        // Enregistrement automatique en Base de données dès que l'utilisateur quitte la case (événement 'blur')
        input.addEventListener("blur", function () {
            const row = this.closest("tr");
            const noteId = row.getAttribute("data-note-id");
            const fieldName = this.name; // Exemple : tj_sem1, ex_sem1
            const value = this.value;

            // Envoyer la note au contrôleur sans recharger la page
            const formData = new FormData();
            formData.append("note_id", noteId);
            formData.append("champ", fieldName);
            formData.append("valeur", value);

            fetch(`../prefet/saveNoteAjax`, {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (!result.success) {
                    alert("Erreur lors de la sauvegarde de la note.");
                }
            });
        });
    });
});