<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/** Items shown in a chosen order on the website, which can be hidden without deleting them. */
trait IsWebsiteList
{
    protected static function bootIsWebsiteList(): void
    {
        // New items go to the end of the list
        static::creating(function (self $item): void {
            $item->position ??= (int) static::max('position') + 1;
        });
    }

    protected function initializeIsWebsiteList(): void
    {
        $this->mergeCasts(['is_visible' => 'boolean']);
    }

    public function scopeOnWebsite(Builder $query): void
    {
        $query->where('is_visible', true)->orderBy('position')->orderBy('id');
    }
}
