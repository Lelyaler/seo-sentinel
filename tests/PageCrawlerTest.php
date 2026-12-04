<?php

declare(strict_types=1);

namespace SeoSentinel\Tests;

use PHPUnit\Framework\TestCase;
use SeoSentinel\Analyzer\PageCrawler;

final class PageCrawlerTest extends TestCase
{
    public function testExtractsMetaHeadingsImagesSchemaAndLinks(): void
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html lang="ru">
<head>
    <title>Технический SEO и GEO аудит сайтов на WordPress</title>
    <meta name="description" content="Полный технический аудит сайтов на WordPress и WooCommerce: Core Web Vitals, Schema.org JSON-LD, индексация и оптимизация под AI-поиск.">
    <link rel="canonical" href="https://example.com/seo-audit">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="SEO Sentinel Audit">
    <script type="application/ld+json">{"@context":"https://schema.org","@type":"Service","name":"SEO Audit"}</script>
</head>
<body>
    <nav><a href="/menu">Menu</a></nav>
    <main>
        <h1>Технический аудит</h1>
        <h2>Этапы работы</h2>
        <p>Быстрая проверка сайта без лишнего кода.</p>
        <ul><li>Проверка тегов</li><li>JSON-LD</li></ul>
        <table><tr><th>Параметр</th></tr></table>
        <img src="/a.webp" alt="График">
        <img src="/b.webp" alt="">
        <a href="/pricing">Цены</a>
        <a href="https://external.org/docs">Docs</a>
        <a href="#top">Top</a>
        <a href="mailto:hi@example.com">Mail</a>
    </main>
    <script>console.log("ignore me");</script>
</body>
</html>
HTML;

        $result = (new PageCrawler())->analyze($html, 'https://example.com/seo-audit');

        $this->assertSame('good', $result['title']['status']);
        $this->assertSame('good', $result['meta_description']['status']);
        $this->assertTrue($result['canonical']['is_present']);
        $this->assertSame('index, follow', $result['robots']);
        $this->assertSame('SEO Sentinel Audit', $result['opengraph']['title']);

        $this->assertSame(1, $result['headings']['counts']['h1']);
        $this->assertSame(1, $result['headings']['counts']['h2']);

        $this->assertSame(2, $result['images']['total']);
        $this->assertSame(1, $result['images']['missing_alt']);
        $this->assertSame(['/b.webp'], $result['images']['sample_missing']);

        $this->assertTrue($result['schema']['has_schema']);
        $this->assertSame('Service', $result['schema']['schemas'][0]['type']);

        $this->assertSame(2, $result['links']['internal']);
        $this->assertSame(1, $result['links']['external']);
        $this->assertSame(1, $result['elements']['tables']);
        $this->assertSame(1, $result['elements']['lists']);
        $this->assertStringNotContainsString('ignore me', $result['content']['clean_text_preview']);
    }

    public function testEmptyHtmlReportsCriticalMetaAndZeroCounts(): void
    {
        $result = (new PageCrawler())->analyze('<html><body></body></html>', 'https://example.com/');

        $this->assertSame('critical', $result['title']['status']);
        $this->assertSame('critical', $result['meta_description']['status']);
        $this->assertFalse($result['canonical']['is_present']);
        $this->assertFalse($result['schema']['has_schema']);
        $this->assertSame(0, $result['images']['total']);
        $this->assertSame(0, $result['content']['word_count']);
    }
}
