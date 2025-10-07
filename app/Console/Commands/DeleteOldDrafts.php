<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Document;
use Carbon\Carbon;

class DeleteOldDrafts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'documents:delete-old-drafts';
    protected $description = 'Delete draft documents older than 4 weeks';


    /**
     * Execute the console command.
     */
    public function handle()
    {
        $fourWeeksAgo = Carbon::now()->subWeeks(4);
        
        $documents = Document::where('current_status', 'Draft')
            ->where('created_at', '<=', $fourWeeksAgo)
            ->get();

        foreach ($documents as $document) {
            // Delete associated file if exists
            if ($document->file_path && file_exists(public_path($document->file_path))) {
                unlink(public_path($document->file_path));
            }
            
            $document->delete();
            $this->info("Deleted draft document ID: {$document->id}");
        }

        $this->info("Deleted {$documents->count()} old draft documents.");
        return 0;
    }
}