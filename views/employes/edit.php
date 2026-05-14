<?php
$employe = $employe ?? ['id' => 0, 'matricule' => '', 'nom' => '', 'prenom' => '', 'salaire' => '0', 'status' => 'Actif'];
$errors = $errors ?? [];
$formAction = 'index.php?controller=employe&action=edit&id=' . (int) $employe['id'];
$submitLabel = 'Modifier';
$pageTitle = 'Modifier un employe';
$activeMenu = 'employe';
require __DIR__ . '/../layout/header.php';
?>
    <main class="container narrow">
        <div class="page-header">
            <div>
                <h1>Modifier un employe</h1>
                <p>Mettez a jour les informations de l'employe.</p>
            </div>
        </div>

        <?php require __DIR__ . '/form.php'; ?>
    </main>
<?php require __DIR__ . '/../layout/footer.php'; ?>
