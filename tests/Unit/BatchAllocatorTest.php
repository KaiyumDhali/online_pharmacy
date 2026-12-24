<?php

namespace Tests\Unit;

use App\Services\BatchAllocator;
use PHPUnit\Framework\TestCase;

class BatchAllocatorTest extends TestCase
{
    public function test_earliest_expiry_first_and_expired_skipped()
    {
        $row = fn ($batch, $expiry, $qty) => (object) ['warehouse_id' => 1, 'batch_no' => $batch, 'expiry_date' => $expiry, 'remaining' => $qty];

        $out = BatchAllocator::split([$row('B', '2027-06-01', 10), $row('A', '2027-01-01', 3), $row('OLD', '2026-01-01', 9)], 8, '2026-12-24');

        $this->assertSame(['A', 'B'], array_column($out, 'batch_no'));
        $this->assertEquals([3, 5], array_column($out, 'qty'));
    }
}
