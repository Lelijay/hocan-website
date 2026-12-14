<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PayPal is now a third payment method, and a MySQL ENUM can only hold the
     * values it was created with. Widening it to a plain string means the next
     * gateway needs no schema change at all; the model's constants are the
     * allowed values and are validated in the controllers.
     */
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('payment_method', 20)->default('mpesa')->change();
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->enum('payment_method', ['mpesa', 'paystack'])->change();
        });
    }
};
