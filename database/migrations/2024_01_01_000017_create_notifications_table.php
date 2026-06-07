<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biteplate_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // order_status|allergy_alert|kitchen_update
            $table->text('message');
            $table->string('recipient_role'); // waiter|manager|kitchen|cashier|all
            $table->unsignedBigInteger('order_id')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biteplate_notifications');
    }
};
