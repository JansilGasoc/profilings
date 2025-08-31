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
        Schema::create('purok10_new_paradises', function (Blueprint $table) {
            $table->id();
            $table->string('house_hold_no')->nullable()->comment('Unique code for the household');
            $table->date('date_of_visit')->nullable();
            $table->string('type_of_water_source')->nullable()->comment('ex level1 level11');
            $table->string('type_of_facility')->nullable()->comment('eg water sealed, open pit, etc');
            $table->string('back_yard_garden')->nullable()->comment('yes or no');
            $table->string('mrf')->nullable()->comment('y or n  ');
            // attributes 
            $table->string('name_of_members')->nullable();
            $table->string('relationship_to_head')->nullable()->comment('example husband wife or child');;
            $table->date('date_of_birth')->nullable()->comment('Date of Birth');
            $table->string('age')->nullable();
            $table->string('sex')->nullable();
            $table->string('civil_status')->nullable();
            $table->string('occupation')->nullable();
            $table->string('educational_attainment')->nullable();
            $table->string('ethnicity')->nullable();
            $table->string('religion')->nullable();
            $table->string('f4ps')->nullable();
            $table->string('f4ps_no')->nullable();
            $table->string('philhealth_category')->nullable();
            $table->string('philhealth_no')->nullable();
            $table->string('medical_history')->nullable();
            $table->string('family_planning_method_used')->nullable();
            $table->date('f_p_status_date_started')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purok10_new_paradises');
    }
};
