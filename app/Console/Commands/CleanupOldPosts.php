<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;

class CleanupOldPosts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'posts:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete posts that are older than 1 hour since last reply';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $deleted = Post::where('last_reply_at', '<', now()->subHour())->delete();
        
        $this->info("Deleted {$deleted} old post(s) that were inactive for over 1 hour.");
        
        return 0;
    }
}
