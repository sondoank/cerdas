<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ResetAiUsage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ai:reset-usage';

    protected $description = 'Reset AI API Key usage count daily';

    public function handle()
    {
        \Modules\SettingAi\Models\AiApiKey::query()->update([
            'usage_count' => 0,
            'error_count' => 0,
            'last_used_at' => null
        ]);

        $this->info('AI API Key usage has been reset successfully.');
    }
}
