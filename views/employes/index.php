<?php
$employes = $employes ?? [];
$pageTitle = 'Gestion des employes';
$activeMenu = 'employe';
require __DIR__ . '/../layout/header.php';
?>
    <main class="container">
        <div class="page-header">
            <div>
                <h1>Liste des employes</h1>
                <p><?= count($employes) ?> employe(s) enregistre(s)</p>
            </div>
            <div class="actions">
                <a class="btn secondary" href="index.php?controller=vehicule&action=index">Gestion des vehicules</a>
                <a class="btn" href="index.php?controller=employe&action=create">Ajouter</a>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Salaire</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($employes === []): ?>
                        <tr>
                            <td colspan="6" class="empty">Aucun employe trouve.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($employes as $emp): ?>
                        <tr>
                            <td><?= e($emp['matricule']) ?></td>
                            <td><?= e($emp['nom']) ?></td>
                            <td><?= e($emp['prenom']) ?></td>
                            <td><?= number_format((float) $emp['salaire'], 2, ',', ' ') ?></td>
                            <td><span class="badge"><?= e($emp['status']) ?></span></td>
                            <td class="row-actions">
                                <a class="link" href="index.php?controller=employe&action=edit&id=<?= (int) $emp['id'] ?>">Modifier</a>
                                <a class="link danger" href="index.php?controller=employe&action=delete&id=<?= (int) $emp['id'] ?>" onclick="return confirm('Supprimer cet employe ?')">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
<?php require __DIR__ . '/../layout/footer.php'; ?>
