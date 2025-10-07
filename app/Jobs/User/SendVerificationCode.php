<?php

namespace App\Jobs\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
class SendVerificationCode implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $user;
    public $template;
    public $code;
    public function __construct($user,$template,$code)
    {
        //
        $this->user   = $user;
        $this->template = $template;
        $this->code   = $code;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        if(env('MAIL_MODE') =="production"){
            $body  = $this->template['body'];
            $subject  = $this->template['subject'];

            $variables = ['[app_name]','[code]','[username]'];
            $values   = [env('APP_NAME'),$this->code,$this->user['name']];
            $body = str_replace($variables, $values, $body);
            $subject = str_replace($variables, $values, $subject);
            $messageData = [
                'body'  => $body
            ];
            $email = $this->user['email'];
            Mail::send('emails.email', $messageData, function($message) use ($email,$subject){
                $message->to($email)->subject($subject);
            });
        }
    }
}
