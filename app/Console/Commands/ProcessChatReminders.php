<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ProcessChatReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'chat:reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process due chat reminders and notify users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = now();
        $dueReminders = \App\Models\ChatReminder::where('status', 'pending')
            ->where('remind_at', '<=', $now)
            ->get();

        foreach ($dueReminders as $reminder) {
            // Option C: Notification + Move to Top
            event(new \App\Events\ChatUpdated([
                'user_id' => $reminder->user_id,
                'type' => 'reminder',
                'phone' => $reminder->phone,
                'message' => "Ada pengingat obrolan dari nomor " . $reminder->phone . ($reminder->note ? ": " . $reminder->note : "")
            ]));
            
            // Mark as completed
            $reminder->status = 'completed';
            $reminder->save();
        }

        $this->info("Processed " . $dueReminders->count() . " reminders.");
    }
}
