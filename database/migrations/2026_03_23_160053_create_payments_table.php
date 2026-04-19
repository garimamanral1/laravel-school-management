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
        Schema::create('payments', function (Blueprint $table) {
    $table->id();

    // ✅ Explicit FK names (fix duplicate constraint error)
    $table->foreignId('customer_id')
          ->nullable()
          ->constrained('customers', 'id', 'fk_payments_customer')
          ->nullOnDelete();

    $table->foreignId('center_id')
          ->nullable()
          ->constrained('centers', 'id', 'fk_payments_center')
          ->nullOnDelete();

    $table->foreignId('membership_plan_id')
          ->nullable()
          ->constrained('membership_plans', 'id', 'fk_payments_plan')
          ->nullOnDelete();

    $table->string('razorpay_order_id')->unique();

    $table->string('razorpay_payment_id')->nullable()->index();

    $table->decimal('amount', 10, 2);

    $table->enum('status', ['pending', 'success', 'failed'])
          ->default('pending');

    $table->timestamp('paid_at')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
