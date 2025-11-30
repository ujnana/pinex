<?php

namespace Pinex;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class PinexServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/config/pinex.php', 'pinex'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Load views
        $this->loadViewsFrom(__DIR__.'/Views', 'pinex');

        // Register Livewire components
        $this->registerLivewireComponents();

        // Publishing configuration
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/config/pinex.php' => config_path('pinex.php'),
            ], 'pinex-config');

            $this->publishes([
                __DIR__.'/Views' => resource_path('views/vendor/pinex'),
            ], 'pinex-views');
        }
    }

    /**
     * Register all Livewire components.
     */
    protected function registerLivewireComponents(): void
    {
        $prefix = config('pinex.prefix', 'pinex');

        Livewire::component($prefix.'.button', Components\Button::class);
        Livewire::component($prefix.'.modal', Components\Modal::class);
        Livewire::component($prefix.'.input', Components\Input::class);
        Livewire::component($prefix.'.card', Components\Card::class);
    }
}
