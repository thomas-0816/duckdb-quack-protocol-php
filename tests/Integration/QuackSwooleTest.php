<?php

namespace DuckDB\Quack\Tests\Integration;

use DuckDB\Quack\QuackClient;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use PHPUnit\Framework\TestCase;
use Swoole\Coroutine;

final class QuackSwooleTest extends TestCase
{
    #[RequiresPhpExtension('swoole')]
    public function testSwooleDuckDbSleep(): void
    {
        ini_set('swoole.aio_thread_num', 8); // default: max. number of CPU cores
        $start = microtime(true);
        Coroutine\run(function () {
            $waitGroup = new Coroutine\WaitGroup();
            $results = [];
            for ($i = 0; $i < 8; $i++) {
                $waitGroup->add();
                Coroutine::create(function () use ($waitGroup, $i, &$results) {
                    $db = QuackClient::connect('http://127.0.0.1:9494', 'secret', 3, 10);
                    $db->execute('select sleep_ms(1000)');
                    $results[] = $i;
                    $waitGroup->done();
                });
            }
            $waitGroup->wait(10);
            sort($results);
            self::assertSame(range(0, 7), $results);
        });
        self::assertSame(1, intval(floor(microtime(true) - $start)));
    }
}
