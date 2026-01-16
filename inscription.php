<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_complet = secure($_POST['nom_complet']);
    $email = secure($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $specialite = secure($_POST['specialite']);
    $ville = secure($_POST['ville']);
    $telephone = secure($_POST['telephone']);

    // Validation basique
    if ($password !== $confirm_password) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }

    // Vérifier si l'email existe déjà
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = "Cet email est déjà utilisé.";
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // 1. Insérer l'utilisateur
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmtUser = $pdo->prepare("INSERT INTO users (nom_complet, email, password, role) VALUES (?, ?, ?, 'artisan')");
            $stmtUser->execute([$nom_complet, $email, $hashed_password]);
            $user_id = $pdo->lastInsertId();

            // 2. Insérer les détails de l'artisan
            $stmtArtisan = $pdo->prepare("INSERT INTO artisans (user_id, specialite, ville, telephone, statut) VALUES (?, ?, ?, ?, 'en_attente')");
            $stmtArtisan->execute([$user_id, $specialite, $ville, $telephone]);

            $pdo->commit();

            // Redirection vers la connexion
            echo "<script>alert('Inscription réussie ! Vous pouvez maintenant vous connecter.'); window.location.href='connexion.php';</script>";
            exit();

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Erreur lors de l'inscription : " . $e->getMessage();
        }
    }
}
?>

<div class="container">
    <div class="auth-form">
        <h2 class="text-center">Inscription Artisan</h2>
        <p class="text-center">Rejoignez la communauté "Artisans d'Avenir"</p>

        <?php if (!empty($errors)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
                <?php foreach ($errors as $error): ?>
                    <p>
                        <?= $error ?>
                    </p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="inscription.php" method="POST">
            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="nom_complet" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="confirm_password" required>
            </div>

            <div class="form-group">
                <label>Spécialité (ex: Menuiserie)</label>
                <input type="text" name="specialite" required>
            </div>

            <div class="form-group">
                <label>Ville / Commune</label>
                <input type="text" name="ville" required>
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" required>
            </div>

            <div class="text-center">
                <button type="submit" class="btn">S'inscrire</button>
            </div>

            <p class="text-center" style="margin-top: 15px;">
                Déjà inscrit ? <a href="connexion.php" style="color: var(--primary-color);">Se connecter</a>
            </p>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>