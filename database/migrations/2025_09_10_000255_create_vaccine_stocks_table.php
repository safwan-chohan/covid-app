<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('vaccine_stocks', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('hospital_id');
        $table->string('vaccine_name');
        $table->integer('available_quantity')->default(0);
        $table->timestamps();

        $table->foreign('hospital_id')->references('id')->on('users')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vaccine_stocks');
    }
};
