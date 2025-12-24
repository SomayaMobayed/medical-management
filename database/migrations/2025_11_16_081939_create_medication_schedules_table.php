<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('medication_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_medicines_id')->constrained('prescription_medicines')->cascadeOnDelete();
            $table->time('time_of_day'); // لتحديد الوقت اليومي الذي يجب أن يُؤخذ فيه الدواء
            $table->boolean('is_active');  // تمكين المريض من تعطيل أو تفعيل موعد معين مؤقتا من دون حذفه
            $table->enum('notification_type' , ['sound' , 'text' , 'both']);
            $table->timestamps();
        });
    }

    /*
     تحويل المعلومات الطبية العامة الى خطة يومية قابلة للتنفيذ و التنبيه
     */
    public function down(): void
    {
        Schema::dropIfExists('medication_schedules');
    }
};