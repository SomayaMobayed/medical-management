<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\SideEffect;
use Illuminate\Http\Request;

class SideEffectController extends Controller
{
    public function createSideEffect(Request $request)
    {

    }




//     عرض عَرَض جانبي مع الأدوية التي تسببه
public function showSideEffect($id)
{
    // جلب العرض الجانبي مع الأدوية المرتبطة به
    $sideEffect = SideEffect::with('medicines')->find($id);

    if (!$sideEffect) {
        return response()->json([
            'message' => 'العرض الجانبي غير موجود أو تم حذفه'
        ], 404);
    }
       $allMedicines = $sideEffect->medicines()->get();

    return response()->json([
        'message' => 'العَرَض الجانبي مع الأدوية التي تُسببه هي:',
        'side_effect' => [
            'id' => $sideEffect->id,
            'name' => $sideEffect->name,
            'description' => $sideEffect->description,
            'severity' => $sideEffect->severity,
            'allMedicines' => $allMedicines
        ]
    ], 200);
}



    public function deleteSideEffect($id)
    {
     $sideEffect = SideEffect::find($id);
     if(!$sideEffect)
     {
      return response()->json([
        'message'=>'العرض الجانبي الذي تريد حذفه غير موجود'
      ] , 404);
     }

   $sideEffect->delete();
   return response()->json([
    'message'=>'تم الحذف بنجاح'
   ]);

    }


    // عرض جميع الأثار الجانبية لدواء معين
    public function allSideEffectForMedicine($medicineId)
    {
     $medicineID = Medicine::find($medicineId);
     if(!$medicineID)
     {
     return response()->json([
      'message'=>'الدواء غير موجود'
     ] , 404);
     }

       $allSideEffect = $medicineID->sideEffects()->get();
     return response()->json(
        [
            'message'=>'all the Side Effect for this medicine' ,
            'Medicine'=>$medicineID ,
            'All the Side Effects :'=>$allSideEffect
        ] , 200);


    }

//    لربط عَرَض جانبي بدواء معين
    public function createSideEffectForMedicine(Request $request)
    {
        $request->validate([
            'medicine_id' => 'required|integer|exists:medicines,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'severity'=>'required|string|in:low,medium,high'
        ]);

        $medicine = Medicine::find($request->medicine_id);

        if(!$medicine)
        {
            return response()->json(
            [
                'message'=>'the medicine nor found or deleted'
            ] , 404);
        }
        $sideEffect = SideEffect::create([
            'name' => $request->name,
            'description' => $request->description,
            'severity' => $request->severity,
        ]);

        $medicine->sideEffects()->attach($sideEffect);

        return response()->json([
            'message' => 'تم إنشاء العرض الجانبي وربطه بالدواء بنجاح',
            'side_effect' => $sideEffect,
            'medicine' => $medicine->name,
        ], 201);
    }
}