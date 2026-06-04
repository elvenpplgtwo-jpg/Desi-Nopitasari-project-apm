<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePegawaiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
        {
            Schema::create('pegawai', function (Blueprint $table) {
                $table->id();
                $table->string('nik');
                $table->string('nama');
                $table->string('jenis_kelamin');
                $table->string('no_telepon');
                $table->text('alamat');
                $table->string('email')->unique();
                $table->string('password');
                $table->string('jabatan');
                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pegawai');
    }
}
