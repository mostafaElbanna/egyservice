<?php

namespace App\Http\Controllers;

use App\FeaturesSpinnerData;
use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Session;

class FeaturesSpinnerDataSecondController extends Controller
{

      public function index(){

      $allService=FeaturesSpinnerData::where('id_feature_spinner_data','!=',0)->orderBy("created_at","ASC")->get();

    return view('admin.featuresSpinnerDataSecond.index',compact('allService'));

    }
    public function show($id_feature_spinner_data)
    {
      $allService=FeaturesSpinnerData::where('id_feature_spinner_data',$id_feature_spinner_data)->orderBy("created_at","ASC")->get();

      return view('admin.featuresSpinnerDataSecond.index',compact('allService','id_feature_spinner_data'));

    }

    public function create($id_feature_spinner_data)
    {

        return view('admin.featuresSpinnerDataSecond.add',compact('id_feature_spinner_data'));
    }
    public function store(Request $request  ,  FeaturesSpinnerData $FeaturesSpinnerData)
    {
      for ($i=0; $i < count($request->input('name')) ; $i++) {
      $FeaturesSpinnerData->create([
         'name' => $request->name[$i],
         'id_feature' => getIDFeature($request->id_feature_spinner_data) ,
         'id_feature_spinner_data' =>$request->id_feature_spinner_data,

     ]);
    }
    session(['flash_Message' => 'تم الاضافه بنجاح ']);
        return redirect('/adminpanal/featuresSpinnerDataSecond/'.$request->id_feature_spinner_data);
    }



    public function edit($id){
    $FeaturesSpinnerData = FeaturesSpinnerData::find($id);
    return view('admin.featuresSpinnerDataSecond.edit',compact('FeaturesSpinnerData'));
     }



    public function update($id,Request $request)
    {
      for ($i=0; $i < count($request->input('name')) ; $i++) {
      $FeaturesSpinnerDataupdated=FeaturesSpinnerData::where('id' , $id)->update([
        'name' => $request->name[$i],
        'id_feature' => getIDFeature($request->id_feature_spinner_data) ,
        'id_feature_spinner_data' =>$request->id_feature_spinner_data,
     ]);
    }
    session(['flash_Message' => 'تم التعديل بنجاح']);
        return  redirect('/adminpanal/featuresSpinnerDataSecond/'.$request->id_feature_spinner_data);
    }


    public function destroy( $id , FeaturesSpinnerData $FeaturesSpinnerData){


     $FeaturesSpinnerData->where('id',$id)->delete();

    session(['flash_Message' => 'Success Delete FeaturesSpinnerData']);
       return  Redirect::back();
    }
}
