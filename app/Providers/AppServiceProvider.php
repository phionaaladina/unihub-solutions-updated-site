<?php

namespace App\Providers;

use App\Models\Faq;
use App\Models\Product;
use App\Models\Service;
use App\Policies\ContentPolicy;
use App\Support\SiteContent;
use App\Support\SiteSettings;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Loaded once per page view
        $this->app->scoped(SiteContent::class);
        $this->app->scoped(SiteSettings::class);

        // Read the mailbox settings only when an email is about to be sent
        $this->app->beforeResolving('mail.manager', fn () => $this->app->make(SiteSettings::class)->applyToMail());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([Service::class, Product::class, Faq::class] as $model) {
            Gate::policy($model, ContentPolicy::class);
        }

        View::composer(
            ['layouts.app', 'pages.*', 'components.*', 'partials.*'],
            fn ($view) => $view->with(['site' => app(SiteContent::class), 'settings' => app(SiteSettings::class)]),
        );
    }
}
