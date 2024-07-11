<?php
namespace Paginator\Api;

use Paginator\Classes\Interfaces\DataInterface;

class Database implements DataInterface
{
    private $driver;
    private $host;
    private $database_name;
    private $port;
    private $user;
    private $password;
    private $dsn;
    private $connection;
    private $pdo_options = [];
    private $data;
    private $dataSize;


    public function __construct()
    {
        // var_dump($_ENV);
        $this->driver = $_ENV['DB_CONNECTION_DRIVER']; // mysql
        $this->host = $_ENV['DB_HOST'];
        $this->database_name = $_ENV['DB_DATABASE'];
        $this->user = $_ENV['DB_USER'];
        $this->password = $_ENV['DB_PASSWORD'];
        $this->port = $_ENV['DB_PORT'];

        $this->dsn = $this->driver . ':dbname=' . $this->database_name . ';host=' . $this->host . ';port=' . $this->port . ';charset=utf8';

        // Set the DB connection
        $this->setConnection();
    }

    /**
     * Set PDO connection
     */
    public function setConnection()
    {
        try {
            $this->connection = new \PDO($this->dsn, $this->user, $this->password, $this->pdo_options);

        } catch (\PDOException $e) {
            print "Database Connection Error: ". $e->getMessage();
            die();
        }
    }

    /**
     * Make database query
     * @return array|mixed
     */
    public function dbQuery($query_string, $pdo_fetch_mode = \PDO::FETCH_ASSOC)
    {
        return $this->connection->query($query_string, $pdo_fetch_mode);
    }

    /**
      * Set data || generate default data & trigger to set dataSize
     */
    public function setData($data = [])
    {
        $this->data = $data;

        if(empty($data)) {
            $this->data = $this->generateDatabaseData();
        }

        // Set dataSize
        $this->setDataSize($this->data);
    }

    /**
     * Return database data
     * @return array
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * Set dataSize
     */
    public function setDataSize($data)
    {
        if(empty($data)){
            $this->dataSize = sizeof($this->getData());
            return;
        }
        $this->dataSize = sizeof($data);
    }

    /**
     * Get dataSize
     * @return int
     */
    public function getDataSize()
    {
        return $this->dataSize;
    }

     /**
     * Generate default data
     * @return array
     */
    private function generateDatabaseData()
    {
        $data = [];
        $query_string = "SELECT * FROM users";

        foreach ($this->dbQuery($query_string)->fetchAll() as $row) {
            $row['address'] = json_decode($row['address']);
            $row['avatar'] = $_ENV['APP_ASSETS_PATH'] . '/images/' . $row['avatar'];
            $data[] = $row;
        }

        return $data;
    }
}
