<?php

namespace Api;

use Classes\Interfaces\DataInterface;

class Restapi implements DataInterface
{
    use InMemoryRecords;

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

        $this->filter('', '');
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
}
