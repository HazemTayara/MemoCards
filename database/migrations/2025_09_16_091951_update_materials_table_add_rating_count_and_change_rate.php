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
        Schema::table('materials', function (Blueprint $table) {
            // Add 'rating_count' column after 'rate'
            $table->integer('rating_count')->default(0)->after('rate');

            // Change 'rate' column to decimal
            $table->decimal('rate', 8, 2)->nullable()->default(null)->change();
        });
    }

    public function down()
    {
        Schema::table('materials', function (Blueprint $table) {
            // Drop 'rating_count' column
            $table->dropColumn('rating_count');

            // Revert 'rate' column to previous type
            $table->tinyInteger('rate')->change();
        });
    }
};
