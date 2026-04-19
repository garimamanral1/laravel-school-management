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
        Schema::create('membership_plan_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers', 'id', 'fk_sub_customer')
                ->nullOnDelete();

            $table->foreignId('membership_plan_id')
                ->nullable()
                ->constrained('membership_plans', 'id', 'fk_sub_plan')
                ->nullOnDelete();

            $table->foreignId('payment_id')
                ->nullable()
                ->constrained('payments', 'id', 'fk_sub_payment')
                ->nullOnDelete();

            $table->dateTime('starts_at');

            $table->dateTime('ends_at')->nullable();

            $table->enum('status', ['active', 'expired', 'cancelled'])
                ->default('active');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_plan_subscriptions');
    }
};
