<?php

require_once __DIR__ . '/../config/Database.php';

class Vehicule
{
    private PDO $conn;
    private string $table = 'vehicules';

    public function __construct(?PDO $conn = null)
    {
        $database = new Database();
        $this->conn = $conn ?? $database->getConnection();
    }

    public function all(): array
    {
        $sql = "SELECT id, matricule, marque, modele, kilometrage, created_at, updated_at
                FROM {$this->table}
                ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function find($id): ?array
    {
        $sql = "SELECT id, matricule, marque, modele, kilometrage, created_at, updated_at
                FROM {$this->table}
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => (int) $id]);
        $vehicule = $stmt->fetch();

        return $vehicule ?: null;
    }

    public function create($data): bool
    {
        $sql = "INSERT INTO {$this->table} (matricule, marque, modele, kilometrage)
                VALUES (:matricule, :marque, :modele, :kilometrage)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'matricule' => $data['matricule'],
            'marque' => $data['marque'],
            'modele' => $data['modele'],
            'kilometrage' => (int) $data['kilometrage'],
        ]);
    }

    public function update($id, $data): bool
    {
        $sql = "UPDATE {$this->table}
                SET matricule = :matricule,
                    marque = :marque,
                    modele = :modele,
                    kilometrage = :kilometrage
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'id' => (int) $id,
            'matricule' => $data['matricule'],
            'marque' => $data['marque'],
            'modele' => $data['modele'],
            'kilometrage' => (int) $data['kilometrage'],
        ]);
    }

    public function delete($id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute(['id' => (int) $id]);
    }
}
