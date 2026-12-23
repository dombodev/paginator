<?php

namespace Tests\Unit;

use Api\Database;
use Classes\DataSource;
use Classes\Paginator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PaginatorInputTest extends TestCase
{
    private const URL = '/index.php?dataSource=defaultData';

    private function paginator(): Paginator
    {
        $paginator = new Paginator(new DataSource('defaultData'));
        $paginator->setDataSourceData([]);

        return $paginator;
    }

    public function testCurrentPageLinkKeepsTheCurrentPage(): void
    {
        $url = self::URL . '&page=3';
        $paginator = $this->paginator();
        $paginator->setCurrentPage($url);

        $this->assertSame($url, $paginator->getCurrentPage(0, $url, true));
    }

    #[DataProvider('rejectedPages')]
    public function testPageThatIsNotAWholeNumberIsRejected(string $query): void
    {
        $this->assertNull($this->paginator()->setCurrentPage(self::URL . $query));
    }

    /** @return array<string, array{string}> */
    public static function rejectedPages(): array
    {
        return [
            'fraction' => ['&page=2.5'],
            'text' => ['&page=abc'],
            'array' => ['&page[]=1'],
        ];
    }

    public function testWholePageNumberOutOfRangeIsClamped(): void
    {
        $this->assertSame(5, $this->paginator()->setCurrentPage(self::URL . '&page=99'));
        $this->assertSame(1, $this->paginator()->setCurrentPage(self::URL . '&page=-4'));
    }

    public function testUnknownParametersAreIgnoredAndLeftOutOfTheLinks(): void
    {
        $url = '/index.php?utm_source=x&dataSource=defaultData&page=2&fbclid[]=y';
        $paginator = $this->paginator();

        $this->assertSame(2, $paginator->setCurrentPage($url));
        $this->assertSame(self::URL . '&page=1', $paginator->getPreviousPage($url));
        $this->assertSame(self::URL . '&page=2', $paginator->getCurrentPage(0, $url, true));
        $this->assertSame(self::URL . '&page=3', $paginator->getNextPage($url));
        $this->assertSame(self::URL . '&page=5', $paginator->getNextPage($url, true));
    }

    public function testUnknownDataSourceIsRejected(): void
    {
        $this->assertNull($this->paginator()->setCurrentPage('/index.php?dataSource=other&page=1'));
    }

    public function testUnreachableDatabaseThrowsInsteadOfPrintingAndExiting(): void
    {
        $_ENV = array_merge($_ENV, [
            'DB_CONNECTION_DRIVER' => 'mysql',
            'DB_HOST' => '127.0.0.1',
            'DB_PORT' => '1',
            'DB_DATABASE' => 'none',
            'DB_USER' => 'none',
            'DB_PASSWORD' => 'none',
        ]);

        $this->expectException(\PDOException::class);

        new Database();
    }
}
