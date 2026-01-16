<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARTISANS D'AVENIR - Valorisons nos talents</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- FontAwesome pour les icônes (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <header>
        <div class="container navbar">
            <div class="logo">
                <a href="index.php"><i class="fas fa-hammer"></i> ARTISANS D'AVENIR</a>
            </div>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="annuaire.php">Annuaire</a></li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <li><a href="admin/dashboard.php">Admin</a></li>
                        <?php else: ?>
                            <li><a href="tableau_de_bord.php">Mon Espace</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php" class="btn">Déconnexion</a></li>
                    <?php else: ?>
                        <li><a href="connexion.php">Connexion</a></li>
                        <li><a href="inscription.php" class="btn">Rejoindre</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>