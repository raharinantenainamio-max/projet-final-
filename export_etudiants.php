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
require_login();

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="etudiants_' . date('Y-m-d_H-i-s') . '.csv"');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
$output = fopen('php://output', 'wb');
if ($output === false) {
    throw new RuntimeException('Impossible de créer le fichier CSV.');
}
if (fwrite($output, "\xEF\xBB\xBF") !== 3) {
    throw new RuntimeException('Impossible d’écrire le marqueur UTF-8 du fichier CSV.');
}
$writeCsvRow = static function (array $fields) use ($output): void {
    if (fputcsv($output, $fields, ';', '"', '') === false) {
        throw new RuntimeException('Impossible d’écrire une ligne dans le fichier CSV.');
    }
};
$writeCsvRow(['Matricule', 'Nom', 'Prénom', 'Date de naissance', 'Sexe', 'E-mail', 'Téléphone', 'Département', 'Parcours', 'Statut']);
$statement = $pdo->query(
    'SELECT s.student_id, s.nom, s.prenom, s.date_naissance, s.sexe, s.email, s.telephone,
     d.nom AS departement, p.nom AS parcours, s.statut FROM students s
     JOIN departements d ON d.id=s.departement_id JOIN parcours p ON p.id=s.parcours_id
     ORDER BY s.student_id'
);
while ($row = $statement->fetch(PDO::FETCH_NUM)) {
    $fields = array_map(static function (mixed $value): string {
        $field = (string) ($value ?? '');
        return preg_match('/^[\x00-\x20]*[=+\-@]/', $field) === 1 ? "'" . $field : $field;
    }, $row);
    $writeCsvRow($fields);
}
fclose($output);
