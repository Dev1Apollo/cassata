<?php

namespace App\Jobs\Testing;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Models\TestCronLog;

class TestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $emails;
    public function __construct($emails)
    {
        //
        $this->emails = $emails;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $subject = "Test Cron Job URL:-" . url('/');
        $body = "Test Cron Job URL:-" . url('/');
        $messageData = [
            'body'  => $body
        ];
        $emails = $this->emails;
        $log = new TestCronLog;
        $log->log_text = $body;
        $log->emails = implode(',', $emails);
        $log->save();
        Mail::send('emails.email', $messageData, function ($message) use ($emails, $subject) {
            $message->to($emails)->subject($subject);
        });
    }
}
