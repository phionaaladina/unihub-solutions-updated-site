<?php

namespace App\Providers;

use App\Enums\ActivityType;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Observers\ActivityObserver;
use App\Policies\ContentPolicy;
use App\Support\ActivityLog;
use App\Support\SiteContent;
use App\Support\SiteSettings;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Event;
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

        $this->recordActivity();

        View::composer(
            ['layouts.app', 'pages.*', 'components.*', 'partials.*'],
            fn ($view) => $view->with(['site' => app(SiteContent::class), 'settings' => app(SiteSettings::class)]),
        );
    }

    /** Feeds the activity log. SiteSettings records its own changes. */
    private function recordActivity(): void
    {
        ActivityObserver::watch();

        $log = fn (ActivityType $type, string $text, ?User $by) => ActivityLog::record($type, 'Sign-ins', $text, by: $by, otherwise: 'Unknown person');

        Event::listen(fn (Login $event) => $log(ActivityType::SignedIn, 'Signed in to the dashboard', $event->user));
        Event::listen(fn (Logout $event) => $event->user ? $log(ActivityType::SignedOut, 'Signed out', $event->user) : null);
        Event::listen(fn (PasswordReset $event) => $log(ActivityType::PasswordReset, 'Set a new password using the emailed link', $event->user));

        // Not credited to the account's owner, because it may well be somebody else trying
        Event::listen(fn (Failed $event) => $log(ActivityType::FailedSignIn, 'Tried to sign in as '.($event->credentials['email'] ?? 'unknown'), null));
    }
}
