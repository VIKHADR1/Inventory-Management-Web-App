<?php

namespace App\Providers;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceTeam;
use App\Observers\CreationHistory;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([Order::class, Customer::class, Product::class, Employee::class, ServiceTeam::class] as $model) {
            $model::observe(CreationHistory::class);
        }
    }
}
