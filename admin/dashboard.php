<?php
// Note: On doit ajuster les chemins car on est dans le dossier /admin
require_once '../config/database.php';
require_once '../includes/functions.php';

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../connexion.php");
    exit();
}

$message = '';

// Actions : Valider / Suspendre / Supprimer Artisan
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    if ($_GET['action'] == 'validate') {
        $pdo->prepare("UPDATE artisans SET statut = 'valide' WHERE user_id = ?")->execute([$id]);
        $message = "Compte validé.";
    } elseif ($_GET['action'] == 'suspend') {
        $pdo->prepare("UPDATE artisans SET statut = 'suspendu' WHERE user_id = ?")->execute([$id]);
        $message = "Compte suspendu.";
    } elseif ($_GET['action'] == 'delete') {
        // Supprimer d'abord de la table users (cascade fera le reste)
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
        $message = "Compte supprimé.";
    }
}

// Actions : Ajouter Catégorie
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_cat'])) {
    $nom = secure($_POST['nom_cat']);
    if (!empty($nom)) {
        try {
            $pdo->prepare("INSERT INTO categories (nom) VALUES (?)")->execute([$nom]);
            $message = "Catégorie ajoutée.";
        } catch (Exception $e) {
            $message = "Erreur : " . $e->getMessage();
        }
    }
}

// Récupérer la liste des artisans
$artisans = $pdo->query("SELECT u.id, u.nom_complet, u.email, a.specialite, a.statut FROM users u JOIN artisans a ON u.id = a.user_id ORDER BY u.created_at DESC")->fetchAll();

// Récupérer les catégories
$categories = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - ARTISANS D'AVENIR</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <header style="background: #333; color: #fff;">
        <div class="container navbar">
            <div class="logo">Admin Panel</div>
            <nav>
                <ul class="nav-links">
                    <li><a href="../index.php" target="_blank" style="color: #fff;">Voir le site</a></li>
                    <li><a href="../logout.php" style="color: #fff;">Déconnexion</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container" style="padding: 40px 15px;">
        <h1>Tableau de bord Administrateur</h1>

        <?php if ($message): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <div style="display: flex; gap: 40px; flex-wrap: wrap;">
            <!-- Gestion Artisans -->
            <div style="flex: 2; min-width: 300px;">
                <h2>Gestion des Artisans</h2>
                <div
                    style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: var(--shadow); overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid #ddd; text-align: left;">
                                <th style="padding: 10px;">Artisan</th>
                                <th style="padding: 10px;">Spécialité</th>
                                <th style="padding: 10px;">Email</th>
                                <th style="padding: 10px;">Statut</th>
                                <th style="padding: 10px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($artisans as $artisan): ?>
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td style="padding: 10px;">
                                        <?= htmlspecialchars($artisan['nom_complet']) ?>
                                    </td>
                                    <td style="padding: 10px;">
                                        <?= htmlspecialchars($artisan['specialite']) ?>
                                    </td>
                                    <td style="padding: 10px;">
                                        <?= htmlspecialchars($artisan['email']) ?>
                                    </td>
                                    <td style="padding: 10px;">
                                        <?php if ($artisan['statut'] == 'valide'): ?>
                                            <span class="badge" style="background:green;">Validé</span>
                                        <?php elseif ($artisan['statut'] == 'suspendu'): ?>
                                            <span class="badge" style="background:red;">Suspendu</span>
                                        <?php else: ?>
                                            <span class="badge" style="background:orange;">En attente</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 10px;">
                                        <?php if ($artisan['statut'] != 'valide'): ?>
                                            <a href="?action=validate&id=<?= $artisan['id'] ?>" style="color: green;"
                                                title="Valider"><i class="fas fa-check"></i></a>
                                        <?php endif; ?>
                                        <?php if ($artisan['statut'] != 'suspendu'): ?>
                                            <a href="?action=suspend&id=<?= $artisan['id'] ?>"
                                                style="color: orange; margin-left:10px;" title="Suspendre"><i
                                                    class="fas fa-ban"></i></a>
                                        <?php endif; ?>
                                        <a href="?action=delete&id=<?= $artisan['id'] ?>"
                                            style="color: red; margin-left:10px;"
                                            onclick="return confirm('Confirmer la suppression ?')" title="Supprimer"><i
                                                class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Gestion Catégories -->
            <div style="flex: 1; min-width: 300px;">
                <h2>Catégories</h2>
                <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: var(--shadow);">
                    <form action="" method="POST" style="display: flex; gap: 10px; margin-bottom: 20px;">
                        <input type="text" name="nom_cat" placeholder="Nouvelle catégorie" required
                            style="flex: 1; padding: 8px;">
                        <button type="submit" name="add_cat" class="btn" style="padding: 8px 15px;">Ajouter</button>
                    </form>
                    <ul>
                        <?php foreach ($categories as $cat): ?>
                            <li
                                style="padding: 8px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between;">
                                <?= htmlspecialchars($cat['nom']) ?>
                                <!-- Suppression non implémentée pour simplifier (requiert gestion FK) -->
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</body>

</html>