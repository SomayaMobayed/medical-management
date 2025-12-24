<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Notifications\MedicationDueNotification;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate(
            [
                'first_name'=>'required|string|max:50',
                'last_name'=>'required|string|max:50',
                'email'=>'required|email|max:100',
                'password'=>'required|string|min:6|confirmed',
                'date_of_birth'=>'required',
                'address'=>'required|string',
                'phone'=>'required|string|max:15',
            ]);

            $user = User::create(
                [
                    'first_name'=>$request->first_name,
                    'last_name'=>$request->last_name,
                    'email'=>$request->email,
                    'password'=>Hash::make($request->password),
                    'phone'=>$request->phone,
                    'date_of_birth'=>$request->date_of_birth,
                    'address'=>$request->address
                ]);

                return response()->json(['message'=>'created successfully' , $user] , 201);
    }

    public function login(Request $request)
    {
    $request->validate(
        [
            'email'=>'required|email',
            'password'=>'required|string'
        ]);

    if(!Auth::attempt($request->only('email' , 'password')))
    {
    return response()->json(['message'=>'invalid email or password'] , 401);
    }

    $user = User::where('email' , $request->email)->firstOrFail();
    $token = $user->createToken('auth_token')->plainTextToken;

   return response()->json(['message'=>'login successfully' ,
   $user ,
    $token] , 201);

    }


    public function logout(Request $request)
    {

        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'تم تسجيل الخروج بنجاح'
        ], 200);
    }

    public function deleteUser()
    {
        $user = Auth::user();
        if(!$user)
        {
        return response()->json(['message'=>'المستخدم الذي تريد حذفه غير موجود'] , 404);
        }
        // $user->delete();
        $user->delete();  // هنا ليس خطأ بل يلزم تثبيت exetsion
        return response()->json(['message'=>'تم حذف المسخدم بنجاح'] ,);
    }



     // تابع لجلب معلومات المستخدم
    public function getInfo()
    {
        $user = Auth::user();
     if(!$user)
     {
       return response()->json(['message'=>'المتسخدم أو المريض غير موجود :' ,
       $user
       ] , 404);
     }

      $user->get;
     return response()->json(['message'=>'معلوماتك هي :' , $user] , 200);

    }
     public function updateInfoUser(Request $request)
     {
      $user = Auth::user();
    //  $user = User::find($id);
     if(!$user)
     {
      return response()->json(['message'=>'the user is not found'], 404);
     }
        $user->update($request->all());
     return response()->json(['message'=>'تم تعديل معلوماتك بنجاح',
         $user
        ] , 201);
     }

    // تابع لإعادة تعيين كلمة السر
    public function changePassword(Request $request)
    {
     if(!Auth::check())
     {
            return response()->json(
                [
                    'message'=>'غير مصرح لك بتسجيل الدخول'
                ] , 401); 
     }
        //  للتحقق من صحة البيانات لكلمة السر
        $request->validate(
            [
                'current_password'=>'required|string',
                'new_password'=>'required|string|min:6',
            ]);

            if(!Auth::check($request->current_password , Auth::user()->password))
            {
            return response()->json(
                [
                    'message'=>'كلمة المرور الجالية غير صحيحة'
                ] , 400);
            }

        Auth::user()->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json(
            [
                'message'=>'تم تغيير كلمة المرور بنجاح'
            ] , 200);
    }


    //  لإرسال إشعار
    public function sendTestNotification(Request $request)
    {
        $medicineName = $request->input('medicine_name', 'الدواء الخاص بك');

        $request->user()->notify(new MedicationDueNotification($medicineName));

        return response()->json(['message' => 'تم إرسال الإشعار!']);
    }
    
}