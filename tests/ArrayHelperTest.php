<?php

namespace StieTotalWin\DynaModelTests;

use PHPUnit\Framework\TestCase;
use ReflectionFunction;
use ReflectionNamedType;
use RuntimeException;

final class ArrayHelperTest extends TestCase
{
    public function testArrayGroupByPreservesCodeIgniterSignatureSurface(): void
    {
        $function   = new ReflectionFunction('array_group_by');
        $parameters = array_slice($function->getParameters(), 0, 3);
        $returnType = $function->getReturnType();

        self::assertSame(
            ['array', 'indexes', 'includeEmpty'],
            array_map(static fn ($parameter): string => $parameter->getName(), $parameters),
        );
        self::assertInstanceOf(ReflectionNamedType::class, $returnType);
        self::assertSame('array', $returnType->getName());
    }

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

    public function testArrayGroupBySupportsLegacyNestedKeys(): void
    {
        $rows = [
            ['id' => 1, 'team' => 'alpha', 'status' => 'publish'],
            ['id' => 2, 'team' => 'alpha', 'status' => 'draft'],
            ['id' => 3, 'team' => 'beta', 'status' => 'publish'],
        ];

        $grouped = array_group_by($rows, 'team', 'status');

        self::assertSame([1], array_column($grouped['alpha']['publish'], 'id'));
        self::assertSame([2], array_column($grouped['alpha']['draft'], 'id'));
        self::assertSame([3], array_column($grouped['beta']['publish'], 'id'));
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

    public function testArrayGroupByPreservesCodeIgniterNamedArguments(): void
    {
        $rows = [
            ['id' => 1, 'team' => 'alpha', 'status' => 'publish'],
            ['id' => 2, 'team' => 'alpha', 'status' => ''],
        ];

        $grouped = array_group_by(
            array: $rows,
            indexes: ['team', 'status'],
            includeEmpty: true,
        );

        self::assertSame([2], array_column($grouped['alpha'][''], 'id'));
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
