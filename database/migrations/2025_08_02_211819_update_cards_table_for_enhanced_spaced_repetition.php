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
        Schema::table('cards', function (Blueprint $table) {
            $table->double('ease_factor')->default(2.5)->change();

            // Change interval to minutes instead of days
            $table->integer('interval')->default(10)->change();

            // Change next_review_date to datetime for precise scheduling
            $table->dateTime('next_review_date')->change();

            // Add column to track last review time
            $table->dateTime('last_reviewed_at')->nullable()->after('next_review_date');

            // Add index for faster due card queries
            $table->index(['next_review_date', 'is_archived', 'mastered_at']);
        });
    }

    public function down()
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->double('ease_factor')->default(2.0)->change();
            $table->integer('interval')->default(1)->change();
            $table->date('next_review_date')->change();
            $table->dropColumn('last_reviewed_at');
            $table->dropIndex(['next_review_date', 'is_archived', 'mastered_at']);
        });
    }
};
