<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('deck_id');
            $table->foreign('deck_id')->references('id')->on('decks');
            $table->string('flang_word');
            $table->string('mlang_word');
            $table->text('example')->nullable()->default(null);
            $table->integer('interval')->default(1);
            $table->double('ease_factor')->default('2');
            $table->date('next_review_date');
            $table->integer('repetitions')->default(0);
            $table->tinyInteger('is_archived')->default(0);
            $table->timestamp('mastered_at')->nullable()->default(null);
            $table->timestamps();

        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
