<?php

namespace App\Http\Controllers;

use App\FeaturesSpinnerData;
use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Session;

class FeaturesSpinnerDataController extends Controller
{

    public function index(){

  $allService=FeaturesSpinnerData::where('id_feature_spinner_data',0)->orderBy("created_at","ASC")->get();

  return view('admin.featuresSpinnerData.index',compact('allService'));

  }
  public function show($id_feature)
  {
    $allService=FeaturesSpinnerData::where('id_feature',$id_feature)->where('id_feature_spinner_data',0)->orderBy("created_at","ASC")->get();

    return view('admin.featuresSpinnerData.index',compact('allService','id_feature'));

  }
  public function create($id_feature)
  {

      return view('admin.featuresSpinnerData.add',compact('id_feature'));
  }
  public function store(Request $request  ,  FeaturesSpinnerData $FeaturesSpinnerData)
  {
    for ($i=0; $i < count($request->input('name')) ; $i++) {
    $FeaturesSpinnerData->create([
       'name' => $request->name[$i],
       'id_feature' => $request->id_feature,
       'id_feature_spinner_data' => 0,

   ]);
  }
  session(['flash_Message' => 'تم الاضافه بنجاح ']);
      return redirect('/adminpanal/featuresSpinnerData/'.$request->id_feature);
  }



  public function edit($id){
  $FeaturesSpinnerData = FeaturesSpinnerData::find($id);
  return view('admin.featuresSpinnerData.edit',compact('FeaturesSpinnerData'));
   }



  public function update($id,Request $request)
  {
    for ($i=0; $i < count($request->input('name')) ; $i++) {
    $FeaturesSpinnerDataupdated=FeaturesSpinnerData::where('id' , $id)->update([
      'name' => $request->name[$i],
      'id_feature' => $request->id_feature,
      'id_feature_spinner_data' => 0,
   ]);
  }
  session(['flash_Message' => 'تم التعديل بنجاح']);
      return redirect('/adminpanal/featuresSpinnerData/'.$request->id_feature);
  }


  public function destroy( $id , FeaturesSpinnerData $FeaturesSpinnerData){


   $FeaturesSpinnerData->where('id',$id)->delete();

  session(['flash_Message' => 'Success Delete FeaturesSpinnerData']);
     return  Redirect::back();

  }

}
