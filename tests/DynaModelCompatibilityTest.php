<?php

namespace StieTotalWin\DynaModelTests;

use CodeIgniter\Database\ConnectionInterface;
use ReflectionMethod;
use ReflectionNamedType;
use StieTotalWin\DynaModel\DB;

final class DynaModelCompatibilityTest extends DynaModelTestCase
{
    public function testConstructorMatchesCodeIgniter47ConnectionSignature(): void
    {
        $parameter = (new ReflectionMethod(
            \StieTotalWin\DynaModel\Models\DynaModel::class,
            '__construct',
        ))->getParameters()[0];

        $type = $parameter->getType();
        self::assertInstanceOf(ReflectionNamedType::class, $type);
        self::assertSame(ConnectionInterface::class, $type->getName());
        self::assertTrue($parameter->allowsNull());
        self::assertFalse($parameter->isPassedByReference());
    }

    public function testFindAllAcceptsNullLimit(): void
    {
        $rows = DB::table('authors')->findAll(null);

        self::assertIsArray($rows);
        self::assertSame([1, 2, 3, 4], array_column($rows, 'id'));
    }
}
