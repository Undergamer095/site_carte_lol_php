<?php
session_start();

// On vérifie que c'est une requête POST et que l'utilisateur est bien connecté
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['utilisateur_id'])) {
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=login', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Suppression de l'utilisateur
        $stmt = $pdo->prepare("DELETE FROM utilisateur WHERE id = :id");
        $stmt->execute(['id' => $_SESSION['utilisateur_id']]);

        // On nettoie et détruit la session car le compte n'existe plus
        session_unset();
        session_destroy();
        header('Location: ../../index.html');
        exit;
        
    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
}

header('Location: ../../account.html');
exit;
?>