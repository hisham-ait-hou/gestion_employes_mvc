<?php

require_once __DIR__ . '/../config/Database.php';

class Employe
{
    private PDO $conn;
    private string $table = 'employes';

    public function __construct(?PDO $conn = null)
    {
        $database = new Database();
        $this->conn = $conn ?? $database->getConnection();
    }

    public function all(): array
    {
        $sql = "SELECT id, matricule, nom, prenom, salaire, status, created_at, updated_at
                FROM {$this->table}
                ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function read(): array
    {
        return $this->all();
    }

    public function find($id): ?array
    {
        $sql = "SELECT id, matricule, nom, prenom, salaire, status, created_at, updated_at
                FROM {$this->table}
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => (int) $id]);
        $employe = $stmt->fetch();

        return $employe ?: null;
    }

    public function create($data): bool
    {
        $sql = "INSERT INTO {$this->table} (matricule, nom, prenom, salaire, status)
                VALUES (:matricule, :nom, :prenom, :salaire, :status)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'matricule' => $data['matricule'],
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'salaire' => $data['salaire'],
            'status' => $data['status'],
        ]);
    }

    public function update($id, $data): bool
    {
        $sql = "UPDATE {$this->table}
                SET matricule = :matricule,
                    nom = :nom,
                    prenom = :prenom,
                    salaire = :salaire,
                    status = :status
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'id' => (int) $id,
            'matricule' => $data['matricule'],
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'salaire' => $data['salaire'],
            'status' => $data['status'],
        ]);
    }

    public function delete($id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute(['id' => (int) $id]);
    }
}
