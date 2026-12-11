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
if (($_SESSION['user']['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Réservé aux administrateurs.');
}

header('Content-Type: application/sql; charset=UTF-8');
header('Content-Disposition: attachment; filename="gestion_inscriptions_export.sql"');
header('Cache-Control: no-store');
echo "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n";

foreach (['users', 'departements', 'parcours', 'students', 'inscriptions'] as $table) {
    $definition = $pdo->query('SHOW CREATE TABLE `' . $table . '`')->fetch(PDO::FETCH_NUM);
    if (!$definition || !isset($definition[1])) {
        throw new RuntimeException('Impossible de lire la structure de la table ' . $table . '.');
    }
    echo "\nDROP TABLE IF EXISTS `{$table}`;\n" . $definition[1] . ";\n";
    $rows = $pdo->query('SELECT * FROM `' . $table . '`');
    while ($row = $rows->fetch(PDO::FETCH_ASSOC)) {
        $columns = array_map(static function (string $column): string {
            return '`' . str_replace('`', '``', $column) . '`';
        }, array_keys($row));
        $values = array_map(static function (mixed $value) use ($pdo): string {
            return $value === null ? 'NULL' : $pdo->quote((string) $value);
        }, array_values($row));
        echo 'INSERT INTO `' . $table . '` (' . implode(',', $columns) . ') VALUES ('
            . implode(',', $values) . ");\n";
    }
}
echo "SET FOREIGN_KEY_CHECKS=1;\n";
