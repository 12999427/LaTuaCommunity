<?php
class Produttore
{
    public ?int $id_produttore = null;
    public ?string $nome = null;
    public ?string $nazione = null;
    public ?string $sito_web = null;

    public static function getAll(PDO $pdo): array
    {
        $sql = "SELECT id_produttore, nome, nazione, sito_web 
                FROM produttori 
                ORDER BY nome";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }
}
