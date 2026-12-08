<?php

namespace Piehost\SiteRuntime;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Piehost\SiteRuntime\Http\EditController;
use Piehost\SiteRuntime\Http\OwnerController;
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

        // @pieField('props.heading') marks an element as editable in the on-site editor, outputs nothing otherwise.
        Blade::directive('pieField', fn (string $path) => "<?php echo \\Piehost\\SiteRuntime\\Edit::field({$path}); ?>");

        // Registered once every app route file has loaded, so the app's own routes always win.
        $this->app->booted(function () {
            if ($this->app->routesAreCached()) {
                return;
            }

            Route::post('/__pie/render', [PreviewController::class, 'render']);
            Route::get('/__pie/status', [PreviewController::class, 'status']);
            Route::get('/__pie/edit', EditController::class);
            Route::get('/__pie/owner', OwnerController::class);

            if (! array_key_exists('/', Route::getRoutes()->get('GET'))) {
                Route::get('/', PageController::class);
            }
            Route::fallback(PageController::class);
        });
    }
}
