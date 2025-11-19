<?php

namespace App\Http\Controllers;
use App\MainService;
use App\SecondService;
use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Session;
class SecondServiceController extends Controller
{
  public function index(){

$allService=SecondService::orderBy("created_at","ASC")->get();

return view('admin.secondService.index',compact('allService'));

}

public function show($id_main_service)
{
  $allService=SecondService::where('id_main_service',$id_main_service)->orderBy("created_at","ASC")->get();

  return view('admin.secondService.index',compact('allService','id_main_service'));

}
public function create($id_main_service)
{


    return view('admin.secondService.add',compact('id_main_service'));
}
public function store(Request $request  ,  SecondService $SecondService)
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
   $SecondService->create([
     'name' => $request->name,
     'logo' => $image,
     'id_main_service' => $request->id_main_service,
     'cost'  => $request->cost ,
     'cost_notes'  => $request->cost_notes ,
     'delivery_duration'  => $request->delivery_duration ,
     'service_guidelines' => $request->service_guidelines ,


 ]);

///session()->flash('message','Success Add New SecondService');
session(['flash_Message' => 'تم اضافه خدمه فرعيه ثانيه بنجاح ']);
    return redirect('/adminpanal/secondService/'.$request->id_main_service);
}



public function edit($id){
$SecondService = SecondService::find($id);
return view('admin.secondService.edit',compact('SecondService'));
 }



public function update($id,Request $request)
{
 // dd($request->file('logo'));
  $SecondServiceupdated=SecondService::find($id);
  $SecondServiceupdated->fill(array_except($request->all() ,['logo']))->save();
  if ($request->file('logo')) {
  $filename=uploudImage($request->file('logo'),'/public/images/','500','362',$SecondServiceupdated->logo);
//   dd($filename);
  if (!$filename) {
     session(['flash_Message' => '500 * من فضلك أختار صوره  بمقاس أقل من 362 ']);
  return redirect::back();
  }
   $SecondServiceupdated->fill(['logo' => $filename])->save();
  }

session(['flash_Message' => 'تم تعديل الخدمه الرئيسيه بنجاح']);
      return redirect('/adminpanal/secondService/'.$request->id_main_service);
}


public function destroy( $id , SecondService $SecondService){


 $SecondService->where('id',$id)->delete();

session(['flash_Message' => 'Success Delete SecondService']);
   return  Redirect::back();

}

}
