<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Batas panjang index default 191 karakter agar kompatibel dengan MariaDB 5.5 (InnoDB utf8mb4 767 bytes).
        Schema::defaultStringLength(191);
        Paginator::defaultView('pagination.default');
    }
}
