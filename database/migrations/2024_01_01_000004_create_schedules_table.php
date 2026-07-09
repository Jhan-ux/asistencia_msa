<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->time('monday_entry')->nullable();
            $table->time('monday_exit')->nullable();
            $table->time('tuesday_entry')->nullable();
            $table->time('tuesday_exit')->nullable();
            $table->time('wednesday_entry')->nullable();
            $table->time('wednesday_exit')->nullable();
            $table->time('thursday_entry')->nullable();
            $table->time('thursday_exit')->nullable();
            $table->time('friday_entry')->nullable();
            $table->time('friday_exit')->nullable();
            $table->time('saturday_entry')->nullable();
            $table->time('saturday_exit')->nullable();
            $table->time('sunday_entry')->nullable();
            $table->time('sunday_exit')->nullable();
            $table->unsignedInteger('tolerance_minutes')->default(5);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
