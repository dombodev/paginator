<?php

namespace Tests\Integration;

use Api\Database;
use Classes\DataSource;
use Classes\Paginator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Needs the throwaway MySQL server ops/gate.sh starts. The settings are separate from
 * DB_*, and the table must not exist yet, so a development database is never changed.
 */
class DatabaseTest extends TestCase
{
    private const DATABASE = 'paginator_test';

    public static function setUpBeforeClass(): void
    {
        $host = getenv('TEST_DB_HOST');
        if ($host === false) {
            self::markTestSkipped('TEST_DB_HOST is not set: run ops/gate.sh.');
        }

        $_ENV = array_merge($_ENV, [
            'DB_CONNECTION_DRIVER' => 'mysql',
            'DB_HOST' => $host,
            'DB_PORT' => '3306',
            'DB_DATABASE' => self::DATABASE,
            'DB_USER' => 'root',
            'DB_PASSWORD' => (string) getenv('TEST_DB_PASSWORD'),
        ]);

        $pdo = new \PDO("mysql:host={$host};charset=utf8mb4;dbname=" . self::DATABASE, 'root', $_ENV['DB_PASSWORD']);
        $pdo->exec(
            'CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, first_name VARCHAR(255),
            last_name VARCHAR(255), email VARCHAR(255), avatar VARCHAR(255), address JSON)'
        );
        $insert = $pdo->prepare('INSERT INTO users (first_name, last_name, email, avatar, address)
            VALUES (?, ?, ?, ?, ?)');
        $names = [28 => ['Šárka', "O'Neil"], 29 => ['100%', 'Off'], 30 => ['zed_🙂', null]];
        foreach (range(1, 30) as $i) {
            $avatar = $i === 25 ? 'user25.jpg' : null;
            [$first, $last] = $names[$i] ?? ["User {$i}", null];
            $insert->execute([$first, $last, "user{$i}@example.test", $avatar, '{"city": "Sofia"}']);
        }
    }

    public function testOnlyTheRequestedRowsAreReadInIdOrder(): void
    {
        $source = new Database();
        $source->setData();

        $this->assertSame(30, $source->getDataSize());
        $this->assertSame(range(13, 24), array_column($source->getPage(12, 12), 'id'));
        $this->assertSame([], $source->getPage(30, 12));
    }

    public function testPaginatorReturnsTheMappedRowsOfTheLastPage(): void
    {
        $paginator = new Paginator(new DataSource('database'));
        $paginator->setDataSourceData([]);
        $paginator->setCurrentPage('/?dataSource=database&page=3');

        $rows = $paginator->getCurrentPageData();

        $this->assertSame(3, $paginator->getTotalPages());
        $this->assertSame(range(25, 30), array_column($rows, 'id'));
        $this->assertSame($_ENV['APP_ASSETS_PATH'] . '/images/user25.jpg', $rows[0]['avatar']);
        $this->assertNull($rows[1]['avatar']);
        $this->assertSame('Sofia', $rows[0]['address']->city);
    }

    /** @param array<int, int> $ids */
    #[DataProvider('queries')]
    public function testSearchAndSortRunInTheDatabase(string $query, int $total, array $ids): void
    {
        $paginator = new Paginator(new DataSource('database'));
        $paginator->setDataSourceData([]);
        $paginator->setCurrentPage('/?dataSource=database&' . $query);

        $this->assertSame($total, $paginator->getDataSourceDataSize());
        $this->assertSame($ids, array_slice(array_column($paginator->getCurrentPageData(), 'id'), 0, 3));
    }

    /** @return array<string, array{string, int, array<int, int>}> */
    public static function queries(): array
    {
        return [
            'email, any case' => ['search=USER2', 11, [2, 20, 21]],
            'name' => ['search=user+3', 1, [3]],
            'first and last name, without accents' => ['search=sarka+o%27n', 1, [28]],
            'percent is not a wildcard' => ['search=%25', 1, [29]],
            'underscore is not a wildcard' => ['search=_', 1, [30]],
            'emoji' => ['search=%F0%9F%99%82', 1, [30]],
            'injection attempt' => ['search=%27+OR+1%3D1+--+', 0, []],
            'sorted' => ['sort=name', 30, [29, 28, 1]],
            'sorted descending' => ['sort=nameDesc', 30, [30, 9, 8]],
            'search and sort, page 1' => ['search=user1&sort=nameDesc', 11, [19, 18, 17]],
        ];
    }
}
