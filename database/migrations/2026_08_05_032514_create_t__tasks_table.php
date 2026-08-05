<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTTasksTable extends Migration
{
    public function up()
    {
        Schema::create('t_task', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama_task', 150);
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['Pending', 'In Progress', 'Completed'])->default('Pending')->index();
            $table->date('deadline')->nullable();
            $table->softDeletes()->index();
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('t_task');
    }
}
