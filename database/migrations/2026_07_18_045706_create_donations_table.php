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
    Schema::create('donations', function (Blueprint $table) {

    $table->id();

    $table->string('reference')->unique();

    $table->string('name')->nullable();

    $table->string('email')->nullable();

    $table->string('phone')->nullable();

    $table->decimal('amount', 10, 2);

    $table->string('currency')->default('KES');

    $table->string('purpose')->nullable();

    $table->text('note')->nullable();

    $table->enum('payment_method', [
        'mpesa',
        'paystack'
    ]);

    $table->enum('status', [
        'pending',
        'processing',
        'completed',
        'failed'
    ])->default('pending');

    $table->string('gateway_reference')->nullable()->index();

    $table->string('provider_reference')->nullable();

    $table->string('merchant_request_id')->nullable();

    $table->string('checkout_request_id')->nullable();

    $table->text('result_desc')->nullable();

    $table->timestamp('paid_at')->nullable();

    $table->timestamps();

});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
