<?php

namespace App\Jobs;

use App\Constants\Constants;
use App\Models\NotificationModel;
use App\Models\NotificationTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use PHPUnit\TextUI\Configuration\Constant;

class TicketCreatedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $ticketId,
        public ?string $user_Id,
        public string $type

    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $template = NotificationTemplate::where('type', $this->type)->first();

        if (!$template) {
            Log::error('Template not found');
            return;
        }

        //Not a good way to get message.
        // if ($this->type == 'ticket_assigned') {
        //     $message = 'Ticket #' . $this->ticketId . Constants::TICKET_ASSIGNED_MSG;
        // }elseif ($this->type == 'ticket_resolved') {
        //     $message = 'Ticket #' . $this->ticketId . Constants::TICKET_RESOLVED_MSG;
        // }else{
        //     $message = 'Ticket #' . $this->ticketId . Constants::TICKET_PRIORITY_MSG;

        // }

        $message = str_replace('{ticket_id}',$this->ticketId,$template->message);

        NotificationModel::create([
            'user_id' => $this->user_Id,
            'title' => $template->title,
            'message' => $message
        ]);
    }
}
