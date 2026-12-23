<?php

namespace Tests\Integration;

use Classes\DataSource;
use Classes\Paginator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SearchAndSortTest extends TestCase
{
    private const URL = '/?dataSource=restapi';

    private function paginator(): Paginator
    {
        $paginator = new Paginator(new DataSource('restapi'));
        $paginator->setDataSourceData(array_map(fn (array $person): array => [
            'name' => ['first' => $person[0], 'last' => $person[1]],
            'email' => $person[2],
        ], [
            ['Zoe', 'Adams', 'zoe@example.test'],
            ['Šárka', 'Novák', 'sn@example.test'],
            ['Tom', "O'Neil", 'tom@example.test'],
            ['adam', 'Young', 'adam_y@example.test'],
            ['Adam', 'Brown', '100%@example.test'],
        ]));

        return $paginator;
    }

    /** @return array<int, string> */
    private function emails(Paginator $paginator): array
    {
        return array_column($paginator->getCurrentPageData(), 'email');
    }

    /** @param array<int, string> $expected */
    #[DataProvider('searches')]
    public function testSearchMatchesNameOrEmail(string $search, array $expected): void
    {
        $paginator = $this->paginator();
        $paginator->setCurrentPage(self::URL . '&search=' . urlencode($search));

        $this->assertSame($expected, $this->emails($paginator));
        $this->assertSame(count($expected), $paginator->getDataSourceDataSize());
    }

    /** @return array<string, array{string, array<int, string>}> */
    public static function searches(): array
    {
        return [
            'any case' => ['ADAM', ['zoe@example.test', 'adam_y@example.test', '100%@example.test']],
            'first and last name' => ['tom o', ['tom@example.test']],
            'quote' => ["O'Neil", ['tom@example.test']],
            'without accents' => ['sarka nov', ['sn@example.test']],
            'with accents' => ['Šárka', ['sn@example.test']],
            'email' => ['sn@', ['sn@example.test']],
            'percent is not a wildcard' => ['%', ['100%@example.test']],
            'underscore is not a wildcard' => ['_', ['adam_y@example.test']],
            'surrounding spaces' => ['  zoe ', ['zoe@example.test']],
            'no match' => ['nobody', []],
        ];
    }

    public function testSortByNameIgnoresCaseAndAccents(): void
    {
        $sorted = ['100%@example.test', 'adam_y@example.test', 'sn@example.test', 'tom@example.test', 'zoe@example.test'];
        $paginator = $this->paginator();

        $paginator->setCurrentPage(self::URL . '&sort=name');
        $this->assertSame($sorted, $this->emails($paginator));

        $paginator->setCurrentPage(self::URL . '&sort=nameDesc');
        $this->assertSame(array_reverse($sorted), $this->emails($paginator));
    }

    public function testAnotherAddressStartsFromAllRecordsAgain(): void
    {
        $paginator = $this->paginator();
        $paginator->setCurrentPage(self::URL . '&search=zoe&sort=name');
        $paginator->setCurrentPage(self::URL);

        $this->assertSame(5, $paginator->getDataSourceDataSize());
        $this->assertSame('zoe@example.test', $this->emails($paginator)[0]);
    }

    public function testLinksKeepSearchAndSortButDropEmptyOnes(): void
    {
        $paginator = new Paginator(new DataSource('defaultData'));
        $paginator->setDataSourceData([]);

        $url = '/?dataSource=defaultData&search=dummy+name&sort=name';
        $paginator->setCurrentPage($url);
        $this->assertSame($url . '&page=2', $paginator->getNextPage($url));

        $url = '/?dataSource=defaultData&search=&sort=';
        $this->assertSame(1, $paginator->setCurrentPage($url));
        $this->assertSame('/?dataSource=defaultData&page=2', $paginator->getNextPage($url));
    }

    public function testSearchThatMatchesNothingIsOneEmptyPage(): void
    {
        $paginator = $this->paginator();

        $this->assertSame(1, $paginator->setCurrentPage(self::URL . '&search=nobody&page=3'));
        $this->assertSame(1, $paginator->getTotalPages());
    }

    #[DataProvider('rejected')]
    public function testInvalidSearchOrSortIsRejected(string $query): void
    {
        $this->assertNull($this->paginator()->setCurrentPage(self::URL . '&' . $query));
    }

    /** @return array<string, array{string}> */
    public static function rejected(): array
    {
        return [
            'unknown sort' => ['sort=email'],
            'SQL in sort' => ['sort=id;DROP'],
            'sort array' => ['sort[]=name'],
            'search array' => ['search[]=a'],
            'search too long' => ['search=' . str_repeat('a', 101)],
            'broken encoding' => ['search=%FF'],
        ];
    }
}
