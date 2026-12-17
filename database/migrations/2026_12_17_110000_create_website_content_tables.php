<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row holding the home page text, grouped by section
        Schema::create('site_texts', function (Blueprint $table) {
            $table->id();
            $table->json('content');
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 40);
            $table->string('title');
            $table->string('text');
            $this->listColumns($table);
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('title');
            $table->string('text');
            $this->listColumns($table);
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $this->listColumns($table);
        });

        // Start from the content that is on the site today
        DB::table('site_texts')->insert([
            'content' => json_encode(config('content.text')),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach (['services', 'products', 'faqs'] as $name) {
            foreach (config("content.$name") as $i => $row) {
                DB::table($name)->insert([...$row, 'position' => $i + 1, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        foreach (['faqs', 'products', 'services', 'site_texts'] as $name) {
            Schema::dropIfExists($name);
        }
    }

    private function listColumns(Blueprint $table): void
    {
        $table->unsignedInteger('position')->default(0)->index();
        $table->boolean('is_visible')->default(true);
        $table->timestamps();
    }
};
