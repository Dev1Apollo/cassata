<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\UserNotification;

class TicketNotification extends Command
{
    protected $signature = 'tickets:notify';
    protected $description = 'Send notifications based on ticket priority';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tickets = Ticket::where('status', 'Open')
            ->where(function ($query) {
                $query->where(function ($q) {
                    $q->where('priority', 'High')
                        ->whereRaw('TIMESTAMPDIFF(HOUR, expected_time, NOW()) >= -18');
                })->orWhere(function ($q) {
                    $q->where('priority', 'Medium')
                        ->whereRaw('TIMESTAMPDIFF(HOUR, expected_time, NOW()) >= -48');
                })->orWhere(function ($q) {
                    $q->where('priority', 'Low')
                        ->whereRaw('TIMESTAMPDIFF(HOUR, expected_time, NOW()) >= -72');
                });
            })
            ->whereNotIn('id', function ($query) {
                $query->select('ticket_logs.ticket_id')
                    ->from('ticket_logs');
            })
            ->get();

        foreach ($tickets as $ticket) {
            // Send notification logic (email, SMS, etc.)
            Log::info("Notification sent for ticket: " . $ticket->ticket_id);
            // if (auth()->user()->user_type == "tenant_user") {
            //     $review_url = route('user.support.supportuserticketlist');
            //     $user = User::withoutGlobalScopes()->where('tenant_id', auth()->user()->tenant_id)->where('user_type', 'tenant_master')->first();
            // } else {
            //     $review_url = route('user.support.technicalsupport');
            //     $user = User::withoutGlobalScopes()->where('id', 1)->first();
            // }
            // $notify['user_id'] = $user->id;
            // $notify['document_id'] = $ticket->id;
            // $notify['table_name'] = 'tickets';
            // $notify['notification_text'] = auth()->user()->name . " has raised a ticket regarding ['" . $data['title'] . "']. Please review and take necessary action.";
            // $notify['redirect_uri'] = $review_url;
            // $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
            // UserNotification::create($notify);
        }

        $this->info("Notifications processed successfully.");
    }
}
