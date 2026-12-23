<?php
declare(strict_types=1);

use PortfolioCms\Database\Database;

require dirname(__DIR__) . '/bootstrap/app.php';
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$email = trim((string)getenv('CMS_ADMIN_EMAIL'));
$password = (string)getenv('CMS_ADMIN_PASSWORD');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($password) < 15) {
    fwrite(STDERR, "Set CMS_ADMIN_EMAIL and a unique CMS_ADMIN_PASSWORD of at least 15 characters in the process environment.\n");
    exit(2);
}

$db = Database::connection();
$existing = (int)$db->query('SELECT COUNT(*) FROM administrator')->fetchColumn();
if ($existing !== 0) {
    fwrite(STDERR, "The single administrator is already configured. Use the password recovery CLI procedure; this command never creates another account.\n");
    exit(3);
}

$algorithm = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT;
$hash = password_hash($password, $algorithm);
if (!is_string($hash)) {
    throw new RuntimeException('Password hashing failed.');
}
if (function_exists('sodium_memzero')) {
    sodium_memzero($password);
} else {
    $password = '';
}
putenv('CMS_ADMIN_PASSWORD');
unset($_ENV['CMS_ADMIN_PASSWORD'], $_SERVER['CMS_ADMIN_PASSWORD']);
$statement = $db->prepare('INSERT INTO administrator (id, email, password_hash) VALUES (1, :email, :password_hash)');
$statement->execute(['email' => mb_strtolower($email), 'password_hash' => $hash]);
fwrite(STDOUT, "The single administrator account has been created.\n");
