<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            if (!Schema::hasColumn('tests', 'series')) {
                $table->string('series')->nullable()->after('title');       // e.g. "IELTS Academic 2026"
            }
            if (!Schema::hasColumn('tests', 'set_number')) {
                $table->smallInteger('set_number')->nullable()->after('series'); // e.g. 1 = "Test 1"
            }
        });
    }

    public function down(): void
    {
        Schema::table('tests', function (Blueprint $table) {
            $table->dropColumn(['series', 'set_number']);
        });
    }
};
