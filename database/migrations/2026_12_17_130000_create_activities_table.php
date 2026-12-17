<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            // Name and email are copied, with no foreign key, so history survives deleting the person
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('actor')->index();
            $table->string('actor_email')->nullable();
            $table->string('type', 20)->index();
            $table->string('area', 40)->index();
            $table->string('description', 500);
            $table->json('changes')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
