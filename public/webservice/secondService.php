<?php
 header ('Content-Type: text/html; charset=UTF-8'); 
  echo '<meta http-equiv="Content-type" content="text/html; charset=UTF-8" />'; 
 function selectAllSecondServiceByIdMain($id_main_service){
     //  $dir =  dirname(dirname(__FILE__));
       $fullGeneralPath = "models/General.php";
       $fullSelectPath = "models/Select.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $selectSecondServices = new Select("second_service");
       $selectedSecondServices = $selectSecondServices->getSecondServiceDataById($id_main_service);

 $json_arr=array();
while($row=mysqli_fetch_assoc($selectedSecondServices)){
    $json_arr[]=$row;
}


    return json_encode($json_arr,JSON_UNESCAPED_UNICODE);
	
    
   }

   if($_GET['id_main_service']!=''){
echo selectAllSecondServiceByIdMain($_GET['id_main_service']);
   }
  
?>
