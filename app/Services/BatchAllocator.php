<?php

namespace App\Services;

use App\Models\Stock;
use Illuminate\Support\Facades\DB;

/**
 * FEFO (First-Expiry-First-Out) batch allocation for pharmacy sales.
 *
 * Remaining quantity of a batch = SUM(stock_in_quantity) - SUM(stock_out_quantity)
 * grouped by (product, batch_no, expiry_date). Stock without a batch (legacy rows)
 * is treated as a single "no batch" bucket that is used last.
 */
class BatchAllocator
{
    /**
     * Remaining batches of a product (oldest expiry first), expired batches excluded unless $includeExpired.
     *
     * @return \Illuminate\Support\Collection of objects {batch_no, expiry_date, remaining}
     */
    public static function batches(int $productId, ?int $warehouseId = null, bool $includeExpired = false, bool $lock = false)
    {
        $q = Stock::query()
            ->where('product_id', $productId)
            ->selectRaw('batch_no, expiry_date, SUM(stock_in_quantity) - SUM(stock_out_quantity) AS remaining')
            ->groupBy('batch_no', 'expiry_date')
            ->havingRaw('remaining > 0');

        if ($warehouseId) {
            $q->where('warehouse_id', $warehouseId);
        }
        if ($lock) {
            $q->lockForUpdate();
        }

        $rows = $q->get();

        if (!$includeExpired) {
            $today = date('Y-m-d');
            $rows = $rows->filter(fn ($r) => empty($r->expiry_date) || $r->expiry_date >= $today);
        }

        // NULL expiry (no batch info) goes last; otherwise earliest expiry first
        return $rows->sortBy(fn ($r) => empty($r->expiry_date) ? '9999-12-31' : $r->expiry_date)->values();
    }

    /**
     * Split a sale quantity over batches, earliest expiry first.
     * Returns a list of [batch_no, expiry_date, qty]. Quantity that cannot be covered by
     * known batches is returned as a final row with null batch/expiry (products that are
     * not batch tracked). Throws if the sellable (non-expired) stock is too low.
     */
    public static function allocate(int $productId, float $qty, ?int $warehouseId = null): array
    {
        $allocations = [];
        $left = round($qty, 2);

        // never sell expired or non-existent stock
        $stock = Stock::query()->where('product_id', $productId)
            ->when($warehouseId, fn ($q) => $q->where('warehouse_id', $warehouseId))
            ->lockForUpdate()->get(['stock_in_quantity', 'stock_out_quantity']);
        $expired = self::batches($productId, $warehouseId, true)
            ->filter(fn ($r) => !empty($r->expiry_date) && $r->expiry_date < date('Y-m-d'))
            ->sum('remaining');
        $sellable = round($stock->sum('stock_in_quantity') - $stock->sum('stock_out_quantity') - $expired, 2);
        if ($left > $sellable) {
            $name = \App\Models\Product::whereKey($productId)->value('product_name');
            throw \Illuminate\Validation\ValidationException::withMessages([
                'error' => "Not enough sellable stock for {$name}. Available: " . max($sellable, 0),
            ]);
        }

        $today = date('Y-m-d');
        $rows = Stock::query()->where('product_id', $productId)
            ->selectRaw('warehouse_id, batch_no, expiry_date, SUM(stock_in_quantity) - SUM(stock_out_quantity) AS remaining')
            ->groupBy('warehouse_id', 'batch_no', 'expiry_date')->get();
        $allocations = self::split($rows->all(), $left, $today, $warehouseId);
        $left = round($left - array_sum(array_column($allocations, 'qty')), 2);

        if ($left > 0) {
            $allocations[] = ['batch_no' => null, 'expiry_date' => null, 'warehouse_id' => $warehouseId, 'qty' => $left];
        }

        return $allocations;
    }

    /** FEFO split across warehouses. A batch is also capped by its total over all warehouses,
     *  because older sales were saved without a warehouse. */
    public static function split(array $rows, float $qty, string $today, ?int $warehouseId = null): array
    {
        $key = fn ($r) => $r->batch_no . '|' . $r->expiry_date;
        $total = [];
        foreach ($rows as $r) {
            $total[$key($r)] = ($total[$key($r)] ?? 0) + $r->remaining;
        }
        usort($rows, fn ($a, $b) => strcmp($a->expiry_date ?: '9999-12-31', $b->expiry_date ?: '9999-12-31'));

        $out = [];
        foreach ($rows as $r) {
            if (!$r->warehouse_id || ($warehouseId && $r->warehouse_id != $warehouseId)
                || ($r->expiry_date && $r->expiry_date < $today)) {
                continue;
            }
            $take = round(min($qty, $r->remaining, $total[$key($r)]), 2);
            if ($take <= 0) {
                continue;
            }
            $out[] = ['batch_no' => $r->batch_no, 'expiry_date' => $r->expiry_date, 'warehouse_id' => $r->warehouse_id, 'qty' => $take];
            $total[$key($r)] -= $take;
            $qty = round($qty - $take, 2);
        }
        return $out;
    }
}
