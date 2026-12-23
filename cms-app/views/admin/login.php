<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Administrator sign in | DK Research CMS</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="auth-page">
<main class="auth-card">
    <a class="brand" href="/">DK<span>.</span> Research CMS</a>
    <p class="eyebrow">Private administrator access</p>
    <h1>Sign in</h1>
    <p class="muted">Personal publishing dashboard for Dharmendra Kumar.</p>
    <?php if ($error): ?><p class="notice notice-error" role="alert"><?= $escape($error) ?></p><?php endif; ?>
    <form method="post" action="/admin/login" autocomplete="on">
        <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
        <label for="email">Administrator email</label>
        <input id="email" name="email" type="email" autocomplete="username" required maxlength="254">
        <label for="password">Password</label>
        <div class="password-row">
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button type="button" class="button button-quiet" data-toggle-password>Show</button>
        </div>
        <button class="button button-primary button-wide" type="submit">Sign in securely</button>
    </form>
    <p class="small muted">No public registration or additional administrator accounts are available.</p>
</main>
<script src="/assets/js/admin.js" defer></script>
</body>
</html>
