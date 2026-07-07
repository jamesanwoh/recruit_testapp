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
        Schema::create('job', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            //$table->unsignedBigInteger('recruiter_id')->index();
            $table->foreignId('recruiter_id')->constrained('users')->cascadeOnDelete();
            $table->string('job_title');
            $table->string('job_description');
            $table->string('start_date');
            $table->string('end_date');
            $table->timestamps();
            // $table->timestamps('created_at');
            $table->index('job_title');
            $table->index('job_description');
            $table->index('start_date');
            $table->index('end_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job');
    }
};
