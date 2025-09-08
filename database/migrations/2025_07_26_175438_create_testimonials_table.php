<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::create('testimonials', function (Blueprint $table) {
        $table->id();

        $table->string('name');         // John Smith
        $table->string('designation');  // Destination
        $table->string('image')->nullable();  // Profile image
        $table->tinyInteger('rating')->default(5); // 1 to 5 stars
        $table->text('message');        // Testimonial text
        $table->boolean('status')->default(1); // Active (1) or Inactive (0)

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('testimonials');
    }
};
