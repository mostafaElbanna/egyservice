<?php

namespace App\Http\Controllers;
use App\MainService;
use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Session;

class MainServiceController extends Controller
{
   public function index(){

$allService=MainService::orderBy("created_at","ASC")->get();

return view('admin.mainService.index',compact('allService'));

}

public function create()
 {

     return view('admin.mainService.add');
 }
 public function store(Request $request  ,  MainService $MainService)
 {
   if ($request->file('logo')) {

         $filename=uploudImage($request->file('logo'));
         if (!$filename) {
           session(['flash_Message' => '500 * من فضلك أختار صوره  بمقاس أقل من 362 ']);
         return redirect::back();
         }
   $image=$filename;
     }
     else {
       $image='';
     }
   $MainService->create([
      'name' => $request->name,
      'logo' => $image,



  ]);

///session()->flash('message','Success Add New MainService');
 session(['flash_Message' => 'تم اضافه خدمه رئيسيه بنجاح ']);
     return redirect('/adminpanal/mainService');
 }



 public function edit($id){
$MainService = MainService::find($id);
return view('admin.mainService.edit',compact('MainService'));
  }



 public function update($id,Request $request)
 {
  // dd($request->file('logo'));
   $MainServiceupdated=MainService::find($id);
   $MainServiceupdated->fill(array_except($request->all() ,['logo']))->save();
   if ($request->file('logo')) {
   $filename=uploudImage($request->file('logo'),'/public/images/','500','362',$MainServiceupdated->logo);
//   dd($filename);
   if (!$filename) {
      session(['flash_Message' => '500 * من فضلك أختار صوره  بمقاس أقل من 362 ']);
   return redirect::back();
   }
    $MainServiceupdated->fill(['logo' => $filename])->save();
   }

 session(['flash_Message' => 'تم تعديل الخدمه الرئيسيه بنجاح']);
     return  redirect('/adminpanal/mainService');
 }


 public function destroy( $id , MainService $MainService){


  $MainService->where('id',$id)->delete();

 session(['flash_Message' => 'Success Delete MainService']);
    return redirect('/adminpanal/mainService');

}

}
