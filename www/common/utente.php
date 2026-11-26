<?php
class Utente
{
    public static function getAll($pdo)
    {
        $sql = "SELECT id_utente, username, email, password, livello_esperienza FROM utenti";

        $query = $pdo->query($sql);

        // Recupera i componenti come oggetti.
        $utenti = $query->fetchAll(PDO::FETCH_OBJ);

        $componenti_array = array();
        if (count($componenti) === 0) {
            return $componenti_array;
        }
        
        foreach ($componenti as $componente) {
            $componenti_array[$componente->id_componente] = new Componente(
                $componente->id_componente,
                $componente->sigla,
                $componente->tensione_op_v_min,
                $componente->tensione_op_v_max,
                $componente->corrente_max_ma,
                $componente->interfaccia,
                $componente->package,
                $componente->note,
                $componente->link_datasheet,
                $componente->id_produttore,
                $componente->id_utente_pubblica
            );
        }

        return $componenti_array;
    }

    public static function getOne($pdo, $id_componente)
    {
        $sql = "SELECT id_componente, sigla, tensione_op_v_min, tensione_op_v_max, corrente_max_ma, interfaccia, package, note, link_datasheet, id_produttore, id_utente_pubblica FROM componenti WHERE id_componente = $id_componente";

        $query = $pdo->query($sql);
        //$c = $query->fetchAll(PDO::FETCH_OBJ)[0]; //nota che ogni fetch consuma i risultati della query

        //$comp = new Componente($c->id_componente, $c->sigla, $c->tensione_op_v_min, $c->tensione_op_v_max, $c->corrente_max_ma, $c->interfaccia,$c->package, $c->note, $c->link_datasheet, $c->id_produttore, $c->id_utente_pubblica);

        //$comp = $query->fetchAll(PDO::FETCH_CLASS, Componente::class)[0];

        $comp = $query->fetchObject(Componente::class);
        return $comp;
    }

    public static function insertOne($pdo, $values)
    {
        try {
            $sql = "INSERT INTO componenti (sigla, tensione_op_v_min, tensione_op_v_max, corrente_max_ma, interfaccia, package, note, link_datasheet, id_produttore, id_utente_pubblica)
            VALUES (:sigla, :tensione_op_v_min, :tensione_op_v_max, :corrente_max_max, :interfaccia, :package, :note, :link_datasheet, :id_produttore, :id_utente_pubblica)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":sigla"=> $values[1],
                ":tensione_op_v_min"=> $values[2],
                ":tensione_op_v_max"=> $values[3],
                ":corrente_max_max"=> $values[4],
                ":interfaccia"=> $values[5],
                ":package"=> $values[6],
                ":note"=> $values[7],
                ":link_datasheet"=> $values[8],
                ":id_produttore"=> $values[9],
                ":id_utente_pubblica"=> $values[10]
            ]);
            return $pdo->lastInsertId();
        } catch(PDOException $e) {
            return "Errore: " . $e->getMessage();
        }
    }

    public int $id_utente;
    public string $username;
    public string $email;
    public string $password;
    public string $esperienza;

    
    function __construct($id_utente,
    $username,
    $email,
    $password,
    $esperienza
    ) 
    {
        $this->id_utente = $id_utente;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->esperienza = $esperienza;
    }

}