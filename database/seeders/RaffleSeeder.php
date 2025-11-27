<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Raffle;

class RaffleSeeder extends Seeder
{
    public function run(): void
    {
        $raffles = [
            [
                'title' => 'Holiday Giveaway',
                'description' => 'Win amazing gifts this holiday season!',
                'prize' => 'Smartphone',
                'prize_amount' => 500,
                'ticket_price' => 50,
                'max_tickets' => 100,
                'winners_count' => 1,
                'draw_date' => '2025-12-25',
                'image' => 'raffles/holiday.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'New Year Raffle',
                'description' => 'Start the new year with prizes!',
                'prize' => 'Gift Card',
                'prize_amount' => 100,
                'ticket_price' => 25,
                'max_tickets' => 200,
                'winners_count' => 2,
                'draw_date' => '2026-01-01',
                'image' => 'raffles/newyear.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Spring Bonanza',
                'description' => 'Celebrate spring with fun prizes!',
                'prize' => 'Headphones',
                'prize_amount' => 150,
                'ticket_price' => 30,
                'max_tickets' => 150,
                'winners_count' => 1,
                'draw_date' => '2026-03-21',
                'image' => 'raffles/spring.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Summer Surprise',
                'description' => 'Enjoy summer and win!',
                'prize' => 'Backpack',
                'prize_amount' => 80,
                'ticket_price' => 20,
                'max_tickets' => 120,
                'winners_count' => 1,
                'draw_date' => '2026-06-15',
                'image' => 'raffles/summer.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Autumn Lucky Draw',
                'description' => 'Fall into luck this autumn!',
                'prize' => 'Watch',
                'prize_amount' => 200,
                'ticket_price' => 40,
                'max_tickets' => 180,
                'winners_count' => 2,
                'draw_date' => '2026-09-30',
                'image' => 'raffles/autumn.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($raffles as $raffle) {
            Raffle::create($raffle);
        }
    }
}
