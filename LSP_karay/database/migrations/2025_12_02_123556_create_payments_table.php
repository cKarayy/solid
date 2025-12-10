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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_application_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->string('bank_name')->default('BCA');
            $table->string('university_account_number')->default('8555999999');
            $table->string('university_account_holder')->default('Karay University');
            $table->date('deadline')->nullable();

            // data dari mahasiswa
            $table->string('payer_account_number')->nullable();
            $table->string('payer_account_name')->nullable();
            $table->date('payment_date')->nullable();
            $table->string('receipt_path')->nullable();

            $table->enum('status', ['pending','verified','rejected'])->default('pending');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
