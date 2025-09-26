<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Project;
use App\Notifications\ProjectDeadlineReminder;

class SendProjectDeadlineReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-project-deadline-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email reminders for projects with upcoming deadlines';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now()->toDateString();
        $soon = now()->addDay()->toDateString();

        Project::with('user', 'tasks')
            ->whereNotNull('deadline')
            ->whereBetween('deadline', [$today, $soon])
            ->chunkById(100, function ($projects) {
                foreach ($projects as $project) {
                    if ($project->user) {
                        $project->user->notify(new ProjectDeadlineReminder($project));
                    }
                }
            });

        $this->info('Project deadline reminders dispatched.');
        return self::SUCCESS;
    }
}
