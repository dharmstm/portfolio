<?php
declare(strict_types=1);

use PortfolioCms\Database\Database;

$config = require dirname(__DIR__) . '/bootstrap/app.php';
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$db = Database::connection();
$db->exec(
    'CREATE TABLE IF NOT EXISTS schema_migrations (
        version VARCHAR(190) NOT NULL PRIMARY KEY,
        checksum CHAR(64) NOT NULL,
        applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);
$lock = $db->query("SELECT GET_LOCK('portfolio_cms_migrations', 10)")->fetchColumn();
if ((int)$lock !== 1) {
    throw new RuntimeException('Could not acquire the database migration lock.');
}

try {
    $files = glob($config['root'] . '/database/migrations/*.sql');
    sort($files, SORT_STRING);
    foreach ($files as $file) {
        $version = basename($file);
        $checksum = hash_file('sha256', $file);
        $check = $db->prepare('SELECT checksum FROM schema_migrations WHERE version = :version');
        $check->execute(['version' => $version]);
        $applied = $check->fetchColumn();
        if (is_string($applied)) {
            if (!hash_equals($applied, $checksum)) {
                throw new RuntimeException("Applied migration {$version} has changed; create a new migration instead.");
            }
            fwrite(STDOUT, "Already applied: {$version}\n");
            continue;
        }

        $sql = file_get_contents($file);
        if ($sql === false) {
            throw new RuntimeException("Could not read migration {$version}.");
        }
        $statements = preg_split('/;\s*(?:\r?\n|$)/', $sql) ?: [];
        foreach ($statements as $statementSql) {
            if (trim($statementSql) !== '') {
                $db->exec($statementSql);
            }
        }
        $record = $db->prepare('INSERT INTO schema_migrations (version, checksum) VALUES (:version, :checksum)');
        $record->execute(['version' => $version, 'checksum' => $checksum]);
        fwrite(STDOUT, "Applied: {$version}\n");
    }
} finally {
    $db->query("SELECT RELEASE_LOCK('portfolio_cms_migrations')");
}
