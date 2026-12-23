<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Cybersecurity research and vulnerability disclosure articles by Dharmendra Kumar.">
    <link rel="stylesheet" href="/assets/css/public.css">
    <title>Research | Dharmendra Kumar</title>
</head>
<body class="public-page">
<header class="public-header"><a href="/" class="public-brand">Dharmendra Kumar<span>.</span></a><nav><a href="/research">Research</a><a href="/admin/login">Admin</a></nav></header>
<main class="public-main">
    <p class="eyebrow">Verified vulnerability research</p><h1>Cybersecurity Research</h1>
    <p class="lead">Vulnerability disclosures, CVE analysis, and defensive security research.</p>
    <?php if (!$posts): ?><p class="empty-state">No public articles have been published yet.</p><?php endif; ?>
    <section class="article-list" aria-label="Published articles">
    <?php foreach ($posts as $post): ?>
        <article class="public-card">
            <p class="article-date"><?= $escape($post['published_at']) ?></p>
            <h2><a href="/research/<?= rawurlencode($post['slug']) ?>"><?= $escape($post['title']) ?></a></h2>
            <p><?= $escape($post['excerpt']) ?></p>
            <a class="read-link" href="/research/<?= rawurlencode($post['slug']) ?>">Read article</a>
        </article>
    <?php endforeach; ?>
    </section>
</main>
<footer class="public-footer">© <?= gmdate('Y') ?> Dharmendra Kumar</footer>
</body>
</html>
