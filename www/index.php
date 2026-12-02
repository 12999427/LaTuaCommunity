<?php
    session_start();
    require_once("config/database.php");
    require_once("common/componente.php");
    require_once("common/utente.php");
    $pdo = getPDO();
    $componenti = Componente::getAll($pdo);

    $idsUtenti = [];
    foreach ($componenti as $c) {
        $idsUtenti[] = $c->id_utente_pubblica;
    }
    $utentiMappa = Utente::getByIds($pdo, $idsUtenti);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaTuaCommunityPeruzzi - Visualizzazione database</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    require_once("common/header.php");
    ?>
    <h1>LaTuaCommunityPeruzzi - Visualizzazione database</h1>
    <br>
    <div>
        <table style="width: 100%; table-layout: fixed;">
            <colgroup> <!-- è la stessa cosa di metterla in th ma + elegante -->
                <col style="width: 3%">
                <col style="width: 10%">
                <col style="width: 4%">
                <col style="width: 4%">
                <col style="width: 4%">
                <col style="width: 7%">
                <col style="width: 7%">
                <col style="width: 30%">
                <col style="width: 10%">
                <col style="width: 3%">
                <col style="width: 3%">

                <col style="width: 4%">
                <col style="width: 4%">
                <col style="width: 4%">
                <col style="width: 4%">
            </colgroup>
              <tr>
                <th>id_componente</th>
                <th>sigla</th>
                <th>tensione_op_v_min</th>
                <th>tensione_op_v_max</th>
                <th>corrente_max_ma</th>
                <th>interfaccia</th>
                <th>package</th>
                <th>note</th>
                <th>link_datasheet</th>
                <th>id_produttore</th>
                <th>id_utente_pubblica</th>
                <th>nome_utente_pubblica</th>
            </tr>
            <?php foreach ($componenti as $c): ?>
                <?php $nome_utente_pubblica = $utentiMappa[$c->id_utente_pubblica]->username; ?>
                <tr>
                    <td><?= htmlspecialchars($c->id_componente) ?></td> <!-- htmlspecialchars accetta sia stringhe che numeri -->
                    <td><?= htmlspecialchars($c->sigla ?? '') ?></td>
                    <td><?= htmlspecialchars(($c->tensione_op_v_min ?? '')) ?></td>
                    <td><?= htmlspecialchars($c->tensione_op_v_max ?? "") ?></td>
                    <td><?= htmlspecialchars($c->corrente_max_ma ?? "")?></td>
                    <td><?= htmlspecialchars($c->interfaccia ?? "") ?></td>
                    <td><?= htmlspecialchars($c->package ?? "")?></td>
                    <td><?= htmlspecialchars($c->note)?></td>
                    <td><?= htmlspecialchars($c->link_datasheet ?? "")?></td>
                    <td><?= htmlspecialchars($c->id_produttore)?></td>
                    <td><?= htmlspecialchars($c->id_utente_pubblica)?></td>
                    <td><?= htmlspecialchars($nome_utente_pubblica) ?></td>

                    <?php if (isset($_SESSION["id_utente"]) && $_SESSION["id_utente"] == $c->id_utente_pubblica): ?>
                        <td><a href="modifica.php?id=<?= $c->id_componente ?>">Modifica</a></td>
                        <td> <!-- sarebbe da fare un htmlspecialchars sull'id componente nel caso esso non fosse un int ma fosse una stringa con caratteri speciali, ma possiamo stabilire che non è il caso e che esso è sempre un int -->
                            <form method="POST" action="elimina.php" onsubmit="return confirm('Sei sicuro di voler eliminare?'); //se la funzioni nel onsubmit non ritorna vero, l'invio viene bloccato" style="display:inline;">
                                <input type="hidden" name="id_componente" value="<?= $c->id_componente ?>">
                                <button type="submit">Elimina</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            

                <!-- 
                /*
                Alternativa:

                • Apri un ciclo:
                    <?php foreach ($componenti as $c): ?>

                • Dentro al ciclo crei un <tr> e per ogni colonna un <td>:
                    • Siccome $c è un oggetto Componente, accedi alle sue
                    proprietà con la freccia ->, ad esempio:                     
                    <?= htmlspecialchars($c->sigla) ?>      
                    <?= htmlspecialchars($c->tensione_op_v_min ?? '-') ?>
                • Chiudi il ciclo con:
                    <?php endforeach; ?>

                */

                /*

                come avevo fatto prima

                foreach ($componenti as $c) {
                    $nome_utente_pubblica = $utentiMappa[$c->id_utente_pubblica]->username;
                    echo
                    "<tr>
                    <td>htmlspecialchars($c->id_componente)</td>
                    <td>htmlspecialchars($c->sigla)</td>
                    <td>htmlspecialchars($c->tensione_op_v_min)</td>
                    <td>htmlspecialchars($c->tensione_op_v_max)</td>
                    <td>htmlspecialchars($c->corrente_max_ma)</td>
                    <td>htmlspecialchars($c->interfaccia)</td>
                    <td>htmlspecialchars($c->package)</td>
                    <td>htmlspecialchars($c->note)</td>
                    <td>htmlspecialchars($c->link_datasheet)</td>
                    <td>htmlspecialchars($c->id_produttore)</td>
                    <td>htmlspecialchars($c->id_utente_pubblica)</td>
                    <td>htmlspecialchars($nome_utente_pubblica)</td>
                    ";
                    if (isset($_SESSION["id_utente"]) && $_SESSION["id_utente"] == $c->id_utente_pubblica)
                    echo "
                    <td>
                        <a href='modifica.php?id=$c->id_componente'>Modifica page</a>
                    </td>

                */
            -->

        </table>
    </div>
</body>
</html>
