<?php

namespace App\Http\Controllers;

use App\Models\Disease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiseaseController extends Controller
{

    public function storeDisease(Request $request)
    {
     $request->validate([
          'disease_name'=>'required|string|max:100',
          'description'=>'nullable|string|max:255',
          'diagnosis_date'=>'required|date'
     ]);

     $disease = Disease::firstOrCreate(
        ['disease_name'=>$request->disease_name],
        ['description'=>$request->description]
    );


    // للتأكد من أن المرض غير مضاف مسبقا
    $user = Auth::user();
    if($user->diseases()->where('disease_id' , $disease->id)->exists())
    {
      return response()->json(['message'=>'هذا المرض مضاف مسبقا إلى حسابك ']);
    }

      //  ربط المرض بالمستخدم مع البيانات الإضافية
      $user->diseases()->attach($disease->id, [
        'diagnosis_date' => $request->diagnosis_date
    ]);

    return response()->json(['message'=>'تم ربط المرض بحسابك بنجاح'
     ,   $disease ,
     'user_id'=>$user->id ,
     'first_name'=>$user->first_name ,
     'last_name'=>$user->last_name ,
     'email'=>$user->email ,
     ] , 201);
    }




    // لحذف مرض معين
    public function deleteDisease($id)
{
    $user = Auth::user();

    // تحقق مما إذا كان المرض مرتبطًا بالمستخدم
    $diseaseExists = $user->diseases()->where('diseases.id', $id)->first();

    if (!$diseaseExists) {
        return response()->json([
            'message' => 'الحالة المرضية غير موجودة أو لا تخصك، لذا لا يمكن حذفها.'
        ], 404);
    }

    // إزالة الارتباط بين المستخدم والمرض (من الجدول الوسيط فقط)
    $user->diseases()->detach($id);

    return response()->json([
        'message' => 'تم حذف الحالة المرضية بنجاح.'
    ], 200);
}




public function getAllUserDiseases()
{
    $user = Auth::user();

    $diseases = $user->diseases()->get(); // يُحمّل جميع الأمراض المرتبطة به عبر العلاقة

    return response()->json([
        'message' => 'قائمة حالاتك المرضية:',
        'diseases' => $diseases,
        'patient_name'=>$user->first_name
    ], 200);
}


public function getAllUserDiseasesByColmun()
{
    $diseases = Auth::user()
        ->diseases()
        ->select('id', 'name', 'description') // استبدل بأسماء الأعمدة الفعلية
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'message' => 'قائمة حالاتك المرضية:',
        'diseases' => $diseases
    ], 200);
}




    public function getDisease($id)
    {
        $user = Auth::user();
      //  التحقق مما إذا كان المرض ذو المعرف $id يرتبط بالمستخدم المسجل دخول أم لا
        $theDisease = $user->diseases()->where('diseases.id', $id)->first();

        if (!$theDisease) {
            return response()->json([
                'message' => 'الحالة المرضية المطلوبة غير موجودة أو لا تخصك.'
            ], 404);
        }

        return response()->json([
            'message' => 'الحالة المرضية هي:',
            'name of the patient'=>$user->first_name,
            'disease' => $theDisease
        ], 200);
    }
}