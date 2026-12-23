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
     * Get the records of one page
     * @return array<mixed>
     */
    public function getPage(int $offset, int $limit): array;

    /**
     * Get the number of records on all pages
     */
    public function getDataSize(): int;
}
