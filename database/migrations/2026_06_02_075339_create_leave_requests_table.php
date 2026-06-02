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
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();

            // 🔗 Relationship with employees table
            $table->foreignId('employee_id')
                ->constrained()
                ->onDelete('cascade');

            // 📅 Leave details
            $table->date('from_date');
            $table->date('to_date');

            // 📝 Reason for leave
            $table->text('reason');

            // ⚙️ Status of leave request
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};