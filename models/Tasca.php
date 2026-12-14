<?php

/**
 * Consulta i modifica les tasques guardades a MySQL.
 */
class Tasca
{
    private PDO $db;

    /**
     * Rep la connexió PDO del controlador.
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Retorna totes les tasques ordenades de la més nova a la més antiga.
     */
    public function getAll(): array
    {
        $statement = $this->db->query('SELECT id, nom FROM tasques ORDER BY id DESC');

        return $statement->fetchAll();
    }

    /**
     * Cerca una tasca i retorna null si l'identificador no existeix.
     */
    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, nom FROM tasques WHERE id = :id');
        $statement->execute(['id' => $id]);
        $task = $statement->fetch();

        return $task === false ? null : $task;
    }

    /**
     * Desa una tasca i retorna l'identificador que li ha assignat MySQL.
     */
    public function create(string $nom): int
    {
        $statement = $this->db->prepare('INSERT INTO tasques (nom) VALUES (:nom)');
        $statement->execute(['nom' => $nom]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Canvia el nom de la tasca indicada.
     */
    public function update(int $id, string $nom): bool
    {
        $statement = $this->db->prepare('UPDATE tasques SET nom = :nom WHERE id = :id');

        return $statement->execute([
            'nom' => $nom,
            'id' => $id,
        ]);
    }

    /**
     * Elimina la tasca indicada i informa si s'ha esborrat alguna fila.
     */
    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM tasques WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }
}
