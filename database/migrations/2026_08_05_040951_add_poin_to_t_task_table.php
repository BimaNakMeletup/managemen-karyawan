<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPoinToTTaskTable extends Migration
{
    public function up()
    {
        Schema::table('t_task', function (Blueprint $table) {
            $table->integer('poin')->default(0)->after('deadline');
        });
    }

    public function down()
    {
        Schema::table('t_task', function (Blueprint $table) {
            $table->dropColumn('poin');
        });
    }
}
