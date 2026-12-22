<?php

namespace Classes;

/**
 * class DataSource - creating instances of our data source classes
 */
class DataSource
{
    private mixed $source;

    public function __construct(string $source)
    {
        $class = 'Api\\' . ucfirst($source);

        $this->source = new $class();
    }

    /**
     * Get our data source
     * @return mixed
     */
    public function getSource(): mixed
    {
        return $this->source;
    }
}
