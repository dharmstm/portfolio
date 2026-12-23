<?php
declare(strict_types=1);

use PortfolioCms\Database\Database;
use PortfolioCms\Security\Auth;
use PortfolioCms\Security\Csrf;
use PortfolioCms\Services\ArticleContent;

$config = require dirname(__DIR__) . '/bootstrap/app.php';
date_default_timezone_set('UTC');

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'; img-src 'self' data:; style-src 'self'; script-src 'self'");
if ($config['environment'] === 'production' && !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$db = Database::connection();
$articleContent = new ArticleContent($config['storage'] . '/cache');

$escape = static fn(mixed $value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$render = static function (string $view, array $data = []) use ($config): void {
    extract($data, EXTR_SKIP);
    require $config['root'] . '/views/' . $view . '.php';
};
$notFound = static function (): never {
    http_response_code(404);
    echo 'Not found';
    exit;
};
$requirePostCsrf = static function (): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Csrf::verify($_POST['_csrf'] ?? null)) {
        http_response_code(419);
        echo 'The request could not be verified. Reload the page and try again.';
        exit;
    }
};

if ($path === '/admin/login' && $method === 'GET') {
    if (Auth::check()) {
        header('Location: /admin', true, 303);
        exit;
    }
    header('Cache-Control: no-store, private');
    $render('admin/login', ['csrf' => Csrf::token(), 'error' => null, 'escape' => $escape]);
    exit;
}

if ($path === '/admin/login' && $method === 'POST') {
    $requirePostCsrf();
    header('Cache-Control: no-store, private');
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (Auth::attempt($email, $password, $config)) {
        header('Location: /admin', true, 303);
        exit;
    }
    http_response_code(401);
    $render('admin/login', [
        'csrf' => Csrf::token(),
        'error' => 'Sign-in failed or the temporary attempt limit was reached.',
        'escape' => $escape,
    ]);
    exit;
}

if ($path === '/admin/logout' && $method === 'POST') {
    Auth::requireAdmin();
    $requirePostCsrf();
    Auth::logout();
    header('Location: /admin/login', true, 303);
    exit;
}

if ($path === '/admin' && $method === 'GET') {
    Auth::requireAdmin();
    header('Cache-Control: no-store, private');
    $stats = [
        'total' => (int)$db->query('SELECT COUNT(*) FROM posts WHERE status <> "trash"')->fetchColumn(),
        'drafts' => (int)$db->query('SELECT COUNT(*) FROM posts WHERE status = "draft"')->fetchColumn(),
        'published' => (int)$db->query('SELECT COUNT(*) FROM posts WHERE status = "published"')->fetchColumn(),
        'scheduled' => (int)$db->query('SELECT COUNT(*) FROM posts WHERE status = "scheduled"')->fetchColumn(),
    ];
    $render('admin/dashboard', ['stats' => $stats, 'email' => $_SESSION['admin_email'] ?? '', 'escape' => $escape, 'csrf' => Csrf::token()]);
    exit;
}

if ($path === '/admin/featured' && $method === 'GET') {
    Auth::requireAdmin();
    header('Cache-Control: no-store, private');
    $articles = $db->query(
        'SELECT id, title FROM posts WHERE status = "published" AND published_at <= UTC_TIMESTAMP() ORDER BY published_at DESC'
    )->fetchAll();
    $featured = $db->query(
        'SELECT fp.slot, fp.post_id FROM featured_posts fp JOIN posts p ON p.id = fp.post_id
         WHERE p.status = "published" AND p.published_at <= UTC_TIMESTAMP() ORDER BY fp.slot'
    )->fetchAll();
    $slots = array_fill(1, 6, '');
    foreach ($featured as $item) {
        $slots[(int)$item['slot']] = (string)$item['post_id'];
    }
    $render('admin/featured', ['articles' => $articles, 'slots' => $slots, 'csrf' => Csrf::token(), 'escape' => $escape, 'saved' => isset($_GET['saved'])]);
    exit;
}

if ($path === '/admin/featured' && $method === 'POST') {
    Auth::requireAdmin();
    $requirePostCsrf();
    $submitted = $_POST['slots'] ?? [];
    if (!is_array($submitted)) {
        http_response_code(422);
        echo 'Invalid featured article selection.';
        exit;
    }
    $selections = [];
    foreach (range(1, 6) as $slot) {
        $value = trim((string)($submitted[$slot] ?? ''));
        if ($value === '') {
            continue;
        }
        if (!ctype_digit($value) || isset($selections[$value])) {
            http_response_code(422);
            echo 'Select at most six different published articles.';
            exit;
        }
        $selections[$value] = $slot;
    }
    if ($selections) {
        $placeholders = implode(',', array_fill(0, count($selections), '?'));
        $check = $db->prepare(
            'SELECT COUNT(*) FROM posts WHERE status = "published" AND published_at <= UTC_TIMESTAMP() AND id IN (' . $placeholders . ')'
        );
        $check->execute(array_keys($selections));
        if ((int)$check->fetchColumn() !== count($selections)) {
            http_response_code(422);
            echo 'Only currently published articles can be featured.';
            exit;
        }
    }
    $db->beginTransaction();
    try {
        $db->exec('DELETE FROM featured_posts');
        $insert = $db->prepare('INSERT INTO featured_posts (slot, post_id) VALUES (:slot, :post_id)');
        foreach ($selections as $postId => $slot) {
            $insert->execute(['slot' => $slot, 'post_id' => $postId]);
        }
        $db->commit();
    } catch (Throwable $exception) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $exception;
    }
    header('Location: /admin/featured?saved=1', true, 303);
    exit;
}

if (($path === '/admin/posts' || $path === '/admin/posts/new') && $method === 'GET') {
    Auth::requireAdmin();
    header('Cache-Control: no-store, private');
    $posts = $db->query('SELECT id, title, slug, status, updated_at FROM posts WHERE status <> "trash" ORDER BY updated_at DESC LIMIT 100')->fetchAll();
    $post = ['id' => '', 'title' => '', 'slug' => '', 'excerpt' => '', 'body_markdown' => '', 'body_html' => '', 'status' => 'draft', 'scheduled_at' => ''];
    $render('admin/posts', ['posts' => $posts, 'post' => $post, 'csrf' => Csrf::token(), 'escape' => $escape, 'saved' => isset($_GET['saved'])]);
    exit;
}

if (preg_match('#^/admin/posts/([1-9][0-9]*)/edit$#D', $path, $matches) === 1 && $method === 'GET') {
    Auth::requireAdmin();
    header('Cache-Control: no-store, private');
    $statement = $db->prepare('SELECT * FROM posts WHERE id = :id AND status <> "trash"');
    $statement->execute(['id' => $matches[1]]);
    $post = $statement->fetch();
    if (!$post) {
        $notFound();
    }
    $autosave = $db->prepare('SELECT title, excerpt, body_markdown, body_html FROM post_autosaves WHERE post_id = :id');
    $autosave->execute(['id' => $post['id']]);
    $draft = $autosave->fetch();
    if ($draft) {
        $post = array_merge($post, $draft);
    }
    $posts = $db->query('SELECT id, title, slug, status, updated_at FROM posts WHERE status <> "trash" ORDER BY updated_at DESC LIMIT 100')->fetchAll();
    $render('admin/posts', ['posts' => $posts, 'post' => $post, 'csrf' => Csrf::token(), 'escape' => $escape, 'saved' => isset($_GET['saved'])]);
    exit;
}

if ($path === '/admin/editor/render' && $method === 'POST') {
    Auth::requireAdmin();
    $requirePostCsrf();
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store, private');
    $markdown = (string)($_POST['body_markdown'] ?? '');
    $format = (string)($_POST['body_format'] ?? 'markdown');
    $htmlInput = (string)($_POST['body_html'] ?? '');
    if (strlen($markdown) > 1000000 || strlen($htmlInput) > 1000000) {
        http_response_code(413);
        echo json_encode(['error' => 'Article content exceeds the 1 MB limit.'], JSON_THROW_ON_ERROR);
        exit;
    }
    if (!in_array($format, ['markdown', 'visual'], true)) {
        http_response_code(422);
        echo json_encode(['error' => 'Invalid editor input.'], JSON_THROW_ON_ERROR);
        exit;
    }
    $html = $format === 'visual'
        ? $articleContent->purify($htmlInput)
        : $articleContent->markdownToHtml($markdown);
    echo json_encode(['html' => $html], JSON_THROW_ON_ERROR);
    exit;
}

if ($path === '/admin/editor/convert' && $method === 'POST') {
    Auth::requireAdmin();
    $requirePostCsrf();
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store, private');
    $html = (string)($_POST['body_html'] ?? '');
    if (strlen($html) > 1000000) {
        http_response_code(413);
        echo json_encode(['error' => 'Article content exceeds the 1 MB limit.'], JSON_THROW_ON_ERROR);
        exit;
    }
    echo json_encode(['markdown' => $articleContent->htmlToMarkdown($html)], JSON_THROW_ON_ERROR);
    exit;
}

if ($path === '/admin/posts/autosave' && $method === 'POST') {
    Auth::requireAdmin();
    $requirePostCsrf();
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store, private');
    $id = trim((string)($_POST['id'] ?? ''));
    $title = trim((string)($_POST['title'] ?? ''));
    $excerpt = trim((string)($_POST['excerpt'] ?? ''));
    $format = (string)($_POST['body_format'] ?? 'markdown');
    $markdown = (string)($_POST['body_markdown'] ?? '');
    $visualHtml = (string)($_POST['body_visual'] ?? '');
    if (!in_array($format, ['markdown', 'visual'], true) || strlen($visualHtml) > 1000000) {
        http_response_code(422);
        echo json_encode(['error' => 'Invalid editor input.'], JSON_THROW_ON_ERROR);
        exit;
    }
    if ($format === 'visual') {
        $markdown = $articleContent->htmlToMarkdown($visualHtml);
    }
    if (mb_strlen($title) > 240 || mb_strlen($excerpt) > 500 || strlen($markdown) > 1000000) {
        http_response_code(422);
        echo json_encode(['error' => 'Check the title, summary, and article length.'], JSON_THROW_ON_ERROR);
        exit;
    }
    if ($id === '' && $title === '' && trim($markdown) === '') {
        echo json_encode(['ok' => true, 'id' => null], JSON_THROW_ON_ERROR);
        exit;
    }
    if ($id !== '' && !ctype_digit($id)) {
        http_response_code(422);
        echo json_encode(['error' => 'Invalid article identifier.'], JSON_THROW_ON_ERROR);
        exit;
    }
    $bodyHtml = $articleContent->markdownToHtml($markdown);
    if ($id === '') {
        $title = $title !== '' ? $title : 'Untitled draft';
        $slug = trim((string)preg_replace('/[^a-z0-9]+/', '-', mb_strtolower($title)), '-');
        $slug = $slug !== '' ? $slug : 'draft';
        $base = $slug;
        $suffix = 2;
        $exists = $db->prepare('SELECT COUNT(*) FROM posts WHERE slug = :slug');
        do {
            $exists->execute(['slug' => $slug]);
            if ((int)$exists->fetchColumn() === 0) {
                break;
            }
            $slug = $base . '-' . $suffix++;
        } while (true);
        $insert = $db->prepare(
            'INSERT INTO posts (slug, title, excerpt, body_markdown, body_html, status)
             VALUES (:slug, :title, :excerpt, :markdown, :html, "draft")'
        );
        $insert->execute(['slug' => $slug, 'title' => $title, 'excerpt' => $excerpt, 'markdown' => '', 'html' => '']);
        $id = (string)$db->lastInsertId();
    } else {
        $exists = $db->prepare('SELECT COUNT(*) FROM posts WHERE id = :id AND status <> "trash"');
        $exists->execute(['id' => $id]);
        if ((int)$exists->fetchColumn() !== 1) {
            $notFound();
        }
    }
    $save = $db->prepare(
        'INSERT INTO post_autosaves (post_id, title, excerpt, body_markdown, body_html)
         VALUES (:id, :title, :excerpt, :markdown, :html)
         ON DUPLICATE KEY UPDATE title = VALUES(title), excerpt = VALUES(excerpt),
         body_markdown = VALUES(body_markdown), body_html = VALUES(body_html), saved_at = UTC_TIMESTAMP()'
    );
    $save->execute([
        'id' => $id,
        'title' => $title !== '' ? $title : 'Untitled draft',
        'excerpt' => $excerpt,
        'markdown' => $markdown,
        'html' => $bodyHtml,
    ]);
    echo json_encode(['ok' => true, 'id' => (int)$id, 'saved_at' => gmdate(DATE_ATOM)], JSON_THROW_ON_ERROR);
    exit;
}

if ($path === '/admin/posts/save' && $method === 'POST') {
    Auth::requireAdmin();
    $requirePostCsrf();
    $id = trim((string)($_POST['id'] ?? ''));
    $title = trim((string)($_POST['title'] ?? ''));
    $excerpt = trim((string)($_POST['excerpt'] ?? ''));
    $format = (string)($_POST['body_format'] ?? 'markdown');
    $markdown = (string)($_POST['body_markdown'] ?? '');
    $visualHtml = (string)($_POST['body_visual'] ?? '');
    if (!in_array($format, ['markdown', 'visual'], true) || strlen($visualHtml) > 1000000) {
        http_response_code(422);
        echo 'Invalid editor input.';
        exit;
    }
    if ($format === 'visual') {
        $markdown = $articleContent->htmlToMarkdown($visualHtml);
    }
    $status = (string)($_POST['status'] ?? 'draft');
    $scheduledInput = trim((string)($_POST['scheduled_at'] ?? ''));
    $errors = [];
    if ($title === '' || mb_strlen($title) > 240) {
        $errors[] = 'Enter a title of 1 to 240 characters.';
    }
    if (mb_strlen($excerpt) > 500) {
        $errors[] = 'The summary cannot exceed 500 characters.';
    }
    if (strlen($markdown) > 1000000) {
        $errors[] = 'Article content exceeds the 1 MB limit.';
    }
    if (in_array($status, ['published', 'scheduled'], true) && trim($markdown) === '') {
        $errors[] = 'Add article content before publishing or scheduling.';
    }
    if (!in_array($status, ['draft', 'published', 'scheduled'], true)) {
        $errors[] = 'Choose a supported publication state.';
    }
    $scheduledAt = null;
    if ($status === 'scheduled') {
        $date = \DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $scheduledInput, new \DateTimeZone('UTC'));
        $dateErrors = \DateTimeImmutable::getLastErrors();
        $hasDateErrors = is_array($dateErrors) && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0);
        if (!$date || $hasDateErrors || $date <= new \DateTimeImmutable('now', new \DateTimeZone('UTC'))) {
            $errors[] = 'Choose a future publication time in UTC.';
        } else {
            $scheduledAt = $date->format('Y-m-d H:i:s');
        }
    }
    if ($errors) {
        http_response_code(422);
        $posts = $db->query('SELECT id, title, slug, status, updated_at FROM posts WHERE status <> "trash" ORDER BY updated_at DESC LIMIT 100')->fetchAll();
        $post = ['id' => $id, 'title' => $title, 'slug' => '', 'excerpt' => $excerpt, 'body_markdown' => $markdown, 'body_html' => $articleContent->markdownToHtml($markdown), 'status' => $status, 'scheduled_at' => $scheduledInput];
        $render('admin/posts', ['posts' => $posts, 'post' => $post, 'csrf' => Csrf::token(), 'escape' => $escape, 'errors' => $errors]);
        exit;
    }

    $bodyHtml = $articleContent->markdownToHtml($markdown);
    $slugBase = trim((string)preg_replace('/[^a-z0-9]+/', '-', mb_strtolower($title)), '-');
    $slugBase = $slugBase !== '' ? $slugBase : 'article';
    $publishedAt = $status === 'published' ? gmdate('Y-m-d H:i:s') : null;

    $db->beginTransaction();
    try {
        if ($id !== '') {
            if (!ctype_digit($id)) {
                throw new RuntimeException('Invalid article identifier.');
            }
            $existing = $db->prepare('SELECT id, slug FROM posts WHERE id = :id AND status <> "trash" FOR UPDATE');
            $existing->execute(['id' => $id]);
            $current = $existing->fetch();
            if (!$current) {
                $notFound();
            }
            $revision = $db->prepare(
                'INSERT INTO post_revisions (post_id, title, excerpt, body_markdown, status)
                 SELECT id, title, excerpt, body_markdown, status FROM posts WHERE id = :id'
            );
            $revision->execute(['id' => $id]);
            $update = $db->prepare(
                'UPDATE posts SET title = :title, excerpt = :excerpt, body_markdown = :markdown, body_html = :html,
                 status = :status, scheduled_at = :scheduled_at, published_at = COALESCE(published_at, :published_at)
                 WHERE id = :id'
            );
            $update->execute([
                'title' => $title, 'excerpt' => $excerpt, 'markdown' => $markdown, 'html' => $bodyHtml,
                'status' => $status, 'scheduled_at' => $scheduledAt, 'published_at' => $publishedAt, 'id' => $id,
            ]);
            if ($status !== 'published') {
                $db->prepare('DELETE FROM featured_posts WHERE post_id = :id')->execute(['id' => $id]);
            }
        } else {
            $slug = $slugBase;
            $base = $slug;
            $suffix = 2;
            $exists = $db->prepare('SELECT COUNT(*) FROM posts WHERE slug = :slug');
            do {
                $exists->execute(['slug' => $slug]);
                if ((int)$exists->fetchColumn() === 0) {
                    break;
                }
                $slug = $base . '-' . $suffix++;
            } while (true);
            $insert = $db->prepare(
                'INSERT INTO posts (slug, title, excerpt, body_markdown, body_html, status, scheduled_at, published_at)
                 VALUES (:slug, :title, :excerpt, :markdown, :html, :status, :scheduled_at, :published_at)'
            );
            $insert->execute([
                'slug' => $slug, 'title' => $title, 'excerpt' => $excerpt, 'markdown' => $markdown,
                'html' => $bodyHtml, 'status' => $status, 'scheduled_at' => $scheduledAt, 'published_at' => $publishedAt,
            ]);
            $id = (string)$db->lastInsertId();
        }
        $db->prepare('DELETE FROM post_autosaves WHERE post_id = :id')->execute(['id' => $id]);
        $db->commit();
    } catch (Throwable $exception) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $exception;
    }
    header('Location: /admin/posts/' . rawurlencode($id) . '/edit?saved=1', true, 303);
    exit;
}

if (preg_match('#^/admin/posts/([1-9][0-9]*)/preview$#D', $path, $matches) === 1 && $method === 'GET') {
    Auth::requireAdmin();
    header('Cache-Control: no-store, private');
    $statement = $db->prepare('SELECT title, excerpt, body_html FROM posts WHERE id = :id');
    $statement->execute(['id' => $matches[1]]);
    $post = $statement->fetch();
    if (!$post) {
        $notFound();
    }
    $render('public/article', ['post' => $post, 'escape' => $escape, 'preview' => true]);
    exit;
}

if ($path === '/research' && $method === 'GET') {
    $posts = $db->query(
        'SELECT title, slug, excerpt, published_at FROM posts WHERE status = "published" AND published_at <= UTC_TIMESTAMP() ORDER BY published_at DESC'
    )->fetchAll();
    $render('public/research', ['posts' => $posts, 'escape' => $escape]);
    exit;
}

if (preg_match('#^/research/([a-z0-9-]+)$#D', $path, $matches) === 1 && $method === 'GET') {
    $statement = $db->prepare(
        'SELECT title, slug, excerpt, body_html, meta_title, meta_description, published_at FROM posts
         WHERE slug = :slug AND status = "published" AND published_at <= UTC_TIMESTAMP()'
    );
    $statement->execute(['slug' => $matches[1]]);
    $post = $statement->fetch();
    if (!$post) {
        $notFound();
    }
    $render('public/article', ['post' => $post, 'escape' => $escape, 'preview' => false]);
    exit;
}

if ($path === '/' && $method === 'GET') {
    header('Location: /research', true, 302);
    exit;
}

$notFound();
