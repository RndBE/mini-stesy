<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('nonjiat_data')) {
            return;
        }

        Schema::table('nonjiat_data', function (Blueprint $table) {
            if (!Schema::hasColumn('nonjiat_data', 'posisi_sensor')) {
                $table->string('posisi_sensor', 10)
                    ->default('depan')
                    ->comment('Pemasangan v_notch: sensor di depan (hilir) atau belakang (hulu) plat')
                    ->after('jenis_pemasangan');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('nonjiat_data')) {
            return;
        }

        Schema::table('nonjiat_data', function (Blueprint $table) {
            if (Schema::hasColumn('nonjiat_data', 'posisi_sensor')) {
                $table->dropColumn('posisi_sensor');
            }
        });
    }
};
