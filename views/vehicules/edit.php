<?php
$vehicule = $vehicule ?? ['id' => 0, 'matricule' => '', 'marque' => '', 'modele' => '', 'kilometrage' => '0'];
$errors = $errors ?? [];
$formAction = 'index.php?controller=vehicule&action=edit&id=' . (int) $vehicule['id'];
$submitLabel = 'Modifier';
$pageTitle = 'Modifier un vehicule';
$activeMenu = 'vehicule';
require __DIR__ . '/../layout/header.php';
?>
    <main class="container narrow">
        <div class="page-header">
            <div>
                <h1>Modifier un vehicule</h1>
                <p>Mettez a jour les informations du vehicule.</p>
            </div>
        </div>

        <?php require __DIR__ . '/form.php'; ?>
    </main>
<?php require __DIR__ . '/../layout/footer.php'; ?>
