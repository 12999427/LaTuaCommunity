<?php
    require_once("common/auth.php");
    requireLogin();

    require_once("config/database.php");
    require_once("common/componente.php");

    $pdo = getPDO();

    $id = null;
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $id = $_GET["id"];
    } else if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST["id_componente"];
    }
    try {
        //nn si possono usare i segnaposti : per le colonne
        $sql = "DELETE FROM componenti WHERE id_componente = :id_componente AND id_utente_pubblica = :id_utente";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":id_componente" => $id,
            ":id_utente" => $_SESSION["id_utente"],
        ]);
        //return "Ok - $stmt->rowCount() righe modificate";
    } catch(PDOException $e) {
        die("Errore durante l'aggiornamento: " . $e->getMessage());
    }
    header("Location: index.php");
    exit;
    