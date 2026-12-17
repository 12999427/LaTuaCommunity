<?php
require_once __DIR__ . "/common/auth.php";
require_once __DIR__ . "/common/voto.php";
require_once __DIR__ . "/config/database.php";

requireLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Usa il modulo di voto.");
}

$token = $_POST["token_voto"] ?? null;
if (!isset($_SESSION["token_voto"]) || !is_string($token) || !hash_equals($_SESSION["token_voto"], $token)) {
    http_response_code(403);
    exit("Richiesta di voto non valida. Ricarica la pagina e riprova.");
}

$idComponente = filter_input(INPUT_POST, "id_componente", FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1, "max_range" => 2147483647],
]);
$voto = $_POST["voto"] ?? null;
if (!$idComponente || !in_array($voto, ["1", "-1"], true)) {
    http_response_code(400);
    exit("Componente o voto non valido.");
}

if (!Voto::applica(getPDO(), $idComponente, (int) $_SESSION["id_utente"], (int) $voto)) {
    http_response_code(404);
    exit("Componente non trovato.");
}

header("Location: index.php#componente-$idComponente", true, 303);
exit;
