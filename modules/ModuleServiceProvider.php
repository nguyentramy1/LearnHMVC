<?php
namespace Modules;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $directories = array_map('basename', File::directories(__DIR__));

        foreach ($directories as $directory) {
            $this->registerModule($directory);
        }
    }

    public function registerModule($moduleName)
    {
        $modulePath = __DIR__ . "/$moduleName";

        // khai báo routes 
        if (File::exists($modulePath . '/routes/routes.php')) {
            $this->loadRoutesFrom($modulePath . '/routes/routes.php');
        }

        // khai báo migration
        if (File::exists($modulePath . '/migrations')) {
            $this->loadMigrationsFrom($modulePath . '/migrations');
        }

        // khai báo lang (sửa path về resources/lang)
        if (File::exists($modulePath . '/resources/lang')) {
            $this->loadTranslationsFrom($modulePath . '/resources/lang', $moduleName);
            $this->loadJSONTranslationsFrom($modulePath . '/resources/lang');
        }

        // khai báo view
        if (File::exists($modulePath . '/resources/views')) {
            $this->loadViewsFrom($modulePath . '/resources/views', $moduleName);
        }

        // khai báo helper
        if (File::exists($modulePath . '/helpers')) {
            $allHelperList = File::allFiles($modulePath . '/helpers');
            foreach ($allHelperList as $helperFile) {
                $file = $helperFile->getPathName();
                require $file;
            }
        }
    }

    public function register()
    {
        $directories = array_map('basename', File::directories(__DIR__));

        foreach ($directories as $directory) {
            $configPath = __DIR__ . '/' . $directory . '/configs';
            if (File::exists($configPath)) {
                $configFiles = array_map('basename', File::allFiles($configPath));

                foreach ($configFiles as $config) {
                    $alias = basename($config, '.php');
                    $this->mergeConfigFrom($configPath . '/' . $config, $alias);
                }
            }
        }
    }
}