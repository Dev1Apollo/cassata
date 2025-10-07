<?php

namespace App\Jobs\PrivacyServices\RiskAssessment\Pbd;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Config;
use DB;
use Illuminate\Support\Facades\Mail;
class AssignDpiaEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $from_user;
    public $to_userid;
    public $mail_settings;
    public $template;
    public $pbd;
    public function __construct($from_user,$to_userid,$template,$mail_settings,$pbd)
    {
        //
        $this->from_user   = $from_user;
        $this->to_userid   = $to_userid;
        $this->template = $template;
        $this->mail_settings = $mail_settings;
        $this->pbd = $pbd;
    } 

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        \Log::debug("job is running");
        if(env('MAIL_MODE') =="production"){
            $body  = $this->template['body'];
            $subject  = $this->template['subject'];
            $from_user_info = $this->from_user;
            $to_user_info = DB::table('users')->where('id',$this->to_userid)->first();
            $link = '<a href="'.url('user/privacy-services/risk-assessment/dpia2/'.$this->pbd->id.'/edit').'">Review Now</a>';
            $variables = ['[app_name]','[username]','[from_username]','[pbd_assessment_id]','[link]'];
            $values   = [env('APP_NAME'),$to_user_info->name,$from_user_info->name,$this->pbd->pbd_assessment_id,$link];
            $body = str_replace($variables, $values, $body);
            $subject = str_replace($variables, $values, $subject);
            if(!empty($this->mail_settings)){
                Config::set('mail.mailers.smtp', $this->mail_settings['mailers']['smtp']);
                Config::set('mail.from', $this->mail_settings['from']);
            }
            $messageData = [
                'body'  => $body
            ];
            $email = $to_user_info->email;
            \Log::debug("email");
            \Log::debug($email);
            Mail::send('emails.email', $messageData, function($message) use ($email,$subject){
                $message->to($email)->subject($subject);
            });
        }
    }
}
