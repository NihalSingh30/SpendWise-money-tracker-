<?php

namespace Tests\Unit;

use App\Support\SpendWisePreview;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class SpendWisePreviewTest extends TestCase
{
    public function test_fixed_bills_are_reserved_once(): void
    {
        $today = CarbonImmutable::parse('2026-04-08', 'Asia/Jakarta');
        $data = [
            'budget' => 3000000,
            'allocations' => [1 => 1000000],
            'categories' => [1 => ['type'=>'expense','fixed'=>true], 2 => ['type'=>'expense','fixed'=>false]],
            'transactions' => [
                ['type'=>'expense','category'=>1,'amount'=>1000000,'date'=>'2026-04-01'],
                ['type'=>'expense','category'=>2,'amount'=>350000,'date'=>'2026-04-07'],
                ['type'=>'expense','category'=>2,'amount'=>50000,'date'=>'2026-04-08'],
            ],
        ];
        $stats = SpendWisePreview::calculate($data, $today);
        self::assertSame(1600000, $stats['remaining']);
        self::assertSame(71739, $stats['limit']);
        self::assertSame(2500000, $stats['forecast']);
    }
}
