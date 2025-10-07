<?php

namespace App\Jobs\IsoServices\Mrr;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Config;
use DB;
class SendSignatureEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $to_user_info;
    public $template;
    public $mail_settings;
    public $mrr;
    public function __construct($to_user_info,$template,$mail_settings,$mrr)
    {
        //
        $this->to_user_info   = $to_user_info;
        $this->template = $template;
        $this->mail_settings = $mail_settings;
        $this->mrr = $mrr;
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
            $user_info = $this->to_user_info;
            $approval_link = '<a href="'.route('user.iso'.$this->mrr['iso_type'].'.mrr.show',[$this->mrr['id']]).'">Approve Now</a>';
            $variables = ['[app_name]','[approval_link]','[username]'];
            $values   = [env('APP_NAME'),$approval_link,$user_info->name];
            $body = str_replace($variables, $values, $body);
            $subject = str_replace($variables, $values, $subject);
            if(!empty($this->mail_settings)){
                Config::set('mail.mailers.smtp', $this->mail_settings['mailers']['smtp']);
                Config::set('mail.from', $this->mail_settings['from']);
            }
            $messageData = [
                'body'  => $body
            ];
            $email = $user_info->email;
            Mail::send('emails.email', $messageData, function($message) use ($email,$subject){
                $message->to($email)->subject($subject);
            });
        }
    }
}
