<?php if ($errors !== []): ?>
    <div class="alert">
        <?php foreach ($errors as $error): ?>
            <p><?= e($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form class="form" method="post" action="<?= e($formAction) ?>">
    <label>
        Matricule
        <input type="text" name="matricule" value="<?= e($employe['matricule'] ?? '') ?>" required>
    </label>

    <label>
        Nom
        <input type="text" name="nom" value="<?= e($employe['nom'] ?? '') ?>" required>
    </label>

    <label>
        Prenom
        <input type="text" name="prenom" value="<?= e($employe['prenom'] ?? '') ?>" required>
    </label>

    <label>
        Salaire
        <input type="number" name="salaire" min="0" step="0.01" value="<?= e($employe['salaire'] ?? '0') ?>" required>
    </label>

    <label>
        Status
        <select name="status" required>
            <option value="Actif" <?= (($employe['status'] ?? '') === 'Actif') ? 'selected' : '' ?>>Actif</option>
            <option value="Inactif" <?= (($employe['status'] ?? '') === 'Inactif') ? 'selected' : '' ?>>Inactif</option>
        </select>
    </label>

    <div class="form-actions">
        <a class="btn secondary" href="index.php?controller=employe&action=index">Annuler</a>
        <button class="btn" type="submit"><?= e($submitLabel) ?></button>
    </div>
</form>
