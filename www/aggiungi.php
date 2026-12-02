<?php
    require_once("common/auth.php");
    requireLogin();

    require_once("config/database.php");
    require_once("common/componente.php");
    require_once("common/produttore.php");

    function nullSeVuoto($val) {
        return ($val === '' || $val === null) ? null : $val; 
    } 

    $pdo = getPDO();
    $produttori = Produttore::getAll($pdo);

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

        Componente::insertOne($pdo, array(
            nullSeVuoto($_POST["sigla"]),
            nullSeVuoto($_POST["tensione_op_v_min"]),
            nullSeVuoto($_POST["tensione_op_v_max"]),
            nullSeVuoto($_POST["corrente_max_ma"]),
            nullSeVuoto($_POST["interfaccia"]),
            nullSeVuoto($_POST["package"]),
            $_POST["note"] ?? "",
            nullSeVuoto($_POST["link_datasheet"]),
            nullSeVuoto($_POST["id_produttore"]),
            $_SESSION["id_utente"],
        ));

        header("Location: index.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaTuaCommunityPeruzzi - Aggiunta elemento</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    require_once("common/header.php");
    ?>
    <h1>LaTuaCommunityPeruzzi - Aggiunta elemento</h1>
    <br>
    <div>
        <form action="" method="POST">
            <!-- id_componente: <input type="number" min="1" step="1"><br> -->
            sigla: <input type="text" name="sigla" required><br>
            tensione_op_v_min: <input type="number" name="tensione_op_v_min" min="0" step="0.01"><br>
            tensione_op_v_max: <input type="number" name="tensione_op_v_max" min="0" step="0.01"><br>
            corrente_max_ma: <input type="number" name="corrente_max_ma" min="0" step="1"><br>
            interfaccia: <input type="text" name="interfaccia"><br>
            package: <input type="text" name="package"><br>
            <textarea name="note" placeholder="Note..."></textarea><br>
            link_datasheet: <input type="text" name="link_datasheet"><br>
            produttore:
            <select name="id_produttore" required>
                <?php foreach ($produttori as $p): ?>
                    <option value="<?= $p->id_produttore ?>"><?= htmlspecialchars($p->nome) ?></option>
                <?php endforeach; ?>
            </select><br>
            <button>Invia</button>
        </form>
    </div>
</body>