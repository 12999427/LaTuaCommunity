<?php
    session_start();
    require_once("config/database.php");
    require_once("common/utente.php");
    $errore = null;

    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $pdo = getPDO();
        $email = trim($_POST["email"]) ?? "";
        $password = $_POST["password"] ?? "";
        $password2 = $_POST["password2"] ?? "";
        $username = trim($_POST["username"]) ?? "";
        $livello_esperienza = ($_POST["livello_esperienza"]) ?? "";
        if ($email == "" || $password == "" || $livello_esperienza == "") {
            $errore = "valori nulli non accettati";
        }
        elseif (strlen(trim($password)) < 8) {
            $errore = "password di almeno 8 caratteri";
        }
        elseif( $password != $password2 )
        {
            $errore = "password differenti";
        }
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            if (!is_numeric(Utente::insertOne($pdo, array(null, $username, $email, $hash, $livello_esperienza))))
            {
                $errore = "username o email già in uso o errore del db";
            }
            else{
                header("Location: login.php");
                exit;
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaTuaCommunityPeruzzi - Registrati</title>
    <style>

    </style>
    <script src="script.js"></script>
</head>
<body>
    <?php
    require_once("common/header.php");
    ?>
    <h1>LaTuaCommunityPeruzzi - Registrati</h1>
    <br>
    <form action="" method="POST">
        Username: <input type="text" id="username" name="username">
        <br>
        Email: <input type="email" id="email" name="email">
        <br>
        Livello Esperienza:
        <select id="livello_esperienza" name="livello_esperienza">
            <option value="Principiante">Principiante</option>
            <option value="Intermedia">Intermedia</option>
            <option value="Avanzato">Avanzato</option>
            <option value="Esperto">Esperto</option>
        </select>
        <br>
        Password: <input type="password" id="password" name="password">
        <br>
        Conferma password: <input type="password" id="password2" name="password2">
        <br>
        <button id="register">Registrati!</button>
        <?php if ($errore !== null): ?>
            <p style="color: red;"><?= htmlspecialchars($errore) ?></p>
        <?php endif; ?>
    </form>
</body>