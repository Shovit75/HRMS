<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_professional_tax_slabs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_policy_id')->constrained()->cascadeOnDelete();
            $table->decimal('minimum_monthly_gross', 12, 2);
            $table->decimal('maximum_monthly_gross', 12, 2)->nullable();
            $table->decimal('monthly_amount', 12, 2)->default(0);
            $table->timestamps();

            $table->index(
                ['payroll_policy_id', 'minimum_monthly_gross'],
                'payroll_pt_slabs_policy_min_gross_idx',
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_professional_tax_slabs');
    }
};
