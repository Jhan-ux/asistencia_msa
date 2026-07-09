<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date');
            $table->timestamp('entry_time')->nullable();
            $table->timestamp('exit_time')->nullable();
            $table->decimal('entry_latitude', 10, 8)->nullable();
            $table->decimal('entry_longitude', 11, 8)->nullable();
            $table->decimal('exit_latitude', 10, 8)->nullable();
            $table->decimal('exit_longitude', 11, 8)->nullable();
            $table->unsignedInteger('entry_distance')->nullable();
            $table->unsignedInteger('exit_distance')->nullable();
            $table->string('entry_ip', 45)->nullable();
            $table->string('exit_ip', 45)->nullable();
            $table->text('entry_user_agent')->nullable();
            $table->text('exit_user_agent')->nullable();
            $table->string('entry_token', 64)->nullable();
            $table->string('exit_token', 64)->nullable();
            $table->string('status', 20)->default('pending');
            $table->text('observations')->nullable();
            $table->unsignedInteger('worked_minutes')->default(0);
            $table->unsignedInteger('late_minutes')->default(0);
            $table->unsignedInteger('early_exit_minutes')->default(0);
            $table->timestamps();

            $table->unique(['employee_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
