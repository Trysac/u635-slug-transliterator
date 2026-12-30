<?php

declare(strict_types=1);

namespace Trysac\SlugTransliterator\Tests;

use PHPUnit\Framework\TestCase;
use Trysac\SlugTransliterator\Slugger;

/**
 * Behaviour tests for text normalisation performed by Slugger.
 *
 * @internal
 */
final class TextTest extends TestCase
{
    public function testWhitespaceAndPunctuationCollapseToSingleHyphen(): void
    {
        self::assertSame('hello-world', Slugger::slug('  Hello,   World!  '));
    }

    public function testLettersAndDigitsAreKept(): void
    {
        self::assertSame('abc-123', Slugger::slug('ABC 123'));
    }

    public function testInputWithNothingTransliterableUsesFallback(): void
    {
        self::assertSame('n-a', Slugger::slug('!!!'));
    }

    public function testSeparatorsAreNormalised(): void
    {
        self::assertSame('a-b', Slugger::slug('a_- -b'));
    }
}
