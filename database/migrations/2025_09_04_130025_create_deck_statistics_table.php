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
        Schema::create('deck_statistics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('deck_id');
            $table->date('date')->index();
            $table->integer('cards_added')->default(0);
            $table->integer('cards_reviewed')->default(0);
            $table->timestamps();

            $table->foreign('deck_id')->references('id')->on('decks')->onDelete('cascade');
            $table->unique(['deck_id', 'date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('deck_statistics');
    }
};
