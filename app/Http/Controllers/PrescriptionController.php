<?php

namespace App\Http\Controllers;

use App\Models\PatientDisease;
use App\Models\Prescription;
use App\Models\Prescription_Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    public function storePrescription(Request $request)
        {
        $request->validate(
            [
                'patient_diseases_id'=>'integer|required',
                'notes'=>'string|nullable',
                'prescription_date'=>'date|required'
            ]);


          // التأكد أن هذا التشخيص يخص المستخدم الحالي
          $patientDisease = PatientDisease::where('id', $request->patient_diseases_id)
          ->where('user_id', Auth::user()->id)
          ->first();   // معناه خذ أول سجل يطابق الشرطين

      if (!$patientDisease) {
          return response()->json(['message' => 'التشخيص غير مرتبط بحسابك'], 404);
      }

        $prescription = Prescription::create(
        [
            'patient_diseases_id'=>$request->patient_diseases_id ,
            'notes'=>$request->notes ,
            'prescription_date'=>$request->prescription_date

        ]);

        return response()->json(
            [
                'message'=>'create prescription successfully' ,
                $prescription
            ] , 201);
    }




    public function getPrescription($id)
        {
        $user = Auth::user();
        if(!$user)
        {
            return response()->json(
                [
                    'message'=>'غير مسجل دخولك'
                ] , 404);
        }
        $prescription = Prescription::where('id' , $id)->
        whereHas('patientDisease' , function($query) use ($user){
            $query->where( 'user_id' , $user->id);
        })->with('patientDisease.disease')->first();
        if(!$prescription)
        {
        return response()->json(
            [
                'message'=>'the prescription is not found'
            ], 404);
        }

        $prescription->get();
        return response()->json([
            'message'=>'تفضل هذه هي وصفتك' ,
            $prescription
        ] , 200);
        }




    // لعرض جميع الوصفات المرتبطة بأمراض المستخدم الحالي
    public function getAllPrescription()
    {
        $user = Auth::user();
        $allPrescriptions = Prescription::with('patientDisease.disease')
            ->whereHas('patientDisease', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->get();

        return response()->json([
            'message' => 'جميع وصفاتك مع الأمراض هي كالتالي:',
            'prescriptions' => $allPrescriptions
        ], 200);
    }

//    لعرض وصفة محددة مع التفاصيل و مع الأدوية لمرتبطة بهذه الوصفة
   public function showPrescription($id)
   {
    $user = Auth::user();
    $prescription = Prescription::where('id' , $id)->whereHas('patient_disease')->
    where('user_id', $user->id)->first();
    if(!$prescription)
    {
        return response()->json([
            'message'=>'الوصفة التي تريد عرضها غير موجودة أو انك قمت بحذفها مسبقا'
        ] , 404);
    }

    $prescription->load('medicines'); // تحميل الأدوية المرتبطة بهذه الوصفة

    return response()->json([
        'message'=>'وصفتك بالتفصيل هي : ' , $prescription
    ] , 200);

   }

//    لحذف وصفة طبية مرتبطة بالمستخدم المسجل دخول ... أي لا يمكن لمستخدم أن يقوم بحذف وصفة مستخدم ثاني

public function deletePrescription($id)
{
    $user = Auth::user();  // مشان تجيبلي المستخدم الحالي

    // التحقق أن الوصفة تخص المستخدم الحالي
    $prescription = Prescription::where('id', $id)
        ->whereHas('patientDisease', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->first();

    if (!$prescription) {
        return response()->json([
            'message' => 'الوصفة غير موجودة أو لا تخص حسابك'
        ], 404);
    }

    $prescription->delete();

    return response()->json([
        'message' => 'تم حذف الوصفة بنجاح'
    ], 200);
}
}

//public function destroy($id)
//{
  //  $prescription = Prescription::whereHas('patientDisease', fn($q) => $q->where('user_id', auth()->id()))
    //    ->findOrFail($id);

//     $prescription->delete();

//     return response()->json([
//         'message' => 'تم حذف الوصفة بنجاح'
//     ]);
// }