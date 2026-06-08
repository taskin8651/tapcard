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
    Schema::create('digital_cards', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('user_id')->nullable();
        $table->string('slug')->unique();

        $table->string('name');
        $table->string('title')->nullable();
        $table->string('department')->nullable();
        $table->string('company_name')->nullable();
        $table->string('accreditations')->nullable();
        $table->string('headline')->nullable();

        $table->string('email')->nullable();
        $table->string('phone')->nullable();
        $table->string('company_url')->nullable();
        $table->string('custom_link')->nullable();
        $table->text('address')->nullable();

        $table->string('x_link')->nullable();
        $table->string('instagram')->nullable();
        $table->string('threads')->nullable();
        $table->string('linkedin')->nullable();
        $table->string('facebook')->nullable();
        $table->string('youtube')->nullable();

        $table->string('company_logo')->nullable();
        $table->string('profile_picture')->nullable();
        $table->string('cover_photo')->nullable();

        $table->string('brand_color')->default('#3da5ff');
        $table->boolean('is_active')->default(1);

        $table->timestamps();
        $table->softDeletes();

        $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('digital_cards');
    }
};
