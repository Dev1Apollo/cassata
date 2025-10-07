<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Document;
class UpdateDocumentCurrentStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-document-current-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updating the current status of documents to Published Status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        Document::where('current_status','Approved')->where('effective_on',date('Y-m-d'))->update(
            [
                'current_stage' => 'published',
                'current_status' => 'Published',
            ]
        );
        echo "Status has been updated successfully".PHP_EOL;
    }
}
