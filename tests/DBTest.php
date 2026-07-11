<?php namespace StieTotalWin\DynaModelTests;

use StieTotalWin\DynaModel\DB;
use StieTotalWin\DynaModelTests\DynaModelTestCase as TestCase;

class DBTest extends TestCase
{
	public function testTableUsesConfiguredDefaultDatabaseGroupWhenGroupIsOmitted(): void
	{
		$model = DB::table('authors');

		self::assertSame(config(\Config\Database::class)->defaultGroup, $model->getDBGroup());
		self::assertSame('authors', $model->getTableName());
	}

	public function testTableAcceptsExplicitDatabaseGroup(): void
	{
		self::assertSame('tests', DB::table('authors', null, 'tests')->getDBGroup());
	}

    /**
     * @return void
     */
    public function testDbtable()
    {
		$authors = DB::table('authors');
		$this->assertInstanceOf(\CodeIgniter\Model::class, $authors);
	}
    
    /**
     * @return void
     */
	public function testDbNonExistingTable()
    {
        $this->expectException(\StieTotalWin\DynaModel\Exceptions\DBException::class);
        $categories = DB::table('categories');
    }
}
