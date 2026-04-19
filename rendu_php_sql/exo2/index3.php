<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="login.php" method="POST">
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Mot de passe : </label>
        <input type="password" id="password" name="password">
        <button type="submit">Se connecter</button>
    </form>
    <form action="logout.php" method="POST">
        <button type="submit">Se deconnecter</button>
    </form>
</body>
</html>