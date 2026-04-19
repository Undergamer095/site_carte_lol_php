<?php
session_start();

// On vérifie que la requête est un POST et que l'utilisateur est connecté
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['utilisateur_id'])) {
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=login', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $new_pseudo = trim($_POST['new_pseudo']);

        if (!empty($new_pseudo)) {
            $stmt = $pdo->prepare("UPDATE utilisateur SET pseudo = :pseudo WHERE id = :id");
            $stmt->execute([
                'pseudo' => $new_pseudo,
                'id' => $_SESSION['utilisateur_id']
            ]);

            $_SESSION['pseudo'] = $new_pseudo;
            
            header('Location: ../../index.html');
            exit;
        }
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
}

// En cas d'erreur ou d'accès direct, retour au compte
header('Location: ../../account.html');
exit;
?>