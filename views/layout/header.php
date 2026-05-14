<?php
$pageTitle = $pageTitle ?? 'Gestion MVC';
$activeMenu = $activeMenu ?? '';

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php">Gestion MVC</a>
        <nav>
            <a class="<?= $activeMenu === 'employe' ? 'active' : '' ?>" href="index.php?controller=employe&action=index">Employes</a>
            <a class="<?= $activeMenu === 'vehicule' ? 'active' : '' ?>" href="index.php?controller=vehicule&action=index">Vehicules</a>
        </nav>
    </header>
