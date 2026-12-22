<?php

namespace Tests\Unit;

use Api\Restapi;
use PHPUnit\Framework\TestCase;

class RestapiTest extends TestCase
{
    public function testRemoteRecordsAreMappedToTheSharedRecordShape(): void
    {
        $source = new Restapi();
        $source->setData([[
            'name' => ['title' => 'Mr', 'first' => 'Ishaan', 'last' => 'Shet'],
            'location' => ['city' => 'Mehsana', 'country' => 'India'],
            'email' => 'ishaan.shet@example.com',
            'picture' => ['large' => 'https://example.test/47.jpg'],
        ]]);

        $this->assertSame([[
            'first_name' => 'Ishaan',
            'last_name' => 'Shet',
            'email' => 'ishaan.shet@example.com',
            'avatar' => 'https://example.test/47.jpg',
            'address' => ['city' => 'Mehsana', 'country' => 'India'],
        ]], $source->getData());
        $this->assertSame(1, $source->getDataSize());
    }

    public function testMissingFieldsStayEmptyAndNonRecordsAreSkipped(): void
    {
        $source = new Restapi();
        $source->setData(['error' => 'Uh oh', 'record' => ['name' => 'not an object']]);

        $this->assertSame([[
            'first_name' => null,
            'last_name' => null,
            'email' => null,
            'avatar' => null,
            'address' => ['city' => null, 'country' => null],
        ]], $source->getData());
    }

    public function testNoRecordsMeansAnEmptySource(): void
    {
        $source = new Restapi();
        $source->setData([]);

        $this->assertSame(0, $source->getDataSize());
    }
}
