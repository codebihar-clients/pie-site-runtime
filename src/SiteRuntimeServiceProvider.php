<?php

namespace Piehost\SiteRuntime;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Piehost\SiteRuntime\Http\PageController;
use Piehost\SiteRuntime\Http\PreviewController;

class SiteRuntimeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/site-runtime.php', 'site-runtime');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'pie');

        // The app's own sections (resources/sections/<type>) win over built-in ones of the same type.
        View::addNamespace('pie-sections', [resource_path('sections'), __DIR__.'/../resources/sections']);

        // Registered once every app route file has loaded, so the app's own routes always win.
        $this->app->booted(function () {
            if ($this->app->routesAreCached()) {
                return;
            }

            Route::post('/__pie/render', [PreviewController::class, 'render']);
            Route::get('/__pie/status', [PreviewController::class, 'status']);

            if (! array_key_exists('/', Route::getRoutes()->get('GET'))) {
                Route::get('/', PageController::class);
            }
            Route::fallback(PageController::class);
        });
    }
}
