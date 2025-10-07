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

class SendInterAuditReportUpdatesEmail implements ShouldQueue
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
            $internalAuditReport = InternalAuditReport::with(
                ['audit_owner', 'audit_uploader', 'audit_reviewer', 'audit_approver']
            )->find($this->data['internalaudit_id'])->toArray();
            $body  = $this->template['body'];
            $subject  = $this->template['subject'];
            $review_url = route('user.internalaudits.review.internalaudit', [$internalAuditReport['id']]);
            $ccemail = "";
            $internalAudit = "ISO ".$internalAuditReport['iso_type']." Internal Audit Report";
            if ($this->data['send_to'] == "owner") {
                $review_link = '<a href="' . $review_url . '">Review as Owner</a>';
                
                //SEND EMAIL TO Owner
                $variables = [ 
                    '[app_name]', 
                    '[owner]', 
                    '[from_user]', 
                    '[internal_audit_report_id]', 
                    '[review_link]', 
                    '[audit_report]'
                ];
                $values   = [
                    env('APP_NAME'), 
                    $internalAuditReport['audit_owner']['name'], 
                    $internalAuditReport['audit_uploader']['name'], 
                    $internalAuditReport['internal_audit_report_id'], 
                    $review_link, 
                    $internalAudit
                ];
                $body = str_replace($variables, $values, $body);
                $subject = str_replace($variables, $values, $subject);
                $email = $internalAuditReport['audit_owner']['email'];

                //Send Notification to owner
                $notify['user_id'] = $internalAuditReport['audit_owner']['id'];
                $notify['document_id'] = $internalAuditReport['id'];
                $notify['table_name'] = 'internal_audit_reports';
                $notify['notification_text'] = $internalAuditReport['audit_uploader']['name'] . " has uploaded a document (" . $internalAudit . ") and select you as owner.";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
            } else if ($this->data['send_to'] == "reviewer") {
                //SEND EMAIL TO Reviewer
                $review_link = '<a href="' . $review_url . '">Review as Reviewer</a>';
                $variables = [ 
                    '[app_name]', 
                    '[user_reviewer]',
                    '[from_user]', 
                    '[internal_audit_report_id]', 
                    '[review_link]', 
                    '[audit_report]'
                ];
                $values   = [
                    env('APP_NAME'), 
                    $internalAuditReport['audit_reviewer']['name'], 
                    $internalAuditReport['audit_owner']['name'], 
                    $internalAuditReport['internal_audit_report_id'], 
                    $review_link, 
                    $internalAudit
                ];
                
                $body = str_replace($variables, $values, $body);
                $subject = str_replace($variables, $values, $subject);
                $email = $internalAuditReport['audit_reviewer']['email'];


                //Send Notification to reviewer
                $notify['user_id'] = $internalAuditReport['audit_reviewer']['id'];
                $notify['document_id'] = $internalAuditReport['id'];
                $notify['table_name'] = 'internal_audit_reports';
                $notify['notification_text'] = $internalAuditReport['audit_owner']['name'] . " has selected you as a reviewer of the document (" . $internalAudit . ").";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
            } else if ($this->data['send_to'] == "approver") {
                //SEND EMAIL TO Reviewer
                $review_link = '<a href="' . $review_url . '">Review as Approver</a>';
                $variables = [ 
                    '[app_name]', 
                    '[user_approver]', 
                    '[from_user_reviewer]', 
                    '[internal_audit_report_id]', 
                    '[review_link]', 
                    '[audit_report]'
                ];
                $values   = [
                    env('APP_NAME'), 
                    $internalAuditReport['audit_approver']['name'], 
                    $internalAuditReport['audit_reviewer']['name'], 
                    $internalAuditReport['internal_audit_report_id'], 
                    $review_link, 
                    $internalAudit
                ];

                $body = str_replace($variables, $values, $body);
                $subject = str_replace($variables, $values, $subject);
                $email = $internalAuditReport['audit_approver']['email'];

                //Send Notification to approver
                $notify['user_id'] = $internalAuditReport['audit_approver']['id'];
                $notify['document_id'] = $internalAuditReport['id'];
                $notify['table_name'] = 'internal_audit_reports';
                $notify['notification_text'] = $internalAuditReport['audit_reviewer']['name'] . " has selected you as a approver of the document (" . $internalAudit . ").";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
            } else if ($this->data['send_to'] == "owner_reviewer") {
                if (isset($this->data['effective_on'])) {
                    //SEND EMAIL TO Uploader for publish document
                    $variables = [ 
                        '[app_name]', 
                        '[user_owner]', 
                        '[internal_audit_report_id]', 
                        '[review_link]', 
                        '[audit_report]',
                        '[effective_date]'
                    ];
                    $values   = [
                        env('APP_NAME'), 
                        $internalAuditReport['audit_owner']['name'], 
                        $internalAuditReport['internal_audit_report_id'], 
                        $review_link, 
                        $internalAudit,
                        $this->data['effective_on']
                    ];
                    $body = str_replace($variables, $values, $body);
                    $subject = str_replace($variables, $values, $subject);
                    $email = $internalAuditReport['audit_uploader']['email'];
                } else {
                    //SEND EMAIL TO Uploader for publish document
                    $variables = [ 
                        '[app_name]', 
                        '[user_owner]', 
                        '[internal_audit_report_id]', 
                        '[audit_report]'
                    ];
                    $values   = [
                        env('APP_NAME'), 
                        $internalAuditReport['audit_owner']['name'], 
                        $internalAuditReport['internal_audit_report_id'], 
                        $internalAudit
                    ];
                    $body = str_replace($variables, $values, $body);
                    $subject = str_replace($variables, $values, $subject);
                    $email = $internalAuditReport['audit_uploader']['email'];
                }
                $ccemail = $internalAuditReport['audit_reviewer']['email'];
            }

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