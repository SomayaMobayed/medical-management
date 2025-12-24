<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicineController extends Controller
{
    public function createMedicineAndAttach(Request $request)
    {

        $request->validate([
            'prescription_id' => 'required|integer|exists:prescriptions,id',
            'name'            => 'required|string|max:100|unique:medicines,name',
            'function'        => 'nullable|string|max:300',
            'strength'        => 'required|string|max:50',
            'manufacturer'    => 'nullable|string|max:100',
            'duration_days'   => 'nullable|integer|min:1'
        ]);

        // التحقق الصحيح: الوصفة تخص المستخدم الحالي
        $prescription = Prescription::where('id', $request->prescription_id)
            ->whereHas('patientDisease', function ($query) {
                $query->where('user_id', Auth::user()->id);
            })
            ->first();

        if (!$prescription) {
            return response()->json([
                'message' => 'الوصفة غير متوفرة أو لا تخص حسابك'
            ], 403);
        }

        $medicine = Medicine::create([
            'name'         => $request->name,
            'function'     => $request->function,
            'manufacturer' => $request->manufacturer,
            'strength'     => $request->strength
        ]);

        $prescription->medicines()->attach($medicine->id, [
            'duration_days' => $request->duration_days
        ]);

        return response()->json([
            'message'        => 'تم إنشاء الدواء وربطه بالوصفة بنجاح',
            'medicine'       => $medicine,
            'prescription_id'=> $prescription->id,
            'duration_days'  => $request->duration_days
        ], 201);
    }
//   يعرض الدواء مع جميع الوصفات التي وصف فيها مع جرعته في كل وصفة
    public function showMedicine($id)
    {
        Auth::user();
        $medicine = Medicine::with('prescriptions.patientDisease.disease')->
        find($id);

        if(!$medicine)
        {
          return response()->json(
            [
                'message'=>'الدواء الذي تريد عرضه غير موجود أو قمت بحذفه مسبقا'
            ] , 404);
        }
        return response()->json([
        'message'=>'الداوء الذي تريد عرضه هو :' ,
        $medicine
        ], 200);
    }

//  حذف دواء معين
public function deleteMedicineFromPrescription(Request $request)
{
    if (!Auth::check()) {
        return response()->json(['message' => 'غير مصرح به'], 401);
    }

    $request->validate([
        'prescription_id' => 'required|integer|exists:prescriptions,id',
        'medicine_id'     => 'required|integer|exists:medicines,id'
    ]);

    $prescription = Prescription::where('id', $request->prescription_id)
        ->whereHas('patientDisease', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->first();

    if (!$prescription) {
        return response()->json([
            'message' => 'الوصفة غير موجودة أو لا تخص حسابك'
        ], 404);
    }

    $prescription->medicines()->detach($request->medicine_id);

    return response()->json([
        'message' => 'تم فصل الدواء عن الوصفة بنجاح'
    ], 200);
}



//    إزالة جميع الأدوية المرتبطة بوصفة طبية محددة دون حذف الوصفة نفسها أو الأدوية من النظام العام


//    public function detachAllMedicineFromPrescription(Request $request)
//    {
//     // هنا رح نستقبل رقم الوصفة التي نريد أن نحذف منها جميع الأدوية
//     $request->validate(['prescription_id'=>'required|integer|exists:prescription,id']);
//    }


    public function search(Request $request)
    {
        $request->validate([
            'name'=>'string|nullable',
            'function'=>'string|nullable',
        ]);

        if (!$request->filled('name') && !$request->filled('function'))
            {
         return response()->json(
        [
            'message'=>'يجب إدخال قيمة حقل واحد على الأقل من أجل العثور على البيانات المطلوبة'
        ] , 404);
    }

    $query = Medicine::query();
    if($request->filled('name'))  // البحث بحقل الاسم إذا تم إدخاله
    {
     $query->where('name' , 'like', '%'.$request->name .'%');
    }

    if($request->filled('function'))  // البحث بحقل الوظيفة إذا تم إدخاله
    {
     $query->where('function' , 'like', '%'.$request->function .'%');
    }

    $medicines = $query->select('id' , 'name' , 'function' , 'strength' , 'manufacturer')->get();
   return response()->json([
    'message'=>'نتائج البحث عن الأدوية هي :' ,
    'medicines'=>$medicines->count(),
    'data'=>$medicines
   ]);


}
    }