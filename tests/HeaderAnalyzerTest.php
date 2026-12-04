<?php

declare(strict_types=1);

namespace SeoSentinel\Tests;

use PHPUnit\Framework\TestCase;
use SeoSentinel\Analyzer\HeaderAnalyzer;

final class HeaderAnalyzerTest extends TestCase
{
    public function testDetectsHealthyHeaders(): void
    {
        $result = (new HeaderAnalyzer())->analyze([
            'Content-Type' => 'text/html; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
            'Strict-Transport-Security' => 'max-age=31536000',
        ]);

        $this->assertTrue($result['available']);
        $this->assertFalse($result['blocked_by_header']);
        $this->assertTrue($result['has_utf8']);
        $this->assertTrue($result['has_nosniff']);
        $this->assertTrue($result['has_hsts']);
        $this->assertSame([], $result['warnings']);
    }

    public function testFlagsNoindexAndMissingSecurityHeaders(): void
    {
        $result = (new HeaderAnalyzer())->analyze([
            'x-robots-tag' => 'noindex, nofollow',
            'content-type' => 'text/html; charset=windows-1251',
        ]);

        $this->assertTrue($result['blocked_by_header']);
        $this->assertFalse($result['has_utf8']);
        $this->assertFalse($result['has_nosniff']);
        $this->assertCount(4, $result['warnings']);
    }
}
