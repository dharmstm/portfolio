<?php
declare(strict_types=1);

namespace PortfolioCms\Security;

use PortfolioCms\Database\Database;

final class Auth
{
    public static function check(): bool
    {
        return ($_SESSION['admin_id'] ?? null) === 1;
    }

    public static function requireAdmin(): void
    {
        if (!self::check()) {
            header('Location: /admin/login', true, 303);
            exit;
        }
    }

    public static function attempt(string $email, string $password, array $config): bool
    {
        $db = Database::connection();
        $identity = hash_hmac('sha256', mb_strtolower(trim($email)), $config['app_key'], true);
        $ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $ipHash = hash_hmac('sha256', $ip, $config['app_key'], true);
        $cutoff = (new \DateTimeImmutable('now'))
            ->modify('-' . $config['login_window_minutes'] . ' minutes')
            ->format('Y-m-d H:i:s');

        $limit = $db->prepare(
            'SELECT COUNT(*) FROM login_attempts WHERE succeeded = 0 AND attempted_at >= :cutoff AND (identity_hash = :identity OR ip_hash = :ip)'
        );
        $limit->execute(['cutoff' => $cutoff, 'identity' => $identity, 'ip' => $ipHash]);
        if ((int)$limit->fetchColumn() >= $config['login_max_attempts']) {
            return false;
        }

        $statement = $db->prepare('SELECT id, email, password_hash FROM administrator WHERE id = 1 AND email = :email');
        $statement->execute(['email' => mb_strtolower(trim($email))]);
        $administrator = $statement->fetch();
        $dummyHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';
        $valid = password_verify($password, $administrator['password_hash'] ?? $dummyHash);

        $attempt = $db->prepare(
            'INSERT INTO login_attempts (identity_hash, ip_hash, succeeded) VALUES (:identity, :ip, :succeeded)'
        );
        $attempt->execute([
            'identity' => $identity,
            'ip' => $ipHash,
            'succeeded' => $administrator && $valid ? 1 : 0,
        ]);
        if (!$administrator || !$valid) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION = [
            'admin_id' => 1,
            'admin_email' => $administrator['email'],
            'last_activity' => time(),
            'csrf_token' => bin2hex(random_bytes(32)),
        ];
        $db->prepare('UPDATE administrator SET last_login_at = NOW() WHERE id = 1')->execute();
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
    }
}
