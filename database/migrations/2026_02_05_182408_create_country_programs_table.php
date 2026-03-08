<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('country_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('country_id')->constrained('countries')->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('duration')->nullable();
            $table->string('partner_university_count')->nullable();
            $table->string('succsess_rate')->nullable();
            $table->text('overview')->nullable();
            $table->json('features')->nullable();
            $table->string('intake')->nullable();
            $table->string('international_students_count')->nullable();
            $table->string('average_tution')->nullable();
            $table->string('application_fee')->nullable();
            $table->string('application_deadline')->nullable();
            $table->string('visa_processing_time')->nullable();
            $table->string('work_permit')->nullable();
            $table->enum('status', ['active','inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('country_programs');
    }
};
