<?php

namespace Modules\Core\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Core\Packages\Setting\Setting;

class ConfigServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->setSettingConfigurations();
        $this->setApiSettingConfigurations();
        $this->setLocalesConfigurations();
    }

    public function boot()
    {
       
    }

    private function setLocalesConfigurations()
    {
        $defaultLocale = $this->setting('default_locale') ? $this->setting('default_locale') : 'en';
        $locales = $this->setting('locales') ? $this->setting('locales') : ['en'];
        $rtlLocales = $this->setting('rtl_locales') ? $this->setting('rtl_locales') : ['ar'];

        $this->app->config->set([
            'app.locale' => $defaultLocale,
            'app.fallback_locale' => $defaultLocale,
            'laravellocalization.supportedLocales' => $this->supportedLocales($locales),
            'laravellocalization.useAcceptLanguageHeader' => true,
            'laravellocalization.hideDefaultLocaleInURL' => false,
            'default_locale' => $defaultLocale,
            'rtl_locales' => $rtlLocales,
            'translatable.locales' => $locales,
            'translatable.locale' => $defaultLocale,
        ]);

        // dd(config("laravellocalization.supportedLocales"));
        // dd();
    }


    private function setApiSettingConfigurations()
    {
        $this->app->config->set([
            'api_setting' => [
                'social_media' => $this->setting('social'),
                'contact_us' => $this->setting('contact_us'),
                'other' => $this->setting('other'),
                'currencies' => $this->setting('currencies'),
                'default_currency' => $this->setting('default_currency')
            ]
        ]);
    }

    private function setSettingConfigurations()
    {
        $this->app->config->set([
            'app.name' => $this->setting('app_name', $this->locale()),
        ]);
    }

    private function supportedLocales($locales)
    {
        return array_intersect_key(config('core.available-locales'), array_flip($locales));
    } 
    
    private function setting($key,$index = null) {
        $value = null;
        $data = Setting::get($key);
        if (!is_null($index)){
         
          if ($data) {
            $value = array_key_exists($index,$data) ? $data[$index] : null;
          }

        }else{

          $value = $data ? $data: null;

        }

        return $value ? $value : null;
    }

    private function locale() {
        return app()->getLocale();
    }
}
