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
    Schema::create('general_settings', function (Blueprint $table) {
        $table->id();
        $table->string('top_notice');
        $table->string('ft_text_1');
        $table->string('ft_text_2');
        $table->string('website_name');
        $table->string('email');
        $table->string('phone');
        $table->string('logo');
        $table->string('email_logo');
        $table->text('footer_text');
        $table->text('card_images')->nullable(); // If saving paths
        $table->string('facebook')->nullable();
        $table->string('instagram')->nullable();
        $table->string('twitter')->nullable();
        $table->string('linkedin')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_settings');
    }
};
