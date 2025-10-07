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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Links to company
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();

            // Personal Info
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile_number', 15)->nullable();
            $table->string('landline_number', 15)->nullable();
            $table->mediumText('address')->nullable();
            $table->integer('country_id')->default(1);
            $table->integer('state_id')->default(1);
            $table->string('location')->nullable();
            $table->string('profile_picture')->nullable();

            // Employment Info
            $table->string('employee_code')->nullable();
            $table->foreignId('designation_id')->nullable();
            $table->foreignId('department_id')->nullable();
            $table->date('doj')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
