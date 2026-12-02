<?php
class Componente
{
    public static function getAll($pdo)
    {
        $sql = "SELECT id_componente, sigla, tensione_op_v_min, tensione_op_v_max, corrente_max_ma, interfaccia, package, note, link_datasheet, id_produttore, id_utente_pubblica FROM componenti ORDER BY id_componente";

        $query = $pdo->query($sql);

        // Recupera i componenti come oggetti.
        $componenti = $query->fetchAll(PDO::FETCH_CLASS, Componente::class);

        return $componenti;
    }

    public static function getOne($pdo, $id_componente)
    {
        $sql = "SELECT id_componente, sigla, tensione_op_v_min, tensione_op_v_max, corrente_max_ma, interfaccia, package, note, link_datasheet, id_produttore, id_utente_pubblica FROM componenti WHERE id_componente = :id_componente";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([":id_componente" => $id_componente]);
        $comp = $stmt->fetchObject(Componente::class);
        return $comp;
    }

    public static function updateOne($pdo, $id_componente, $values)
    {
        /*
            // 2. Preparazione della query SQL (Usa la clausola WHERE!)
            $sql = "UPDATE utenti SET nome = :nome, email = :email WHERE id = :id";
            $stmt = $conn->prepare($sql);

            // 3. Associazione dei parametri ed esecuzione
            $stmt->execute([
                ':nome'  => $nuovo_nome,
                ':email' => $nuova_email,
                ':id'    => $id_utente
            ]);
        */
        try {
            $sql = "UPDATE componenti SET
            id_componente = :id_componente,
            sigla = :sigla,
            tensione_op_v_min = :tensione_op_v_min,
            tensione_op_v_max = :tensione_op_v_max,
            corrente_max_ma = :corrente_max_ma,
            interfaccia = :interfaccia,
            package = :package,
            note = :note,
            link_datasheet = :link_datasheet,
            id_produttore = :id_produttore,
            id_utente_pubblica = :id_utente_pubblica
            WHERE id_componente = :id_componente";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":id_componente" => $id_componente,
                ":sigla" => $values['sigla'] ?? $values[0] ?? null,
                ":tensione_op_v_min" => $values['tensione_op_v_min'] ?? $values[1] ?? null,
                ":tensione_op_v_max" => $values['tensione_op_v_max'] ?? $values[2] ?? null,
                ":corrente_max_ma" => $values['corrente_max_ma'] ?? $values[3] ?? null,
                ":interfaccia" => $values['interfaccia'] ?? $values[4] ?? null,
                ":package" => $values['package'] ?? $values[5] ?? null,
                ":note" => $values['note'] ?? $values[6] ?? null,
                ":link_datasheet" => $values['link_datasheet'] ?? $values[7] ?? null,
                ":id_produttore" => $values["id_produttore"] ?? $values[8] ?? null,
                ":id_utente_pubblica" => $values["id_utente_pubblica"] ?? $values[9] ?? null
            ]);
            return "Ok - $stmt->rowCount() righe modificate";
        } catch(PDOException $e) {
            return "Errore durante l'aggiornamento: " . $e->getMessage();
        }
    }

    public static function insertOne($pdo, $values)
    {
        try {
            $sql = "INSERT INTO componenti (sigla, tensione_op_v_min, tensione_op_v_max, corrente_max_ma, interfaccia, package, note, link_datasheet, id_produttore, id_utente_pubblica)
            VALUES (:sigla, :tensione_op_v_min, :tensione_op_v_max, :corrente_max_ma, :interfaccia, :package, :note, :link_datasheet, :id_produttore, :id_utente_pubblica)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":sigla"=> $values[0],
                ":tensione_op_v_min"=> $values[1],
                ":tensione_op_v_max"=> $values[2],
                ":corrente_max_ma"=> $values[3],
                ":interfaccia"=> $values[4],
                ":package"=> $values[5],
                ":note"=> $values[6],
                ":link_datasheet"=> $values[7],
                ":id_produttore"=> $values[8],
                ":id_utente_pubblica"=> $values[9]
            ]);
            return $pdo->lastInsertId();
        } catch(PDOException $e) {
            return "Errore: " . $e->getMessage();
        }
    }

    public ?int $id_componente = null; // anche qui ? perchè necessario per quando fa fetchObject
    public ?string $sigla = null; // anche qui perchè necessario per quando fa fetchObject
    public ?float $tensione_op_v_min = null;
    public ?float $tensione_op_v_max = null;
    public ?int $corrente_max_ma = null;
    public ?string $interfaccia = null;
    public ?string $package = null;
    public ?string $note = null; // anche qui perchè necessario per quando fa fetchObject
    public ?string $link_datasheet = null;
    public ?int $id_produttore = null; // anche qui perchè necessario per quando fa fetchObject
    public ?int $id_utente_pubblica = null; // anche qui perchè necessario per quando fa fetchObject

    //in php non puoi overloadare il costruttore
}