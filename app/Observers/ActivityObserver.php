<?php

namespace App\Observers;

use App\Enums\ActivityType;
use App\Models\Appointment;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Service;
use App\Models\SiteText;
use App\Models\User;
use App\Support\ActivityLog;
use Illuminate\Database\Eloquent\Model;

/** Records every addition, change and deletion made to what the dashboard manages. */
class ActivityObserver
{
    /** Area in the log, and the field that names the item */
    private const WATCHED = [
        Appointment::class => ['Bookings', 'name'],
        Service::class => ['Services', 'title'],
        Product::class => ['Products', 'title'],
        Faq::class => ['FAQs', 'question'],
        User::class => ['People', 'name'],
    ];

    /** Set by the system, not by a person */
    private const IGNORED = ['id', 'position', 'remember_token', 'email_verified_at', 'emailed_at', 'created_at', 'updated_at'];

    private const LABELS = ['is_visible' => 'Show on website', 'is_active' => 'Can sign in', 'image' => 'Photo'];

    public static function watch(): void
    {
        foreach ([...array_keys(self::WATCHED), SiteText::class] as $model) {
            $model::observe(self::class);
        }
    }

    public function created(Model $item): void
    {
        if ($item instanceof SiteText) {
            $this->textChanged([], $item->content);
        } elseif ($item instanceof Appointment) {
            ActivityLog::record(ActivityType::Added, 'Bookings', "Booking request from {$item->name}", otherwise: ActivityLog::VISITOR);
        } else {
            $this->record(ActivityType::Added, $item);
        }
    }

    public function updated(Model $item): void
    {
        if ($item instanceof SiteText) {
            $this->textChanged($item->getOriginal('content') ?? [], $item->content);

            return;
        }

        $fields = array_diff(array_keys($item->getChanges()), self::IGNORED);

        // A password saved while signed out is a reset by email, which is logged as its own event
        if ($item instanceof User && auth()->guest()) {
            $fields = array_diff($fields, ['password']);
        }

        $before = $after = [];
        foreach ($fields as $field) {
            $before[$field] = $item->getOriginal($field);
            $after[$field] = $item->getAttribute($field);
        }

        if ($changes = ActivityLog::diff($before, $after, self::LABELS, ['password'])) {
            $this->record(ActivityType::Changed, $item, $changes);
        }
    }

    public function deleted(Model $item): void
    {
        if (! $item instanceof SiteText) {
            $this->record(ActivityType::Deleted, $item);
        }
    }

    /** @param list<array{field: string, before: string, after: string}> $changes */
    private function record(ActivityType $type, Model $item, array $changes = []): void
    {
        [$area, $name] = self::WATCHED[$item::class];

        ActivityLog::record($type, $area, (string) $item->getAttribute($name), $changes);
    }

    /**
     * @param  array<string, array<string, mixed>>  $before
     * @param  array<string, array<string, mixed>>  $after
     */
    private function textChanged(array $before, array $after): void
    {
        // Anything never saved before was showing its default wording
        foreach (config('content.text') as $section => $defaults) {
            $before[$section] = [...$defaults, ...($before[$section] ?? [])];
            $after[$section] = [...$defaults, ...($after[$section] ?? [])];
        }

        if ($changes = ActivityLog::diff($before, $after)) {
            $sections = collect($changes)->map(fn (array $change): string => str($change['field'])->before(',')->value())->unique()->join(', ');
            ActivityLog::record(ActivityType::Changed, 'Home page text', $sections, $changes);
        }
    }
}
