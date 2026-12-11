<?php
declare(strict_types=1);

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/config.php';

if (!empty($_SESSION['user'])) {
    redirect_to('index.php');
}

$error = '';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
        $email = post_value('email');
        $password = post_raw('mot_de_passe');
        $statement = $pdo->prepare('SELECT id, nom, email, mot_de_passe, role FROM users WHERE email = ?');
        $statement->execute([$email]);
        $user = $statement->fetch();
        if (!$user || !password_verify($password, $user['mot_de_passe'])) {
            throw new RuntimeException('Adresse e-mail ou mot de passe incorrect.');
        }
        session_regenerate_id(true);
        unset($user['mot_de_passe']);
        $_SESSION['user'] = $user;
        redirect_to('index.php');
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · Gestion étudiants</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
<main class="auth-card">
    <section class="auth-welcome">
        <span class="auth-brand-mark" aria-hidden="true">C</span>
        <div>
            <p class="auth-eyebrow">CAMPUS · GESTION ÉTUDIANTE</p>
            <h1>Bonjour et bienvenue&nbsp;!</h1>
            <p>Retrouvez votre espace de gestion des étudiants et des inscriptions.</p>
        </div>
    </section>
    <section class="auth-form-panel">
        <div class="auth-form-content">
            <h2>Connexion</h2>
            <p class="auth-subtitle">Connectez-vous à votre espace administratif.</p>
            <?php if (is_array($flash)): ?><div class="notice <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
            <?php if ($error !== ''): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label class="auth-field">
                    <span>Adresse e-mail</span>
                    <span class="auth-input-wrap">
                        <input type="email" name="email" placeholder="nom@exemple.com" required autocomplete="username">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/></svg>
                    </span>
                </label>
                <label class="auth-field">
                    <span>Mot de passe</span>
                    <span class="auth-input-wrap">
                        <input type="password" name="mot_de_passe" placeholder="Votre mot de passe" required autocomplete="current-password">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3M12 14v3"/></svg>
                    </span>
                </label>
                <button class="button primary auth-submit" type="submit">Se connecter</button>
            </form>
            <p class="auth-footnote">Accès réservé au personnel autorisé.</p>
        </div>
    </section>
</main>
</body>
</html>
