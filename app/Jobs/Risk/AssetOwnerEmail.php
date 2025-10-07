<?php

namespace App\Jobs\Risk;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Config;
use DB;
use App\Models\UserNotification;

class AssetOwnerEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $userid;
    public $template;
    public $mail_settings;
    public $asset_class;
    public function __construct($userid, $template, $mail_settings, $asset_class)
    {
        //
        $this->userid   = $userid;
        $this->template = $template;
        $this->mail_settings = $mail_settings;
        $this->asset_class = $asset_class;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        if (env('MAIL_MODE') == "production") {
            $body  = $this->template['body'];
            $subject  = $this->template['subject'];
            $user_info = DB::table('users')->where('id', $this->userid)->first();
            $link = '<a href="' . route('user.bia.index') . '">Update Business Impact Assesment</a>';

            $variables = ['[app_name]', '[link]', '[username]', '[asset_class]'];
            $values   = [env('APP_NAME'), $link, $user_info->name, $this->asset_class];
            $body = str_replace($variables, $values, $body);
            $subject = str_replace($variables, $values, $subject);
            if (!empty($this->mail_settings)) {
                Config::set('mail.mailers.smtp', $this->mail_settings['mailers']['smtp']);
                Config::set('mail.from', $this->mail_settings['from']);
            }
            $messageData = [
                'body'  => $body
            ];
            $email = $user_info->email;
            Mail::send('emails.email', $messageData, function ($message) use ($email, $subject) {
                $message->to($email)->subject($subject);
            });

            //Send Notification to owner
            // $notify['user_id'] = $this->userid;
            // $notify['document_id'] = $document['id'];
            // $notify['table_name'] = 'documents';
            // $notify['notification_text'] = $document['document_uploader']['name'] . " has uploaded a document (" . $document['document_name'] . ") and select you as owner.";
            // $notify['redirect_uri'] = $review_url;
            // $notify['expiry_date'] = date('Y-m-d', strtotime("+30 days"));
            // UserNotification::create($notify);
        }
    }
}
