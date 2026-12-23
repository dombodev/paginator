<?php

namespace Api;

use Classes\RecordQuery;

/**
 * Filtering, counting and paging for the sources that hold all their records in $data
 */
trait InMemoryRecords
{
    /** @var array<mixed> $data */
    private array $data;

    /** @var array<mixed> $matches - the records left after search, in sort order */
    private array $matches;

    /**
     * Search and sort all records; empty strings turn both off
     * @param string $search
     * @param string $sort
     * @return void
     */
    public function filter(string $search, string $sort): void
    {
        $this->matches = RecordQuery::apply($this->data, $search, $sort);
    }

    /**
     * Get all records, without search and sort
     * @return array<mixed>
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * Get the number of matching records
     * @return int
     */
    public function getDataSize(): int
    {
        return sizeof($this->matches);
    }

    /**
     * Get the records of one page
     * @param int $offset
     * @param int $limit
     * @return array<mixed>
     */
    public function getPage(int $offset, int $limit): array
    {
        return array_slice($this->matches, $offset, $limit);
    }
}
