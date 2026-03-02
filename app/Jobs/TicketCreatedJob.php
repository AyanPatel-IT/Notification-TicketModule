<?php

namespace App\Jobs;

use App\Models\NotificationModel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class TicketCreatedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $ticketId,
        public ?string $user_Id
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        NotificationModel::create([
            'user_id'=>$this->user_Id,
            'title'=>'New Ticket Created',
            'message'=>'Ticket #'.$this->ticketId.' assigned to you'
        ]);
    }
}
