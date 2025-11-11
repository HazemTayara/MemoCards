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

        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('flanguage_id');
            $table->foreign('flanguage_id')->references('id')->on('languages');
            $table->unsignedBigInteger('mlanguage_id');
            $table->foreign('mlanguage_id')->references('id')->on('languages');
            $table->string('name');
            $table->integer('duration');
            $table->tinyInteger('rate')->nullable()->default(null);
            $table->string('photo');
            $table->enum('level', ["easy", "medium", "hard"]);
            $table->boolean('accepted')->default(0);
            $table->enum('type', ["video", "article", "deck"]);
            $table->string('video_id')->nullable()->default(null);
            $table->text('text')->nullable()->default(null);
            $table->timestamps();

        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
