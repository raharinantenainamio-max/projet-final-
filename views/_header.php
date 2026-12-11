<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$navItems = [
    'dashboard' => 'Tableau de bord',
    'liste' => 'Étudiants',
    'corbeille' => 'Corbeille',
    'ajouter' => 'Ajouter',
    'inscriptions' => 'Inscriptions',
    'emploi' => 'Cours / emploi du temps',
    'departements' => 'Départements',
    'gestion' => 'Gestion',
    'profil' => 'Mon profil',
];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(page_title($view)) ?> · Campus</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="app">
<aside class="sidebar">
    <a class="brand" href="index.php"><span class="brand-mark">C</span><span>Campus<small>GESTION ÉTUDIANTE</small></span></a>
    <nav>
        <?php foreach ($navItems as $key => $label): ?>
            <?php if (in_array($key, ['gestion', 'departements'], true) && $user['role'] !== 'admin') continue; ?>
            <a class="<?= $view === $key ? 'active' : '' ?>" href="index.php?view=<?= e($key) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-user">
        <strong><?= e($user['nom']) ?></strong>
        <small><?= $user['role'] === 'admin' ? 'Administrateur' : 'Secrétaire' ?></small>
    </div>
</aside>
<main class="content">
    <header class="topbar"><div><span class="muted">ESPACE ADMINISTRATIF</span><h1><?= e(page_title($view)) ?></h1></div>
        <div class="topbar-actions">
            <details class="account-menu">
                <summary class="button secondary">Mon compte <span aria-hidden="true">⌄</span></summary>
                <div class="account-menu-items">
                    <a href="index.php?view=profil">Mon profil</a>
                    <form method="post" action="logout.php">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <button type="submit">Déconnexion</button>
                    </form>
                </div>
            </details>
        </div>
    </header>
    <?php if (is_array($flash)): ?>
        <div class="notice <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>
