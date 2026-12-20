<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')
            ->whereNull('price')
            ->orWhere('price', 0)
            ->update(['price' => 0.01]);

        Schema::table('products', function (Blueprint $table): void {
            $table->decimal('price', 12, 2)->default(0.01)->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->decimal('price', 12, 2)->default(0.00)->change();
        });
    }
};
