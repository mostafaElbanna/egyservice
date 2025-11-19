<?php
 header ('Content-Type: text/html; charset=UTF-8'); 
  echo '<meta http-equiv="Content-type" content="text/html; charset=UTF-8" />'; 
 function selectAllFeatureSpinnerDataByIdFeature($id_feature){
     //  $dir =  dirname(dirname(__FILE__));
       $fullGeneralPath = "models/General.php";
       $fullSelectPath = "models/Select.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $selectFeatureSpinnerDatas = new Select("features_spinner_data");
       $selectedFeatureSpinnerDatas = $selectFeatureSpinnerDatas->getFeatureSpinnerDataDataById($id_feature);

 $json_arr=array();
while($row=mysqli_fetch_assoc($selectedFeatureSpinnerDatas)){
    $json_arr[]=$row;
}


    return json_encode($json_arr,JSON_UNESCAPED_UNICODE);
	
    
   }

   if($_GET['id_feature']!=''){
echo selectAllFeatureSpinnerDataByIdFeature($_GET['id_feature']);
   }
  
?>
