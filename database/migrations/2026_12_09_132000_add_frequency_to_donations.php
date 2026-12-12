<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('frequency', 20)->default('one_time')->after('amount')->index();
            $table->boolean('is_recurring')->default(false)->after('frequency');
            $table->string('recurring_plan', 120)->nullable()->after('is_recurring');
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn(['frequency', 'is_recurring', 'recurring_plan']);
        });
    }
};
