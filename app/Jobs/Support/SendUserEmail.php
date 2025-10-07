<?php

namespace App\Jobs\Support;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Ticket;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Mail;
use Config;

class SendUserEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $data;
    public $template;
    public $mail_settings;
    public function __construct($data, $template, $mail_settings)
    {
        $this->data = $data;
        $this->template = $template;
        $this->mail_settings = $mail_settings;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (env('MAIL_MODE') == "production") {
            $ticket = Ticket::select('tickets.*', 'menu_items.name')
                ->with('logs')
                ->join('menu_items', 'menu_items.id', '=', 'tickets.module')
                ->find($this->data['ticket_id'])->toArray();
            $body  = $this->template['body'];
            $subject  = $this->template['subject'];
            $ccemail = "";

            //SEND EMAIL TO Owner
            $variables = ['[ticket_id]', '[user_name]'];
            $values   = [$ticket['id'], $this->data['user_name']];
            $body = str_replace($variables, $values, $body);
            $subject = str_replace($variables, $values, $subject);
            $email = auth()->user()->email;


            //Set Config mail settings
            if (!empty($this->mail_settings)) {
                Config::set('mail.mailers.smtp', $this->mail_settings['mailers']['smtp']);
                Config::set('mail.from', $this->mail_settings['from']);
            }
            $messageData = [
                'body'  => $body
            ];
            Mail::send('emails.email', $messageData, function ($message) use ($email, $subject, $ccemail) {
                $message->to($email)->subject($subject);
                if (isset($ccemail) && !empty($ccemail)) {
                    $message->cc($ccemail);
                }
            });
        }
    }
}
