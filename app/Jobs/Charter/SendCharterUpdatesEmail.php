<?php

namespace App\Jobs\Charter;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Charter;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Mail;
use Config;

class SendCharterUpdatesEmail implements ShouldQueue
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
            $charter = Charter::with(['charter_owner', 'charter_uploader', 'charter_reviewer', 'charter_approver'])->find($this->data['charter_id'])->toArray();
            $body  = $this->template['body'];
            $subject  = $this->template['subject'];
            $review_url = route('user.charters.review.charter', [$charter['id']]);
            $ccemail = "";
            if ($this->data['send_to'] == "owner") {
                $review_link = '<a href="' . $review_url . '">Review as Owner</a>';
                //SEND EMAIL TO Owner
                $variables = ['[app_name]', '[owner]', '[from_user]', '[charter_id]', '[version]', '[review_link]', '[charter_name]'];
                $values   = [env('APP_NAME'), $charter['charter_owner']['name'], $charter['charter_uploader']['name'], $charter['charter_id'], $charter['version'], $review_link, $charter['charter_name']];
                $body = str_replace($variables, $values, $body);
                $subject = str_replace($variables, $values, $subject);
                $email = $charter['charter_owner']['email'];

                //Send Notification to owner
                $notify['user_id'] = $charter['charter_owner']['id'];
                $notify['charter_id'] = $charter['id'];
                $notify['table_name'] = 'charters';
                $notify['notification_text'] = $charter['charter_uploader']['name'] . " has uploaded a charter (" . $charter['charter_name'] . ") and select you as owner.";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
            } else if ($this->data['send_to'] == "reviewer") {
                //SEND EMAIL TO Reviewer
                $review_link = '<a href="' . $review_url . '">Review as Reviewer</a>';
                $variables = ['[app_name]', '[user_reviewer]', '[from_user]', '[charter_id]', '[version]', '[review_link]', '[charter_name]'];
                $values   = [env('APP_NAME'), $charter['charter_reviewer']['name'], $charter['charter_owner']['name'], $charter['charter_id'], $charter['version'], $review_link, $charter['charter_name']];
                $body = str_replace($variables, $values, $body);
                $subject = str_replace($variables, $values, $subject);
                $email = $charter['charter_reviewer']['email'];


                //Send Notification to reviewer
                $notify['user_id'] = $charter['charter_reviewer']['id'];
                $notify['charter_id'] = $charter['id'];
                $notify['table_name'] = 'charters';
                $notify['notification_text'] = $charter['charter_owner']['name'] . " has selected you as a reviewer of the charter (" . $charter['charter_name'] . ").";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
            } else if ($this->data['send_to'] == "approver") {
                //SEND EMAIL TO Reviewer
                $review_link = '<a href="' . $review_url . '">Review as Approver</a>';
                $variables = ['[app_name]', '[user_approver]', '[from_user_reviewer]', '[charter_id]', '[version]', '[review_link]', '[charter_name]'];
                $values   = [env('APP_NAME'), $charter['charter_approver']['name'], $charter['charter_reviewer']['name'], $charter['charter_id'], $charter['version'], $review_link, $charter['charter_name']];
                $body = str_replace($variables, $values, $body);
                $subject = str_replace($variables, $values, $subject);
                $email = $charter['charter_approver']['email'];

                //Send Notification to approver
                $notify['user_id'] = $charter['charter_approver']['id'];
                $notify['charter_id'] = $charter['id'];
                $notify['table_name'] = 'charters';
                $notify['notification_text'] = $charter['charter_reviewer']['name'] . " has selected you as a approver of the charter (" . $charter['charter_name'] . ").";
                $notify['redirect_uri'] = $review_url;
                $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
                UserNotification::create($notify);
            } else if ($this->data['send_to'] == "owner_reviewer") {
                if (isset($this->data['effective_on'])) {
                    //SEND EMAIL TO Uploader for publish charter
                    $variables = ['[app_name]', '[user_owner]', '[charter_id]', '[version]', '[charter_name]', '[effective_date]'];
                    $values   = [env('APP_NAME'), $charter['charter_owner']['name'], $charter['charter_id'], $charter['version'], $charter['charter_name'], $this->data['effective_on']];
                    $body = str_replace($variables, $values, $body);
                    $subject = str_replace($variables, $values, $subject);
                    $email = $charter['charter_uploader']['email'];
                } else {
                    //SEND EMAIL TO Uploader for publish charter
                    $variables = ['[app_name]', '[user_owner]', '[charter_id]', '[version]', '[charter_name]'];
                    $values   = [env('APP_NAME'), $charter['charter_owner']['name'], $charter['charter_id'], $charter['version'], $charter['charter_name']];
                    $body = str_replace($variables, $values, $body);
                    $subject = str_replace($variables, $values, $subject);
                    $email = $charter['charter_uploader']['email'];
                }
                $ccemail = $charter['charter_reviewer']['email'];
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
