<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeIsFeaturedColumnInProductsTable extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('is_featured'); // drop old boolean
        });

        Schema::table('products', function (Blueprint $table) {
            $table->enum('is_featured', ['0', '1'])->default('0');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('is_featured');

            $table->boolean('is_featured')->default(false);
        });
    }
}
