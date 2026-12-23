<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Articles | DK Research CMS</title>
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body>
<header class="topbar"><a class="brand" href="/admin">DK<span>.</span> Research CMS</a><div class="topbar-actions"><a class="button button-quiet" href="/admin">Dashboard</a><form method="post" action="/admin/logout"><input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>"><button class="button button-quiet" type="submit">Sign out</button></form></div></header>
<main class="admin-shell editor-shell">
    <aside class="sidebar"><span class="eyebrow">Workspace</span><a href="/admin">Dashboard</a><a class="active" href="/admin/posts">Articles</a><a href="/admin/posts/new">Write article</a><a href="/admin/featured">Featured articles</a><a href="/research" target="_blank" rel="noopener noreferrer">Public research</a><h2 class="sidebar-heading">Recent articles</h2>
        <?php foreach ($posts as $item): ?><a class="post-nav" href="/admin/posts/<?= $escape($item['id']) ?>/edit"><span><?= $escape($item['title']) ?></span><small><?= $escape($item['status']) ?></small></a><?php endforeach; ?>
    </aside>
    <section class="admin-main">
        <div class="page-heading"><div><p class="eyebrow">Publishing</p><h1><?= $post['id'] ? 'Edit article' : 'Write an article' ?></h1></div><a class="button button-quiet" href="/admin/posts/new">New article</a></div>
        <?php if (!empty($saved)): ?><p class="notice notice-success" role="status">Saved.</p><?php endif; ?>
        <?php foreach (($errors ?? []) as $error): ?><p class="notice notice-error" role="alert"><?= $escape($error) ?></p><?php endforeach; ?>
        <form id="articleForm" method="post" action="/admin/posts/save">
            <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
            <input type="hidden" name="id" value="<?= $escape($post['id']) ?>">
            <input type="hidden" name="body_format" id="bodyFormat" value="markdown">
            <input type="hidden" name="body_visual" id="bodyVisual">
            <div class="panel article-fields">
                <label for="articleTitle">Title</label>
                <input id="articleTitle" name="title" maxlength="240" required value="<?= $escape($post['title']) ?>" placeholder="A clear, descriptive title">
                <label for="articleExcerpt">Summary</label>
                <textarea id="articleExcerpt" name="excerpt" rows="2" maxlength="500" placeholder="Short public summary"><?= $escape($post['excerpt']) ?></textarea>
                <div class="editor-toolbar" role="toolbar" aria-label="Article formatting">
                    <div class="editor-modes"><button class="button button-small is-active" type="button" data-editor-mode="markdown">Markdown</button><button class="button button-small" type="button" data-editor-mode="visual">Visual</button><button class="button button-small" type="button" data-preview-toggle>Preview</button></div>
                    <div class="format-tools" aria-label="Visual formatting">
                        <button class="button button-small" type="button" data-command="bold" aria-label="Bold"><strong>B</strong></button>
                        <button class="button button-small" type="button" data-command="italic" aria-label="Italic"><em>I</em></button>
                        <button class="button button-small" type="button" data-command="formatBlock" data-value="h2">H2</button>
                        <button class="button button-small" type="button" data-command="formatBlock" data-value="blockquote">Quote</button>
                        <button class="button button-small" type="button" data-command="insertUnorderedList" aria-label="Bulleted list">List</button>
                        <button class="button button-small" type="button" data-insert-code>Code</button>
                    </div>
                    <label class="button button-small import-label">Import .md<input type="file" accept=".md,.markdown,text/markdown,text/plain" data-import-markdown></label>
                    <button class="button button-small" type="button" data-export-markdown>Export .md</button>
                </div>
                <label class="sr-only" for="markdownSource">Markdown article content</label>
                <textarea id="markdownSource" name="body_markdown" class="article-editor" rows="22" maxlength="1000000" placeholder="# Start writing in Markdown"><?= $escape($post['body_markdown']) ?></textarea>
                <div id="visualSource" class="article-editor visual-editor" contenteditable="true" role="textbox" aria-label="Visual article editor" aria-multiline="true" hidden><?= $post['body_html'] ?? '' ?></div>
                <iframe id="articlePreview" class="preview-frame" title="Sanitized article preview" sandbox hidden></iframe>
                <div class="editor-footer"><span id="saveState" class="muted" role="status">Changes save automatically as a private draft.</span><span>Maximum content size: 1 MB</span></div>
            </div>
            <div class="panel publish-panel">
                <h2>Publication</h2>
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Publish now</option>
                    <option value="scheduled" <?= $post['status'] === 'scheduled' ? 'selected' : '' ?>>Schedule</option>
                </select>
                <label for="scheduledAt">Scheduled time (UTC)</label>
                <input id="scheduledAt" name="scheduled_at" type="datetime-local" value="<?= $escape(isset($post['scheduled_at']) && $post['scheduled_at'] ? str_replace(' ', 'T', substr((string)$post['scheduled_at'], 0, 16)) : '') ?>">
                <p class="small muted">Scheduled publication requires a server cron job; configure it before using this option.</p>
                <button class="button button-primary button-wide" type="submit">Save article</button>
                <?php if ($post['id']): ?><a class="button button-secondary button-wide" href="/admin/posts/<?= $escape($post['id']) ?>/preview" target="_blank" rel="noopener noreferrer">Preview saved version</a><?php endif; ?>
            </div>
        </form>
    </section>
</main>
<script src="/assets/js/admin.js" defer></script>
</body>
</html>
