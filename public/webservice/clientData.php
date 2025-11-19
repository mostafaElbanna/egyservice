<?php
 header ('Content-Type: text/html; charset=UTF-8'); 
  echo '<meta http-equiv="Content-type" content="text/html; charset=UTF-8" />'; 
 function selectUserDataByUuid($uuid){
     //  $dir =  dirname(dirname(__FILE__));
       $fullGeneralPath = "models/General.php";
       $fullSelectPath = "models/Select.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $selectUserData = new Select("user");
       $selectedUserData = $selectUserData-> getUserDataBySSN($uuid);

 $json_arr=array();
while($row=mysqli_fetch_assoc($selectedUserData)){
    $json_arr[]=$row;
}


    return json_encode($json_arr,JSON_UNESCAPED_UNICODE);
	
    
   }

   if($_GET['uuid']!=''){
echo selectUserDataByUuid($_GET['uuid']);
   }
  
?>