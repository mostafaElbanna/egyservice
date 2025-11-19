<?php

namespace App\Http\Controllers;

use App\Oreders;
use App\FeatureData;
use App\SecondService;
use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Session;
use DB;
class OredersController extends Controller
{
  public function index(){

  $allOrders=Oreders::orderBy("id","DESC")->get();

return view('admin.order.index',compact('allOrders'));

}

public function profile($id)
{
  # code...
  $orders = Oreders::find($id);
  return view('admin.order.orderProfile',compact('orders'));
}

public function sent(Request $request , $id){

      $orderss=Oreders::where('id',$id)->first();
      $orderss->fill(['status' => $request->status])->save();
      session(['flash_Message' => 'تم تغير الحاله بنجاح ']);
      return redirect('/adminpanal/order');
  }

  public function destroy( $id){


   Oreders::where('id',$id)->delete();

  session(['flash_Message' => 'تم الحذف بنجاح']);
     return redirect('/adminpanal/order');

 }

 public function search(Request $request)
 {
if (!empty($request->input('data'))) {
$request->data = array_filter($request->input('data'), function($a) { return ($a !== "الكل"); });
}
if (!empty($request->main) && $request->main=="الكل") {
$request->main=null;
}


   $Features=[];
   for ($i=0; $i < count($request->data) ; $i++) {
     $term=$request->data[$i];
     $Features[$i] = FeatureData::where('data', 'like', '%'.$term.'%')->select('id_order_data')->get();

 }
$ordersdataid=array_unique($Features);

//dd($ordersdataid);
#date
$dateRange=$request->daterang;

if (!empty($dateRange)) {

               $dateFrom = substr($dateRange, 0 , 10);
               $dateTo = substr($dateRange, 13 , 10);

           }

  #date end ....................................

$Orders=[];
/*
if (!empty($ordersdataid)) {
  for ($ii=0; $ii < count($ordersdataid) ; $ii++) {
   $arr=$ordersdataid[$ii]->toArray();

    if (!empty($arr[$ii]['id_order_data'])) {
       $id_order_data=$arr[$ii]['id_order_data'];
      // dd($id_order_data);
      if (!empty($dateRange)) {
        $Orders= Oreders::whereHas('OrdersData', function($query) use($id_order_data,$ii) {
            $query->where('id', $id_order_data);
        })->whereBetween('date', array($dateFrom, $dateTo))->get();
      }else {
        $Orders = Oreders::whereHas('OrdersData', function($query) use($id_order_data,$ii) {
            $query->where('id', $id_order_data);
        })->get();

      }
    }

  }
}else {
  if (!empty($dateRange)) {
  $Orders=Oreders::whereBetween('date', array($dateFrom, $dateTo))->get();
    // dd(array($from, $to));
  }else {
      $Orders=Oreders::orderBy("id","DESC")->get();
  }

}
*/

#test.............................................................
if (!empty($request->main) && empty($dateRange) && empty($ordersdataid) ){
    #get order by main service
    $id_main_service=$request->main;
    $Orders= Oreders::whereHas('Secondservice', function($query) use($id_main_service) {
        $query->where('id_main_service', $id_main_service);
    })->get();
    /*  $Orders=DB::table('orders')
        ->join('second_service', function ($join) use($id_main_service) {
            $join->on('orders.id_second_service', '=', 'second_service.id')
                 ->where('second_service.id_main_service', $id_main_service);
        })->select('orders.*')
        ->get();*/

    //    dd($id_main_service);
}
elseif (!empty($request->main) && !empty($dateRange) && empty($ordersdataid)){
    #get order by main and date..
      $id_main_service=$request->main;
      $Orders= Oreders::whereHas('Secondservice', function($query) use($id_main_service) {
          $query->where('id_main_service', $id_main_service);
      })->whereBetween('date', array($dateFrom, $dateTo))->get();
  /*  $Orders=DB::table('orders')
      ->join('second_service', function ($join) use($id_main_service,$dateFrom,$dateTo){
          $join->on('orders.id_second_service', '=', 'second_service.id')
               ->where('second_service.id_main_service', $id_main_service)->whereBetween('orders.date', array($dateFrom, $dateTo));
      })
      ->get();*/
}
elseif (!empty($request->main) && !empty($dateRange) && !empty($ordersdataid)){
    #get order by main and date and feature data
      $id_main_service=$request->main;
    if (!empty($ordersdataid)) {
    for ($ii=0; $ii < count($ordersdataid) ; $ii++) {
     $arr=$ordersdataid[$ii]->toArray();

      if (!empty($arr[$ii]['id_order_data'])) {
         $id_order_data=$arr[$ii]['id_order_data'];
        // dd($id_order_data);

          $Orders= Oreders::whereHas('OrdersData', function($query) use($id_order_data,$ii) {
              $query->where('id', $id_order_data);
          })->whereHas('Secondservice', function($query) use($id_main_service) {
              $query->where('id_main_service', $id_main_service);
          })->whereBetween('date', array($dateFrom, $dateTo))
            ->get();
      }

    }}
}
elseif (empty($request->main) && !empty($dateRange) && empty($ordersdataid)){
    #get order by date
      $Orders=Oreders::whereBetween('date', array($dateFrom, $dateTo))->get();
}
elseif (empty($request->main) && !empty($dateRange) && !empty($ordersdataid)){
    #get order by date and feature
    if (!empty($ordersdataid)) {
      for ($ii=0; $ii < count($ordersdataid) ; $ii++) {
       $arr=$ordersdataid[$ii]->toArray();

        if (!empty($arr[$ii]['id_order_data'])) {
           $id_order_data=$arr[$ii]['id_order_data'];
          // dd($id_order_data);

            $Orders= Oreders::whereHas('OrdersData', function($query) use($id_order_data,$ii) {
                $query->where('id', $id_order_data);
            })->whereBetween('date', array($dateFrom, $dateTo))->get();

        }

      }
    }

}
elseif (!empty($request->main) && empty($dateRange) && !empty($ordersdataid)){
    #get order by main and feature
      $id_main_service=$request->main;
    if (!empty($ordersdataid)) {
      for ($ii=0; $ii < count($ordersdataid) ; $ii++) {
       $arr=$ordersdataid[$ii]->toArray();

        if (!empty($arr[$ii]['id_order_data'])) {
           $id_order_data=$arr[$ii]['id_order_data'];
          // dd($id_order_data);

            $Orders= Oreders::whereHas('OrdersData', function($query) use($id_order_data,$ii) {
                $query->where('id', $id_order_data);
            })->whereHas('Secondservice', function($query) use($id_main_service) {
                $query->where('id_main_service', $id_main_service);
            })->get();

        }

      }
    }
}
elseif (empty($request->main) && empty($dateRange) && !empty($ordersdataid)){
    #get order by feature data
    if (!empty($ordersdataid)) {
      for ($ii=0; $ii < count($ordersdataid) ; $ii++) {
       $arr=$ordersdataid[$ii]->toArray();

        if (!empty($arr[$ii]['id_order_data'])) {
           $id_order_data=$arr[$ii]['id_order_data'];
          // dd($id_order_data);

            $Orders = Oreders::whereHas('OrdersData', function($query) use($id_order_data,$ii) {
                $query->where('id', $id_order_data);
            })->get();


        }

      }
    }
}
elseif (empty($request->main) && empty($dateRange) && empty($ordersdataid)){
    #get all order .....
      $Orders=Oreders::orderBy("id","DESC")->get();
}

#end..............................................................
$allOrders=$Orders;
if($allOrders===null){
  $allOrders=[];
}
return view('admin.order.index',compact('allOrders'));
 }


 #ststistics
 public function statistics(Oreders $bu)
  {
    $created_at=$bu->select(DB::raw('COUNT(*) as counting , month'))->where('year' , date('Y'))->groupBy('month')->orderBy('month' ,'asc')->get()->toArray();
$array=[];
if (isset($created_at[0]['month'])) {
  for ($i=1; $i <$created_at[0]['month'] ; $i++) {
  $array[]=0;
  }
}

    $new=array_merge($array ,$created_at);
    $year=date('Y');
  return view('admin.home.statistics' ,compact('year' ,'new'));
  }
  public function showThisYear(Oreders $bu ,Request $request)
  {
      $year=$request->year;
    $created_at=$bu->select(DB::raw('COUNT(*) as counting , month'))->where('year' , $year)->groupBy('month')->orderBy('month' ,'asc')->get()->toArray();
  $array=[];
  if (isset($created_at[0]['month'])) {
    for ($i=1; $i <$created_at[0]['month'] ; $i++) {
    $array[]=0;
    }
  }
    $new=array_merge($array ,$created_at);

  return view('admin.home.statistics' ,compact('year' ,'new'));
  }
}
