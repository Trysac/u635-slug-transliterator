<?php

declare(strict_types=1);

namespace Trysac\SlugTransliterator\Tests;

use PHPUnit\Framework\TestCase;
use Trysac\SlugTransliterator\LanguageRules;

/**
 * Tests for the LanguageRules mapping tables.
 *
 * @internal
 */
final class LanguageRulesTest extends TestCase
{
    public function testDefaultMappingContainsCommonCharacters(): void
    {
        $map = LanguageRules::mapping();
        self::assertArrayHasKey('é', $map);
        self::assertSame('e', $map['é']);
        self::assertArrayNotHasKey('漢', $map);
        self::assertArrayHasKey('α', $map);
        self::assertArrayHasKey('я', $map);
        self::assertArrayHasKey("\u{0301}", $map);
        self::assertSame('', $map["\u{0301}"]);
    }

    public function testGermanOverride(): void
    {
        $map = LanguageRules::mapping('de');
        self::assertArrayHasKey('ä', $map);
        self::assertSame('ae', $map['ä']);
        self::assertArrayHasKey('ö', $map);
        self::assertSame('oe', $map['ö']);
        self::assertArrayHasKey('ü', $map);
        self::assertSame('ue', $map['ü']);
        self::assertArrayHasKey('ß', $map);
        self::assertSame('ss', $map['ß']);
    }

    public function testUnsupportedLanguageFallsBackToDefault(): void
    {
        $map = LanguageRules::mapping('xx');
        self::assertArrayHasKey('ü', $map);
        self::assertSame('u', $map['ü']);
        self::assertArrayHasKey('ß', $map);
        self::assertSame('ss', $map['ß']);
    }
}
