<?php

declare(strict_types=1);

namespace SeoSentinel\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SeoSentinel\Exception\SeoException;
use SeoSentinel\Http\Client;

final class ClientTest extends TestCase
{
    #[DataProvider('unsafeUrlsProvider')]
    public function testBlocksInvalidAndSsrfUrls(string $url): void
    {
        $this->expectException(SeoException::class);

        (new Client())->assertSafeUrl($url);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function unsafeUrlsProvider(): array
    {
        return [
            'malformed' => ['not-a-url'],
            'file scheme' => ['file:///etc/passwd'],
            'ftp scheme' => ['ftp://example.com/file.txt'],
            'localhost' => ['http://localhost:8080/admin'],
            'subdomain localhost' => ['http://api.localhost/'],
            'internal domain' => ['http://metadata.internal/'],
            'loopback ipv4' => ['http://127.0.0.1/'],
            'link-local metadata' => ['http://169.254.169.254/latest/meta-data/'],
            'private 10/8' => ['http://10.0.0.1/'],
            'private 192.168/16' => ['http://192.168.1.10/'],
            'loopback ipv6' => ['http://[::1]/'],
        ];
    }

    public function testAllowsPublicIpUrl(): void
    {
        (new Client())->assertSafeUrl('https://93.184.216.34/page');

        $this->addToAssertionCount(1);
    }
}
