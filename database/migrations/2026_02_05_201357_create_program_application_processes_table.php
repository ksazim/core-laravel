<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_application_processes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('country_program_id')->constrained('country_programs')->nullable()->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('short_description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_application_processes');
    }
};
