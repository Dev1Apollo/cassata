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
class SendDocumentRejectEmail implements ShouldQueue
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
            $document = Document::with(['document_owner','document_uploader','document_reviewer','document_approver','document_reject'])->find($this->data['document_id'])->toArray();
            $body  = $this->template['body'];
            $subject  = $this->template['subject'];
            $review_url = route('user.documents.review.document',[$document['id']]);
            $review_link = '<a href="'.$review_url.'">Review it now</a>';
            $variables = ['[app_name]','[user]','[rejected_user]','[document_id]','[version]','[review_link]','[document_name]','[comments]'];
            if($document['rejected_from'] =="reviewer"){
                $values   = [env('APP_NAME'),$document['document_owner']['name'],$document['document_reject']['name'],$document['document_id'],$document['version'],$review_link,$document['document_name'],$this->data['comments']];
                $email = $document['document_owner']['email'];
            }else if($document['rejected_from'] =="approver"){
                $body = "<p>Hi [user],</p>
                    <p> I hope this email finds you well.<p>
                    <p>Appreciate your recent submission of [document_name] for approval. After careful consideration, [rejected_user] regrets to inform you that the document is not approved for publication at this time. </p>
                    <p>Comments from [rejected_user]: [comments]</p>
                    <p>[review_link]</p>
                    <p>Sincerely,</p>
                    <p>The [app_name] Team </p>";
                $values   = [env('APP_NAME'),$document['document_reviewer']['name'],$document['document_reject']['name'],$document['document_id'],$document['version'],$review_link,$document['document_name'],$this->data['comments']];
                $email = $document['document_reviewer']['email'];
            }else if($document['rejected_from'] =="owner"){
                $values   = [env('APP_NAME'),$document['document_uploader']['name'],$document['document_reject']['name'],$document['document_id'],$document['version'],$review_link,$document['document_name'],$this->data['comments']];
                $email = $document['document_uploader']['email'];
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
