CREATE TABLE IF NOT EXISTS voti_componenti (
    id_componente INT NOT NULL,
    id_utente INT NOT NULL,
    voto TINYINT NOT NULL,
    PRIMARY KEY (id_componente, id_utente),
    CONSTRAINT chk_voti_componenti_valore CHECK (voto IN (-1, 1)),
    CONSTRAINT fk_voti_componenti_componente
        FOREIGN KEY (id_componente) REFERENCES componenti(id_componente)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_voti_componenti_utente
        FOREIGN KEY (id_utente) REFERENCES utenti(id_utente)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
