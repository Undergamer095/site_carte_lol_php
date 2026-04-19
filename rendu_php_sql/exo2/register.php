<?php
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=exercice_login', 'root', '');
if($_SERVER['REQUEST_METHOD']=='POST'){
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    if(!empty($email)&&!empty($password)){
        $hashed_password = password_hash($password,PASSWORD_BCRYPT);
        $stmt=$pdo->prepare("INSERT INTO utilisateurs(email,mot_de_passe)VALUES(:email,:mot_de_passe)");
        $stmt->execute([
            'email'=>$email,
            'mot_de_passe'=>$hashed_password
        ]);
        echo "Enregistrement réussi";
        header('Location: index3.php');
    }else{
        "Veuillez remplir tous les champs";
    }
}
?>