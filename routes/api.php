<?php

use App\Http\Controllers\DiseaseController;
use App\Http\Controllers\MedicationScheduleController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\SideEffectController;
use App\Http\Controllers\UserController;
use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


/*
middleware : هي طبقة الحماية
sanctum : هو نظام مصادقة مدمج و خفيف في لارافيل
*/


// (user) Patient Api

Route::post('register' , [UserController::class , 'register']);
Route::post('login' , [UserController::class , 'login']);
Route::post('logout' , [UserController::class , 'logout'])->middleware('auth:sanctum');
Route::get('getInfoUser' , [UserController::class , 'getInfo'])->middleware('auth:sanctum'); // لجلب معلومات المريض
Route::put('updateInfoUser' , [UserController::class , 'updateInfoUser'])->middleware('auth:sanctum'); // لتعديل معلومات المريض
Route::delete('deleteUser' , [UserController::class , 'deleteUser'])->middleware('auth:sanctum');
Route::post('changePassword' , [UserController::class , 'changePassword'])->middleware('auth:sanctum');
Route::post('sendTestNotification' , [UserController::class , 'sendTestNotification'])->middleware('auth:sanctum');

// Disease Api


Route::post('storeDisease' , [ DiseaseController::class, 'storeDisease'])->middleware('auth:sanctum');  // لإضافة مرض يرتبط بالمريض الذي قام بإدخاله
Route::delete('deleteDisease/{id}' , [ DiseaseController::class, 'deleteDisease'])->middleware('auth:sanctum'); // لحذف مرض
Route::get('getDisease/{id}' , [ DiseaseController::class, 'getDisease'])->middleware('auth:sanctum'); // لعرض مرض معين
Route::get( 'getAllDisease' , [ DiseaseController::class, 'getAllUserDiseases'])->middleware('auth:sanctum'); // لعرض جميع الأمراض
Route::get( 'getAllDiseaseByColmun' , [ DiseaseController::class, 'getAllUserDiseasesByColmun'])->middleware('auth:sanctum'); // لعرض جميع الأمراض



// Prescription Api

Route::post('storePrscription' , [PrescriptionController::class , 'storePrescription'])->middleware('auth:sanctum'); // انشاء وصفة طبية
Route::get('getPrescription/{id}' , [PrescriptionController::class , 'getPrescription'])->middleware('auth:sanctum');
Route::get('getAllPrescription' , [PrescriptionController::class , 'getAllPrescription'])->middleware('auth:sanctum');
Route::delete('deletePrescription/{id}' , [PrescriptionController::class , 'deletePrescription'])->middleware('auth:sanctum');


// medicine Api
Route::post('createMedicine' ,  [MedicineController::class , 'createMedicineAndAttach'])->middleware('auth:sanctum'); // لإنشاء دواء و ربطه بالوصفة بنجاح
Route::get('showMedicine/{id}', [MedicineController::class , 'showMedicine'])->middleware('auth:sanctum');
Route::delete('deleteMedicine/{id}', [MedicineController::class , 'deleteMedicineFromPrescription'])->middleware('auth:sanctum');
Route::get('medicine/search' ,  [MedicineController::class , 'search']);


// Side Effect Api
Route::post('createSideEffect' , [SideEffectController::class , 'createSideEffectForMedicine']);
Route::get('showSideEffect/{id}' , [SideEffectController::class , 'showSideEffect']);
Route::delete('deleteSideEffect/{id}' , [SideEffectController::class , 'deleteSideEffect']);
Route::get('allSideEffectForMedicine/{medicineId}' , [SideEffectController::class , 'allSideEffectForMedicine']);


// Medication_schedule
Route::post('store' , [MedicationScheduleController::class , 'store'])->middleware('auth:sanctum');
Route::delete('delete/{id}' , [MedicationScheduleController::class , 'delete'])->middleware('auth:sanctum');
Route::get('showAllSchedule' , [MedicationScheduleController::class , 'showAllSchedule'])->middleware('auth:sanctum');     // عرض كل المواعيد النشطة للمستخدم الحالي مع جلب اسم الدواء
// Route::post('toggle/{id}' , [MedicationScheduleController::class , 'toggle']); // لتفعيل أو تعطيل موعد تناول الدواء