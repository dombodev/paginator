<?php

namespace Tests\Integration;

use Classes\DataSource;
use Classes\Paginator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PaginatorTest extends TestCase
{
    private const URL = '/?dataSource=restapi&page=';

    #[DataProvider('positions')]
    public function testLinksAndOffsetFollowTheCurrentPage(
        int $records,
        int $page,
        int $totalPages,
        int $offset,
        string $previous,
        string $next,
        string $last
    ): void {
        $url = self::URL . $page;
        $paginator = new Paginator(new DataSource('restapi'));
        $paginator->setDataSourceData(array_fill(0, $records, ['email' => 'user@example.test']));

        $this->assertSame($page, $paginator->setCurrentPage($url));
        $this->assertSame($totalPages, $paginator->getTotalPages());
        $this->assertSame($offset, $paginator->getCurrentPageImageOffset($url));
        $this->assertSame($previous, $paginator->getPreviousPage($url));
        $this->assertSame($next, $paginator->getNextPage($url));
        $this->assertSame($last, $paginator->getNextPage($url, true));
    }

    /** @return array<string, array{int, int, int, int, string, string, string}> */
    public static function positions(): array
    {
        return [
            'first' => [30, 1, 3, 0, '#', self::URL . '2', self::URL . '3'],
            'middle' => [30, 2, 3, 12, self::URL . '1', self::URL . '3', self::URL . '3'],
            'last' => [30, 3, 3, 24, self::URL . '2', '#', '#'],
            'only page' => [5, 1, 1, 0, '#', '#', '#'],
            'exactly two full pages' => [24, 2, 2, 12, self::URL . '1', '#', '#'],
        ];
    }

    public function testPageDefaultsToTheFirst(): void
    {
        $paginator = new Paginator(new DataSource('defaultData'));
        $paginator->setDataSourceData([]);

        $this->assertSame(1, $paginator->setCurrentPage('/?dataSource=defaultData'));
        $this->assertSame(50, $paginator->getDataSourceDataSize());
        $this->assertSame('Api\DefaultData', $paginator->getDataSourceType());
    }
}
