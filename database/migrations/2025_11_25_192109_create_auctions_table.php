<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuctionsTable extends Migration
{
    public function up(): void
    {
       Schema::create('auctions', function (Blueprint $table) {
    $table->id();
    $table->string('title');            // Must exist
    $table->text('description')->nullable();
    $table->decimal('starting_price', 10, 2);
    $table->decimal('current_price', 10, 2)->nullable();
    $table->dateTime('start_time');
    $table->dateTime('end_time');
    $table->enum('status', ['pending','active','completed'])->default('pending');
    $table->unsignedBigInteger('user_id'); // who created the auction
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
}
