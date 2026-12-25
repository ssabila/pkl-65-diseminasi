<?php

namespace App\Providers;


use App\Models\Setting; 
use Illuminate\Support\Facades\View; 
use Illuminate\Support\Facades\Schema; 
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    
    public function register(): void
    {
        
        
        
    }

    
    public function boot(): void
    {
        
        Schema::defaultStringLength(191);

        
        
        if (Schema::hasTable((new Setting())->getTable())) {
            $setting = Setting::first() ?? new Setting();
            View::share('setting', $setting);
        }
    }
}