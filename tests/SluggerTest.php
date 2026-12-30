<?php

declare(strict_types=1);

namespace Trysac\SlugTransliterator\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Trysac\SlugTransliterator\Slugger;

/**
 * Tests for the Slugger public API.
 *
 * @internal
 */
final class SluggerTest extends TestCase
{
    /**
     * @return iterable<string, array{string, ?string, ?int, string, string}>
     */
    public static function acceptanceExamples(): iterable
    {
        yield 'spanish' => ['Ñandú y café', null, null, 'n-a', 'nandu-y-cafe'];
        yield 'german default' => ['Über Größe', null, null, 'n-a', 'uber-grosse'];
        yield 'german language' => ['Über Größe', 'de', null, 'n-a', 'ueber-groesse'];
        yield 'cyrillic' => ['Привет мир', null, null, 'n-a', 'privet-mir'];
        yield 'greek' => ['Καλημέρα', null, null, 'n-a', 'kalimera'];
        yield 'maxLength: 10 on hello big world' => ['hello big world', null, 10, 'n-a', 'hello-big'];
        yield 'maxLength cut long word' => ['supercalifragilistic', null, 10, 'n-a', 'supercalif'];
        yield 'empty fallback' => ['漢字', null, null, 'n-a', 'n-a'];
        yield 'empty fallback custom' => ['', null, null, 'fallback', 'fallback'];
    }

    #[DataProvider('acceptanceExamples')]
    public function testSlugAcceptance(string $input, ?string $language, ?int $maxLength, string $fallback, string $expected): void
    {
        self::assertSame($expected, Slugger::slug($input, $language, $maxLength, $fallback));
    }

    public function testComposedAndDecomposedE(): void
    {
        $composed = "\u{00E9}"; // é
        $decomposed = "e\u{0301}"; // e + combining acute
        $message = 'composed and decomposed forms must give the same slug with no need for the intl extension';
        self::assertSame('e', Slugger::slug($composed), $message);
        self::assertSame('e', Slugger::slug($decomposed), $message);
    }

    public function testDecomposedLettersFollowTheSameRuleAsComposedOnes(): void
    {
        self::assertSame('ueber', Slugger::slug("U\u{0308}ber", 'de'));
        self::assertSame('uber', Slugger::slug("U\u{0308}ber"));
        self::assertSame('moy', Slugger::slug('мой'));
        self::assertSame('moy', Slugger::slug("мои\u{0306}"));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function otherAlphabets(): iterable
    {
        yield 'ukrainian' => ['Київ і Ґанок є', 'kiiv-i-ganok-ye'];
        yield 'serbian' => ['Љубав Њујорк Џеп', 'ljubav-njujork-dzep'];
        yield 'romanian' => ['Știință și țară', 'stiinta-si-tara'];
        yield 'vietnamese' => ['Tiếng Việt', 'tieng-viet'];
        yield 'polytonic greek' => ['ἀρχῇ', 'archi'];
        yield 'capital sharp s' => ['GROẞ', 'gross'];
    }

    #[DataProvider('otherAlphabets')]
    public function testLettersOfOtherAlphabets(string $input, string $expected): void
    {
        self::assertSame($expected, Slugger::slug($input));
        self::assertSame([], Slugger::explain($input));
    }

    public function testUnicodeSpacesAndDashesSeparateWords(): void
    {
        $input = "a\u{00A0}b\u{2013}c\u{3000}d\u{2028}e\u{2014}f";
        self::assertSame('a-b-c-d-e-f', Slugger::slug($input));
        self::assertSame([], Slugger::explain($input));
    }

    public function testMaxLengthKeepsAWordThatEndsExactlyAtTheLimit(): void
    {
        self::assertSame('hello-big', Slugger::slug('hello big world', null, 9));
        self::assertSame('hello', Slugger::slug('hello big world', null, 8));
        self::assertSame('hello', Slugger::slug('hello big world', null, 6));
        self::assertSame('hello', Slugger::slug('hello big world', null, 5));
        self::assertSame('hell', Slugger::slug('hello big world', null, 4));
    }

    public function testUniqueChecksTheSlugItReturnsWhenTheBaseIsCut(): void
    {
        $taken = ['very-long'];
        $result = Slugger::unique('very-long-base', fn(string $s): bool => in_array($s, $taken, true), 10);
        self::assertSame('very-lon-2', $result);
    }

    public function testExplainKeepsInputOrderAndRepeats(): void
    {
        self::assertSame(['漢', '!', '漢'], Slugger::explain('漢a!漢'));
    }

    public function testExplainRemovesUnmapped(): void
    {
        $removed = Slugger::explain('漢a');
        self::assertSame(['漢'], $removed);
    }

    public function testExplainWithCombiningMarkDoesNotListIt(): void
    {
        $removed = Slugger::explain("e\u{0301}");
        self::assertSame([], $removed);
    }

    public function testUnique(): void
    {
        $exists = fn($s) => in_array($s, ['post', 'post-2'], true);
        self::assertSame('post-3', Slugger::unique('post', $exists));
    }

    public function testUniqueRespectsMaxLength(): void
    {
        $exists = fn($s) => $s === 'very-long';
        $result = Slugger::unique('very-long-base', $exists, 10);
        self::assertSame('very-lon-2', $result);
        self::assertLessThanOrEqual(10, strlen($result));
    }

    public function testUniqueTruncatesBaseWhenItDoesNotExist(): void
    {
        $result = Slugger::unique('very-long-base', fn(string $s): bool => false, 10);
        self::assertSame('very-long', $result);
        self::assertLessThanOrEqual(10, strlen($result));
    }

    public function testUniqueThrowsWhenMaxLengthIsTooSmallForSuffix(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Slugger::unique('abc', fn(string $s): bool => true, 1);
    }

    public function testUniqueWithFallback(): void
    {
        $exists = fn($s) => $s === 'n-a';
        self::assertSame('n-a-2', Slugger::unique('', $exists, null, 'n-a'));
    }

    public function testInvalidUtf8Throws(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('invalid UTF-8');
        Slugger::slug("\xC3\x28");
    }

    public function testInvalidMaxLengthThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('maxLength must be greater than 0');
        Slugger::slug('hello', null, 0);
    }

    public function testInvalidFallbackThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('fallback must not be empty');
        Slugger::slug('hello', null, null, '');
    }

    public function testPropertyIdempotence(): void
    {
        mt_srand(42);
        $chars = array_merge(
            range('a', 'z'),
            range('A', 'Z'),
            range('0', '9'),
            [' ', '-', '_', 'é', 'ñ', 'ü', 'ß', 'α', 'β', 'я', 'ю', '漢']
        );

        for ($i = 0; $i < 1000; ++$i) {
            $length = mt_rand(1, 20);
            $input = '';
            for ($j = 0; $j < $length; ++$j) {
                $input .= $chars[mt_rand(0, count($chars) - 1)];
            }
            $slug = Slugger::slug($input);
            self::assertMatchesRegularExpression('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug);
            self::assertSame($slug, Slugger::slug($slug));
        }
    }
}
