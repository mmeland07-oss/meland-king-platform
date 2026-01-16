<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
require_login();

$user_id = $_SESSION['user_id'];
$message = '';

// Récupérer les infos actuelles
$stmt = $pdo->prepare("SELECT u.nom_complet, a.* FROM artisans a JOIN users u ON a.user_id = u.id WHERE a.user_id = ?");
$stmt->execute([$user_id]);
$artisan = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $specialite = secure($_POST['specialite']);
    $ville = secure($_POST['ville']);
    $telephone = secure($_POST['telephone']);
    $bio = secure($_POST['bio']);

    // Gestion de l'upload photo
    $photo_profil = $artisan['photo_profil']; // Garder l'ancienne par défaut

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['photo']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $new_filename = "profil_" . $user_id . "_" . time() . "." . $ext;
            $destination = "uploads/" . $new_filename;

            // Créer le dossier s'il n'existe pas
            if (!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }

            if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
                $photo_profil = $new_filename;
            } else {
                $message = "<div style='color:red'>Erreur lors de l'upload de l'image.</div>";
            }
        } else {
            $message = "<div style='color:red'>Format d'image non valide (JPG, PNG, GIF uniquement).</div>";
        }
    }

    // Mise à jour User (Nom complet) - Optionnel si on veut permettre de changer le nom

    // Mise à jour Artisan
    $stmtUpdate = $pdo->prepare("UPDATE artisans SET specialite=?, ville=?, telephone=?, bio=?, photo_profil=? WHERE user_id=?");
    if ($stmtUpdate->execute([$specialite, $ville, $telephone, $bio, $photo_profil, $user_id])) {
        $message = "<div style='color:green; padding:10px; background:#d4edda; margin-bottom:20px;'>Profil mis à jour avec succès !</div>";
        // Rafraîchir les données
        $artisan['specialite'] = $specialite;
        $artisan['ville'] = $ville;
        $artisan['telephone'] = $telephone;
        $artisan['bio'] = $bio;
        $artisan['photo_profil'] = $photo_profil;
    } else {
        $message = "<div style='color:red'>Erreur lors de la mise à jour.</div>";
    }
}
?>

<div class="container">
    <h1>Modifier mon profil</h1>

    <?= $message ?>

    <div class="auth-form" style="max-width: 600px;">
        <form action="profil_edit.php" method="POST" enctype="multipart/form-data">

            <div class="form-group text-center">
                <label>Photo de profil actuelle</label>
                <img src="uploads/<?= htmlspecialchars($artisan['photo_profil']) ?>"
                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 2px solid #ddd; margin: 0 auto; display: block;"
                    onerror="this.src='assets/img/default.jpg'">
                <input type="file" name="photo" style="margin-top: 10px;">
            </div>

            <div class="form-group">
                <label>Spécialité</label>
                <input type="text" name="specialite" value="<?= htmlspecialchars($artisan['specialite']) ?>" required>
            </div>

            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="ville" value="<?= htmlspecialchars($artisan['ville']) ?>" required>
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" value="<?= htmlspecialchars($artisan['telephone']) ?>" required>
            </div>

            <div class="form-group">
                <label>Biographie</label>
                <textarea name="bio" rows="5"><?= htmlspecialchars($artisan['bio']) ?></textarea>
            </div>

            <button type="submit" class="btn">Enregistrer les modifications</button>
            <a href="tableau_de_bord.php" class="btn btn-outline" style="margin-left: 10px;">Retour</a>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>