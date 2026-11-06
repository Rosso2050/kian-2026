<?php

namespace App\Console\Commands;

use App\Entities\SupportResponsePlaybook;
use App\Services\Support\SupportKnowledgeBaseService;
use App\Services\Support\SupportTicketService;
use Illuminate\Console\Command;

class ProcessSupportAutoReplies extends Command
{
    protected $signature = 'support:process-auto-replies {--limit=20}';

    protected $description = 'Process queued support auto-replies after customer messages are saved';

    public function handle(SupportTicketService $ticketService, SupportKnowledgeBaseService $knowledgeBaseService)
    {
        if (SupportResponsePlaybook::query()->count() < 10) {
            $knowledgeBaseService->refreshKnowledgeBase();
        }

        $processed = $ticketService->processPendingAutoResponses((int) $this->option('limit'));

        $this->info("Processed {$processed} support ticket(s).");

        return 0;
    }
}
