<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPricesToServicesTable extends Migration
{
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->decimal('mensual_price', 10, 2)->default(0)->after('price');
            $table->decimal('trimestre_price', 10, 2)->default(0)->after('mensual_price');
        });
    }

    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['mensual_price', 'trimestre_price']);
        });
    }
}
