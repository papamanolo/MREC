<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guide_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guide_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->string('title', 180);
            $table->text('body');
            $table->text('safety_note')->nullable();
            $table->timestamps();
            $table->unique(['guide_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_steps');
    }
};
