<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_run_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('profile_id')->nullable()->constrained('employee_payroll_profiles')->nullOnDelete();
            $table->json('salary_components');
            $table->json('policy_snapshot');
            $table->json('earning_lines');
            $table->json('deduction_lines');
            $table->json('employer_contribution_lines');
            $table->unsignedTinyInteger('days_in_month');
            $table->decimal('lop_days', 5, 2)->default(0);
            $table->decimal('gross_salary', 12, 2)->default(0);
            $table->decimal('total_deductions', 12, 2)->default(0);
            $table->decimal('net_salary', 12, 2)->default(0);
            $table->decimal('employer_cost', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['payroll_run_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_items');
    }
};
