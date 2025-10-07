<?php

namespace App\Jobs\Vendor;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Config;

class SendWelcomeVendorEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $user;
    public $tenant;
    public $template;
    public $mail_settings;
    public function __construct($user, $tenant, $template, $mail_settings)
    {
        //
        $this->user   = $user;
        $this->tenant = $tenant;
        $this->template = $template;
        $this->mail_settings = $mail_settings;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        if (env('MAIL_MODE') == "production") {
            //echo "<pre>"; print_r(\Config::get('mail')); die;
            $body  = $this->template['body'];
            $subject  = $this->template['subject'];

            $verification_link = '<a href="' . route('user.verifyaccount', [encrypt($this->user['id'])]) . '">Verify Account</a>';

            $variables = ['[app_name]', '[verification_link]', '[tenant_name]', '[tenant_manager]', '[tenant_user_name]', '[username]'];
            $values   = [env('APP_NAME'), $verification_link, $this->tenant['tenant_name'], $this->tenant['master_user']['name'], $this->user['name'] ?? "", $this->user['username'] ?? ''];
            $body = str_replace($variables, $values, $body);
            $subject = str_replace($variables, $values, $subject);
            if (!empty($this->mail_settings)) {
                Config::set('mail.mailers.smtp', $this->mail_settings['mailers']['smtp']);
                Config::set('mail.from', $this->mail_settings['from']);
            }
            $messageData = [
                'body'  => $body
            ];
            $email = $this->user['email'];
            Mail::send('emails.email', $messageData, function ($message) use ($email, $subject) {
                $message->to($email)->subject($subject);
            });
        }
    }
}
