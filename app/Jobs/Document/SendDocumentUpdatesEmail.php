<?php

namespace App\Jobs\Document;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Document;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Mail;
use Config;

class SendDocumentUpdatesEmail implements ShouldQueue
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
            $document = Document::with(['document_owner', 'document_uploader', 'document_reviewer', 'document_approver'])->find($this->data['document_id'])->toArray();
            $body  = $this->template['body'];
            $subject  = $this->template['subject'];
            $review_url = route('user.documents.review.document', [$document['id']]);
            $ccemail = "";
            if ($this->data['send_to'] == "owner") {
                $review_link = '<a href="' . $review_url . '">Review as Owner</a>';
                //SEND EMAIL TO Owner
                $variables = ['[app_name]', '[owner]', '[from_user]', '[document_id]', '[version]', '[review_link]', '[document_name]'];
                $values   = [env('APP_NAME'), $document['document_owner']['name'], $document['document_uploader']['name'], $document['document_id'], $document['version'], $review_link, $document['document_name']];
                $body = str_replace($variables, $values, $body);
                $subject = str_replace($variables, $values, $subject);
                $email = $document['document_owner']['email'];

                //Send Notification to owner
                $notify['user_id'] = $document['document_owner']['id'];
                $notify['document_id'] = $document['id'];
                $notify['table_name'] = 'documents';
                $notify['notification_text'] = $document['document_uploader']['name'] . " has uploaded a document (" . $document['document_name'] . ") and select you as owner.";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
            } else if ($this->data['send_to'] == "reviewer") {
                //SEND EMAIL TO Reviewer
                $review_link = '<a href="' . $review_url . '">Review as Reviewer</a>';
                $variables = ['[app_name]', '[user_reviewer]', '[from_user]', '[document_id]', '[version]', '[review_link]', '[document_name]'];
                $values   = [env('APP_NAME'), $document['document_reviewer']['name'], $document['document_owner']['name'], $document['document_id'], $document['version'], $review_link, $document['document_name']];
                $body = str_replace($variables, $values, $body);
                $subject = str_replace($variables, $values, $subject);
                $email = $document['document_reviewer']['email'];


                //Send Notification to reviewer
                $notify['user_id'] = $document['document_reviewer']['id'];
                $notify['document_id'] = $document['id'];
                $notify['table_name'] = 'documents';
                $notify['notification_text'] = $document['document_owner']['name'] . " has selected you as a reviewer of the document (" . $document['document_name'] . ").";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
            } else if ($this->data['send_to'] == "approver") {
                //SEND EMAIL TO Reviewer
                $review_link = '<a href="' . $review_url . '">Review as Approver</a>';
                $variables = ['[app_name]', '[user_approver]', '[from_user_reviewer]', '[document_id]', '[version]', '[review_link]', '[document_name]'];
                $values   = [env('APP_NAME'), $document['document_approver']['name'], $document['document_reviewer']['name'], $document['document_id'], $document['version'], $review_link, $document['document_name']];
                $body = str_replace($variables, $values, $body);
                $subject = str_replace($variables, $values, $subject);
                $email = $document['document_approver']['email'];

                //Send Notification to approver
                $notify['user_id'] = $document['document_approver']['id'];
                $notify['document_id'] = $document['id'];
                $notify['table_name'] = 'documents';
                $notify['notification_text'] = $document['document_reviewer']['name'] . " has selected you as a approver of the document (" . $document['document_name'] . ").";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
            } else if ($this->data['send_to'] == "owner_reviewer") {
                if (isset($this->data['effective_on'])) {
                    //SEND EMAIL TO Uploader for publish document
                    $variables = ['[app_name]', '[user_owner]', '[document_id]', '[version]', '[document_name]', '[effective_date]'];
                    $values   = [env('APP_NAME'), $document['document_owner']['name'], $document['document_id'], $document['version'], $document['document_name'], $this->data['effective_on']];
                    $body = str_replace($variables, $values, $body);
                    $subject = str_replace($variables, $values, $subject);
                    $email = $document['document_uploader']['email'];
                } else {
                    //SEND EMAIL TO Uploader for publish document
                    $variables = ['[app_name]', '[user_owner]', '[document_id]', '[version]', '[document_name]'];
                    $values   = [env('APP_NAME'), $document['document_owner']['name'], $document['document_id'], $document['version'], $document['document_name']];
                    $body = str_replace($variables, $values, $body);
                    $subject = str_replace($variables, $values, $subject);
                    $email = $document['document_uploader']['email'];
                }
                $ccemail = $document['document_reviewer']['email'];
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
