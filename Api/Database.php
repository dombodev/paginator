<?php

namespace Api;

use Classes\Interfaces\DataInterface;

class Database implements DataInterface
{
    private const ORDERS = [
        '' => 'id',
        'name' => 'first_name, last_name, id',
        'nameDesc' => 'first_name DESC, last_name DESC, id',
    ];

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

    private ?int $dataSize = null;
    private string $search = '';
    private string $sort = '';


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
            $this->host . ';port=' . $this->port . ';charset=utf8mb4';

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
     * Start from all records; the rows are read one page at a time by getPage()
     * @param array<mixed> $data not used, the records come from the database
     * @return void
     */
    public function setData(array $data = []): void
    {
        $this->filter('', '');
    }

    /**
     * Search and sort the records; empty strings turn both off
     * @param string $search
     * @param string $sort
     * @return void
     */
    public function filter(string $search, string $sort): void
    {
        $this->search = $search;
        $this->sort = $sort;
        $this->dataSize = null;
    }

    /**
     * Count the matching records, once per search
     * @return int
     */
    public function getDataSize(): int
    {
        return $this->dataSize ??= (int) $this->select('COUNT(*)')->fetchColumn();
    }

    /**
     * Read the records of one page
     * @param int $offset
     * @param int $limit
     * @return array<mixed>
     */
    public function getPage(int $offset, int $limit): array
    {
        // Every order ends with the id: without it, MySQL may repeat or skip rows between pages
        $order = self::ORDERS[$this->sort];

        $data = [];
        foreach ($this->select('*', "ORDER BY {$order} LIMIT {$limit} OFFSET {$offset}")->fetchAll() as $row) {
            $row['address'] = json_decode($row['address']);
            $row['avatar'] = $row['avatar']
                ? $_ENV['APP_ASSETS_PATH'] . '/images/' . $row['avatar']
                : null;
            $data[] = $row;
        }

        return $data;
    }

    /**
     * Query the users that match the search
     * @param string $columns fixed SQL, never visitor input
     * @param string $suffix fixed SQL, never visitor input
     * @return \PDOStatement
     */
    private function select(string $columns, string $suffix = ''): \PDOStatement
    {
        $where = '';
        $values = [];

        if ($this->search !== '') {
            $where = "WHERE CONCAT_WS(' ', first_name, last_name) LIKE ? OR email LIKE ?";
            // % and _ are wildcards in LIKE; the visitor means the characters
            $pattern = '%' . addcslashes($this->search, '%_\\') . '%';
            $values = [$pattern, $pattern];
        }

        $statement = $this->connection->prepare("SELECT {$columns} FROM users {$where} {$suffix}");
        $statement->execute($values);

        return $statement;
    }
}
