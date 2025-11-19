<?php
function getSetting($settingname='sitename'){

return \App\SiteSetting::where('namesetting',$settingname)->get()[0]->value;


}
 function checkIfImageExist($imagename ,$pathImage='/public/images/',$url='/images/')
 {
   if($imagename !=''){
   $path= base_path().$pathImage.$imagename ;

     if (file_exists($path)) {
     return Request::root().$url.$imagename;
     }
   }

else
    return getSetting('no_image');

 }
 function uploudImage($request ,$path='/public/images/' ,$width='500' ,$hieght='362' ,$deleteFileWithName='' )
 {
   if ($deleteFileWithName !='') {
     deleteImage(base_path().$path.'/'.$deleteFileWithName);
   }
   $dim=getimagesize($request);

   $filename = $request->getClientOriginalName();
   $request->move(

   base_path().$path, $filename
 );
 if ($width=='500' && $hieght='362') {
   $thumbpath=base_path().'/public/thumb/';
   $thumbpathName=$thumbpath.$filename;
  \Intervention\Image\Facades\Image::make(base_path().$path.'/'. $filename)->resize('500' ,'362')->save($thumbpathName ,100);
  if ($deleteFileWithName !='') {
    deleteImage($thumbpath.$deleteFileWithName);
  }
 }

 return $filename;
 }
  function deleteImage($deleteFileWithName)
 {
   if (file_exists($deleteFileWithName)) {
    \Illuminate\Support\Facades\File::delete($deleteFileWithName);
   }

 }

 function unreadMessage()
 {
   if ( Auth::user()->admin==1) {
  return \App\Notification::where('type',1)->where('seen' , 0)->orderBy('createdAt', 'desc')->get();
   }
   elseif (Auth::user()->admin==2) {
    return \App\Notification::where('type',0)->where('seen' , 0)->orderBy('createdAt', 'desc')->get();
   }

 }
 function countunreadMessage()
 {
   if ( Auth::user()->admin==1) {
  return \App\Notification::where('type',1)->where('seen' , 0)->count();
   }
   elseif (Auth::user()->admin==2) {
    return \App\Notification::where('type',0)->where('seen' , 0)->count();
   }

 }

 function countulocation($latitud,$longitud)
 {

  return \App\Notification::where('latitud',$latitud)->where('longitud' , $longitud)->count();


 }
function clientNmaeWithssn($ssn)
 {

  $arr=\App\Clints::where('ssn',$ssn)->select('name')->get();

return $arr[0]['name'];
 }
 function maping()
 {
  $maping=\App\Notification::select('latitud' ,'longitud' ,'ssn_accident')->get();


return $maping;
 }
function  newchart(){
   $created_at=\App\Notification::select(DB::raw('COUNT(*) as counting , month'))->where('year' , date('Y'))->groupBy('month')->orderBy('month' ,'asc')->get()->toArray();
$array=[];
if (isset($created_at[0]['month'])) {
  for ($i=1; $i <$created_at[0]['month'] ; $i++) {
  $array[]=0;
  }
}
  $new=array_merge($array ,$created_at);
  // dd($new);
  return $new;
 }
 function countUser()
 {
  return \App\Clients::all()->count();
 }
 function countOrder()
 {
  return \App\Oreders::all()->count();
 }
 function countMainService()
 {
  return \App\MainService::all()->count();
 }
 function countSecondService()
 {
  return \App\SecondService::all()->count();
 }
 function countMessage()
 {
    if ( Auth::user()->admin==1) {
  return \App\Notification::where('type',1)->count();
   }
   elseif (Auth::user()->admin==2) {
    return \App\Notification::where('type',0)->count();
   }
   else{
      return \App\Notification::all()->count();
   }

 }
function kind(){
$array=[
'spinner','button','text'

];
return $array;


}
function orderStatus(){
$array=[
'تحت التنفيذ','تم التنفيذ','مرفوض'

];
return $array;


}
 function contact()
{
  $array=[
  '1'=>'شكر وأعجاب',
    '2'=>'مشكله',
      '3'=>'أقتراحات',
        '4'=>'أستفصارات'

  ];
  return $array;


}
function featuresAll(){
$arr=\App\Features::all();
$array=[];
foreach ($arr as  $value) {
$array[$value['id']]=$value['name'];
}
return $array;

}

function featuresWithSpinner(){
$arr=\App\Features::where('kind',0)->get();
$array=[];
foreach ($arr as  $value) {
$array[$value['id']]=$value['name'];
}
return $arr;

}
function featuresWithSpinnerData(){
$arr=\App\FeaturesSpinnerData::where('id_feature_spinner_data',0)->get();
$array=[];
foreach ($arr as  $value) {
$array[$value['id']]=$value['name'];
}
return $array;

}
function featuresWithSpinnerDataByID($id){
$arr=\App\FeaturesSpinnerData::where('id_feature',$id)->where('id_feature_spinner_data',0)->select('name')->get();
$array=[];
foreach ($arr as  $value) {
$array[$value['name']]=$value['name'];
}
//$array=array_unshift($array,"الكل");
$a2=array("الكل"=>"الكل");
$array=array_merge($a2,$array);
return $array;

}
function get_FeatureSpinnerDataName($id){
$arr=\App\FeaturesSpinnerData::where('id',$id)->select('name')->get();


return $arr[0]['name'];

}
function main_service(){
$arr=\App\MainService::all();
$array=[];
foreach ($arr as  $value) {
$array[$value['id']]=$value['name'];
}
$a2=array("الكل"=>"الكل");
$array=$a2+$array;
return $array;

}
function second_service(){
$arr=\App\SecondService::all();
$array=[];
foreach ($arr as  $value) {
$array[$value['id']]=$value['name'];
}
return $array;

}

function getIDFeature($id)
 {

  $arr=\App\FeaturesSpinnerData::where('id',$id)->select('id_feature')->get();

return $arr[0]['id_feature'];
 }
function getSecondById($id){
$arr=\App\SecondService::where('id',$id)->select('name')->get();

return $arr[0]['name'];

}
function getIdSecondByIdFeatures($id){
$arr=\App\Features::where('id',$id)->select('id_second_service')->get();

return $arr[0]['id_second_service'];

}
function getIdMainByIdSecond($id){
$arr=\App\SecondService::where('id',$id)->select('id_main_service')->get();

return $arr[0]['id_main_service'];

}
function getMainById($id){
$arr=\App\MainService::where('id',$id)->select('name')->get();

return $arr[0]['name'];

}
function getFeatureById($id){
$arr=\App\Features::where('id',$id)->select('name')->get();

return $arr[0]['name'];

}
function getFood($id){
$arr=\App\Food::where('id',$id)->get();

return $arr;

}
function get_user($id){
$arr=\App\User::where('id',$id)->select('name')->get();


return $arr[0]['name'];

}
function getUser($id){
$arr=\App\User::where('id',$id)->select('admin')->get();


return  $arr[0]['admin'];

}
function getSpecial(){
$arr=\App\Food::where('food_type',0)->where('food_status',0)->get();

return $arr;

}
function food_status(){
$array=[
'available' ,'not available'

];
return $array;


}


function bu_place(){
$array=[
'الجيزه','القاهره','مدينه نصر','بنها','المحله','طنطا','المنصوره'

];

  return $array;

}

function roomnumber()
{
  $array=[];
  for ($i=2; $i <41 ; $i++) {
  $array[$i]=$i;
  }
  return $array;
}


function settingActive($array ,$class="active")
{
  if (!empty($array)) {
    $seg_array=[];
    foreach ($array as $key => $url) {
  if (Request::segment($key+1) == $url) {
$seg_array[]=$url;
  }
    }
if (count($seg_array) == count(Request::segments())) {
  if (isset($seg_array[0])) {
return $class;
  }

}
  }

}

function offer_pages()
{
return \App\Offer::orderBy('id', 'desc')->take(2)->get();
}

function CountOffer()
{
return \App\Offer::all()->count();
}



function countAlluntill()
{
return \App\Oreders::where('status',0)->count();
}
function countAllsent()
{
return \App\Oreders::where('status',1)->count();
}
function countAllnotsent()
{
return \App\Oreders::where('status',2)->count();
}
 ?>
