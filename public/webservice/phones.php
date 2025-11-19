
<?php
#insert an Phone data ..
   if (isset($_POST['user_id'])) {
      #Phone.................
      
         $name=$_POST['names'];
print_r($name);
         $content=$_POST['numbers'];
print_r($content);
         $user_id=CheckUserFound($_POST['user_id']);
         $addedPhone=0;
        for ($i=0; $i < count($content) ; $i++) {
            if(CheckUserFoundPhones($user_id ,$content[$i]) ==false){
   $data['user_id'] =$user_id;
       $data['name'] =$name[$i];
       $data['phone'] = $content[$i];
 if($data['name']!='' &&  $data['phone']!=''){
            $addedPhone = insertIntoPhone($data);
       }
    
            }
   
         }

       if ($addedPhone == 1) {
         echo '{"sucess":true}';
      }else{
           echo '{"sucess":false}';
      }
   }
   
    function insertIntoPhone($data){
     //  $dir =  dirname(dirname(__FILE__));
     $fullGeneralPath = "models/General.php";
       $fullSelectPath = "models/Insert.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $insertPhone = new Insert($data , "phones");
       $insertedPhone = $insertPhone->addData();
       return $insertedPhone;
   }





#check user found......
function CheckUserFoundPhones($user_id ,$phone)
{
    $fullGeneralPath = "models/General.php";
    $fullSelectPath = "models/Select.php";

    require_once $fullGeneralPath;
    require_once $fullSelectPath;

    $selectUsers = new Select("phones");
    $selectedUsers = $selectUsers->getUsersPhones($user_id,$phone);
    if(mysqli_num_rows($selectedUsers)>0){
        return true;
    }
    else{
        return false;
    }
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
       while($row=mysqli_fetch_assoc($selectedUsers)){
   return $user_id=$row['id'];
}
    }
    else{
        return false;
    }
}

?>
