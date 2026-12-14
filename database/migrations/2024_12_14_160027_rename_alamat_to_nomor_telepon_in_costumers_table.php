<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameAlamatToNomorTeleponInCostumersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            // Tambah kolom baru untuk nomor telepon
            $table->string('nomor_telepon')->nullable();
        });

        // Salin data dari 'alamat' ke 'nomor_telepon'
        DB::statement('UPDATE customers SET nomor_telepon = alamat');

        // Hapus kolom lama
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('alamat');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            // Tambah kembali kolom 'alamat'
            $table->string('alamat')->nullable();
        });

        // Salin data dari 'nomor_telepon' ke 'alamat'
        DB::statement('UPDATE customers SET alamat = nomor_telepon');

        // Hapus kolom 'nomor_telepon'
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('nomor_telepon');
        });
    }
}
