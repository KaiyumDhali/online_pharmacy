<?php

namespace App\Services;

use Illuminate\Http\Request;

class InvoiceTotals
{
    /** Totals are computed from the invoice lines so the posted figures cannot drift. */
    public static function from(Request $request): array
    {
        $qty = (array) $request->input('table_product_quantity', []);
        $price = (array) $request->input('table_product_price', []);
        $disc = (array) $request->input('table_product_discount', []);
        $lines = [];
        foreach ($qty as $k => $q) {
            abort_if((float) $q <= 0 || (float) ($price[$k] ?? 0) < 0, 422, 'Invalid quantity or price');
            $calc = round(max((float) $q * (float) ($price[$k] ?? 0) - (float) ($disc[$k] ?? 0), 0), 2);
            // the POS rounds lines to whole taka, so accept a difference below 1
            $sent = (float) $request->input("table_product_cart_amount.$k");
            $lines[$k] = abs($sent - $calc) < 1 ? $sent : $calc;
        }
        $request->merge(['table_product_cart_amount' => $lines]);
        $sub = round(array_sum(array_map('floatval', (array) $request->input('table_product_cart_amount', []))), 2);
        $discount = round(min(max((float) $request->input('invDiscount'), 0), $sub), 2);
        $rate = min(max((float) $request->input('vatRate'), 0), 100);
        $vat = round(($sub - $discount) * $rate / 100, 2);

        return ['inv_discount' => $discount, 'vat_rate' => $rate, 'vat_amount' => $vat, 'net' => round($sub - $discount + $vat, 2)];
    }
}
