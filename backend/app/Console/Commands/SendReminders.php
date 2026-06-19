<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class SendReminders extends Command
{
    protected $signature = 'reminders:send';
    protected $description = 'Send WhatsApp reminders';

    public function handle()
    {
        $now = Carbon::now()->addDay(); // appointments 24 hours away

        $appointments = Appointment::whereDate('appointment_date', $now->toDateString())->get();

        foreach ($appointments as $app) {
            Http::post('https://your-reminder-server-url/send-reminder', [
                "to" => $app->guardian->phone,
                "message" => "Reminder: Baby {$app->baby->first_name} has a vaccination tomorrow."
            ]);
        }

        $this->info("Reminders sent.");
    }
}