<?php
    /*function e ($string)
    {
        return htmlspecialchars($string);
    }*/

    function nullSeVuoto($val) {
        return ($val === '' || $val === null) ? null : $val; 
    } 

    require_once("common/auth.php");
    requireLogin();

    require_once("config/database.php");
    require_once("common/componente.php");
    require_once("common/produttore.php");
    $pdo = getPDO();
    $produttori = Produttore::getAll($pdo);
    $id = $_GET["id"] ?? null;
    if (!$id) {
        header("Location: index.php");
        exit;
    }
    $comp = Componente::getOne($pdo, $id);

    if (!$comp || $comp->id_utente_pubblica != $_SESSION["id_utente"]) {
        http_response_code(403);
        die("Non hai i permessi per modificare questo componente."); // die è un alias di exit, sono uguali
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $vMin = nullSeVuoto($_POST["tensione_op_v_min"] ?? null);
        $vMax = nullSeVuoto($_POST["tensione_op_v_max"] ?? null);
        $iMax = nullSeVuoto($_POST["corrente_max_ma"] ?? null);

        if (($vMin !== null && !is_numeric($vMin)) ||
        ($vMax !== null && !is_numeric($vMax)) ||
        ($iMax !== null && filter_var($iMax, FILTER_VALIDATE_INT) === false)) {
            die("I valori di tensione e corrente devono essere numerici.");
        }

        //filter_var() accetta anche stringhe numeriche, verifica che rappresentino un intero valido e lo restituisce
        // già convertito in int, oppure restituisce false se non lo sono


        $id = $comp->id_componente;
        $out = Componente::updateOne($pdo, $id, array(
            nullSeVuoto($_POST["sigla"]),
            nullSeVuoto($_POST["tensione_op_v_min"]),
            nullSeVuoto($_POST["tensione_op_v_max"]),
            nullSeVuoto($_POST["corrente_max_ma"]),
            nullSeVuoto($_POST["interfaccia"]),
            nullSeVuoto($_POST["package"]),
            $_POST["note"] ?? "",
            nullSeVuoto($_POST["link_datasheet"]),
            nullSeVuoto($_POST["id_produttore"]),
            $_SESSION["id_utente"]));
        header("Location: index.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaTuaCommunityPeruzzi - Modifica record <?php echo htmlspecialchars($_GET["id"]) ?> </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    require_once("common/header.php");
    ?>
    <h1>LaTuaCommunityPeruzzi - Modifica record</h1>
    <br>
    <div>
        <!-- <form action="modifica.php" method="POST"> lasciare vuoto vuol dire stessa pagina -->
            <form action="" method="POST">
            id_componente: <input type="text" name="id_componente" required readonly value="<?php echo htmlspecialchars($comp->id_componente) ?>"><br>
            sigla: <input type="text" name="sigla" required value="<?php echo htmlspecialchars($comp->sigla) ?>"><br>
            tensione_op_v_min: <input type="number" name="tensione_op_v_min" min="0" step="0.01" value="<?= htmlspecialchars($comp->tensione_op_v_min ?? '') ?>"><br>
            tensione_op_v_max: <input type="number" name="tensione_op_v_max" min="0" step="0.01" value="<?= htmlspecialchars($comp->tensione_op_v_max ?? '') ?>"><br>
            corrente_max_ma: <input type="number" name="corrente_max_ma" min="0" step="1" value="<?= htmlspecialchars($comp->corrente_max_ma ?? '') ?>"><br>
            interfaccia: <input type="text" name="interfaccia" value="<?php echo htmlspecialchars($comp->interfaccia ?? "") ?>"><br>
            package: <input type="text" name="package" value="<?php echo htmlspecialchars($comp->package ?? "") ?>"><br>
            <textarea name="note" placeholder="Note..."><?php echo htmlspecialchars($comp->note) ?></textarea><br>
            link_datasheet: <input type="text" name="link_datasheet" value="<?php echo htmlspecialchars($comp->link_datasheet ?? "") ?>"><br>
            produttore:
            <select name="id_produttore" required>
                <?php foreach ($produttori as $p): ?>
                    <option value="<?= $p->id_produttore ?>" <?= ($p->id_produttore == $comp->id_produttore) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p->nome) ?>
                    </option>
                <?php endforeach; ?>
            </select><br>
            <button>Salva</button>
        </form>
    </div>
</body>
</html>