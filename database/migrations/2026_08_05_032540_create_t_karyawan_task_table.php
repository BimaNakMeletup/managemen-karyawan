<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTKaryawanTaskTable extends Migration
{
    public function up()
    {
        Schema::create('t_karyawan_task', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('karyawan_id')->index();
            $table->unsignedBigInteger('task_id')->index();
            $table->timestamps();

            // Foreign Key
            $table->foreign('karyawan_id')
                  ->references('id')
                  ->on('t_karyawan')
                  ->onDelete('cascade');

            $table->foreign('task_id')
                  ->references('id')
                  ->on('t_task')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('t_karyawan_task');
    }
}
