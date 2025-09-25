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
        Schema::create('tbc_cases', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('patient_id')->unique();
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female']);
            $table->string('address');
            $table->string('district');
            $table->string('subdistrict');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->date('diagnosis_date');
            $table->enum('status', ['active', 'recovered', 'deceased', 'treatment']);
            $table->text('symptoms')->nullable();
            $table->text('treatment_notes')->nullable();
            $table->string('doctor_name')->nullable();
            $table->string('hospital_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbc_cases');
    }
};
