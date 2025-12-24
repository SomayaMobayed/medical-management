<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MedicationReminderNotification extends Notification
{
    use Queueable;

    public $medicineName;
    public $time;

    public function __construct($medicineName, $time)
    {
        $this->medicineName = $medicineName;
        $this->time = $time;
    }

    public function via($notifiable)
    {
        return ['database']; // تخزين في قاعدة البيانات
    }

    public function toArray($notifiable)
    {
        return [
            'message' => "حان وقت تناول دوائك: {$this->medicineName}",
            'time' => $this->time,
            'type' => 'medication_due',
        ];
    }
}