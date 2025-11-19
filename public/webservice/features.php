<?php
 header ('Content-Type: text/html; charset=UTF-8'); 
  echo '<meta http-equiv="Content-type" content="text/html; charset=UTF-8" />'; 
 function selectAllFeaturesByIdSecond($id_second_service){
     //  $dir =  dirname(dirname(__FILE__));
       $fullGeneralPath = "models/General.php";
       $fullSelectPath = "models/Select.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $selectFeaturess = new Select("features");
       $selectedFeaturess = $selectFeaturess->getFeaturesDataById($id_second_service);

 $json_arr=array();
while($row=mysqli_fetch_assoc($selectedFeaturess)){
    $json_arr[]=$row;
}


    return json_encode($json_arr,JSON_UNESCAPED_UNICODE);
	
    
   }

   if($_GET['id_second_service']!=''){
echo selectAllFeaturesByIdSecond($_GET['id_second_service']);
   }
  
?>
