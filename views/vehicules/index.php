<?php
$vehicules = $vehicules ?? [];
$pageTitle = 'Gestion des vehicules';
$activeMenu = 'vehicule';
require __DIR__ . '/../layout/header.php';
?>
    <main class="container">
        <div class="page-header">
            <div>
                <h1>Liste des vehicules</h1>
                <p><?= count($vehicules) ?> vehicule(s) enregistre(s)</p>
            </div>
            <div class="actions">
                <a class="btn secondary" href="index.php?controller=employe&action=index">Retour employes</a>
                <a class="btn" href="index.php?controller=vehicule&action=create">Ajouter</a>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Marque</th>
                        <th>Modele</th>
                        <th>Kilometrage</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($vehicules === []): ?>
                        <tr>
                            <td colspan="5" class="empty">Aucun vehicule trouve.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($vehicules as $vehicule): ?>
                        <tr>
                            <td><?= e($vehicule['matricule']) ?></td>
                            <td><?= e($vehicule['marque']) ?></td>
                            <td><?= e($vehicule['modele']) ?></td>
                            <td><?= number_format((int) $vehicule['kilometrage'], 0, ',', ' ') ?> km</td>
                            <td class="row-actions">
                                <a class="link" href="index.php?controller=vehicule&action=edit&id=<?= (int) $vehicule['id'] ?>">Modifier</a>
                                <a class="link danger" href="index.php?controller=vehicule&action=delete&id=<?= (int) $vehicule['id'] ?>" onclick="return confirm('Supprimer ce vehicule ?')">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
<?php require __DIR__ . '/../layout/footer.php'; ?>
