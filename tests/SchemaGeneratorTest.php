<?php

declare(strict_types=1);

namespace SeoSentinel\Tests;

use PHPUnit\Framework\TestCase;
use SeoSentinel\Generator\SchemaGenerator;

final class SchemaGeneratorTest extends TestCase
{
    public function testGeneratesValidJsonLdForServiceFaqAndBreadcrumbs(): void
    {
        $result = (new SchemaGenerator())->generate(
            'https://www.example.com/services/seo-audit',
            'SEO Аудит',
            'Полный аудит сайта',
            'технический аудит'
        );

        $this->assertSame('Service', $result['service']['type']);
        $this->assertSame('FAQPage', $result['faq']['type']);
        $this->assertSame(3, $result['faq']['items_count']);
        $this->assertSame('BreadcrumbList', $result['breadcrumbs']['type']);

        $service = json_decode($result['service']['json'], true);
        $this->assertIsArray($service);
        $this->assertSame('example.com', $service['provider']['name']);

        $breadcrumbs = json_decode($result['breadcrumbs']['json'], true);
        $this->assertCount(3, $breadcrumbs['itemListElement']);
        $this->assertSame('Seo Audit', $breadcrumbs['itemListElement'][2]['name']);

        $this->assertStringContainsString('<script type="application/ld+json">', $result['faq']['snippet']);
    }

    public function testUsesCustomFaqItemsWhenProvided(): void
    {
        $customFaq = [
            ['q' => 'Сколько длится аудит?', 'a' => '1 рабочий день.'],
        ];

        $result = (new SchemaGenerator())->generate(
            'https://example.com/',
            'Audit',
            'Description',
            'audit',
            $customFaq
        );

        $this->assertSame(1, $result['faq']['items_count']);
        $faq = json_decode($result['faq']['json'], true);
        $this->assertSame('Сколько длится аудит?', $faq['mainEntity'][0]['name']);
    }
}
