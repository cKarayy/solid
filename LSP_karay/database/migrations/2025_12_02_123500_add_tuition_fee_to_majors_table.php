<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('majors', function (Blueprint $table) {
            $table->decimal('tuition_fee', 15, 2)->default(0); // misal 10000000.00
        });
    }

    public function down()
    {
        Schema::table('majors', function (Blueprint $table) {
            $table->dropColumn('tuition_fee');
        });
    }

};
