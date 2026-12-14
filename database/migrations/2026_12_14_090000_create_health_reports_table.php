<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One row per report posted by the uptime monitor. Keeping a history means
     * the admin screen can show recent checks, not only the last one.
     */
    public function up(): void
    {
        Schema::create('health_reports', function (Blueprint $table) {
            $table->id();
            $table->timestamp('checked_at')->nullable()->index();
            $table->boolean('healthy')->default(false);
            $table->json('payload');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_reports');
    }
};
