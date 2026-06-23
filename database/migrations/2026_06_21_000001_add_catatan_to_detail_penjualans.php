<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('detail_penjualans', function (Blueprint $table) {
            $table->string('catatan', 255)->nullable()->after('subtotal');
        });
    }

    public function down()
    {
        Schema::table('detail_penjualans', function (Blueprint $table) {
            $table->dropColumn('catatan');
        });
    }
};
