<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Dashboard | DK Research CMS</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
<header class="topbar"><a class="brand" href="/admin">DK<span>.</span> Research CMS</a><div class="topbar-actions"><span class="muted"><?= $escape($email) ?></span><form method="post" action="/admin/logout"><input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>"><button class="button button-quiet" type="submit">Sign out</button></form></div></header>
<main class="admin-shell">
    <aside class="sidebar"><span class="eyebrow">Workspace</span><a class="active" href="/admin">Dashboard</a><a href="/admin/posts">Articles</a><a href="/admin/posts/new">Write article</a><a href="/admin/featured">Featured articles</a><a href="/research" target="_blank" rel="noopener noreferrer">Public research</a></aside>
    <section class="admin-main">
        <div class="page-heading"><div><p class="eyebrow">Personal publishing</p><h1>Dashboard</h1><p class="muted">Database-backed article totals.</p></div><a class="button button-primary" href="/admin/posts/new">Write an article</a></div>
        <div class="stat-grid">
            <article class="stat-card"><span>Total articles</span><strong><?= $escape($stats['total']) ?></strong></article>
            <article class="stat-card"><span>Drafts</span><strong><?= $escape($stats['drafts']) ?></strong></article>
            <article class="stat-card"><span>Published</span><strong><?= $escape($stats['published']) ?></strong></article>
            <article class="stat-card"><span>Scheduled</span><strong><?= $escape($stats['scheduled']) ?></strong></article>
        </div>
        <section class="panel"><h2>Start publishing</h2><p>Save a draft or publish an article. Public pages expose only published content.</p><a class="button button-secondary" href="/admin/posts">Manage articles</a></section>
    </section>
</main>
</body>
</html>
