<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('usages', function (Blueprint $table) {
            $table->unsignedBigInteger('total_cost')->nullable()->after('end_time');
        });
    }

    public function down(): void
    {
        Schema::table('usages', function (Blueprint $table) {
            $table->dropColumn('total_cost');
        });
    }
};

