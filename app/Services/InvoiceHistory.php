<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InvoiceHistory
{
    /** Keep a copy of an invoice before an edit deletes and re-creates its rows. */
    public static function snapshot(string $invoiceNo): void
    {
        if (!Schema::hasTable('invoice_histories')) {
            return;
        }
        DB::table('invoice_histories')->insert([
            'invoice_no' => $invoiceNo,
            'stock_rows' => DB::table('stocks')->where('invoice_no', $invoiceNo)->get()->toJson(),
            'finance_rows' => DB::table('finance_transactions')->where('invoice_no', $invoiceNo)->get()->toJson(),
            'changed_by' => auth()->user()->name ?? null,
            'created_at' => now(),
        ]);
    }
}
