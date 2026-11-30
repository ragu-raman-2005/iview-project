<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('masters', function (Blueprint $table) {
            $table->string('master_value')->nullable();
            $table->string('master_for')->nullable();
            $table->string('file_needs')->nullable();
            $table->string('text_needs')->nullable();
            $table->string('check_box_for')->nullable();
            $table->string('checkbox_value1')->nullable();
            $table->string('checkbox_value2')->nullable();
            $table->boolean('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('masters', function (Blueprint $table) {
            //
        });
    }
}
