<?php
declare(strict_types=1);

use Dotenv\Dotenv;
use PortfolioCms\Database\Database;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

Dotenv::createImmutable($root)->safeLoad();

$environment = $_ENV['APP_ENV'] ?? 'production';
$debug = filter_var($_ENV['APP_DEBUG'] ?? 'false', FILTER_VALIDATE_BOOLEAN);
ini_set('display_errors', $debug && $environment !== 'production' ? '1' : '0');
error_reporting(E_ALL);

$storage = $_ENV['STORAGE_PATH'] ?? dirname($root) . '/storage';
if (!str_starts_with($storage, DIRECTORY_SEPARATOR) && !preg_match('/^[A-Za-z]:[\\\\\/]/', $storage)) {
    $storage = $root . DIRECTORY_SEPARATOR . $storage;
}
$storage = rtrim($storage, DIRECTORY_SEPARATOR);
foreach (['sessions', 'uploads/public', 'uploads/private', 'backups', 'logs', 'cache', 'exports'] as $directory) {
    $path = $storage . DIRECTORY_SEPARATOR . $directory;
    if (!is_dir($path) && !mkdir($path, 0700, true) && !is_dir($path)) {
        throw new RuntimeException("Unable to create private storage directory: {$directory}");
    }
}
$storage = realpath($storage) ?: throw new RuntimeException('Unable to resolve the private storage directory.');
$publicPath = realpath($root . DIRECTORY_SEPARATOR . 'public');
$normalizedStorage = strtolower(rtrim($storage, DIRECTORY_SEPARATOR)) . DIRECTORY_SEPARATOR;
$normalizedPublic = is_string($publicPath) ? strtolower(rtrim($publicPath, DIRECTORY_SEPARATOR)) . DIRECTORY_SEPARATOR : '';
if ($normalizedPublic !== '' && str_starts_with($normalizedStorage, $normalizedPublic)) {
    throw new RuntimeException('Private application storage must be outside the public document root.');
}

date_default_timezone_set('UTC');

if (preg_match('#^/admin(?:/|$)#', parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/') === 1) {
    session_name('portfolio_cms_session');
    session_save_path($storage . DIRECTORY_SEPARATOR . 'sessions');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $environment === 'production' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();

    if (isset($_SESSION['admin_id'])) {
        $timeout = max(300, (int)($_ENV['SESSION_IDLE_TIMEOUT'] ?? 1800));
        if (isset($_SESSION['last_activity']) && time() - (int)$_SESSION['last_activity'] > $timeout) {
            $_SESSION = [];
            session_regenerate_id(true);
        } else {
            $_SESSION['last_activity'] = time();
        }
    }
}

Database::configure($root);
$appKey = $_ENV['APP_KEY'] ?? '';
if (strlen($appKey) < 64) {
    throw new RuntimeException('APP_KEY must contain at least 64 characters. Generate a random secret before running the application.');
}

$config = [
    'root' => $root,
    'storage' => $storage,
    'environment' => $environment,
    'debug' => $debug,
    'app_key' => $appKey,
    'login_max_attempts' => max(3, (int)($_ENV['LOGIN_MAX_ATTEMPTS'] ?? 8)),
    'login_window_minutes' => max(5, (int)($_ENV['LOGIN_WINDOW_MINUTES'] ?? 15)),
];

set_exception_handler(static function (Throwable $exception) use ($config): void {
    $entry = sprintf(
        "[%s] %s in %s:%d\n",
        gmdate('c'),
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    );
    error_log($entry, 3, $config['storage'] . '/logs/application.log');
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'CMS error: ' . $exception->getMessage() . PHP_EOL);
        exit(1);
    }
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=UTF-8');
        header('Cache-Control: no-store, private');
    }
    echo $config['debug'] && $config['environment'] !== 'production'
        ? htmlspecialchars($exception->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        : 'An unexpected application error occurred. Please try again later.';
});

return $config;
