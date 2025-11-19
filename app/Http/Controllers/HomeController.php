<?php

namespace App\Http\Controllers;

use App\Oreders;
use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Session;
use DB;
class HomeController extends Controller
{
    public function index(Oreders $order)
    {
      $allOrders=Oreders::limit(5)->orderBy("id","DESC")->get();
      $created_at=$order->select(DB::raw('COUNT(*) as counting , month'))->where('year' , date('Y'))->groupBy('month')->orderBy('month' ,'asc')->get()->toArray();
     $array=[];
     if (isset($created_at[0]['month'])) {
       for ($i=1; $i <$created_at[0]['month'] ; $i++) {
       $array[]=0;
       }
     }

         $new=array_merge($array ,$created_at);
        return view('admin.home.index' ,compact('allOrders','new'));
    }
    public function clients()
    {
        # code...
        return view('admin.clients.index');
    }
}
