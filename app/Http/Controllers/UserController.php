<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;

use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Session;
use Mail;
class UserController extends Controller
{
  public function index(){

$allusers=User::orderBy("created_at","desc")->get();

return view('admin.users.index',compact('allusers'));

}

public function create()
 {

     return view('admin.users.add');
 }
 public function store(Request $request  ,  User $user)
 {

   $user->create([
      'name' => $request->name,
      'email' => $request->email,
      'password' => bcrypt($request->password),
       'admin' => $request->admin,

  ]);

///session()->flash('message','Success Add New User');
 session(['flash_Message' => 'تم أضافه عضو جديد بنجاح']);
     return redirect('/adminpanal/users');
 }



 public function edit($id){
$user = User::find($id);
return view('admin.users.edit',compact('user'));
  }



 public function update($id,Request $request)
 {

   $user = User::findOrFail($id);
 $userupdated=User::find($id);
$userupdated->fill(array_except($request->all(),['password']))->save();

   $userupdated->fill(['password' => bcrypt($request->password)])->save();
 session(['flash_Message' => 'تم تعديل العضو بنجاح']);
     return  redirect('/adminpanal/users');
 }


 public function destroy( $id , User $user){

if($id !=1){
  $user->where('id',$id)->delete();

 session(['flash_Message' => 'Success Delete User']);
    return redirect('/adminpanal/users');

}
else {
   session(['flash_Message' => 'No! This User Is Admin Not Deleted']);
     return redirect('/adminpanal/users');
}


  }
  public function profile()
  {
      $users= Auth::User();
  return view('admin.users.profile',compact('users'));
  }
  public function updatepassword(Request $request , User $user){
  $users= Auth::User();
  $userupdated=$user->where('id',$users->id)->first();
  $password=bcrypt($request->password );
  $userupdated->fill(['password' => $password])->save();
   session(['flash_Message' => 'Success Update Profile']);
  return redirect('/adminpanal/users');

}


#site
public function usereditInfo()
{
  $user=Auth::User();
return view('website.profile.edit' , compact('user'));
}
public function userUpdateProfile(Request $request,User $users )
{
    $user=Auth::User();
    if ($request->email !=$user->email) {
        $checkmail=$users->where('email' ,$request->email)->count();
        if ($checkmail==0) {
      $user->fill($request->all())->save();
    }else {
        return Redirect::back()->withFlashMessage('هذا البريد الالكترونى موجود مسبقا لدينا برجاء استخدام  بريد الكترونى اخر');
    }

    }

  else {
      $user->fill(['name' => $request->name])->save();
  }
      return Redirect::back()->withFlashMessage('تم تعديل معلومات الشخصيه بنجاح');
}
public function changePassword(Request $request , User $users)
{

    $user=Auth::User();
    if (Hash::check($request->password , $user->password)) {

    $hash=Hash::make($request->newpassword);
    $user->fill(['password' => $hash])->save();
     return Redirect::back()->withFlashMessage('تم تعديل الرقم السرى بنجاح');
    }else {
      return Redirect::back()->withFlashMessage('برجاء التأكد  من كلمه المرور  حيث غير مطابقه لدينا');
    }
}

}
