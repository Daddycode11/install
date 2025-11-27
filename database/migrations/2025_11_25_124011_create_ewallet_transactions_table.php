<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ewallets', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->decimal('balance', 16, 2)->default(0.00);
            $table->string('currency', 10)->default('PHP');
            $table->timestamps();
        });

        Schema::create('ewallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ewallet_id')->constrained('ewallets')->cascadeOnDelete();
            $table->enum('type', ['topup', 'withdrawal', 'purchase']);
            $table->decimal('amount', 16, 2);
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->string('payment_method')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ewallet_transactions');
        Schema::dropIfExists('ewallets');
    }
};
