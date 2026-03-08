<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('country_program_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_program_id')->constrained('country_programs')->casecadeOnDelete()->casecadeOnUpdate();
            $table->string('service_details');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('country_program_services');
    }
};
