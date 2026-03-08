<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('country_universities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo');
            $table->foreignId('country_id')->constrained('countries')->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('address')->nullable();
            $table->string('ranking')->nullable();
            $table->date('established')->nullable();
            $table->string('students_enrolled')->nullable();
            $table->string('acceptance_rate')->nullable();
            $table->string('tuition_fee')->nullable();
            $table->string('duration')->nullable();
            $table->string('intake_session')->nullable();
            $table->string('language')->nullable();
            $table->longText('programs')->nullable();
            $table->string('website')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('country_universities');
    }
};
