<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        throw new RuntimeException('Session expirée. Rechargez la page puis réessayez.');
    }
}

function post_value(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function post_raw(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function redirect_to(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function app_login_url(): string
{
    $scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    if (basename($scriptDirectory) === 'views') {
        $scriptDirectory = dirname($scriptDirectory);
    }

    return rtrim($scriptDirectory, '/') . '/login.php';
}

function require_login(): void
{
    if (empty($_SESSION['user'])) {
        redirect_to(app_login_url());
    }
}

function require_admin(): void
{
    require_login();
    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        throw new RuntimeException('Cette action est réservée aux administrateurs.');
    }
}

function generate_student_id(PDO $pdo, int $departmentId): int
{
    $statement = $pdo->prepare('SELECT prefixe FROM departements WHERE id = ? FOR UPDATE');
    $statement->execute([$departmentId]);
    $prefix = $statement->fetchColumn();
    if ($prefix === false) {
        throw new RuntimeException('Département introuvable.');
    }

    $start = (int) $prefix * 1000;
    $end = $start + 999;
    $statement = $pdo->prepare('SELECT MAX(student_id) FROM students WHERE departement_id = ?');
    $statement->execute([$departmentId]);
    $lastId = $statement->fetchColumn();

    if ($lastId === null) {
        return $start;
    }
    if ((int) $lastId >= $end) {
        throw new RuntimeException('La série de matricules de ce département est complète.');
    }

    return (int) $lastId + 1;
}

function store_student_photo(?array $file): ?string
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) {
        throw new RuntimeException('Impossible de téléverser la photo. Veuillez réessayer.');
    }
    if ((int) $file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('La photo ne doit pas dépasser 2 Mo.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime])) {
        throw new RuntimeException('Seuls les formats JPG, PNG et WEBP sont acceptés.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    $destination = dirname(__DIR__) . '/uploads/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Impossible d’enregistrer la photo.');
    }

    return $filename;
}

function remove_student_photo(?string $filename): void
{
    if ($filename === null || $filename === '') {
        return;
    }
    if (basename($filename) !== $filename) {
        throw new RuntimeException('Nom de fichier photo invalide.');
    }
    $path = dirname(__DIR__) . '/uploads/' . $filename;
    if (is_file($path) && !unlink($path)) {
        throw new RuntimeException('Impossible de supprimer l’ancienne photo.');
    }
}

function validate_student_input(): array
{
    $student = [
        'nom' => post_value('nom'),
        'prenom' => post_value('prenom'),
        'date_naissance' => post_value('date_naissance'),
        'sexe' => post_value('sexe'),
        'email' => post_value('email'),
        'telephone' => post_value('telephone'),
        'departement_id' => filter_var($_POST['departement_id'] ?? null, FILTER_VALIDATE_INT),
        'parcours_id' => filter_var($_POST['parcours_id'] ?? null, FILTER_VALIDATE_INT),
    ];

    $date = $student['date_naissance'] === ''
        ? null
        : DateTime::createFromFormat('!Y-m-d', $student['date_naissance']);
    if ($student['nom'] === '' || $student['prenom'] === ''
        || ($student['date_naissance'] !== '' && (!$date || $date->format('Y-m-d') !== $student['date_naissance']))
        || !in_array($student['sexe'], ['M', 'F'], true)
        || !filter_var($student['email'], FILTER_VALIDATE_EMAIL)
        || strlen($student['telephone']) > 20
        || !$student['departement_id'] || !$student['parcours_id']) {
        throw new RuntimeException('Vérifiez le nom, le prénom, le sexe, l’adresse e-mail, le téléphone, le département et le parcours.');
    }

    return $student;
}

function page_title(string $view): string
{
    return [
        'dashboard' => 'Tableau de bord',
        'ajouter' => 'Ajouter un étudiant',
        'liste' => 'Liste des étudiants',
        'detail' => 'Détail de l’étudiant',
        'modifier' => 'Modifier un étudiant',
        'supprimer' => 'Mettre à la corbeille',
        'corbeille' => 'Corbeille',
        'emploi' => 'Cours et emploi du temps',
        'cours_detail' => 'Détails du cours',
        'fiche_inscription' => 'Fiche d’inscription',
        'carte_etudiant' => 'Carte étudiant',
        'departements' => 'Gestion des départements',
        'gestion' => 'Gestion des données',
        'inscriptions' => 'Inscriptions',
        'profil' => 'Mon profil',
    ][$view] ?? 'Gestion des étudiants';
}

function french_weekday_label(int $day): string
{
    return [
        1 => 'Lundi',
        2 => 'Mardi',
        3 => 'Mercredi',
        4 => 'Jeudi',
        5 => 'Vendredi',
        6 => 'Samedi',
    ][$day] ?? 'Jour inconnu';
}

function french_status_label(string $value): string
{
    return [
        'actif' => 'Actif',
        'archive' => 'Archivé',
        'en_attente' => 'En attente',
        'validee' => 'Validée',
        'refusee' => 'Refusée',
        'inscription' => 'Inscription',
        'reinscription' => 'Réinscription',
    ][$value] ?? ucfirst(str_replace('_', ' ', $value));
}
