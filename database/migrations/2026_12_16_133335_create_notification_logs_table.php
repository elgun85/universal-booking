<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_id')
                ->nullable()
                ->constrained('appointments')
                ->nullOnDelete();

            $table->string('channel', 30);
            $table->string('event', 30);
            $table->string('recipient', 150);
            $table->text('message')->nullable();
            $table->string('status', 30)->default('pending');
            $table->string('provider_message_id', 150)->nullable();
            $table->json('payload')->nullable();
            $table->text('error_message')->nullable();
            $table->dateTime('sent_at')->nullable();

            $table->timestamps();

            $table->index(['channel', 'status']);
            $table->index(['appointment_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
