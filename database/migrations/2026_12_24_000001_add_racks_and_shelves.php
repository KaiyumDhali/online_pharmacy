<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['racks', 'shelfs'] as $name) {
            if (Schema::hasTable($name)) continue;
            Schema::create($name, function (Blueprint $t) use ($name) {
                $t->id();
                if ($name === 'shelfs') $t->unsignedBigInteger('rack_id')->index();
                $t->string('name');
                $t->tinyInteger('status')->default(1);
                $t->timestamps();
            });
        }
        foreach (['rack_id', 'shelf_id'] as $col) {
            if (!Schema::hasColumn('products', $col)) {
                Schema::table('products', fn (Blueprint $t) => $t->unsignedBigInteger($col)->nullable());
            }
        }
    }

    public function down(): void {}
};
