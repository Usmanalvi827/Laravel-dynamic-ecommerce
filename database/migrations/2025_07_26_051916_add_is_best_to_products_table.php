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
    Schema::table('products', function (Blueprint $table) {
        $table->boolean('is_best')->default(0)->after('status'); // adjust 'status' to the column after which you want to add
    });
}

public function down()
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn('is_best');
    });
}

};
