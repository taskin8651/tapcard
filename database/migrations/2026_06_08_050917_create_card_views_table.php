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
    Schema::create('card_views', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('digital_card_id');
        $table->string('ip_address')->nullable();
        $table->text('user_agent')->nullable();
        $table->text('referer')->nullable();
        $table->timestamps();

        $table->foreign('digital_card_id')->references('id')->on('digital_cards')->cascadeOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('card_views');
    }
};
