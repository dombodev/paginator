<?php

namespace Api;

use Classes\Interfaces\DataInterface;

class Restapi implements DataInterface
{
    /** @var array<string|mixed> $data */
    private array $data;
    private int $dataSize;

    /**
     * Set the records fetched by the browser from randomuser.me
     * @param array<mixed> $data
     * @return void
     */
    public function setData(array $data = []): void
    {
        $this->data = array_map(
            [$this, 'normalizeRecord'],
            array_values(array_filter($data, 'is_array'))
        );

        // Set dataSize
        $this->setDataSize($this->data);
    }

    /**
     * Map a remote record to the shape every data source returns
     * @param array<mixed> $record
     * @return array<string, mixed>
     */
    private function normalizeRecord(array $record): array
    {
        return [
            'first_name' => $record['name']['first'] ?? null,
            'last_name' => $record['name']['last'] ?? null,
            'email' => $record['email'] ?? null,
            'avatar' => $record['picture']['large'] ?? null,
            'address' => [
                'city' => $record['location']['city'] ?? null,
                'country' => $record['location']['country'] ?? null,
            ],
        ];
    }

    /**
     * Get the data
     * @return array<string|mixed>
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * Get the records of one page
     * @param int $offset
     * @param int $limit
     * @return array<mixed>
     */
    public function getPage(int $offset, int $limit): array
    {
        return array_slice($this->data, $offset, $limit);
    }

    /**
     * Set the data total size
     * @param array<string|mixed> $data
     * @return void
     */
    public function setDataSize(array $data): void
    {
        if (!$data) {
            $this->dataSize = sizeof($this->getData());
            return;
        }

        $this->dataSize = sizeof($data);
    }

   /**
     * Get the data total size
     * @return int
     */
    public function getDataSize(): int
    {
        return $this->dataSize;
    }
}
