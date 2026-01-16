<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Récupérer les catégories pour la recherche
$stmt = $pdo->query("SELECT * FROM categories ORDER BY nom");
$categories = $stmt->fetchAll();

// Récupérer les derniers artisans inscrits (limite 3)
$stmt2 = $pdo->query("
    SELECT u.nom_complet, a.user_id, a.specialite, a.ville, a.photo_profil 
    FROM artisans a 
    JOIN users u ON a.user_id = u.id 
    WHERE a.statut = 'valide' 
    ORDER BY u.created_at DESC 
    LIMIT 3
");
$derniers_artisans = $stmt2->fetchAll();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>L'Excellence de l'Artisanat Ivoirien</h1>
        <p>Découvrez, contactez et valorisez les jeunes talents qui façonnent l'avenir. <br>Trouvez l'artisan idéal pour
            vos projets uniques.</p>

        <form action="annuaire.php" method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Que recherchez-vous ? (ex: Table, Robe...)">
            <select name="categorie">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn">Rechercher</button>
        </form>
    </div>
</section>

<!-- Section Comment ça marche -->
<section class="features-section">
    <div class="container">
        <h2 style="font-size: 2rem; margin-bottom: 10px;">Comment ça marche ?</h2>
        <p class="text-secondary">Une plateforme simple pour connecter talents et besoins.</p>

        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-search"></i></div>
                <h3 class="feature-title">1. Recherchez</h3>
                <p>Parcourez notre annuaire par catégorie ou par ville pour trouver l'artisan qui correspond à vos
                    besoins.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-images"></i></div>
                <h3 class="feature-title">2. Découvrez</h3>
                <p>Consultez les profils détaillés, les photos des créations et les avis pour faire le meilleur choix.
                </p>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-handshake"></i></div>
                <h3 class="feature-title">3. Contactez</h3>
                <p>Entrez en contact direct avec l'artisan via notre formulaire pour discuter de votre projet.</p>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 30px;">
        <h2>Artisans à la Une</h2>
        <a href="annuaire.php" class="btn btn-outline">Voir tout l'annuaire <i class="fas fa-arrow-right"></i></a>
    </div>

    <?php if (empty($derniers_artisans)): ?>
        <p class="text-center">Aucun artisan n'est encore inscrit. Soyez le premier !</p>
        <div class="text-center" style="margin-top: 20px;">
            <a href="inscription.php" class="btn">Je suis artisan</a>
        <?php else: ?>
            <div class="grid-3">
                <?php foreach ($derniers_artisans as $artisan): ?>
                    <div class="card">
                        <img src="uploads/<?= htmlspecialchars($artisan['photo_profil']) ?>"
                            alt="Photo de <?= htmlspecialchars($artisan['nom_complet']) ?>" class="card-img"
                            onerror="this.src='assets/img/default.jpg'">
                        <div class="card-body">
                            <h3 class="card-title">
                                <?= htmlspecialchars($artisan['nom_complet']) ?>
                            </h3>
                            <p class="card-text">
                                <i class="fas fa-tools"></i> <strong>Spécialité:</strong>
                                <?= htmlspecialchars($artisan['specialite']) ?><br>
                                <i class="fas fa-map-marker-alt"></i> <strong>Ville:</strong>
                                <?= htmlspecialchars($artisan['ville']) ?>
                            </p>
                            <a href="profil.php?id=<?= $artisan['user_id'] ?>" class="btn btn-outline"
                                style="width:100%; text-align:center;">Voir le profil</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="text-center" style="margin-top: 40px;">
            <a href="annuaire.php" class="btn">Voir tous les artisans</a>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>