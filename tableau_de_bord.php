<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
require_login();

// Vérifier que c'est bien un artisan
if ($_SESSION['role'] !== 'artisan') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupérer les stats
$stmtCreations = $pdo->prepare("SELECT COUNT(*) FROM creations WHERE artisan_id = ?");
$stmtCreations->execute([$user_id]);
$nb_creations = $stmtCreations->fetchColumn();

// Récupérer les messages
$stmtMessages = $pdo->prepare("SELECT * FROM messages WHERE artisan_id = ? ORDER BY date_envoi DESC");
$stmtMessages->execute([$user_id]);
$messages = $stmtMessages->fetchAll();
?>

<div class="container">
    <h1>Tableau de bord</h1>
    <p>Bienvenue, <strong>
            <?= htmlspecialchars($_SESSION['nom_complet']) ?>
        </strong> !</p>

    <!-- Actions Rapides -->
    <div style="display: flex; gap: 20px; margin: 30px 0;">
        <a href="profil_edit.php" class="btn">Modifier mon profil</a>
        <a href="creations_gestion.php" class="btn">Gérer mes créations</a>
        <a href="profil.php?id=<?= $user_id ?>" class="btn btn-outline" target="_blank">Voir mon profil public</a>
    </div>

    <!-- Stats Rapides -->
    <div class="grid-3">
        <div class="card" style="text-align: center; padding: 20px;">
            <h3>
                <?= $nb_creations ?>
            </h3>
            <p>Créations publiées</p>
        </div>
        <div class="card" style="text-align: center; padding: 20px;">
            <h3>
                <?= count($messages) ?>
            </h3>
            <p>Messages reçus</p>
        </div>
    </div>

    <!-- Liste des messages -->
    <h2 style="margin-top: 40px;">Messages reçus</h2>
    <?php if (empty($messages)): ?>
        <p>Aucun message pour le moment.</p>
    <?php else: ?>
        <div style="background: #fff; border-radius: 8px; box-shadow: var(--shadow); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #eee;">
                    <tr>
                        <th style="padding: 10px; text-align: left;">Date</th>
                        <th style="padding: 10px; text-align: left;">De</th>
                        <th style="padding: 10px; text-align: left;">Email</th>
                        <th style="padding: 10px; text-align: left;">Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 10px;">
                                <?= date('d/m/Y H:i', strtotime($msg['date_envoi'])) ?>
                            </td>
                            <td style="padding: 10px;">
                                <?= htmlspecialchars($msg['nom_visiteur']) ?>
                            </td>
                            <td style="padding: 10px;">
                                <?= htmlspecialchars($msg['email_visiteur']) ?>
                            </td>
                            <td style="padding: 10px;">
                                <?= nl2br(htmlspecialchars($msg['message'])) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>