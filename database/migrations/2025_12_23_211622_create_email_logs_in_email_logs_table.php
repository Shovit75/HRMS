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
        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->string('message_id')->nullable()->index(); //message id
            $table->string('status')->nullable(); //event
            $table->string('subject')->nullable(); //event
            $table->string('recipent_email')->nullable();; //email
            $table->string('sending_domain')->nullable(); //sending_domain_name
            $table->string('sending_stream')->nullable(); //sending_stream
            $table->timestamp('event_timestamp')->nullable(); //timestamp
            $table->string('event_id')->nullable()->index(); //event_id
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_logs');
    }
};
