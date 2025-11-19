<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Phones;

use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Session;
use Mail;
class PhonesController extends Controller
{
  public function index(){

  $allPhones=Phones::orderBy("phone","ASC")->get();

return view('admin.phones.index',compact('allPhones'));

}

public function destroy( $id , Phones $Phones){


 $Phones->where('id',$id)->delete();

session(['flash_Message' => 'تم الحذف بنجاح']);
   return redirect('/adminpanal/phones');

}
}
