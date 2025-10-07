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

class SendCharterRejectEmail implements ShouldQueue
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
            $charter = Charter::with(['charter_owner', 'charter_uploader', 'charter_reviewer', 'charter_approver', 'charter_reject'])->find($this->data['charter_id'])->toArray();
            $body  = $this->template['body'];
            $subject  = $this->template['subject'];
            $review_url = route('user.charters.review.charter', [$charter['id']]);
            $review_link = '<a href="' . $review_url . '">Review it now</a>';
            $variables = ['[app_name]', '[user]', '[rejected_user]', '[charter_id]', '[version]', '[review_link]', '[charter_name]', '[comments]'];
            if ($charter['rejected_from'] == "reviewer") {
                $values   = [env('APP_NAME'), $charter['charter_owner']['name'], $charter['charter_reject']['name'], $charter['charter_id'], $charter['version'], $review_link, $charter['charter_name'], $this->data['comments']];
                $email = $charter['charter_owner']['email'];
            } else if ($charter['rejected_from'] == "approver") {
                $body = "<p>Hi [user],</p>
                    <p> I hope this email finds you well.<p>
                    <p>Appreciate your recent submission of [charter_name] for approval. After careful consideration, [rejected_user] regrets to inform you that the charter is not approved for publication at this time. </p>
                    <p>Comments from [rejected_user]: [comments]</p>
                    <p>[review_link]</p>
                    <p>Sincerely,</p>
                    <p>The [app_name] Team </p>";
                $values   = [env('APP_NAME'), $charter['charter_reviewer']['name'], $charter['charter_reject']['name'], $charter['charter_id'], $charter['version'], $review_link, $charter['charter_name'], $this->data['comments']];
                $email = $charter['charter_reviewer']['email'];
            } else if ($charter['rejected_from'] == "owner") {
                $values   = [env('APP_NAME'), $charter['charter_uploader']['name'], $charter['charter_reject']['name'], $charter['charter_id'], $charter['version'], $review_link, $charter['charter_name'], $this->data['comments']];
                $email = $charter['charter_uploader']['email'];
            }
            $body = str_replace($variables, $values, $body);
            $subject = str_replace($variables, $values, $subject);
            //Set Config mail settings
            if (!empty($this->mail_settings)) {
                Config::set('mail.mailers.smtp', $this->mail_settings['mailers']['smtp']);
                Config::set('mail.from', $this->mail_settings['from']);
            }
            $messageData = [
                'body'  => $body
            ];
            Mail::send('emails.email', $messageData, function ($message) use ($email, $subject) {
                $message->to($email)->subject($subject);
            });
        }
    }
}
