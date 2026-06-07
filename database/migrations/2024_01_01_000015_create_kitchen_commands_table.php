<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kitchen_commands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('command_type'); // prepare|cancel|expedite
            $table->string('status')->default('pending'); // pending|executed|undone
            $table->unsignedInteger('priority')->default(5); // 1=highest, 10=lowest
            $table->json('snapshot')->nullable(); // previous state for undo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kitchen_commands');
    }
};
