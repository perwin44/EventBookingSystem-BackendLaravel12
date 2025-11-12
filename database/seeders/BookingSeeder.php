<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customerIds = User::where('role','customer')->pluck('id');

        // create exactly 20 bookings distributed across available tickets
        $tickets = Ticket::all();
        $count = 0;
        while ($count < 20 && $tickets->isNotEmpty()) {
            foreach ($tickets as $t) {
                if ($count >= 20) break;
                Booking::factory()->create([
                    'ticket_id' => $t->id,
                    'user_id' => $customerIds->random(),
                ]);
                $count++;
            }
        }
    }
}
