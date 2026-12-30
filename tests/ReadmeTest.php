<?php

declare(strict_types=1);

namespace Trysac\SlugTransliterator\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Runs the README example exactly as written.
 *
 * @internal
 */
final class ReadmeTest extends TestCase
{
    public function testUsageExamplePrintsTheValuesInItsComments(): void
    {
        $readme = file_get_contents(dirname(__DIR__) . '/README.md');
        self::assertIsString($readme);
        self::assertSame(1, preg_match('/```php\R(.*?)```/s', $readme, $block));
        self::assertGreaterThan(0, preg_match_all('~; // (\S+)$~m', $block[1], $expected));
        self::assertCount((int) preg_match_all('/^echo /m', $block[1]), $expected[1]);

        $file = tempnam(sys_get_temp_dir(), 'slug');
        self::assertIsString($file);
        try {
            file_put_contents($file, "<?php\n\ndeclare(strict_types=1);\n\n" . $block[1]);
            ob_start();
            try {
                require $file;
            } finally {
                $output = ob_get_clean();
            }
        } finally {
            unlink($file);
        }

        self::assertSame(implode('', $expected[1]), $output);
    }
}
