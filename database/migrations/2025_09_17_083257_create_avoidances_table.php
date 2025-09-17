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
        Schema::create('avoidances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ride_plan_id')->constrained('ride_plans')->cascadeOnDelete();
            $table->string('avoidance')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avoidances');
    }
};
