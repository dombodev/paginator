<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class InitPaginatorTest extends TestCase
{
    #[DataProvider('pages')]
    public function testOnlyTheRequestedPageIsReturned(int $page, int $first, int $count): void
    {
        $response = $this->request($page);

        $this->assertSame(30, $response['total_items']);
        $this->assertCount($count, $response['page_data']);
        $this->assertSame("user{$first}@example.test", $response['page_data'][0]['email']);
    }

    /** @return array<string, array{int, int, int}> */
    public static function pages(): array
    {
        return [
            'first' => [1, 1, 12],
            'middle' => [2, 13, 12],
            'last, partly filled' => [3, 25, 6],
            'past the end' => [99, 25, 6],
        ];
    }

    public function testRejectedPageReturnsNoRecords(): void
    {
        $this->assertSame([], $this->request('abc')['page_data']);
    }

    /**
     * Call the AJAX endpoint the way the browser does
     * @return array<string, mixed>
     */
    private function request(int|string $page): array
    {
        $records = array_map(
            fn (int $i): array => ['email' => "user{$i}@example.test"],
            range(1, 30)
        );

        $_POST = [
            'ajaxData' => json_encode($records),
            'ajaxCurrentUrl' => "/?dataSource=restapi&page={$page}",
            'ajaxDataSourceType' => 'restapi',
        ];

        ob_start();
        include __DIR__ . '/../../public/api/initPaginator.php';
        $output = (string) ob_get_clean();
        $_POST = [];

        return json_decode($output, true, 512, JSON_THROW_ON_ERROR);
    }
}
