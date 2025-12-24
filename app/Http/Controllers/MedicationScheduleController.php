<?php

namespace App\Http\Controllers;
use App\Models\prescriptionMedicine;
use App\Models\MedicationSchedule;
use App\Models\Prescription_Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicationScheduleController extends Controller
{
    public function store(Request $request)
    {
    $request->validate(
        [
            'prescription_medicines_id'=>'required|exists:prescription_medicines,id',
        'time_of_day'=>'required|date_format:H:i', // أو H:i:s
            'notification_type'=>'required|in:sound,text,both'
        ]);
        //     هون مشان نتأكد هل precsription_medicine تخص المستخدم الحالي أم لا
        $pm = prescriptionMedicine::where('id', $request->prescription_medicines_id)->
        whereHas('prescription.patientDisease.user' , fn($q)=>$q->
        where('id' , Auth::user()->id))->firstOrFail();

        $schedule = $pm->medicationSchedule()->create(
            [
                'time_of_day'=>$request->time_of_day,
                'notification_type'=>$request->notification_type,
                'is_active'=>true
            ]);

            return response()->json(
                [
                    'message'=>'تم إنشاء موعد التناول بنجاح',
                    'schedule'=>$schedule
                   ] , 201);

    }


    // عرض كل المواعيد النشطة للمستخدم الحالي

    public function showAllSchedule()
    {
        $Allschedule = MedicationSchedule::whereHas('prescriptionMedicine.prescription.patientDisease.user',
        fn($q) => $q->where('id', Auth::user()->id))->
        with('prescriptionMedicine.medicine')->get();
        return response()->json(
     [
                'message'=>'data_of_Schedule' ,
            $Allschedule
        ] , 200);
}



//    حذف موعد تناول
  public function delete($id)
  {
   $schedule = MedicationSchedule::whereHas('prescriptionMedicine.prescription.patientDisease.user' ,
   fn($q) => $q->where('id',Auth::user()->id))->
   findOrFail($id);
   $schedule->delete();
   return response()->json(
    [
        'message'=>'تم حذف الموعد بنجاح'
    ] , );
  }




  
  public function toggleActive($id)
  {
    $schedule = MedicationSchedule::whereHas('prescription_medicine.prescription.patient_disease.user' ,
    fn($q) => $q->where('id',Auth::user()->id))->
    findOrFail($id);
    $schedule->is_active = !$schedule->is_active;
    $schedule->save();
    return response()->json(
     [
         'message'=>'تم تحديث حالة الموعد بنجاح',
         'is_active'=>$schedule->is_active
     ] , 200);
  }


}


// لم نقوم بتعيين الحقل is_active من قِبل المستخدم
// لانه من الممكن يضع قيمته false من البداية عندها سوف يتم إنشاء موعد معطل
//  لإن كل موعد جديد يكون نشطا