<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Connexion à la base 'login'
        $pdo = new PDO('mysql:host=localhost;dbname=login', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        if (!empty($email) && !empty($password)) {
            $stmt = $pdo->prepare("SELECT id, email, mot_de_passe, pseudo FROM utilisateur WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['mot_de_passe'])) {
                // --- SUCCÈS ---
                $_SESSION['utilisateur_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['pseudo'] = $user['pseudo']; 

                header('Location: ../../index.html');
                exit;
            } else {
                // --- ERREUR : Identifiants incorrects ---
                header('Location: ../../login.html?error=1');
                exit;
            }
        } else {
            // --- ERREUR : Champs vides ---
            header('Location: ../../login.html?error=empty');
            exit;
        }
    } catch (PDOException $e) {
        die("Erreur SQL : " . $e->getMessage());
    }
}
?>