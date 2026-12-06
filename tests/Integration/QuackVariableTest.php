<?php

namespace DuckDB\Quack\Tests\Integration;

use DuckDB\Quack\Exceptions\ServerException;
use DuckDB\Quack\QuackClient;
use PHPUnit\Framework\TestCase;

final class QuackVariableTest extends TestCase
{
    public function testUuid(): void
    {
        $client = QuackClient::connect('http://127.0.0.1:9494', 'secret', 3, 10);
        $client->execute("SET VARIABLE foo = 'var_foo'");
        $row = $client->fetchOne('SELECT :id as a, :amount as b, $foo as c', ['id' => 1, 'amount' => 12.34]);
        self::assertSame(['a' => 1, 'b' => 12.34, 'c' => 'var_foo'], $row);

        $client2 = QuackClient::connect('http://127.0.0.1:9494', 'secret', 3, 10);
        try {
            $client2->fetchOne('SELECT $foo as c');
            self::fail('expected query fail');
        } catch (ServerException $error) {
            self::assertStringContainsStringIgnoringCase('Values were not provided for the following parameters: foo', $error->getMessage());
        }
    }
}
