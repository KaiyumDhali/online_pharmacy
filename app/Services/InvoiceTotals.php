<?php

namespace App\Services;

use Illuminate\Http\Request;

class InvoiceTotals
{
    /** Totals are computed from the invoice lines so the posted figures cannot drift. */
    public static function from(Request $request): array
    {
        $sub = round(array_sum(array_map('floatval', (array) $request->input('table_product_cart_amount', []))), 2);
        $discount = round(min(max((float) $request->input('invDiscount'), 0), $sub), 2);
        $rate = min(max((float) $request->input('vatRate'), 0), 100);
        $vat = round(($sub - $discount) * $rate / 100, 2);

        return ['inv_discount' => $discount, 'vat_rate' => $rate, 'vat_amount' => $vat, 'net' => round($sub - $discount + $vat, 2)];
    }
}
