<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('medication_schedules', function (Blueprint $table) {
            $table->time('time_of_day')->change();
        });
    }

    public function down()
    {
        Schema::table('medication_schedules', function (Blueprint $table) {
            $table->dateTime('time_of_day')->change(); // أو timestamp حسب الأصل
        });
    }
};