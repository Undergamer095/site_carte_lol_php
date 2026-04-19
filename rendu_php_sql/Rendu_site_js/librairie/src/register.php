<?php
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=login', 'root', '');
if($_SERVER['REQUEST_METHOD']=='POST'){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $pseudo = trim($_POST['pseudo']);
    if(!empty($email)&&!empty($password)&&!empty($pseudo)){
        $hashed_password = password_hash($password,PASSWORD_BCRYPT);
        $stmt=$pdo->prepare("INSERT INTO utilisateur(pseudo,email,mot_de_passe)VALUES(:pseudo,:email,:mot_de_passe)");
        $stmt->execute([
            'email'=>$email,
            'mot_de_passe'=>$hashed_password,
            'pseudo'=>$pseudo
        ]);
        $_SESSION['pseudo'] = $pseudo;
        header('Location: ../../index.html'); 
        exit();
    }else{
        "Veuillez remplir tous les champs";
    }
}
?>