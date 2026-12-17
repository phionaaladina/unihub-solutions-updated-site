<?php

namespace App\Models;

use App\Enums\ActivityType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use LogicException;

/** One line of the audit trail. Written once through ActivityLog, never edited. */
#[Fillable(['user_id', 'actor', 'actor_email', 'type', 'area', 'description', 'changes', 'ip'])]
class Activity extends Model
{
    public const UPDATED_AT = null;

    protected static function booted(): void
    {
        $refuse = fn () => throw new LogicException('The activity log cannot be changed.');

        static::updating($refuse);
        static::deleting($refuse);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ActivityType::class,
            'changes' => 'array',
        ];
    }
}
