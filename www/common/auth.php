<?php
function requireLogin(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION["id_utente"])) {
        header("Location: login.php");
        exit;
    }
}