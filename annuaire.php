<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Récupération des filtres
$search = isset($_GET['search']) ? secure($_GET['search']) : '';
$categorie_id = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;

// Construction de la requête SQL
$sql = "SELECT u.nom_complet, a.user_id, a.specialite, a.ville, a.photo_profil 
        FROM artisans a 
        JOIN users u ON a.user_id = u.id 
        WHERE a.statut = 'valide'";

$params = [];

if (!empty($search)) {
    $sql .= " AND (u.nom_complet LIKE :search OR a.specialite LIKE :search OR a.ville LIKE :search)";
    $params[':search'] = "%$search%";
}

// Note: Dans une vraie implémentation, il faudrait lier category_id, mais ici on simplifie en filtrant par nom de spécialité ou en ajoutant une colonne category_id dans la table artisans si nécessaire.
// Pour ce MVP, nous allons assumer que la catégorie est stockée en texte dans 'specialite' ou faire une jointure si on avait une table de liaison.
// Vu la structure simple demandée, on va filtrer 'specialite' si une catégorie est sélectionnée (approximatif) ou on devrait ajouter category_id à la table artisans.
// Pour respecter le schéma simple, filtrons simplement si la catégorie est passée.
// IDÉALEMENT: modifier la table artisans pour avoir category_id. 
// Pour l'instant, on va ignorer le filtre catégorie ID strict et se concentrer sur la recherche textuelle pour garder ça simple comme demandé, ou faire une modif rapide.

if ($categorie_id > 0) {
    // Récupérer le nom de la catégorie
    $stmtCat = $pdo->prepare("SELECT nom FROM categories WHERE id = ?");
    $stmtCat->execute([$categorie_id]);
    $catName = $stmtCat->fetchColumn();
    if ($catName) {
        $sql .= " AND a.specialite LIKE :catName";
        $params[':catName'] = "%$catName%";
    }
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$artisans = $stmt->fetchAll();

// Récupérer les catégories pour le filtre
$cats = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll();
?>

<div class="container">
    <h1>Annuaire des Artisans</h1>

    <!-- Filtres -->
    <div
        style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 30px;">
        <form action="annuaire.php" method="GET" class="search-bar" style="margin:0; width:100%; max-width:100%;">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Rechercher...">
            <select name="categorie">
                <option value="">Toutes les catégories</option>
                <?php foreach ($cats as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $categorie_id == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn">Filtrer</button>
        </form>
    </div>

    <!-- Résultats -->
    <?php if (empty($artisans)): ?>
        <p>Aucun artisan trouvé correspondant à vos critères.</p>
    <?php else: ?>
        <div class="grid-3">
            <?php foreach ($artisans as $artisan): ?>
                <div class="card">
                    <img src="uploads/<?= htmlspecialchars($artisan['photo_profil']) ?>" alt="" class="card-img"
                        onerror="this.src='assets/img/default.jpg'">
                    <div class="card-body">
                        <h3 class="card-title">
                            <?= htmlspecialchars($artisan['nom_complet']) ?>
                        </h3>
                        <p class="card-text">
                            <strong>Spécialité:</strong>
                            <?= htmlspecialchars($artisan['specialite']) ?><br>
                            <strong>Ville:</strong>
                            <?= htmlspecialchars($artisan['ville']) ?>
                        </p>
                        <a href="profil.php?id=<?= $artisan['user_id'] ?>" class="btn btn-outline"
                            style="width:100%; text-align:center;">Voir le profil</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>