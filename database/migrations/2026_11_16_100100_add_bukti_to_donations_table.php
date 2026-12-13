<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('donations', 'bukti')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->string('bukti')->nullable()->after('message');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('donations', 'bukti')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->dropColumn('bukti');
            });
        }
    }
};
