<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_applications', function (Blueprint $table) {
            $table->dateTime('start_date')->change();
            $table->dateTime('end_date')->change();
        });

        DB::table('leave_applications')
            ->orderBy('id')
            ->chunkById(500, function ($applications) {
                foreach ($applications as $application) {
                    DB::table('leave_applications')
                        ->where('id', $application->id)
                        ->update([
                            'start_date' => Carbon::parse($application->start_date)->startOfDay()->format('Y-m-d H:i:s'),
                            'end_date' => Carbon::parse($application->end_date)->endOfDay()->format('Y-m-d H:i:s'),
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('leave_applications', function (Blueprint $table) {
            $table->date('start_date')->change();
            $table->date('end_date')->change();
        });
    }
};
