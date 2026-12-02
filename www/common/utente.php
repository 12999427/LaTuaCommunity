<?php
class Utente
{
    public static function getAll(PDO $pdo) : array
    {
        $sql = "SELECT id_utente, username, email, livello_esperienza FROM utenti";

        $query = $pdo->query($sql);

        // Recupera gli utenti come oggetti.
        $utenti = $query->fetchAll(PDO::FETCH_CLASS, Utente::class);

        return $utenti;
    }

    public static function getByIds(PDO $pdo, array $ids): array
    {
        $ids = array_values(array_unique($ids));
        if (count($ids) == 0) {
            return [];
        }

        $placeholders = "";
        for ($i = 0; $i < count($ids); $i++) {
            if ($i > 0) {
                $placeholders .= ",";
            }
            $placeholders .= "?";
        }

        $sql = "SELECT id_utente, username, email, livello_esperienza
                FROM utenti
                WHERE id_utente IN ($placeholders)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($ids);
        $utenti = $stmt->fetchAll(PDO::FETCH_CLASS, Utente::class);

        $mappa = [];
        foreach ($utenti as $u) {
            $mappa[$u->id_utente] = $u;
        }
        return $mappa;
    }

    public static function getById(PDO $pdo, int $id_utente): ?Utente
    {
        $sql = "SELECT id_utente, username, email, password, livello_esperienza 
                FROM utenti 
                WHERE id_utente = :id_utente";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":id_utente" => $id_utente]);

        $utente = $stmt->fetchObject(self::class);
        return $utente ?: null;
    }

    public static function getByUsername(PDO $pdo, string $username): ?Utente
    {
        $sql = "SELECT id_utente, username, email, password, livello_esperienza 
                FROM utenti 
                WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":username" => $username]);

        $utente = $stmt->fetchObject(self::class);
        return $utente ?: null;
    }

    public static function insertOne($pdo, $values)
    {
        try {
            $sql = "INSERT INTO utenti (username, email, password, livello_esperienza)
            VALUES (:username, :email, :password, :livello_esperienza)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":username"=> $values[0],
                ":email"=> $values[1],
                ":password"=> $values[2],
                ":livello_esperienza"=> $values[3],
            ]);
            return $pdo->lastInsertId();
        } catch(PDOException $e) {
            return "Errore: " . $e->getMessage();
        }
    }

    public ?int $id_utente = null;
    public ?string $username = null;
    public ?string $email = null;
    public ?string $password = null;
    public ?string $livello_esperienza = null;

}