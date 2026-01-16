document.addEventListener('DOMContentLoaded', function() {
    console.log("ARTISANS D'AVENIR - Chargé avec succès");

    // Confirmation avant suppression (si applicable)
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                e.preventDefault();
            }
        });
    });
});
