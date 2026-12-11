<?php
declare(strict_types=1);

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/config.php';

if ((int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) {
    http_response_code(403);
    exit('Un compte existe déjà. Supprimez le fichier creer_admin.php après l’installation.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
        $name = post_value('nom');
        $email = post_value('email');
        $password = post_raw('mot_de_passe');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
            throw new RuntimeException('Veuillez saisir un nom, une adresse e-mail et un mot de passe de 10 caractères minimum.');
        }
        $statement = $pdo->prepare('INSERT INTO users (nom,email,mot_de_passe,role) VALUES (?,?,?,?)');
        $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'admin']);
        set_flash('success', 'Le compte administrateur a été créé. Vous pouvez vous connecter.');
        redirect_to('login.php');
    } catch (RuntimeException $exception) {
        $error = $exception->getMessage();
    } catch (PDOException $exception) {
        $error = 'Impossible d’enregistrer le compte. Cette adresse e-mail est peut-être déjà utilisée.';
    }
}
?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Créer le premier administrateur</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><main class="login-card"><h1>Créer le premier administrateur</h1>
<?php if ($error !== ''): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label class="field">Nom complet<input name="nom" required></label>
<label class="field">E-mail<input type="email" name="email" required></label>
<label class="field">Mot de passe<input type="password" name="mot_de_passe" minlength="10" required></label>
<button class="button primary" type="submit">Créer l’administrateur</button></form>
<p>Après installation, supprimez ou renommez <code>creer_admin.php</code>.</p></main></body></html>
