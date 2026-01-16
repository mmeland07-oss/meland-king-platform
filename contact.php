<?php
require_once 'includes/header.php';
?>

<div class="container">
    <h1>Nous Contacter</h1>
    <p>Vous avez une question sur la plateforme ou souhaitez signaler un problème ?</p>

    <div class="grid-3">
        <div style="flex: 1;">
            <div style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: var(--shadow);">
                <form>
                    <div class="form-group">
                        <label>Votre Nom</label>
                        <input type="text" required>
                    </div>
                    <div class="form-group">
                        <label>Votre Email</label>
                        <input type="email" required>
                    </div>
                    <div class="form-group">
                        <label>Sujet</label>
                        <input type="text" required>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea rows="5" required></textarea>
                    </div>
                    <button type="button" class="btn"
                        onclick="alert('Merci pour votre message ! (Simulation)');">Envoyer le message</button>
                </form>
            </div>
        </div>

        <div style="flex: 1;">
            <div
                style="background: var(--secondary-color); color: #fff; padding: 30px; border-radius: 8px; box-shadow: var(--shadow);">
                <h3>Nos Coordonnées</h3>
                <p style="margin-bottom: 20px;">N'hésitez pas à passer nous voir ou à nous appeler.</p>

                <p><i class="fas fa-map-marker-alt"></i> Abidjan, Côte d'Ivoire</p>
                <p><i class="fas fa-envelope"></i> contact@artisansavenir.ci</p>
                <p><i class="fas fa-phone"></i> +225 01 02 03 04 05</p>

                <h3 style="margin-top: 30px;">Horaires</h3>
                <p>Lundi - Vendredi : 08h00 - 18h00</p>
                <p>Samedi : 09h00 - 13h00</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>