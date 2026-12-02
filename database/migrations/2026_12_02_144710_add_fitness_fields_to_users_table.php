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
        Schema::table('users', function (Blueprint $table) {
            $table->string('sex', 20)->nullable()->after('email');
            $table->unsignedTinyInteger('age')->nullable()->after('sex');
            $table->decimal('height_cm', 5, 1)->nullable()->after('age');
            $table->decimal('weight_kg', 5, 1)->nullable()->after('height_cm');
            $table->string('activity_level', 30)->nullable()->after('weight_kg');
            $table->string('goal', 30)->nullable()->after('activity_level');
            $table->unsignedSmallInteger('daily_calorie_target')->nullable()->after('goal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'sex',
                'age',
                'height_cm',
                'weight_kg',
                'activity_level',
                'goal',
                'daily_calorie_target',
            ]);
        });
    }
};