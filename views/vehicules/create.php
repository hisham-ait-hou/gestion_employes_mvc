<?php
$vehicule = $vehicule ?? ['matricule' => '', 'marque' => '', 'modele' => '', 'kilometrage' => '0'];
$errors = $errors ?? [];
$formAction = 'index.php?controller=vehicule&action=create';
$submitLabel = 'Enregistrer';
$pageTitle = 'Ajouter un vehicule';
$activeMenu = 'vehicule';
require __DIR__ . '/../layout/header.php';
?>
    <main class="container narrow">
        <div class="page-header">
            <div>
                <h1>Ajouter un vehicule</h1>
                <p>Renseignez les informations du vehicule.</p>
            </div>
        </div>

        <?php require __DIR__ . '/form.php'; ?>
    </main>
<?php require __DIR__ . '/../layout/footer.php'; ?>
