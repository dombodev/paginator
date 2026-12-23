<?php

namespace Tests\Unit;

use Classes\DataSource;
use Classes\Paginator;
use PHPUnit\Framework\TestCase;

class PaginatorEmptySourceTest extends TestCase
{
    public function testEmptySourceIsOnePageWithNoPreviousOrNextLink(): void
    {
        $url = '/?dataSource=restapi&page=3';
        $paginator = new Paginator(new DataSource('restapi'));
        $paginator->setDataSourceData([]);

        $this->assertSame(1, $paginator->setCurrentPage($url));
        $this->assertSame(1, $paginator->getTotalPages());
        $this->assertSame(0, $paginator->getCurrentPageImageOffset($url));
        $this->assertSame('#', $paginator->getPreviousPage($url));
        $this->assertSame('#', $paginator->getNextPage($url));
        $this->assertSame('#', $paginator->getNextPage($url, true));
    }
}
