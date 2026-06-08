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
    Schema::create('card_leads', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('digital_card_id');
        $table->string('name')->nullable();
        $table->string('email')->nullable();
        $table->string('phone')->nullable();
        $table->text('message')->nullable();
        $table->string('ip_address')->nullable();
        $table->timestamps();

        $table->foreign('digital_card_id')->references('id')->on('digital_cards')->cascadeOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('card_leads');
    }
};
