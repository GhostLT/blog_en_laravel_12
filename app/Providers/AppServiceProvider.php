<?php

namespace App\Providers;

use App\Models\Brand;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['blog.partials.header', 'blog.partials.footer', 'layouts.blog'], function ($view) {
            if (! Schema::hasTable('brands')) {
                $view->with('brands', collect());

                return;
            }

            $view->with(
                'brands',
                Brand::query()->active()->get()
            );
        });
    }
}
