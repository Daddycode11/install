<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('raffles', function (Blueprint $table) {

            // Rename existing columns to match new schema
            if (Schema::hasColumn('raffles', 'winner_count')) {
                $table->renameColumn('winner_count', 'winners_count');
            }

            if (Schema::hasColumn('raffles', 'start_time')) {
                $table->renameColumn('start_time', 'draw_date');
            }

            // Remove columns we don’t need anymore
            if (Schema::hasColumn('raffles', 'end_time')) {
                $table->dropColumn('end_time');
            }
            if (Schema::hasColumn('raffles', 'status')) {
                $table->dropColumn('status');
            }

            // Add missing columns
            if (!Schema::hasColumn('raffles', 'prize_amount')) {
                $table->decimal('prize_amount', 12, 2)->default(0)->after('prize');
            }

            if (!Schema::hasColumn('raffles', 'ticket_price')) {
                $table->decimal('ticket_price', 12, 2)->default(0)->after('prize_amount');
            }

            if (!Schema::hasColumn('raffles', 'max_tickets')) {
                $table->unsignedInteger('max_tickets')->default(100)->after('ticket_price');
            }

            if (!Schema::hasColumn('raffles', 'image')) {
                $table->string('image')->nullable()->after('draw_date');
            }

            if (!Schema::hasColumn('raffles', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('raffles', function (Blueprint $table) {

            // Rename back columns
            if (Schema::hasColumn('raffles', 'winners_count')) {
                $table->renameColumn('winners_count', 'winner_count');
            }

            if (Schema::hasColumn('raffles', 'draw_date')) {
                $table->renameColumn('draw_date', 'start_time');
            }

            // Drop added columns
            if (Schema::hasColumn('raffles', 'prize_amount')) {
                $table->dropColumn('prize_amount');
            }

            if (Schema::hasColumn('raffles', 'ticket_price')) {
                $table->dropColumn('ticket_price');
            }

            if (Schema::hasColumn('raffles', 'max_tickets')) {
                $table->dropColumn('max_tickets');
            }

            if (Schema::hasColumn('raffles', 'image')) {
                $table->dropColumn('image');
            }

            if (Schema::hasColumn('raffles', 'is_active')) {
                $table->dropColumn('is_active');
            }

            // Optionally restore dropped columns
            if (!Schema::hasColumn('raffles', 'end_time')) {
                $table->datetime('end_time')->nullable()->after('draw_date');
            }

            if (!Schema::hasColumn('raffles', 'status')) {
                $table->enum('status', ['upcoming','ongoing','completed','cancelled'])->default('upcoming')->after('end_time');
            }
        });
    }
};
