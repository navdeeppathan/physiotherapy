<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure users.role can accept 'sales' and 'telecaller'
        try {
            DB::statement("ALTER TABLE `users` MODIFY `role` VARCHAR(30) NOT NULL DEFAULT 'patient'");
        } catch (\Throwable $e) {
            // Ignore if already varchar or sqlite
        }

        // Optional assigned_hospital column on users for sales reps
        if (!Schema::hasColumn('users', 'assigned_hospital')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('assigned_hospital')->nullable()->after('role');
            });
        }

        if (!Schema::hasTable('leads')) {
            Schema::create('leads', function (Blueprint $table) {
                $table->id();
                $table->string('lead_code')->unique();
                $table->string('patient_name');
                $table->string('phone', 25);
                $table->string('alt_phone', 25)->nullable();
                $table->string('age_gender', 50)->nullable();
                $table->text('address')->nullable();
                $table->string('pincode', 15)->nullable();
                $table->string('city', 100)->nullable();
                $table->string('state', 100)->nullable();

                $table->string('hospital_name')->nullable();
                $table->string('referred_doctor_name')->nullable();
                $table->string('condition_symptom')->nullable();
                $table->string('service_required')->default('Home Physiotherapy');
                $table->enum('urgency', ['normal', 'urgent'])->default('normal');

                $table->enum('source', ['sales_pwa', 'telecaller', 'admin', 'website_enquiry'])->default('sales_pwa');
                $table->unsignedBigInteger('sales_user_id')->nullable();
                $table->unsignedBigInteger('assigned_to')->nullable();

                $table->enum('status', [
                    'new',
                    'contacted',
                    'follow_up',
                    'interested',
                    'converted',
                    'not_interested',
                    'lost'
                ])->default('new');

                $table->dateTime('next_followup_at')->nullable();
                $table->text('latest_remark')->nullable();

                $table->unsignedBigInteger('appointment_id')->nullable();
                $table->timestamp('converted_at')->nullable();
                $table->timestamps();

                $table->index('phone');
                $table->index('status');
                $table->index('sales_user_id');
                $table->index('assigned_to');
                $table->index('next_followup_at');
            });
        }

        if (!Schema::hasTable('lead_followups')) {
            Schema::create('lead_followups', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained('leads')->onDelete('cascade');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('old_status', 30)->nullable();
                $table->string('new_status', 30)->nullable();
                $table->text('remark');
                $table->dateTime('next_followup_at')->nullable();
                $table->timestamps();

                $table->index('lead_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_followups');
        Schema::dropIfExists('leads');
    }
};
