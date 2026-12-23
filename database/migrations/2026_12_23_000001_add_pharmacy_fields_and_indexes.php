<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pharmacy fields on products + performance indexes for large catalogues (40k+ products).
 * Idempotent: every column / index is checked before it is created.
 */
return new class extends Migration
{
    private function hasIndex(string $table, string $name): bool
    {
        $rows = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$name]);
        return count($rows) > 0;
    }

    private function addIndex(string $table, string $name, string $columnsSql): void
    {
        if (Schema::hasTable($table) && !$this->hasIndex($table, $name)) {
            DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$name}` ({$columnsSql})");
        }
    }

    public function up(): void
    {
        // ---- products: pharmacy columns ------------------------------------
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'generic_name')) {
                $table->string('generic_name', 191)->nullable()->after('product_name');
            }
            if (!Schema::hasColumn('products', 'manufacturer')) {
                $table->string('manufacturer', 191)->nullable()->after('generic_name');
            }
            if (!Schema::hasColumn('products', 'dosage_form')) {
                $table->string('dosage_form', 60)->nullable()->after('manufacturer'); // Tablet, Syrup, Injection...
            }
            if (!Schema::hasColumn('products', 'strength')) {
                $table->string('strength', 60)->nullable()->after('dosage_form');     // 500 mg, 5 ml ...
            }
            if (!Schema::hasColumn('products', 'barcode')) {
                $table->string('barcode', 64)->nullable()->after('strength');
            }
            if (!Schema::hasColumn('products', 'rack_location')) {
                $table->string('rack_location', 60)->nullable()->after('barcode');
            }
            if (!Schema::hasColumn('products', 'is_prescription_required')) {
                $table->tinyInteger('is_prescription_required')->default(0)->after('is_serviceable');
            }
            if (!Schema::hasColumn('products', 'is_controlled_drug')) {
                $table->tinyInteger('is_controlled_drug')->default(0)->after('is_prescription_required');
            }
            if (!Schema::hasColumn('products', 'expiry_alert_days')) {
                $table->unsignedSmallInteger('expiry_alert_days')->nullable()->after('is_controlled_drug');
            }
        });

        // ---- products: indexes ---------------------------------------------
        $this->addIndex('products', 'idx_products_code', '`product_code`');
        $this->addIndex('products', 'idx_products_name', '`product_name`');
        $this->addIndex('products', 'idx_products_generic', '`generic_name`');
        $this->addIndex('products', 'idx_products_barcode', '`barcode`');
        $this->addIndex('products', 'idx_products_status_saleable', '`status`, `is_saleable`');
        $this->addIndex('products', 'idx_products_category', '`category_id`');
        $this->addIndex('products', 'idx_products_type', '`type_id`');
        $this->addIndex('products', 'idx_products_supplier', '`supplier_id`');

        // ---- stocks: indexes (the biggest table, every report scans it) ------
        $this->addIndex('stocks', 'idx_stocks_product_wh', '`product_id`, `warehouse_id`');
        $this->addIndex('stocks', 'idx_stocks_product_batch', '`product_id`, `batch_no`, `expiry_date`');
        $this->addIndex('stocks', 'idx_stocks_invoice', '`invoice_no`');
        $this->addIndex('stocks', 'idx_stocks_challan', '`delivery_challan_no`');
        $this->addIndex('stocks', 'idx_stocks_date', '`stock_date`');
        $this->addIndex('stocks', 'idx_stocks_type_date', '`stock_type`, `stock_date`');
        $this->addIndex('stocks', 'idx_stocks_expiry', '`expiry_date`');

        // ---- other hot tables ------------------------------------------------
        $this->addIndex('order_details', 'idx_order_details_product', '`product_id`');
        $this->addIndex('order_details', 'idx_order_details_order', '`order_id`');
        $this->addIndex('finance_transactions', 'idx_fin_tx_invoice', '`invoice_no`');
        $this->addIndex('finance_transactions', 'idx_fin_tx_acid', '`acid`');

        // ---- prescriptions (sales) ------------------------------------------
        if (!Schema::hasTable('prescriptions')) {
            Schema::create('prescriptions', function (Blueprint $table) {
                $table->id();
                $table->string('invoice_no', 50)->index();
                $table->unsignedBigInteger('customer_id')->nullable()->index();
                $table->string('patient_name', 150)->nullable();
                $table->string('patient_age', 20)->nullable();
                $table->string('patient_phone', 30)->nullable();
                $table->string('doctor_name', 150)->nullable();
                $table->string('doctor_reg_no', 60)->nullable();
                $table->string('prescription_no', 60)->nullable();
                $table->date('prescription_date')->nullable();
                $table->boolean('has_controlled_drug')->default(false)->index();
                $table->text('notes')->nullable();
                $table->string('done_by', 100)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');

        foreach ([
            'products' => ['idx_products_code', 'idx_products_name', 'idx_products_generic', 'idx_products_barcode',
                'idx_products_status_saleable', 'idx_products_category', 'idx_products_type', 'idx_products_supplier'],
            'stocks' => ['idx_stocks_product_wh', 'idx_stocks_product_batch', 'idx_stocks_invoice',
                'idx_stocks_challan', 'idx_stocks_date', 'idx_stocks_type_date', 'idx_stocks_expiry'],
            'order_details' => ['idx_order_details_product', 'idx_order_details_order'],
            'finance_transactions' => ['idx_fin_tx_invoice', 'idx_fin_tx_acid'],
        ] as $table => $indexes) {
            foreach ($indexes as $index) {
                if (Schema::hasTable($table) && $this->hasIndex($table, $index)) {
                    DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$index}`");
                }
            }
        }

        Schema::table('products', function (Blueprint $table) {
            foreach (['generic_name', 'manufacturer', 'dosage_form', 'strength', 'barcode', 'rack_location',
                'is_prescription_required', 'is_controlled_drug', 'expiry_alert_days'] as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
