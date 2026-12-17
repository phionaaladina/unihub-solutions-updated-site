<?php

namespace App\Support;

use App\Enums\ActivityType;
use App\Models\Setting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\QueryException;

/** Settings a super admin changes in the dashboard. Page content lives in SiteContent instead. */
class SiteSettings
{
    private const DEFAULTS = [
        'inbox' => 'info@unihubug.com',
        'bookings_open' => true,
        'bookings_closed_message' => 'We are not taking online bookings right now. Please call or message us on WhatsApp.',
        'mail_from_name' => 'UniHub Website',
        'mail_host' => 'mail.unihubug.com',
        'mail_port' => 587,
        'mail_username' => 'info@unihubug.com',
        'mail_password' => null,
        'facebook' => null,
        'instagram' => null,
        'linkedin' => null,
        'x' => null,
        'tiktok' => null,
        'youtube' => null,
    ];

    /** Names used in the activity log */
    private const LABELS = [
        'inbox' => 'Send booking requests to',
        'bookings_open' => 'Accept bookings on the website',
        'bookings_closed_message' => 'Message when bookings are off',
        'mail_from_name' => 'Sender name',
        'mail_host' => 'Mail server',
        'mail_port' => 'Connection',
        'mail_username' => 'Mailbox the website sends from',
        'mail_password' => 'Mailbox password',
        'linkedin' => 'LinkedIn',
        'tiktok' => 'TikTok',
        'youtube' => 'YouTube',
    ];

    /** @var array<string, mixed>|null */
    private ?array $loaded = null;

    public function get(string $key): mixed
    {
        return $this->all()[$key] ?? null;
    }

    /** @return array<string, mixed> */
    public function all(): array
    {
        if ($this->loaded !== null) {
            return $this->loaded;
        }

        try {
            $saved = Setting::query()->first()?->content ?? [];
        } catch (QueryException|DecryptException $e) {
            report($e);
            $saved = [];
        }

        return $this->loaded = [...self::DEFAULTS, ...$saved];
    }

    /** @param array<string, mixed> $values */
    public function save(array $values): void
    {
        $before = $this->all();
        $content = array_intersect_key([...$before, ...$values], self::DEFAULTS);

        // Replace the row rather than update it, so an unreadable old value cannot get in the way
        Setting::query()->getConnection()->transaction(function () use ($content): void {
            Setting::query()->delete();
            Setting::query()->create(['content' => $content]);
        });

        $this->loaded = $content;

        if ($changes = ActivityLog::diff($before, $content, self::LABELS, ['mail_password'])) {
            ActivityLog::record(ActivityType::Changed, 'Settings', collect($changes)->pluck('field')->join(', '), $changes);
        }
    }

    /** @return array<string, string> Label => link, only for the ones filled in */
    public function socialLinks(): array
    {
        return array_filter([
            'Facebook' => $this->get('facebook'),
            'Instagram' => $this->get('instagram'),
            'LinkedIn' => $this->get('linkedin'),
            'X' => $this->get('x'),
            'TikTok' => $this->get('tiktok'),
            'YouTube' => $this->get('youtube'),
        ]);
    }

    /** Use the mailbox from the dashboard. Until its password is saved, .env stays in charge. */
    public function applyToMail(): void
    {
        if (blank($this->get('mail_password'))) {
            return;
        }

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp' => [
                'transport' => 'smtp',
                'scheme' => (int) $this->get('mail_port') === 465 ? 'smtps' : 'smtp',
                'host' => $this->get('mail_host'),
                'port' => (int) $this->get('mail_port'),
                'username' => $this->get('mail_username'),
                'password' => $this->get('mail_password'),
                'timeout' => 15,
            ],
            'mail.from' => ['address' => $this->get('mail_username'), 'name' => $this->get('mail_from_name')],
        ]);
    }
}
