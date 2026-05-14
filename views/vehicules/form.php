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
        <input type="text" name="matricule" value="<?= e($vehicule['matricule'] ?? '') ?>" required>
    </label>

    <label>
        Marque
        <input type="text" name="marque" value="<?= e($vehicule['marque'] ?? '') ?>" required>
    </label>

    <label>
        Modele
        <input type="text" name="modele" value="<?= e($vehicule['modele'] ?? '') ?>" required>
    </label>

    <label>
        Kilometrage
        <input type="number" name="kilometrage" min="0" step="1" value="<?= e($vehicule['kilometrage'] ?? '0') ?>" required>
    </label>

    <div class="form-actions">
        <a class="btn secondary" href="index.php?controller=vehicule&action=index">Annuler</a>
        <button class="btn" type="submit"><?= e($submitLabel) ?></button>
    </div>
</form>
