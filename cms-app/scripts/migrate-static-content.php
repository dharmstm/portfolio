<?php
declare(strict_types=1);

use PortfolioCms\Database\Database;
use PortfolioCms\Services\ArticleContent;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require dirname(__DIR__) . '/bootstrap/app.php';
$sourceRoot = dirname(__DIR__, 2);
$files = array_merge(
    glob($sourceRoot . '/research/cve-*.html') ?: [],
    array_map(static fn(string $name): string => $sourceRoot . '/' . $name, [
        'cyber-threats-and-attacks.html',
        'ethical-hacking-guide.html',
        'secure-coding-practices.html',
    ])
);
$db = Database::connection();
$content = new ArticleContent($config['storage'] . '/cache');
$inserted = 0;
$skipped = 0;
$dateFallbacks = 0;

foreach ($files as $file) {
    if (!is_file($file)) {
        continue;
    }
    $sourcePath = str_replace('\\', '/', substr($file, strlen($sourceRoot) + 1));
    $slug = strtolower(pathinfo($file, PATHINFO_FILENAME));
    if (preg_match('/^[a-z0-9-]{1,190}$/D', $slug) !== 1) {
        fwrite(STDERR, "Skipped unsupported file name: {$sourcePath}\n");
        $skipped++;
        continue;
    }

    $exists = $db->prepare('SELECT id FROM posts WHERE slug = :slug OR source_path = :source_path LIMIT 1');
    $exists->execute(['slug' => $slug, 'source_path' => $sourcePath]);
    if ($exists->fetchColumn()) {
        fwrite(STDOUT, "Already imported: {$sourcePath}\n");
        $skipped++;
        continue;
    }

    $source = file_get_contents($file);
    if ($source === false || strlen($source) > 5000000) {
        fwrite(STDERR, "Skipped unreadable or oversized file: {$sourcePath}\n");
        $skipped++;
        continue;
    }

    $dom = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    $loaded = $dom->loadHTML('<?xml encoding="UTF-8">' . $source, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    if (!$loaded) {
        fwrite(STDERR, "Skipped invalid HTML: {$sourcePath}\n");
        $skipped++;
        continue;
    }

    $xpath = new DOMXPath($dom);
    $titleNode = $xpath->query('(//main//article//h1 | //main//h1 | //h1)[1]')->item(0);
    $title = trim($titleNode?->textContent ?? '');
    if ($title === '') {
        $title = ucwords(str_replace('-', ' ', $slug));
    }
    $descriptionNode = $xpath->query('//meta[translate(@name,"DESCRIPTION","description")="description"]/@content')->item(0);
    $excerpt = trim($descriptionNode?->nodeValue ?? '');
    $articleNode = $xpath->query('//main//article[1]')->item(0)
        ?? $xpath->query('//main[1]')->item(0)
        ?? $xpath->query('//body[1]')->item(0);
    if (!$articleNode instanceof DOMElement) {
        fwrite(STDERR, "Skipped article without a content container: {$sourcePath}\n");
        $skipped++;
        continue;
    }

    $html = '';
    foreach ($articleNode->childNodes as $child) {
        $html .= $dom->saveHTML($child);
    }
    $bodyHtml = $content->purify($html);
    $markdown = $content->htmlToMarkdown($bodyHtml);
    $publishedAt = null;
    $dateNode = $xpath->query('//meta[@property="article:published_time"]/@content')->item(0);
    if ($dateNode instanceof DOMAttr && trim($dateNode->value) !== '') {
        try {
            $publishedAt = (new DateTimeImmutable($dateNode->value))->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
        } catch (Throwable) {
            $publishedAt = null;
        }
    }
    if ($publishedAt === null) {
        $datePublished = $xpath->query('//script[@type="application/ld+json"]')->item(0)?->textContent;
        if (is_string($datePublished)) {
            $metadata = json_decode($datePublished, true);
            if (is_array($metadata) && !empty($metadata['datePublished'])) {
                try {
                    $publishedAt = (new DateTimeImmutable((string)$metadata['datePublished']))->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
                } catch (Throwable) {
                    $publishedAt = null;
                }
            }
        }
    }
    if ($publishedAt === null) {
        $publishedAt = gmdate('Y-m-d H:i:s');
        $dateFallbacks++;
    }

    $statement = $db->prepare(
        'INSERT INTO posts (slug, title, excerpt, body_markdown, body_html, source_path, status, published_at)
         VALUES (:slug, :title, :excerpt, :markdown, :html, :source_path, "published", :published_at)'
    );
    $statement->execute([
        'slug' => $slug,
        'title' => mb_substr($title, 0, 240),
        'excerpt' => mb_substr($excerpt, 0, 500),
        'markdown' => $markdown,
        'html' => $bodyHtml,
        'source_path' => $sourcePath,
        'published_at' => $publishedAt,
    ]);
    $inserted++;
    fwrite(STDOUT, "Imported: {$sourcePath}\n");
}

fwrite(STDOUT, "Imported {$inserted}; skipped {$skipped}; publication dates defaulted to import time for {$dateFallbacks} article(s).\n");
