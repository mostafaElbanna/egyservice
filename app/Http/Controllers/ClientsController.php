<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Clients;

use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Session;
use Mail;

class ClientsController extends Controller
{
  public function index(){

  $allClients=Clients::orderBy("id","ASC")->get();

return view('admin.clients.index',compact('allClients'));

}

public function destroy( $id , Clients $Clients){


 $Clients->where('id',$id)->delete();

session(['flash_Message' => 'تم الحذف بنجاح']);
   return redirect('/adminpanal/clients');

}
}
