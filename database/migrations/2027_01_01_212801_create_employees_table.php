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

            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->unique();

            $table->string('position');
            $table->string('contract_type')->default('full_time');

            $table->date('hire_date');
            $table->date('contract_end_date')->nullable();
            $table->date('exit_date')->nullable();

            $table->string('status')->default('active');
            $table->decimal('salary', 12, 2)->default(0);  //12 total digits, with 2 digits after the decimal point

            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('bank_details')->nullable();
            $table->date('birth_date')->nullable();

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
