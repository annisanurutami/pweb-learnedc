<?php

namespace App\Providers;

use App\Support\Akun;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Akun::class);
    }

    public function boot(): void
    {
        //
    }
}
