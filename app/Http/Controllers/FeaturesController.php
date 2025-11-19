<?php

namespace App\Http\Controllers;
use App\Features;
use App\FeatureService;
use Illuminate\Http\Request;
use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use Session;

class FeaturesController extends Controller
{
    public function index(){

        $allService=Features::orderBy("created_at","ASC")->get();

        return view('admin.features.index',compact('allService'));

    }
    public function show($id_second_service)
    {
        $allService=FeatureService::where('id_second_service',$id_second_service)->orderBy("id_feature","DESC")->get();

        return view('admin.features.index',compact('allService','id_second_service'));

    }
    public function create($id_second_service)
    {

        return view('admin.features.add',compact('id_second_service'));
    }


    public function createExist($id_second_service , Request $request)
    {
//  dd($request->id_feature);
        FeatureService::create([
            'id_feature' =>  $request->id_feature,
            'id_second_service' => $request->id_second_service,
        ]);

        session(['flash_Message' => 'تم اضافه خاصيه للخدمه الفرعيه بنجاح ']);
        return redirect('/adminpanal/features/'.$request->id_second_service);
    }

    public function store(Request $request  ,  Features $Features)
    {
        $id_get=0;
        for ($i=0; $i < count($request->input('name')) ; $i++) {

            $Features->create([
                'name' => $request->name[$i],
                'hint' => $request->hint[$i],
                'kind' => $request->kind[$i],
                'id_second_service' => $request->id_second_service,

            ]);
            $id_get=$Features->orderBy('id', 'desc')->first();
            if( $id_get !== null || !empty($id_get)){
                $feature_id=$id_get->id ;
            }else{
                $feature_id=1;
            }
            FeatureService::create([
                'id_feature' => $feature_id,
                'id_second_service' => $request->id_second_service,
            ]);

        }
        session(['flash_Message' => 'تم اضافه خاصيه للخدمه الفرعيه بنجاح ']);
        return redirect('/adminpanal/features/'.$request->id_second_service);
    }



    public function edit($id){
        $Features = Features::find($id);
        return view('admin.features.edit',compact('Features'));
    }



    public function update($id,Request $request)
    {
        for ($i=0; $i < count($request->input('name')) ; $i++) {
            $Featuresupdated=Features::where('id' , $id)->update([

                'name' => $request->name[$i],
                'hint' => $request->hint[$i],
                'kind' => $request->kind[$i],
                'id_second_service' => $request->id_second_service,
            ]);
        }
        session(['flash_Message' => 'تم تعديل خاصيه الخدمه الفرعيه بنجاح']);
        return redirect('/adminpanal/features/'.$request->id_second_service);
    }


    public function destroy( $id , Features $Features){


        $Features->where('id',$id)->delete();

        session(['flash_Message' => 'Success Delete Features']);
        return  Redirect::back();

    }

}
