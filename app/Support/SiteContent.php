<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\Product;
use App\Models\Service;
use App\Models\SiteText;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

/**
 * Everything the public website displays. Edited in the dashboard, with config/content.php
 * as the fallback so visitors still get a full page if the database is down.
 */
class SiteContent
{
    public const QUOTE_TOPIC = 'ICT products / quote';

    /** @var array<string, mixed> */
    private array $loaded = [];

    /** A text by section and name, for example get('hero.line_1'). */
    public function get(string $key): mixed
    {
        return data_get($this->all(), $key);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        return $this->loaded['text'] ??= $this->read(function (): array {
            $saved = SiteText::query()->first()?->content ?? [];

            return collect(config('content.text'))
                ->map(fn (array $defaults, string $section): array => [...$defaults, ...($saved[$section] ?? [])])
                ->all();
        }, fn (): array => config('content.text'));
    }

    /** @return Collection<int, Service> */
    public function services(): Collection
    {
        return $this->items('services', Service::class);
    }

    /** @return Collection<int, Product> */
    public function products(): Collection
    {
        return $this->items('products', Product::class);
    }

    /** @return Collection<int, Faq> */
    public function faqs(): Collection
    {
        return $this->items('faqs', Faq::class);
    }

    /**
     * Choices in the booking form: new services appear here automatically.
     *
     * @return list<string>
     */
    public function topics(): array
    {
        return collect(['Not sure yet', ...$this->services()->pluck('title'), self::QUOTE_TOPIC, 'My Digital Diary'])
            ->unique()->values()->all();
    }

    /** Only the digits (and leading +) of a phone number, for tel: and WhatsApp links. */
    public function dial(string $key): string
    {
        return preg_replace('/[^0-9+]/', '', (string) $this->get($key));
    }

    /** @param class-string<Service|Product|Faq> $model */
    private function items(string $name, string $model): Collection
    {
        return $this->loaded[$name] ??= $this->read(
            fn (): Collection => $model::query()->onWebsite()->get()->toBase(),
            fn (): Collection => collect(config("content.$name"))->map(fn (array $row) => new $model($row)),
        );
    }

    private function read(Closure $fromDatabase, Closure $fallback): mixed
    {
        try {
            return $fromDatabase();
        } catch (QueryException $e) {
            report($e);

            return $fallback();
        }
    }
}
