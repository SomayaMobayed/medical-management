<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MedicationSchedule;
use App\Notifications\MedicationReminderNotification;
use Carbon\Carbon;

class CheckMedicationReminders extends Command
{
    protected $signature = 'medication:check-reminders';
    protected $description = 'إرسال تذكيرات عند حان وقت تناول الدواء';
    
    public function handle()
    {
         $currentTime = now()->format('H:i'); // ← تغيير هنا: 'H:i:s' بدل 'H:i'

    $schedules = MedicationSchedule::with([
        'prescriptionMedicine.prescription.patientDisease.user'
    ])
    ->where('is_active', true)
    ->where('time_of_day', $currentTime) // ← مقارنة مباشرة
    ->get();

        foreach ($schedules as $schedule) {
            $user = $schedule->prescriptionMedicine?->prescription?->patientDisease?->user;

            if ($user) {
                $medicineName = $schedule->prescriptionMedicine->medicine_name ?? 'دواء غير معروف';
                $user->notify(new MedicationReminderNotification($medicineName, $currentTime));
            }
        }

        $this->info("تم التحقق من المواعيد — الوقت الحالي: $currentTime | عدد المواعيد: " . $schedules->count());
    }
}