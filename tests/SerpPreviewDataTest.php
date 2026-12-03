<?php

declare(strict_types=1);

namespace SeoSentinel\Tests;

use PHPUnit\Framework\TestCase;
use SeoSentinel\Generator\SerpPreviewData;

final class SerpPreviewDataTest extends TestCase
{
    public function testShortTitleIsNotTruncated(): void
    {
        $r = (new SerpPreviewData())->generate('https://example.com/a/b', 'Short title', 'Desc');

        $this->assertFalse($r['google']['is_title_truncated']);
        $this->assertSame('example.com › a › b', $r['google']['breadcrumb']);
    }

    public function testLongTitleIsTruncatedForGoogleAndYandex(): void
    {
        $title = str_repeat('a', 61);
        $r = (new SerpPreviewData())->generate('https://example.com', $title, 'Desc');

        $this->assertTrue($r['google']['is_title_truncated']);
        $this->assertTrue($r['yandex']['is_title_truncated']);
        $this->assertSame(63, mb_strlen($r['google']['title']));
    }

    public function testEmptyTitleFallsBackToPlaceholder(): void
    {
        $r = (new SerpPreviewData())->generate('https://example.com', '', '');

        $this->assertNotSame('', $r['google']['title']);
    }
}
