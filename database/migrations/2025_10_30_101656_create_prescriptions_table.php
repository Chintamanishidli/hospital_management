<?php

// 2025_xx_xx_create_prescriptions_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrescriptionsTable extends Migration
{
    public function up()
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admission_id')->nullable(); // link to admission
            $table->unsignedBigInteger('doctor_id')->nullable(); // prescriber
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('admission_id')->references('id')->on('admissions')->onDelete('cascade');
            $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('set null');
        });
    }
    public function down()
    {
        Schema::dropIfExists('prescriptions');
    }
}
