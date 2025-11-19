<?php
 header ('Content-Type: text/html; charset=UTF-8'); 
  echo '<meta http-equiv="Content-type" content="text/html; charset=UTF-8" />'; 
 function selectAllMainService(){
     //  $dir =  dirname(dirname(__FILE__));
       $fullGeneralPath = "models/General.php";
       $fullSelectPath = "models/Select.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $selectMainServices = new Select("main_service");
       $selectedMainServices = $selectMainServices->getAllData();

 $json_arr=array();
while($row=mysqli_fetch_assoc($selectedMainServices)){
    $json_arr[]=$row;
}


    return json_encode($json_arr,JSON_UNESCAPED_UNICODE);
	
    
   }

   
  echo selectAllMainService();
?>
