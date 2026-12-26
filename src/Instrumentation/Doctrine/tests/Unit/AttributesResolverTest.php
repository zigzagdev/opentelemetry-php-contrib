<?php

declare(strict_types=1);

namespace OpenTelemetry\Tests\Instrumentation\Doctrine\Unit;

use OpenTelemetry\Contrib\Instrumentation\Doctrine\AttributesResolver;
use PHPUnit\Framework\TestCase;

final class AttributesResolverTest extends TestCase
{
    /**
     * @dataProvider targetProvider
     */
    public function test_get_target(string $query, ?string $expected): void
    {
        self::assertSame($expected, AttributesResolver::getTarget([$query]));
    }

    /**
     * @return iterable<string, array{string, ?string}>
     */
    public static function targetProvider(): iterable
    {
        yield 'column starting with update' => ['SELECT id, updated_at FROM users', 'users'];
        yield 'column starting with join' => ['SELECT id, joined_at FROM members', 'members'];
        yield 'select' => ['SELECT * FROM users', 'users'];
        yield 'insert' => ['INSERT INTO orders (id) VALUES (?)', 'orders'];
        yield 'update' => ['UPDATE users SET name = ?', 'users'];
        yield 'column starting with from' => ['SELECT from_date FROM events', 'events'];
    }
}
