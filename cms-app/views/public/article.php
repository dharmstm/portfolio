<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="<?= !empty($preview) ? 'noindex,nofollow' : 'index,follow' ?>">
    <meta name="description" content="<?= $escape($post['meta_description'] ?: $post['excerpt']) ?>">
    <link rel="canonical" href="<?= $escape(rtrim($_ENV['APP_URL'] ?? '', '/') . '/research/' . ($post['slug'] ?? '')) ?>">
    <link rel="stylesheet" href="/assets/css/public.css">
    <title><?= $escape($post['meta_title'] ?: $post['title']) ?> | Dharmendra Kumar</title>
</head>
<body class="public-page">
<header class="public-header"><a href="/" class="public-brand">Dharmendra Kumar<span>.</span></a><nav><a href="/research">Research</a><?php if (!empty($preview)): ?><span class="preview-indicator">Private preview</span><?php endif; ?></nav></header>
<main class="public-main article-reading">
    <nav class="breadcrumbs" aria-label="Breadcrumb"><a href="/research">Research</a><span>/</span><?= $escape($post['title']) ?></nav>
    <article>
        <header class="article-heading"><p class="eyebrow">Cybersecurity Research</p><h1><?= $escape($post['title']) ?></h1><p class="lead"><?= $escape($post['excerpt']) ?></p><?php if (!empty($post['published_at'])): ?><time datetime="<?= $escape($post['published_at']) ?>"><?= $escape($post['published_at']) ?> UTC</time><?php endif; ?></header>
        <div class="article-body"><?= $post['body_html'] ?></div>
    </article>
</main>
<footer class="public-footer">© <?= gmdate('Y') ?> Dharmendra Kumar</footer>
</body>
</html>
