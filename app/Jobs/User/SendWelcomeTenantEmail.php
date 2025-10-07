<?php

namespace App\Jobs\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
class SendWelcomeTenantEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $tenant;
    public $template;
    public function __construct($tenant,$template)
    {
        //
        $this->tenant = $tenant;
        $this->template = $template;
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

            $verification_link = '<a href="'.route('user.verifyaccount',[encrypt($this->tenant['user']['id'])]).'">Verify Account</a>';

            $variables = ['[app_name]','[verification_link]','[tenant_manager]','[tenant_manager_username]','[master_user_email]'];
            $values   = [env('APP_NAME'),$verification_link,$this->tenant['user']['name'],$this->tenant['user']['username'],$this->tenant['user']['email']];
            $body = str_replace($variables, $values, $body);
            $subject = str_replace($variables, $values, $subject);
            
            $messageData = [
                'body'  => $body
            ];
            $email = $this->tenant['user']['email'];
            Mail::send('emails.email', $messageData, function($message) use ($email,$subject){
                $message->to($email)->subject($subject);
            });
        }
    }
}
