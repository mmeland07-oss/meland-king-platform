<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
require_login();

$user_id = $_SESSION['user_id'];
$message = '';

// Ajout d'une création
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_creation'])) {
    $titre = secure($_POST['titre']);
    $description = secure($_POST['description']);
    $prix = !empty($_POST['prix']) ? floatval($_POST['prix']) : null;

    // Upload image
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $new_filename = "creation_" . $user_id . "_" . time() . "." . $ext;
            $destination = "uploads/" . $new_filename;

            if (!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $stmtInsert = $pdo->prepare("INSERT INTO creations (artisan_id, titre, description, prix, image_path) VALUES (?, ?, ?, ?, ?)");
                if ($stmtInsert->execute([$user_id, $titre, $description, $prix, $new_filename])) {
                    $message = "<div style='color:green'>Création ajoutée avec succès !</div>";
                }
            } else {
                $message = "<div style='color:red'>Erreur upload image.</div>";
            }
        } else {
            $message = "<div style='color:red'>Format invalide.</div>";
        }
    } else {
        $message = "<div style='color:red'>Image obligatoire.</div>";
    }
}

// Suppression d'une création
if (isset($_GET['delete'])) {
    $id_creation = (int) $_GET['delete'];
    // Vérifier que la création appartient bien à l'utilisateur
    $stmtCheck = $pdo->prepare("SELECT image_path FROM creations WHERE id = ? AND artisan_id = ?");
    $stmtCheck->execute([$id_creation, $user_id]);
    $creation = $stmtCheck->fetch();

    if ($creation) {
        // Supprimer l'image du disque si possible
        if (file_exists("uploads/" . $creation['image_path'])) {
            unlink("uploads/" . $creation['image_path']);
        }

        $stmtDelete = $pdo->prepare("DELETE FROM creations WHERE id = ?");
        $stmtDelete->execute([$id_creation]);
        $message = "<div style='color:green'>Création supprimée.</div>";
    }
}

// Récupérer les créations
$stmtList = $pdo->prepare("SELECT * FROM creations WHERE artisan_id = ? ORDER BY date_ajout DESC");
$stmtList->execute([$user_id]);
$creations = $stmtList->fetchAll();
?>

<div class="container">
    <h1>Gérer mes créations</h1>

    <?= $message ?>

    <!-- Formulaire d'ajout -->
    <div style="background:#fff; padding:20px; border-radius:8px; box-shadow:var(--shadow); margin-bottom:40px;">
        <h3>Ajouter une nouvelle création</h3>
        <form action="creations_gestion.php" method="POST" enctype="multipart/form-data">
            <div style="display:flex; gap:20px; flex-wrap:wrap;">
                <div style="flex:1; min-width:300px;">
                    <div class="form-group">
                        <label>Titre</label>
                        <input type="text" name="titre" required>
                    </div>
                    <div class="form-group">
                        <label>Prix (FCFA) - Optionnel</label>
                        <input type="number" name="prix">
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image" required>
                    </div>
                </div>
                <div style="flex:1; min-width:300px;">
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="5" required></textarea>
                    </div>
                    <button type="submit" name="add_creation" class="btn">Ajouter au portfolio</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Liste -->
    <h3>Mes créations existantes</h3>
    <div class="grid-3">
        <?php foreach ($creations as $creation): ?>
            <div class="card">
                <img src="uploads/<?= htmlspecialchars($creation['image_path']) ?>" class="card-img" alt="">
                <div class="card-body">
                    <h4>
                        <?= htmlspecialchars($creation['titre']) ?>
                    </h4>
                    <p>
                        <?= htmlspecialchars($creation['description']) ?>
                    </p>
                    <p><strong>
                            <?= htmlspecialchars($creation['prix']) ?> FCFA
                        </strong></p>
                    <a href="creations_gestion.php?delete=<?= $creation['id'] ?>" class="btn-delete"
                        style="color:red; text-decoration:underline;">Supprimer</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="margin-top: 20px;">
        <a href="tableau_de_bord.php" class="btn btn-outline">Retour au tableau de bord</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>