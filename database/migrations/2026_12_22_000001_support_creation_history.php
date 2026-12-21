<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('history_entries', function (Blueprint $table) {
            $table->foreignId('order_id')->nullable()->change();
            $table->foreignId('customer_id')->nullable()->change();
            $table->string('order_number')->nullable()->change();
            $table->string('customer_name')->nullable()->change();
            $table->text('address')->nullable()->change();
            $table->string('activity')->default('Service recorded');
            $table->text('subject')->nullable();
            $table->index(['user_id', 'created_at', 'id']);
        });

        DB::table('history_entries')->insertUsing(
            ['user_id', 'customer_id', 'customer_name', 'address', 'activity', 'service_date', 'created_at', 'updated_at'],
            DB::table('customers')->whereNotNull('user_id')->whereNotNull('created_at')
                ->selectRaw("user_id, id, name, address, 'Customer added', DATE(created_at), created_at, created_at")
        );

        DB::table('history_entries')->insertUsing(
            ['user_id', 'order_id', 'order_number', 'customer_id', 'customer_name', 'address', 'service_team_id',
                'handled_by_employee_id', 'activity', 'service_date', 'created_at', 'updated_at'],
            DB::table('orders as o')->join('customers as c', function ($join) {
                $join->on('o.customer_id', '=', 'c.id')->on('o.user_id', '=', 'c.user_id');
            })->whereNotNull('o.created_at')
                ->selectRaw("o.user_id, o.id, o.order_number, c.id, c.name, c.address, o.service_team_id,
                    o.handled_by_employee_id, 'Order created', o.order_date, o.created_at, o.created_at")
        );
    }

    public function down(): void
    {
        DB::table('history_entries')->where('activity', '!=', 'Service recorded')->delete();
        Schema::table('history_entries', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'created_at', 'id']);
            $table->dropColumn(['activity', 'subject']);
            $table->foreignId('order_id')->change();
            $table->foreignId('customer_id')->change();
            $table->string('order_number')->change();
            $table->string('customer_name')->change();
            $table->text('address')->change();
        });
    }
};
