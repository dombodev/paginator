<?php

namespace Api;

use Classes\Interfaces\DataInterface;

class Database implements DataInterface
{
    private string $driver;
    private string $host;
    private string $database_name;
    private string $port;
    private string $user;
    private string $password;
    private string $dsn;
    private \PDO $connection;

    /** @var array<bool|\PDO> $pdo_options*/
    private array $pdo_options;

    private int $dataSize;


    public function __construct()
    {
        $this->driver = $_ENV['DB_CONNECTION_DRIVER']; // mysql
        $this->host = $_ENV['DB_HOST'];
        $this->database_name = $_ENV['DB_DATABASE'];
        $this->user = $_ENV['DB_USER'];
        $this->password = $_ENV['DB_PASSWORD'];
        $this->port = $_ENV['DB_PORT'];

        $this->dsn =
            $this->driver . ':dbname=' . $this->database_name . ';host=' .
            $this->host . ';port=' . $this->port . ';charset=utf8';

        $this->pdo_options = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        // Set the DB connection
        $this->setConnection();
    }

    /**
     * Set PDO connection
     * @return void
     * @throws \PDOException when the database is unreachable
     */
    public function setConnection(): void
    {
        $this->connection = new \PDO($this->dsn, $this->user, $this->password, $this->pdo_options);
    }

    /**
     * Count the records; the rows are read one page at a time by getPage()
     * @param array<mixed> $data not used, the records come from the database
     * @return void
     */
    public function setData(array $data = []): void
    {
        $this->dataSize = (int) $this->connection->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    /**
     * Get dataSize
     * @return int
     */
    public function getDataSize(): int
    {
        return $this->dataSize;
    }

    /**
     * Read the records of one page
     * @param int $offset
     * @param int $limit
     * @return array<mixed>
     */
    public function getPage(int $offset, int $limit): array
    {
        // Without ORDER BY, MySQL may repeat or skip rows between pages
        $statement = $this->connection->prepare('SELECT * FROM users ORDER BY id LIMIT :limit OFFSET :offset');
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $statement->execute();

        $data = [];
        foreach ($statement->fetchAll() as $row) {
            $row['address'] = json_decode($row['address']);
            $row['avatar'] = $row['avatar']
                ? $_ENV['APP_ASSETS_PATH'] . '/images/' . $row['avatar']
                : null;
            $data[] = $row;
        }

        return $data;
    }
}
