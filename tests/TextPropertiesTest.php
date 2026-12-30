<?php

declare(strict_types=1);

namespace Trysac\SlugTransliterator\Tests;

use PHPUnit\Framework\TestCase;
use Trysac\SlugTransliterator\Slugger;

/**
 * Property-style tests for slug output shape and idempotence.
 *
 * @internal
 */
final class TextPropertiesTest extends TestCase
{
    public function testSlugHasNoLeadingTrailingOrRepeatedHyphens(): void
    {
        $inputs = ['--hello--', 'a  b', ' leading', 'trailing ', 'a - _ b'];
        foreach ($inputs as $input) {
            $slug = Slugger::slug($input);
            self::assertMatchesRegularExpression('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug);
        }
    }

    public function testSluggingAnAlreadySluggedValueIsIdempotent(): void
    {
        $inputs = ['Ñandú y café', 'Über Größe', 'Привет мир', 'Καλημέρα'];
        foreach ($inputs as $input) {
            $slug = Slugger::slug($input);
            self::assertSame($slug, Slugger::slug($slug));
        }
    }
}
