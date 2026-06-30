<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('patients', function (Blueprint $table) {
            if (!Schema::hasColumn('patients', 'nik')) {
                $table->string('nik')->nullable()->after('name');
            }
            if (!Schema::hasColumn('patients', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('patients', 'legacy_code')) {
                $table->string('legacy_code')->nullable();
            }
            if (!Schema::hasColumn('patients', 'notes')) {
                $table->text('notes')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['nik', 'email', 'legacy_code', 'notes']);
        });
    }
};
