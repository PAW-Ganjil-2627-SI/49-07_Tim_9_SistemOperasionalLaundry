
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mesin')) {
            Schema::create('mesin', function (Blueprint $table) {
                $table->id('id_mesin');
                $table->string('jenis_mesin');
                $table->string('merek');
                $table->integer('kapasitas_kg');
                $table->string('status_operasional');
            });
        } else {
            Schema::table('mesin', function (Blueprint $table) {
                if (!Schema::hasColumn('mesin', 'id_mesin')) {
                    $table->renameColumn('id', 'id_mesin');
                }

                if (!Schema::hasColumn('mesin', 'jenis_mesin')) {
                    $table->string('jenis_mesin');
                }

                if (!Schema::hasColumn('mesin', 'merek')) {
                    $table->string('merek');
                }

                if (!Schema::hasColumn('mesin', 'kapasitas_kg')) {
                    $table->integer('kapasitas_kg');
                }

                if (!Schema::hasColumn('mesin', 'status_operasional')) {
                    $table->string('status_operasional');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mesin');
    }
};
