<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->nullable();
            $table->string('phone');
            $table->foreignId('program_id')->constrained('programs')->casecadeOnDelete()->casecadeOnUpdate();
            $table->foreignId('country_id')->constrained('countries')->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('field_of_study')->nullable();
            $table->string('preferred_country')->nullable();
            $table->string('current_education')->nullable();
            $table->string('preferred_intake')->nullable();
            $table->date('preferred_appointment_date')->nullable();
            $table->string('preferred_appointment_slot')->nullable();
            $table->longText('appointment_information')->nullable();
            $table->longText('terms_conditions');
            $table->enum('read', ['yes','no']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointents');
    }
};
