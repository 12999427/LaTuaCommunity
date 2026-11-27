<nav>
    <style>
        .nav-div {
            display: flex;
            gap: 20px;
        }
    </style>
    <header style="display: flex; justify-content: space-between;">
        <div class="nav-div">
            <a href="index.php">Home Page</a>
            <a href="aggiungi.php">Aggiungi Form</a>
        </div>
        <div class="nav-div">
            <?php if (isset($_SESSION["id_utente"])): ?>
                <span>Ciao, <strong><?= htmlspecialchars($_SESSION["username"]) ?></strong></span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="registrati.php">Registrati</a>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </header>
</nav>