<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_policies', function (Blueprint $table) {
            $table->id();
            $table->string('state', 100);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->decimal('pf_employee_rate', 6, 3)->default(0);
            $table->decimal('pf_employer_rate', 6, 3)->default(0);
            $table->decimal('pf_wage_ceiling', 12, 2)->nullable();
            $table->decimal('esi_employee_rate', 6, 3)->default(0);
            $table->decimal('esi_employer_rate', 6, 3)->default(0);
            $table->decimal('esi_salary_ceiling', 12, 2)->nullable();
            $table->decimal('lwf_employee_amount', 12, 2)->default(0);
            $table->decimal('lwf_employer_amount', 12, 2)->default(0);
            $table->json('lwf_months')->nullable();
            $table->timestamps();

            $table->unique(['state', 'effective_from']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_policies');
    }
};
