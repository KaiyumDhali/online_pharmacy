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

        foreach (self::batches($productId, $warehouseId, false, false) as $batch) {
            if ($left <= 0) {
                break;
            }
            if (empty($batch->batch_no) && empty($batch->expiry_date)) {
                continue; // un-batched bucket is handled by the remainder below
            }
            $take = round(min($left, (float) $batch->remaining), 2);
            if ($take > 0) {
                $allocations[] = ['batch_no' => $batch->batch_no, 'expiry_date' => $batch->expiry_date, 'qty' => $take];
                $left = round($left - $take, 2);
            }
        }

        if ($left > 0) {
            $allocations[] = ['batch_no' => null, 'expiry_date' => null, 'qty' => $left];
        }

        return $allocations;
    }
}
