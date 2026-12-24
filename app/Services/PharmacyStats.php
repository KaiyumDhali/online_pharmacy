<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Cached headline numbers for the dashboards (expired / expiring batches, low stock, prescriptions).
 * Never throws: if the pharmacy migration has not been run yet every counter is 0.
 */
class PharmacyStats
{
    public static function counts(): array
    {
        $empty = ['expired' => 0, 'd30' => 0, 'd90' => 0, 'low' => 0, 'rxToday' => 0];

        try {
            return Cache::remember('pharmacy_dashboard_counts', 300, function () {
                $today = date('Y-m-d');

                $batches = fn () => DB::table('stocks')
                    ->selectRaw('product_id, batch_no, expiry_date, SUM(stock_in_quantity) - SUM(stock_out_quantity) AS remaining')
                    ->whereNotNull('expiry_date')
                    ->whereRaw("CAST(expiry_date AS CHAR) <> ''")
                    ->groupBy('product_id', 'batch_no', 'expiry_date')
                    ->havingRaw('remaining > 0');

                $expired = DB::query()->fromSub($batches(), 'b')->where('expiry_date', '<', $today)->count();
                $d30 = DB::query()->fromSub($batches(), 'b')
                    ->whereBetween('expiry_date', [$today, date('Y-m-d', strtotime('+30 days'))])->count();
                $d90 = DB::query()->fromSub($batches(), 'b')
                    ->whereBetween('expiry_date', [$today, date('Y-m-d', strtotime('+90 days'))])->count();

                $summary = DB::table('stocks')
                    ->selectRaw('product_id, SUM(stock_in_quantity) - SUM(stock_out_quantity) AS qty')
                    ->groupBy('product_id');
                $low = DB::table('products')
                    ->leftJoinSub($summary, 's', 's.product_id', '=', 'products.id')
                    ->where('products.status', 1)
                    ->where('products.minimum_alert_quantity', '>', 0)
                    ->whereRaw('COALESCE(s.qty, 0) <= products.minimum_alert_quantity')
                    ->count();

                $rxToday = DB::table('prescriptions')->whereDate('created_at', $today)->count();

                return compact('expired', 'd30', 'd90', 'low', 'rxToday');
            });
        } catch (\Throwable $e) {
            return $empty;
        }
    }
}
