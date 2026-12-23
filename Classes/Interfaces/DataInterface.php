<?php

namespace Classes\Interfaces;

interface DataInterface
{
    /**
     * Prepare the source; sources that fetch their own records ignore the given data
     * @param array<mixed> $data
     */
    public function setData(array $data = []): void;

    /**
     * Search the names and emails, and sort by a value of Paginator::SORTS
     * Empty strings turn both off
     */
    public function filter(string $search, string $sort): void;

    /**
     * Get the records of one page
     * @return array<mixed>
     */
    public function getPage(int $offset, int $limit): array;

    /**
     * Get the number of matching records on all pages
     */
    public function getDataSize(): int;
}
