<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRafflesTable extends Migration
{
    public function up()
    {
        Schema::create('raffles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('prize')->nullable(); // textual prize
            $table->decimal('prize_amount', 12, 2)->default(0); // optional numeric prize
            $table->decimal('ticket_price', 12, 2)->default(0); // price per ticket
            $table->unsignedInteger('max_tickets')->default(100); // maximum tickets available
            $table->unsignedInteger('winners_count')->default(1);
            $table->date('draw_date'); // when raffle will be drawn
            $table->string('image')->nullable(); // raffle image path
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('raffles');
    }
}
