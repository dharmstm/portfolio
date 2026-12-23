<?php
declare(strict_types=1);

namespace PortfolioCms\Services;

use HTMLPurifier;
use HTMLPurifier_Config;
use League\CommonMark\MarkdownConverter;
use League\HTMLToMarkdown\HtmlConverter;

final class ArticleContent
{
    public function __construct(private readonly string $cachePath)
    {
    }

    public function markdownToHtml(string $markdown): string
    {
        $converter = new MarkdownConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 20,
        ]);
        return $this->purify((string)$converter->convert($markdown));
    }

    public function htmlToMarkdown(string $html): string
    {
        $cleanHtml = $this->purify($html);
        $converter = new HtmlConverter();
        return $converter->convert($cleanHtml);
    }

    public function purify(string $html): string
    {
        $config = HTMLPurifier_Config::createDefault();
        $config->set('HTML.Allowed', 'p,br,hr,h1,h2,h3,h4,h5,h6,strong,b,em,i,del,blockquote,ul,ol,li,pre,code,a[href|title],img[src|alt|title],table,thead,tbody,tr,th,td');
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);
        $config->set('Cache.SerializerPath', $this->cachePath);
        $config->set('HTML.Nofollow', true);
        return (new HTMLPurifier($config))->purify($html);
    }
}
