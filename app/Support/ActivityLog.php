<?php

namespace App\Support;

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\User;
use BackedEnum;
use DateTimeInterface;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/** Writes the audit trail shown under Administration > Activity log. */
class ActivityLog
{
    public const VISITOR = 'Website visitor';

    /**
     * @param  list<array{field: string, before: string, after: string}>  $changes
     * @param  User|null  $by  Who did it, when that is not the signed-in person
     * @param  string  $otherwise  Name to show when nobody is signed in
     */
    public static function record(ActivityType $type, string $area, string $description, array $changes = [], ?User $by = null, string $otherwise = 'System'): void
    {
        $by ??= auth()->user();

        // Logging must never stop the actual work, such as a visitor's booking
        try {
            Activity::create([
                'user_id' => $by?->getKey(),
                'actor' => $by?->name ?? $otherwise,
                'actor_email' => $by?->email,
                'type' => $type,
                'area' => $area,
                'description' => Str::limit($description, 450),
                'changes' => $changes ?: null,
                // Website visitors are not tracked
                'ip' => ! $by && $otherwise === self::VISITOR ? null : request()->ip(),
            ]);
        } catch (QueryException $e) {
            report($e);
        }
    }

    /**
     * What differs between two sets of values, ready to display.
     *
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     * @param  array<string, string>  $labels
     * @param  list<string>  $secret  Fields where only the fact that they changed is kept
     * @return list<array{field: string, before: string, after: string}>
     */
    public static function diff(array $before, array $after, array $labels = [], array $secret = []): array
    {
        $before = Arr::dot($before);
        $after = Arr::dot($after);
        $changes = [];

        foreach (array_keys($before + $after) as $key) {
            $old = $before[$key] ?? null;
            $new = $after[$key] ?? null;

            if (self::display($old) === self::display($new)) {
                continue;
            }

            $hidden = in_array($key, $secret, true);
            $changes[] = [
                'field' => $labels[$key] ?? self::label($key),
                'before' => $hidden ? 'Hidden' : Str::limit(self::display($old), 600),
                'after' => $hidden ? 'Changed (hidden)' : Str::limit(self::display($new), 600),
            ];
        }

        return $changes;
    }

    /** "contact.opening_hours.0.days" becomes "Contact, opening hours 1, days". */
    private static function label(string $key): string
    {
        $label = preg_replace_callback('/\.(\d+)(?=\.|$)/', fn (array $match): string => ' '.($match[1] + 1), $key);

        return Str::ucfirst(str_replace(['.', '_'], [', ', ' '], $label));
    }

    private static function display(mixed $value): string
    {
        return match (true) {
            $value === null, $value === '', $value === [] => 'Empty',
            is_bool($value) => $value ? 'Yes' : 'No',
            $value instanceof HasLabel => (string) $value->getLabel(),
            $value instanceof BackedEnum => (string) $value->value,
            $value instanceof DateTimeInterface => $value->format('D j M Y, g:ia'),
            is_array($value) => (string) json_encode($value),
            default => trim((string) $value),
        };
    }
}
