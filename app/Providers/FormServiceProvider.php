<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\FormHelper;

class FormServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('form', function ($app) {
            return new FormHelper();
        });
    }

    public function boot()
    {
        //
    }
} 