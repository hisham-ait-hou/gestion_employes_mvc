<?php

require_once __DIR__ . '/../models/Employe.php';

class EmployeController
{
    private Employe $model;

    public function __construct()
    {
        $this->model = new Employe();
    }

    public function index(): void
    {
        $employeModel = new Employe();
        $employes = $employeModel->all();

        require __DIR__ . '/../views/employes/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $employe = [
            'matricule' => '',
            'nom' => '',
            'prenom' => '',
            'salaire' => '0',
            'status' => 'Actif',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $employe = $this->inputData();
            $errors = $this->validate($employe);

            if ($errors === []) {
                try {
                    $this->model->create($employe);
                    $this->redirectToIndex();
                } catch (PDOException $e) {
                    $errors[] = 'Le matricule existe deja ou les donnees sont invalides.';
                }
            }
        }

        require __DIR__ . '/../views/employes/create.php';
    }

    public function edit($id): void
    {
        $id = (int) $id;
        $employe = $this->model->find($id);

        if ($id <= 0 || $employe === null) {
            $this->redirectToIndex();
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $employe = $this->inputData();
            $employe['id'] = $id;
            $errors = $this->validate($employe);

            if ($errors === []) {
                try {
                    $this->model->update($id, $employe);
                    $this->redirectToIndex();
                } catch (PDOException $e) {
                    $errors[] = 'Le matricule existe deja ou les donnees sont invalides.';
                }
            }
        }

        require __DIR__ . '/../views/employes/edit.php';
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
            'nom' => trim($_POST['nom'] ?? ''),
            'prenom' => trim($_POST['prenom'] ?? ''),
            'salaire' => trim($_POST['salaire'] ?? '0'),
            'status' => trim($_POST['status'] ?? 'Actif'),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];

        if ($data['matricule'] === '') {
            $errors[] = 'Le matricule est obligatoire.';
        }

        if ($data['nom'] === '') {
            $errors[] = 'Le nom est obligatoire.';
        }

        if ($data['prenom'] === '') {
            $errors[] = 'Le prenom est obligatoire.';
        }

        if (!is_numeric($data['salaire']) || (float) $data['salaire'] < 0) {
            $errors[] = 'Le salaire doit etre un nombre positif.';
        }

        if ($data['status'] === '') {
            $errors[] = 'Le status est obligatoire.';
        }

        return $errors;
    }

    private function redirectToIndex(): void
    {
        header('Location: index.php?controller=employe&action=index');
        exit;
    }
}
