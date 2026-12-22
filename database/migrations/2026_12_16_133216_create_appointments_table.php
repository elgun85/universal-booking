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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->string('booking_code', 30)->unique();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('staff_id')
                ->nullable()
                ->constrained('staff')
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('start_at');
            $table->dateTime('end_at');

            $table->unsignedSmallInteger('total_duration')->nullable();
            $table->decimal('total_price', 12, 2)->nullable();
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->string('status', 30)->default('pending');
            $table->string('source', 30)->default('admin');

            $table->text('notes')->nullable();
            $table->string('cancellation_reason')->nullable();

            $table->dateTime('confirmed_at')->nullable();
            $table->dateTime('canceled_at')->nullable();


            $table->timestamps();

            $table->index(['staff_id', 'start_at', 'end_at']);
            $table->index(['customer_id', 'start_at']);
            $table->index(['status', 'start_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
