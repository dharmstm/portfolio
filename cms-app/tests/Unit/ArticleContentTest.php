<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PortfolioCms\Services\ArticleContent;

final class ArticleContentTest extends TestCase
{
    private string $cachePath;
    private ArticleContent $content;

    protected function setUp(): void
    {
        $this->cachePath = sys_get_temp_dir() . '/portfolio-cms-tests-' . bin2hex(random_bytes(6));
        mkdir($this->cachePath, 0700, true);
        $this->content = new ArticleContent($this->cachePath);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->cachePath . '/*') ?: [] as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        rmdir($this->cachePath);
    }

    public function testMarkdownCodeRemainsInertAndUnsafeLinksAreRemoved(): void
    {
        $html = $this->content->markdownToHtml(
            '<script>alert(1)</script>' . "\n\n" . '[unsafe](javascript:alert(1))' . "\n\n" . '`<img src=x onerror=alert(1)>`'
        );

        self::assertStringNotContainsString('<script', strtolower($html));
        self::assertStringNotContainsString('javascript:', strtolower($html));
        self::assertStringNotContainsString('<img', strtolower($html));
        self::assertStringContainsString('&lt;img', strtolower($html));
    }

    public function testVisualHtmlIsPurifiedBeforeItCanBeRendered(): void
    {
        $html = $this->content->purify(
            '<p onclick="alert(1)">Safe text</p><img src="https://example.invalid/x.png" onerror="alert(1)"><script>alert(1)</script>'
        );

        self::assertStringContainsString('Safe text', $html);
        self::assertStringNotContainsString('onclick', strtolower($html));
        self::assertStringNotContainsString('onerror', strtolower($html));
        self::assertStringNotContainsString('<script', strtolower($html));
    }
}
