<?php

namespace Database\Seeders;

use App\Models\NotificationTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotificationTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NotificationTemplate::insert([
            ['type' => 'ticket_assigned', 'title' => 'New Ticket Assigned', 'message' => 'Ticket #{ticket_id} has been assigned to you'],

            ['type' => 'ticket_resolved', 'title' => 'Ticket Resolved', 'message' => 'Ticket #{ticket_id} has been resolved'],

            ['type' => 'ticket_priority', 'title' => 'Ticket Updated', 'message' => 'Ticket #{ticket_id} is high priority']
        ]);
    }
}
