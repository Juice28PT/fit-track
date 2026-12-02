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
        Schema::table('workouts', function (Blueprint $table) {
            $table->string('status')->default('completed')->after('date');
            $table->dateTime('started_at')->nullable()->after('status');
            $table->dateTime('ended_at')->nullable()->after('started_at');
            $table->unsignedInteger('duration_seconds')->nullable()->after('ended_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workouts', function (Blueprint $table) {
            $table->dropColumn(['status', 'started_at', 'ended_at', 'duration_seconds']);
        });
    }
};
