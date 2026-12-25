<?php

namespace Templates\Darock\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class DarockTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Darock';

    protected string $moduleNameLower = 'darock';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
