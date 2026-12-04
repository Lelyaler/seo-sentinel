<?php

declare(strict_types=1);

namespace SeoSentinel\Tests;

use PHPUnit\Framework\TestCase;
use SeoSentinel\Evaluator\GeoScorer;

final class GeoScorerTest extends TestCase
{
    public function testEmptyPageGetsLowGrade(): void
    {
        $r = (new GeoScorer())->evaluate([], 'seo');

        $this->assertSame(0, $r['score']);
        $this->assertStringStartsWith('D', $r['grade']);
        $this->assertNotEmpty($r['recommendations']);
    }

    public function testQuestionHeadingsRaiseScore(): void
    {
        $page = ['headings' => ['h2' => ['Как заказать?', 'Сколько стоит?', 'Почему мы?']]];
        $r = (new GeoScorer())->evaluate($page, 'seo');

        $this->assertGreaterThanOrEqual(25, $r['score']);
    }

    public function testScoreNeverExceedsMax(): void
    {
        $r = (new GeoScorer())->evaluate([], 'seo');

        $this->assertLessThanOrEqual($r['max_score'], $r['score']);
    }

    public function testLlmsTxtPresenceAddsStrength(): void
    {
        $r = (new GeoScorer())->evaluate(['llms_txt' => ['present' => true]], 'seo');

        $this->assertStringContainsString('/llms.txt', implode(' ', $r['strengths']));
    }
}
