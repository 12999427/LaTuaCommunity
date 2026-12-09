<?php
    session_start();
    session_unset();   // svuota tutte le variabili in $_SESSION : $_SESSION = []
    session_destroy(); // Distrugge la sessione sul server

    header("Location: index.php");
    exit;