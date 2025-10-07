<?php

namespace App\Jobs\InternalAudit;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\InternalAuditReport;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Mail;
use Config;

class SendAuditReportRejectEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $data;
    public $template;
    public $mail_settings;

    public function __construct($data,$template,$mail_settings)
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
        if(env('MAIL_MODE') =="production"){
            $internalAuditReport = InternalAuditReport::with(
                ['audit_owner', 'audit_uploader', 'audit_reviewer', 'audit_approver','audit_reject']
            )->find($this->data['internalaudit_id'])->toArray();
            $body  = $this->template['body'];
            $subject  = $this->template['subject'];
            $review_url = route('user.internalaudits.review.internalaudit',[$internalAuditReport['id']]);
            $review_link = '<a href="'.$review_url.'">Review it now</a>';
            $variables = [ 
                    '[app_name]', 
                    '[user]', 
                    '[rejected_user]', 
                    '[internal_audit_report_id]', 
                    '[review_link]', 
                    '[comments]'
                ];
            if($internalAuditReport['rejected_from'] =="reviewer"){
                $values   = [
                    env('APP_NAME'), 
                    $internalAuditReport['audit_owner']['name'], 
                    $internalAuditReport['audit_reject']['name'],
                    $internalAuditReport['internal_audit_report_id'], 
                    $review_link, 
                    $this->data['comments']
                ];
                $email = $internalAuditReport['audit_owner']['email'];
            }else if($internalAuditReport['rejected_from'] =="approver"){
                $body = "<p>Hi [user],</p>
                    <p> I hope this email finds you well.<p>
                    <p>Appreciate your recent submission for approval. After careful consideration, [rejected_user] regrets to inform you that the document is not approved for publication at this time. </p>
                    <p>Comments from [rejected_user]: [comments]</p>
                    <p>[review_link]</p>
                    <p>Sincerely,</p>
                    <p>The [app_name] Team </p>";
                $values   = [env('APP_NAME'),$internalAuditReport['audit_owner']['name'],$internalAuditReport['audit_reject']['name'],$internalAuditReport['internal_audit_report_id'],$review_link,$this->data['comments']];
                $email = $internalAuditReport['audit_owner']['email'];
            }else if($internalAuditReport['rejected_from'] =="owner"){
                $values   = [env('APP_NAME'),$internalAuditReport['audit_uploader']['name'],$internalAuditReport['audit_reject']['name'],$internalAuditReport['internal_audit_report_id'],$review_link,$this->data['comments']];
                $email = $internalAuditReport['audit_uploader']['email'];
            }
            $body = str_replace($variables, $values, $body);
            $subject = str_replace($variables, $values, $subject);
            //Set Config mail settings
            if(!empty($this->mail_settings)){
                Config::set('mail.mailers.smtp', $this->mail_settings['mailers']['smtp']);
                Config::set('mail.from', $this->mail_settings['from']);
            }
            $messageData = [
                'body'  => $body
            ];
            Mail::send('emails.email', $messageData, function($message) use ($email,$subject){
                $message->to($email)->subject($subject);
            });
        }
    }
}