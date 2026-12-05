<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('bill_no')->unique();
            $table->date('bill_date');

            // Billed For: doctor, hospital, or patient
            $table->enum('billed_for_type', ['patient', 'doctor', 'hospital'])->default('patient');
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->string('hospital_or_clinic_name')->nullable();

            // Practice / Issuer header box
            $table->string('practice_name')->default('Book My Rehab');
            $table->text('practice_address')->nullable();
            $table->string('practice_contact')->nullable();
            $table->string('practice_email')->nullable();
            $table->string('practice_gstin')->default('Not applicable / Unregistered — exempt supplies only');
            $table->string('header_gstrn')->default('27AAQCM4347PIZL');

            // Patient / Recipient details
            $table->string('patient_name');
            $table->string('age_gender')->nullable();
            $table->string('contact')->nullable();
            $table->string('place_of_supply')->default('Maharashtra');
            $table->text('address')->nullable();

            // Totals (sessions * rate summed across items)
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('net_amount', 12, 2)->default(0);

            $table->string('signatory_label')->default('Book My Rehab / Stamp');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index('doctor_id');
            $table->index('bill_date');
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->integer('sort_order')->default(1);
            $table->string('description');
            $table->string('sac_hsn')->default('9993');
            $table->integer('sessions')->default(1);
            $table->decimal('rate', 12, 2)->default(0);
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
    }
};
