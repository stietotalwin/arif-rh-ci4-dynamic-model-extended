<?php

namespace StieTotalWin\DynaModelTests;

use PHPUnit\Framework\TestCase;
use RuntimeException;

final class ArrayHelperTest extends TestCase
{
    public function testArrayGroupBySupportsLegacyScalarKey(): void
    {
        $rows = [
            ['id' => 1, 'status' => 'publish'],
            ['id' => 2, 'status' => 'draft'],
            ['id' => 3, 'status' => 'publish'],
        ];

        $grouped = array_group_by($rows, 'status');

        self::assertSame([1, 3], array_column($grouped['publish'], 'id'));
        self::assertSame([2], array_column($grouped['draft'], 'id'));
    }

    public function testArrayGroupBySupportsLegacyCallableKey(): void
    {
        $rows = [
            ['id' => 1],
            ['id' => 2],
            ['id' => 3],
        ];

        $grouped = array_group_by(
            $rows,
            static fn (array $row): string => $row['id'] % 2 === 0 ? 'even' : 'odd',
        );

        self::assertSame([1, 3], array_column($grouped['odd'], 'id'));
        self::assertSame([2], array_column($grouped['even'], 'id'));
    }

    public function testArrayGroupBySupportsCodeIgniterArrayIndexesAndIncludeEmpty(): void
    {
        $rows = [
            ['id' => 1, 'team' => 'alpha', 'status' => 'publish'],
            ['id' => 2, 'team' => 'alpha', 'status' => ''],
            ['id' => 3, 'team' => 'beta', 'status' => 'draft'],
        ];

        $withoutEmpty = array_group_by($rows, ['team', 'status']);
        $withEmpty    = array_group_by($rows, ['team', 'status'], true);

        self::assertSame([1], array_column($withoutEmpty['alpha']['publish'], 'id'));
        self::assertArrayNotHasKey('', $withoutEmpty['alpha']);
        self::assertSame([2], array_column($withEmpty['alpha'][''], 'id'));
        self::assertSame([3], array_column($withEmpty['beta']['draft'], 'id'));
    }

    public function testArrayGroupByRejectsInvalidKeyWithRuntimeException(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'array_group_by(): The key should be a string, an integer, or a callback',
        );

        array_group_by([['id' => 1]], new \stdClass());
    }
}
