# SEO Sentinel - Technical SEO & GEO Audit Toolkit

![CI](https://github.com/Lelyaler/seo-sentinel/actions/workflows/ci.yml/badge.svg)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4)
![Architecture](https://img.shields.io/badge/Architecture-OOP%20%7C%20PSR--4-blue)
![License](https://img.shields.io/badge/License-MIT-green)

Инструмент технического SEO-аудита и Generative Engine Optimization (GEO) на чистом PHP 8.2+. Выполняет глубокий DOM/XPath-анализ страниц, оценку структуры под AI-поисковики (Perplexity, ChatGPT Search, Google AI Overviews), автогенерацию микроразметки Schema.org JSON-LD и готовых сниппетов для WordPress.

## Основные возможности

1. **On-Page & DOM аудит** (`PageCrawler`) - анализ мета-тегов, иерархии заголовков H1-H6, атрибутов `alt`, `canonical`, OpenGraph и времени ответа сервера (TTFB).
2. **Content Gap анализ** (`CompetitorAnalyzer`) - проверка наличия обязательных коммерческих и доверительных блоков (цены, FAQ, гарантии, этапы работы).
3. **GEO Score** (`GeoScorer`) - оценка готовности контента к цитированию в AI-выдаче (вопросно-ответная структура, списки, таблицы, фактологическая плотность).
4. **Генератор Schema.org JSON-LD** (`SchemaGenerator`) - формирование валидной микроразметки `FAQPage`, `Service` и `BreadcrumbList`.
5. **Симулятор сниппета SERP** (`SerpPreviewData`) - проверка длины и обрезки Title/Description для Google и Яндекса.
6. **Интеграция с WordPress** (`WordPressIntegrationGenerator`) - генерация готового PHP-кода для `functions.php` (`wp_head`) или отдельного мини-плагина.
7. **Режим анализа сырого HTML** (`Client`) - поддержка аудита страниц, закрытых Cloudflare WAF, через прямой ввод HTML-кода (с fallback без cURL).
8. **Экспорт отчётов в PDF** - чистые `@media print` стили для коммерческих аудитов.

## Архитектура и стек

- **PHP 8.2+** (`declare(strict_types=1);`), ООП, пространство имён `SeoSentinel\`, автозагрузка **PSR-4** (Composer + встроенный fallback).
- **Нативные расширения PHP** (`dom`, `libxml`, `curl`, `json`, `mbstring`) без тяжёлых runtime-зависимостей.
- **Качество кода и тесты:** `phpunit/phpunit`, `squizlabs/php_codesniffer` (PSR-12), GitHub Actions CI (PHP 8.2 / 8.3).
- **Интерфейс:** CLI-утилита (`bin/seo-sentinel`), веб-дашборд (`public/index.php`) и встроенный JSON API (`?api=1`).

## Структура проекта

```text
├── .github/workflows/ci.yml              # CI: PHPCS (PSR-12) + PHPUnit
├── bin/seo-sentinel                      # CLI-утилита
├── public/index.php                      # Web-дашборд и JSON API
├── src/
│   ├── Analyzer/
│   │   ├── CompetitorAnalyzer.php        # Content Gap анализ
│   │   └── PageCrawler.php               # DOMDocument & XPath парсер
│   ├── Evaluator/
│   │   └── GeoScorer.php                 # Расчёт GEO Score
│   ├── Exception/
│   │   └── SeoException.php              # Кастомные исключения
│   ├── Generator/
│   │   ├── CopywriterBriefGenerator.php  # Генератор ТЗ копирайтеру
│   │   ├── SchemaGenerator.php           # Генератор Schema.org JSON-LD
│   │   ├── SerpPreviewData.php           # Симулятор SERP-сниппетов
│   │   └── WordPressIntegrationGenerator.php
│   ├── Http/
│   │   └── Client.php                    # HTTP-клиент с SSRF-защитой и WAF-детектором
│   ├── Service/
│   │   └── AuditService.php              # Оркестратор аудита
│   └── autoload.php
├── tests/                                # Юнит-тесты PHPUnit
├── composer.json
├── phpcs.xml.dist
└── phpunit.xml.dist
```

## Быстрый старт

### Web-дашборд (Docker)

```bash
docker run -d --name seo_sentinel_web --net=host -v "$PWD:/app" -w /app php:8.2-cli php -S 0.0.0.0:8000 -t public
```

Откройте `http://localhost:8000` в браузере.

### CLI-аудит

```bash
php bin/seo-sentinel analyze https://wordpress.org --keyword="content management system"
```

### JSON API

```bash
curl -s "http://localhost:8000/?api=1&url=https://wordpress.org&keyword=cms"
```

### Тесты и проверка стиля кода

```bash
composer install
composer cs
composer test
```

## Автор

**Valeriya Cherniavskaya** - [GitHub](https://github.com/Lelyaler) | [Portfolio](https://lelyaler.github.io/Portfolio/)
