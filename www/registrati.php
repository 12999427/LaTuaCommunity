<?php
    require_once("config/database.php");
    $pdo = getPDO();
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        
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
        Username: <input type="text" id="username">
        <br>
        Email: <input type="email" id="email">
        <br>
        Livello Esperienza:
        <select name="esperienza" id="esperienza">
            <option value="Principiante">Principiante</option>
            <option value="Intermedia">Intermedia</option>
            <option value="Avanzato">Avanzato</option>
            <option value="Esperto">Esperto</option>
        </select>
        <br>
        Password: <input type="password" id="password">
        <br>
        Conferma password: <input type="password" id="password2">
        <br>
        <button id="register">Registrati!</button>
    </div>
</body>