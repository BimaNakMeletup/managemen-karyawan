<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTKaryawanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('t_karyawan', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('departemen_id')->index();
            $table->string('nip', 50)->unique();
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('jabatan', 100);
            $table->string('foto', 255)->nullable();
            $table->softDeletes()->index();
            $table->timestamps();

            $table->foreign('departemen_id')
                  ->references('id')
                  ->on('m_departemen')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('t_karyawan');
    }
}
