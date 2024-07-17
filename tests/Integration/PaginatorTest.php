<?php

namespace Tests\Integration;

use Api\Database;
use Classes\DataSource;
use Classes\Paginator;
use PHPUnit\Framework\TestCase;

class PaginatorTest extends TestCase
{
    private $paginator;
    private $dataSource;
    public function setUp(): void
    {
        $this->paginator = $this->createMock(Paginator::class);
        $this->dataSource = $this->createMock(Database::class);
    }

    public function tearDown(): void
    {
        unset($this->paginator);
        unset($this->dataSource);
    }
    public function testPaginator()
    {
        // $this->dataSource->expects($this->once())
        //     ->method('__construct')
        //     ->with('database')
        //     ;

        // $paginator = new Paginator($this->dataSource);
        // $paginator->setDataSource($this->dataSource);

        // $result = $paginator->getDataSourceType();

        // $this->dataSource->expects($this->once())
        //     ->method('setDataSourceData');

        // $result = $paginator->getDataSourceData();
        // var_dump($result);
        // $this->assertInstanceOf(Paginator::class, $paginator);
    }
}
