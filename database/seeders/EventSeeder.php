<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizerIds = User::where('role','organizer')->pluck('id');
        // exactly 5 events
        foreach (range(1,5) as $i) {
            Event::factory()->create([
                'created_by' => $organizerIds->random(),
            ]);
        }
    }
}
