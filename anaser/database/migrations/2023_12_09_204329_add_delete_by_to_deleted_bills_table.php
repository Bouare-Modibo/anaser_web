<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('deleted_bills', function (Blueprint $table) {
            $table->integer('deleted_by_id');
            $table->string('deleted_by_name');
            $table->integer('bill_id')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('deleted_bills', function (Blueprint $table) {
            //
        });
    }
};
