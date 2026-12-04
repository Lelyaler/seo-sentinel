<?php

declare(strict_types=1);

namespace SeoSentinel\Analyzer;

class HeaderAnalyzer
{
    /**
     * Analyze SEO- and security-relevant HTTP response headers.
     *
     * @param array<string, string> $headers Lowercase header map
     * @return array<string, mixed>
     */
    public function analyze(array $headers): array
    {
        $normalized = [];
        foreach ($headers as $name => $value) {
            $normalized[strtolower(trim((string) $name))] = trim((string) $value);
        }

        $xRobotsTag = $normalized['x-robots-tag'] ?? '';
        $isBlockedByHeader = $xRobotsTag !== ''
            && (str_contains(strtolower($xRobotsTag), 'noindex') || str_contains(strtolower($xRobotsTag), 'none'));

        $cacheControl = $normalized['cache-control'] ?? '';
        $contentType = $normalized['content-type'] ?? '';
        $hasUtf8 = $contentType === '' || str_contains(strtolower($contentType), 'utf-8');
        $hasNoSniff = strtolower($normalized['x-content-type-options'] ?? '') === 'nosniff';
        $hasHsts = ($normalized['strict-transport-security'] ?? '') !== '';

        $warnings = [];
        if ($isBlockedByHeader) {
            $warnings[] = "Заголовок X-Robots-Tag содержит директиву блокировки индексации ({$xRobotsTag}).";
        }
        if ($cacheControl === '') {
            $warnings[] = 'Отсутствует заголовок Cache-Control (стоит настроить кэширование статики/страниц).';
        }
        if (!$hasUtf8) {
            $warnings[] = "Кодировка в Content-Type не UTF-8 ({$contentType}).";
        }
        if (!$hasNoSniff) {
            $warnings[] = 'Не задан заголовок безопасности X-Content-Type-Options: nosniff.';
        }

        return [
            'available' => count($normalized) > 0,
            'x_robots_tag' => $xRobotsTag,
            'blocked_by_header' => $isBlockedByHeader,
            'cache_control' => $cacheControl,
            'content_type' => $contentType,
            'has_utf8' => $hasUtf8,
            'has_nosniff' => $hasNoSniff,
            'has_hsts' => $hasHsts,
            'warnings' => $warnings,
        ];
    }
}
