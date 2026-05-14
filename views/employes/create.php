<?php
$employe = $employe ?? ['matricule' => '', 'nom' => '', 'prenom' => '', 'salaire' => '0', 'status' => 'Actif'];
$errors = $errors ?? [];
$formAction = 'index.php?controller=employe&action=create';
$submitLabel = 'Enregistrer';
$pageTitle = 'Ajouter un employe';
$activeMenu = 'employe';
require __DIR__ . '/../layout/header.php';
?>
    <main class="container narrow">
        <div class="page-header">
            <div>
                <h1>Ajouter un employe</h1>
                <p>Renseignez les informations de l'employe.</p>
            </div>
        </div>

        <?php require __DIR__ . '/form.php'; ?>
    </main>
<?php require __DIR__ . '/../layout/footer.php'; ?>
