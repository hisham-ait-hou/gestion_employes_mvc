<?php

require_once __DIR__ . '/../models/Vehicule.php';

class VehiculeController
{
    private Vehicule $model;

    public function __construct()
    {
        $this->model = new Vehicule();
    }

    public function index(): void
    {
        $vehicules = $this->model->all();

        require __DIR__ . '/../views/vehicules/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $vehicule = [
            'matricule' => '',
            'marque' => '',
            'modele' => '',
            'kilometrage' => '0',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $vehicule = $this->inputData();
            $errors = $this->validate($vehicule);

            if ($errors === []) {
                try {
                    $this->model->create($vehicule);
                    $this->redirectToIndex();
                } catch (PDOException $e) {
                    $errors[] = 'Le matricule existe deja ou les donnees sont invalides.';
                }
            }
        }

        require __DIR__ . '/../views/vehicules/create.php';
    }

    public function edit($id): void
    {
        $id = (int) $id;
        $vehicule = $this->model->find($id);

        if ($id <= 0 || $vehicule === null) {
            $this->redirectToIndex();
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $vehicule = $this->inputData();
            $vehicule['id'] = $id;
            $errors = $this->validate($vehicule);

            if ($errors === []) {
                try {
                    $this->model->update($id, $vehicule);
                    $this->redirectToIndex();
                } catch (PDOException $e) {
                    $errors[] = 'Le matricule existe deja ou les donnees sont invalides.';
                }
            }
        }

        require __DIR__ . '/../views/vehicules/edit.php';
    }

    public function delete($id): void
    {
        $id = (int) $id;

        if ($id > 0) {
            $this->model->delete($id);
        }

        $this->redirectToIndex();
    }

    private function inputData(): array
    {
        return [
            'matricule' => trim($_POST['matricule'] ?? ''),
            'marque' => trim($_POST['marque'] ?? ''),
            'modele' => trim($_POST['modele'] ?? ''),
            'kilometrage' => trim($_POST['kilometrage'] ?? '0'),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];

        if ($data['matricule'] === '') {
            $errors[] = 'Le matricule est obligatoire.';
        }

        if ($data['marque'] === '') {
            $errors[] = 'La marque est obligatoire.';
        }

        if ($data['modele'] === '') {
            $errors[] = 'Le modele est obligatoire.';
        }

        if ($data['kilometrage'] === '' || !is_numeric($data['kilometrage']) || (int) $data['kilometrage'] < 0) {
            $errors[] = 'Le kilometrage doit etre un nombre positif.';
        }

        return $errors;
    }

    private function redirectToIndex(): void
    {
        header('Location: index.php?controller=vehicule&action=index');
        exit;
    }
}
