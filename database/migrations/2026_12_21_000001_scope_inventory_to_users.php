<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = ['products', 'customers', 'employees', 'service_teams', 'orders', 'order_items', 'history_entries'];

    public function up(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                // Existing rows stay private until their owner is identified.
                $table->foreignId('user_id')->nullable()->constrained()->restrictOnDelete();
            });
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['order_number']);
            $table->unique(['user_id', 'order_number']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unique('order_number');
            $table->dropUnique(['user_id', 'order_number']);
        });

        foreach (self::TABLES as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropConstrainedForeignId('user_id'));
        }
    }
};
