<?php

class Voto
{
    public static function riepiloghi(PDO $pdo, ?int $idUtente): array
    {
        $stmt = $pdo->prepare(
            "SELECT id_componente,
                    SUM(voto = 1) AS positivi,
                    SUM(voto = -1) AS negativi,
                    MAX(CASE WHEN id_utente = ? THEN voto END) AS voto_utente
             FROM voti_componenti
             GROUP BY id_componente"
        );
        $stmt->execute([$idUtente]);
        $riepiloghi = [];

        while ($riga = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $riepiloghi[(int) $riga["id_componente"]] = [
                "positivi" => (int) $riga["positivi"],
                "negativi" => (int) $riga["negativi"],
                "voto_utente" => (int) ($riga["voto_utente"] ?? 0),
            ];
        }

        return $riepiloghi;
    }

    public static function applica(PDO $pdo, int $idComponente, int $idUtente, int $voto): bool
    {
        $pdo->beginTransaction();

        try {
            // Il blocco sul componente serializza i voti anche quando la riga del voto non esiste ancora.
            $componente = $pdo->prepare("SELECT id_componente FROM componenti WHERE id_componente = ? FOR UPDATE");
            $componente->execute([$idComponente]);
            if ($componente->fetchColumn() === false) {
                $pdo->rollBack();
                return false;
            }

            $cerca = $pdo->prepare("SELECT voto FROM voti_componenti WHERE id_componente = ? AND id_utente = ?");
            $cerca->execute([$idComponente, $idUtente]);
            $votoPrecedente = $cerca->fetchColumn();

            if ($votoPrecedente === false) {
                $stmt = $pdo->prepare("INSERT INTO voti_componenti (id_componente, id_utente, voto) VALUES (?, ?, ?)");
                $stmt->execute([$idComponente, $idUtente, $voto]);
            } elseif ((int) $votoPrecedente === $voto) {
                $stmt = $pdo->prepare("DELETE FROM voti_componenti WHERE id_componente = ? AND id_utente = ?");
                $stmt->execute([$idComponente, $idUtente]);
            } else {
                $stmt = $pdo->prepare("UPDATE voti_componenti SET voto = ? WHERE id_componente = ? AND id_utente = ?");
                $stmt->execute([$voto, $idComponente, $idUtente]);
            }

            $pdo->commit();
            return true;
        } catch (Throwable $errore) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $errore;
        }
    }
}
