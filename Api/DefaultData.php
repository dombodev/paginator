<?php

namespace Api;

use Classes\Interfaces\DataInterface;

class DefaultData implements DataInterface
{
    use InMemoryRecords;

    /**
     * Set data || generate default data & select all of it
     * @param array<string|mixed> $data
     * @return void
     */
    public function setData(array $data = []): void
    {
        $this->data = $data;

        if (empty($data)) {
            $this->data = $this->generateDefaultData();
        }

        $this->filter('', '');
    }

    /**
     * Generate default data
     * @return array<string|mixed>
     */
    private function generateDefaultData(): array
    {
        $data = [];
        $data = array_fill(0, 50, [
            'avatar' => null,
            'first_name' => 'Dummy Name',
            'email' => 'dummy@example.com',
            'address' => [
                'country' => 'Dummy Country',
                'city' => 'Dummy City',
            ]
        ]);

        return $data;
    }
}
