<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Vérifier l'ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: annuaire.php");
    exit();
}

$id = (int) $_GET['id'];

// Récupérer les infos de l'artisan
$stmt = $pdo->prepare("
    SELECT u.nom_complet, u.email, a.* 
    FROM artisans a 
    JOIN users u ON a.user_id = u.id 
    WHERE a.user_id = ? AND a.statut = 'valide'
");
$stmt->execute([$id]);
$artisan = $stmt->fetch();

if (!$artisan) {
    echo "<div class='container'><p>Artisan introuvable.</p></div>";
    require_once 'includes/footer.php';
    exit();
}

// Récupérer les créations
$stmt2 = $pdo->prepare("SELECT * FROM creations WHERE artisan_id = ? ORDER BY date_ajout DESC");
$stmt2->execute([$id]);
$creations = $stmt2->fetchAll();
?>

<div class="container">
    <div style="display: flex; gap: 30px; flex-wrap: wrap; margin-bottom: 40px;">
        <!-- Infos Droite (Photo) -->
        <div style="flex: 1; min-width: 300px;">
            <img src="uploads/<?= htmlspecialchars($artisan['photo_profil']) ?>" alt="Photo de profil"
                style="width:100%; border-radius: 8px; box-shadow: var(--shadow);"
                onerror="this.src='assets/img/default.jpg'">
        </div>

        <!-- Infos Gauche -->
        <div style="flex: 2; min-width: 300px;">
            <h1>
                <?= htmlspecialchars($artisan['nom_complet']) ?>
            </h1>
            <p style="font-size: 1.2rem; color: var(--primary-color); font-weight: bold; margin-bottom: 10px;">
                <?= htmlspecialchars($artisan['specialite']) ?>
            </p>
            <p><i class="fas fa-map-marker-alt"></i>
                <?= htmlspecialchars($artisan['ville']) ?>
            </p>
            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #ddd;">

            <h3>À propos</h3>
            <p style="margin-bottom: 20px;">
                <?= nl2br(htmlspecialchars($artisan['bio'])) ?>
            </p>

            <h3>Contact</h3>
            <p><i class="fas fa-phone"></i>
                <?= htmlspecialchars($artisan['telephone']) ?>
            </p>
            <!-- Formulaire de contact rapide -->
            <div style="background: #fff; padding: 20px; margin-top: 20px; border-radius: 8px; border: 1px solid #ddd;">
                <h4>Envoyer un message</h4>
                <form action="traitement_contact.php" method="POST">
                    <input type="hidden" name="artisan_id" value="<?= $id ?>">
                    <div class="form-group">
                        <input type="text" name="nom" placeholder="Votre nom" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Votre email" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" rows="3" placeholder="Votre message..." required></textarea>
                    </div>
                    <button type="submit" class="btn">Envoyer</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Galerie -->
    <h2>Créations / Portfolio</h2>
    <?php if (empty($creations)): ?>
        <p>Cet artisan n'a pas encore ajouté de créations.</p>
    <?php else: ?>
        <div class="grid-3">
            <?php foreach ($creations as $creation): ?>
                <div class="card">
                    <img src="uploads/<?= htmlspecialchars($creation['image_path']) ?>" class="card-img"
                        alt="<?= htmlspecialchars($creation['titre']) ?>" onerror="this.src='assets/img/default_creation.jpg'">
                    <div class="card-body">
                        <h4 class="card-title">
                            <?= htmlspecialchars($creation['titre']) ?>
                        </h4>
                        <p class="card-text">
                            <?= htmlspecialchars($creation['description']) ?>
                        </p>
                        <?php if ($creation['prix']): ?>
                            <p style="font-weight: bold; color: var(--primary-color);">Prox :
                                <?= htmlspecialchars($creation['prix']) ?> FCFA
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>