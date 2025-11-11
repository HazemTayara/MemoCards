<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('last_opened', function (Blueprint $table) {
            $table->double('stopped_at', 15, 8)->change();
        });
    }

    public function down()
    {
        Schema::table('last_opened', function (Blueprint $table) {
            $table->integer('stopped_at')->change();
        });
    }
};
