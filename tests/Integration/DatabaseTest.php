<?php

namespace Tests\Integration;

use Api\Database;
use Classes\DataSource;
use Classes\Paginator;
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

        $pdo = new \PDO("mysql:host={$host};dbname=" . self::DATABASE, 'root', $_ENV['DB_PASSWORD']);
        $pdo->exec(
            'CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, first_name VARCHAR(255),
            email VARCHAR(255), avatar VARCHAR(255), address JSON)'
        );
        $insert = $pdo->prepare('INSERT INTO users (first_name, email, avatar, address) VALUES (?, ?, ?, ?)');
        foreach (range(1, 30) as $i) {
            $avatar = $i === 25 ? 'user25.jpg' : null;
            $insert->execute(["User {$i}", "user{$i}@example.test", $avatar, '{"city": "Sofia"}']);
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
}
