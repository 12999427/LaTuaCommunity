<?php
    session_start();
    session_unset();   // Svuota tutte le variabili in $_SESSION
    session_destroy(); // Distrugge la sessione sul server

    header("Location: index.php");
    exit;