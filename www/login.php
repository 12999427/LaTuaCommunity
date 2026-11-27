<?php
    session_start();
    require_once("config/database.php");
    require_once("common/utente.php");

    if (isset($_SESSION["id_utente"])) {
        header("Location: index.php");
        exit;
    }

    $errore = null;

    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $pdo = getPDO();
        if (trim($_POST["username"]) != "" && trim($_POST["password"]) != "")
        {
            $u = Utente::getByUsername($pdo, $_POST["username"]);
            if ($u != null && password_verify($_POST["password"], $u->password))
            {
                session_regenerate_id(true);
                $_SESSION["id_utente"] = $u->id_utente;
                $_SESSION["username"] = $u->username;

                header("Location: index.php");
                exit;
            }
            else
            {
                $errore = "Username o password scorretti";    
            }
        } else {
            $errore = "inserisci sia username che password!";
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
        Password: <input type="password" id="password" name="password">
        <br>
        <button id="register">Accedi!</button>
        <?php if ($errore !== null): ?>
            <p style="color: red;"><?= htmlspecialchars($errore) ?></p>
        <?php endif; ?>
    </form>
</body>
</html>