<?php

namespace Modules\Apps\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use Modules\Apps\Components\Dashboard\Layouts\{Head,Scripts,Header,Footer,Menu,Breadcrumb,ButtonSpinner,StatusInput,ThSortable};
use Modules\Apps\Components\Dashboard\Layouts\Filter as BladeFilter;
use Modules\Apps\Console\RefreshWhatsappToken;
use Modules\Apps\Components\Livewire\{DataTable,Filter,TableOptions,CreateModel, UpdateModel};

class AppsServiceProvider extends ServiceProvider
{
    protected $middleware = [
        'Apps' => [
            'force-update-checker'     => 'ForceUpdateChecker',
        ],
    ];
    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerMiddleware($this->app['router']);
        $this->registerComponents();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->registerFactories();
        $this->registerCommands();
        $this->loadMigrationsFrom(module_path('Apps', 'Database/Migrations'));
    }

    /**
     * Register the filters.
     *
     * @param  Router $router
     * @return void
     */
    public function registerMiddleware(Router $router)
    {
        foreach ($this->middleware as $module => $middlewares) {
            foreach ($middlewares as $name => $middleware) {
                $class = "Modules\\{$module}\\Http\\Middleware\\{$middleware}";

                $router->aliasMiddleware($name, $class);
            }
        }
    }

    /**
     * Register components.
     *
     * @return void
     */
    protected function registerComponents()
    {

        //dashboard layouts
        Blade::component('layout-head', Head::class);
        Blade::component('layout-scripts', Scripts::class);
        Blade::component('layout-header', Header::class);
        Blade::component('layout-footer', Footer::class);
        Blade::component('layout-menu', Menu::class);
        Blade::component('layout-breadcrumb', Breadcrumb::class);

        //components
        Blade::component('btn-spinner', ButtonSpinner::class);
        Blade::component('datatable-options', TableOptions::class);
        Blade::component('status-input', StatusInput::class);
        Blade::component('datatable-filter', BladeFilter::class);
        Blade::component('th-sortable', ThSortable::class);

        //livewire components
        Livewire::component('datatable', DataTable::class);
        Livewire::component('datatable-filter', Filter::class);
        Livewire::component('create-model', CreateModel::class);
        Livewire::component('update-model', UpdateModel::class);
        Livewire::component('apps::dashboard.components.livewire.statistics.filter', \Modules\Apps\Components\Livewire\Statistics\Filter::class);
        Livewire::component('apps::dashboard.components.livewire.statistics.dashboard-header', \Modules\Apps\Components\Livewire\Statistics\DashboardHeader::class);
        Livewire::component('apps::dashboard.components.livewire.statistics.requests', \Modules\Apps\Components\Livewire\Statistics\Requests::class);
        Livewire::component('apps::dashboard.components.livewire.statistics.most-selling-courses', \Modules\Apps\Components\Livewire\Statistics\MostSellingCourses::class);

    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {

        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Register config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->publishes([
            module_path('Apps', 'Config/config.php') => config_path('apps.php'),
        ], 'config');
        $this->mergeConfigFrom(
            module_path('Apps', 'Config/config.php'), 'apps'
        );
    }

    /**
     * Register views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path('views/modules/apps');

        $sourcePath = module_path('Apps', 'Resources/views');

        $this->publishes([
            $sourcePath => $viewPath
        ],'views');

        $this->loadViewsFrom(array_merge(array_map(function ($path) {
            return $path . '/modules/apps';
        }, \Config::get('view.paths')), [$sourcePath]), 'apps');
    }

    /**
     * Register translations.
     *
     * @return void
     */
    public function registerTranslations()
    {
        $langPath = resource_path('lang/modules/apps');

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, 'apps');
        } else {
            $this->loadTranslationsFrom(module_path('Apps', 'Resources/lang'), 'apps');
        }
    }

    /**
     * Register an additional directory of factories.
     *
     * @return void
     */
    public function registerFactories()
    {
        if (! app()->environment('production') && $this->app->runningInConsole()) {
            // //app(Factory::class)->load(module_path('Apps', 'Database/factories'));
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }

    /**
     * Register an additional directory of factories.
     *
     * @return void
     */
    public function registerCommands()
    {
        $this->commands([
            RefreshWhatsappToken::class
        ]);
    }
}
