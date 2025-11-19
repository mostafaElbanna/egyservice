<?php
 header ('Content-Type: text/html; charset=UTF-8'); 
  echo '<meta http-equiv="Content-type" content="text/html; charset=UTF-8" />'; 
 function selectAllOrdersByUserId($user_id){
     //  $dir =  dirname(dirname(__FILE__));
       $fullGeneralPath = "models/General.php";
       $fullSelectPath = "models/Select.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $selectOrderDatas = new Select("orders");
       $selectedOrderDatas = $selectOrderDatas->getOrderDataByUserId($user_id);

 $json_arr=array();
while($row=mysqli_fetch_assoc($selectedOrderDatas)){
    $json_arr[]=$row;
}


    return json_encode($json_arr,JSON_UNESCAPED_UNICODE);
	
    
   }
#check user found......
function CheckUserFound($uuid)
{
    $fullGeneralPath = "models/General.php";
    $fullSelectPath = "models/Select.php";

    require_once $fullGeneralPath;
    require_once $fullSelectPath;

    $selectUsers = new Select("user");
    $selectedUsers = $selectUsers->getUserDataBySSN($uuid);
    if(mysqli_num_rows($selectedUsers)>0){
          while($row = $selectedUsers->fetch_assoc()) {
         return $row['id'];
    }
    
    }
    else{
        return false;
    }
}
 

   if($_GET['uuid']!=''){
       $userId=CheckUserFound($_GET['uuid']);
echo selectAllOrdersByUserId($userId);
   }
  
?>
