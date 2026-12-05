<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'signature_image')) {
                $table->string('signature_image')->nullable()->after('signatory_label');
            }
            if (!Schema::hasColumn('invoices', 'stamp_image')) {
                $table->string('stamp_image')->nullable()->after('signature_image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['signature_image', 'stamp_image']);
        });
    }
};
