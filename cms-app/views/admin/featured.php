<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Featured articles | DK Research CMS</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
<header class="topbar"><a class="brand" href="/admin">DK<span>.</span> Research CMS</a><div class="topbar-actions"><a class="button button-quiet" href="/admin">Dashboard</a><form method="post" action="/admin/logout"><input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>"><button class="button button-quiet" type="submit">Sign out</button></form></div></header>
<main class="admin-shell">
    <aside class="sidebar"><span class="eyebrow">Workspace</span><a href="/admin">Dashboard</a><a href="/admin/posts">Articles</a><a href="/admin/posts/new">Write article</a><a class="active" href="/admin/featured">Featured articles</a></aside>
    <section class="admin-main">
        <div class="page-heading"><div><p class="eyebrow">Homepage curation</p><h1>Featured articles</h1><p class="muted">Choose and order up to six published articles.</p></div></div>
        <?php if (!empty($saved)): ?><p class="notice notice-success" role="status">Featured article order saved.</p><?php endif; ?>
        <form method="post" action="/admin/featured" class="panel">
            <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
            <?php foreach (range(1, 6) as $slot): ?>
                <label for="slot-<?= $slot ?>">Card <?= $slot ?></label>
                <select id="slot-<?= $slot ?>" name="slots[<?= $slot ?>]">
                    <option value="">Not selected</option>
                    <?php foreach ($articles as $article): ?>
                        <option value="<?= $escape($article['id']) ?>" <?= $slots[$slot] === (string)$article['id'] ? 'selected' : '' ?>><?= $escape($article['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php endforeach; ?>
            <?php if (!$articles): ?><p class="muted">Publish an article before selecting featured content.</p><?php endif; ?>
            <button class="button button-primary" type="submit">Save featured order</button>
        </form>
    </section>
</main>
</body>
</html>
