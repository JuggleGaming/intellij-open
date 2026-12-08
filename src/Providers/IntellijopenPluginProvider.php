<?php

namespace JuggleGaming\Intellijopen\Providers;

use Illuminate\Support\ServiceProvider;
use JuggleGaming\Intellijopen\Services\HandoffService;

class IntellijopenPluginProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(HandoffService::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(plugin_path('intellij-open', 'routes', 'web.php'));
    }
}
