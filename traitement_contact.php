<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $artisan_id = (int) $_POST['artisan_id'];
    $nom = secure($_POST['nom']);
    $email = secure($_POST['email']);
    $message = secure($_POST['message']);

    if (!empty($artisan_id) && !empty($nom) && !empty($email) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO messages (artisan_id, nom_visiteur, email_visiteur, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$artisan_id, $nom, $email, $message])) {
            echo "<script>alert('Message envoyé avec succès !'); window.location.href='profil.php?id=$artisan_id';</script>";
        } else {
            echo "<script>alert('Erreur lors de l\'envoi.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Veuillez remplir tous les champs.'); window.history.back();</script>";
    }
}
?>