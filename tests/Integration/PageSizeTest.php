<?php

namespace Tests\Integration;

use Classes\DataSource;
use Classes\Paginator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PageSizeTest extends TestCase
{
    private const URL = '/?dataSource=defaultData&perPage=';

    private function paginator(): Paginator
    {
        $paginator = new Paginator(new DataSource('defaultData'));
        $paginator->setDataSourceData([]);

        return $paginator;
    }

    #[DataProvider('sizes')]
    public function testPageSizeDecidesPagesAndRecords(int $size, int $totalPages, int $onLastPage): void
    {
        $paginator = $this->paginator();

        $this->assertSame($totalPages, $paginator->setCurrentPage(self::URL . $size . '&page=99'));
        $this->assertCount($onLastPage, $paginator->getCurrentPageData());
        $this->assertSame($size, (int) $paginator->getTotalRows() * $paginator->getTotalItemsPerRow());
    }

    /** @return array<string, array{int, int, int}> */
    public static function sizes(): array
    {
        return [
            '12' => [12, 5, 2],
            '24' => [24, 3, 2],
            '48' => [48, 2, 2],
        ];
    }

    public function testLinksKeepThePageSize(): void
    {
        $url = self::URL . '24&page=2';
        $paginator = $this->paginator();
        $paginator->setCurrentPage($url);

        $this->assertSame(self::URL . '24&page=1', $paginator->getPreviousPage($url));
        $this->assertSame(self::URL . '24&page=3', $paginator->getNextPage($url));
        $this->assertSame(self::URL . '24&page=1', $paginator->getCurrentPage(1, $url, true));
    }

    #[DataProvider('rejectedSizes')]
    public function testPageSizeThatIsNotOfferedIsRejected(string $query): void
    {
        $this->assertNull($this->paginator()->setCurrentPage('/?dataSource=defaultData&' . $query));
    }

    /** @return array<string, array{string}> */
    public static function rejectedSizes(): array
    {
        return [
            'not offered' => ['perPage=13'],
            'huge' => ['perPage=100000'],
            'zero' => ['perPage=0'],
            'text' => ['perPage=abc'],
            'array' => ['perPage[]=24'],
        ];
    }

    public function testAnotherAddressWithoutASizeGoesBackToTheDefault(): void
    {
        $paginator = $this->paginator();
        $paginator->setCurrentPage(self::URL . '48');
        $paginator->setCurrentPage('/?dataSource=defaultData');

        $this->assertCount(12, $paginator->getCurrentPageData());
    }
}
