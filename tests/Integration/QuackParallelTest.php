<?php

namespace DuckDB\Quack\Tests\Integration;

use DuckDB\Quack\QuackClient;
use parallel\Runtime;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use PHPUnit\Framework\TestCase;

final class QuackParallelTest extends TestCase
{
    #[RequiresPhpExtension('parallel')]
    public function testParallelDuckDbSleep(): void
    {
        $start = microtime(true);
        $runtimes = [];
        for ($i = 0; $i < 8; $i++) {
            $runtimes[] = new Runtime(__DIR__ . '/../../vendor/autoload.php');
        }
        $futures = [];
        for ($i = 0; $i < 8; $i++) {
            $futures[] = $runtimes[$i]->run(function () use ($i) {
                $db = QuackClient::connect('http://127.0.0.1:9494', 'secret', 3, 10);
                $db->execute('select sleep_ms(1000)');
                return $i;
            });
        }
        $result = [];
        foreach ($futures as $future) {
            $result[] = $future?->value();
        }
        self::assertSame(1, intval(floor(microtime(true) - $start)));
        self::assertSame([0, 1, 2, 3, 4, 5, 6, 7], $result);
    }
}
