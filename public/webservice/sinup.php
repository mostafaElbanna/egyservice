<?php

#insert an Client data ..
if (isset($_GET['name'])) {

    $data['name'] = $_GET['name'];
    $data['uuid'] = $_GET['uuid'];
    $data['ssn'] =$_GET['ssn'];
    $data['phone'] = $_GET['phone'];
    $data['address'] = $_GET['address'];
    if(CheckUserFound($data['uuid'])==true){
        $deletedClient=deleteDataOfOneClient($data['uuid']);
        $addedClient = insertIntoClient($data);
    }
    else{
        $addedClient = insertIntoClient($data);
    }



    if ($addedClient == 1) {
        echo '{"sucess":true}';
    }else{
        echo '{"sucess":false}';
    }
}
function insertIntoClient($data){
    //  $dir =  dirname(dirname(__FILE__));
    $fullGeneralPath = "models/General.php";
    $fullSelectPath = "models/Insert.php";

    require_once $fullGeneralPath;
    require_once $fullSelectPath;

    $insertClient = new Insert($data , "user");
    $insertedClient = $insertClient->addData();
    return $insertedClient;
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
        return true;
    }
    else{
        return false;
    }
}

#delete user if found...
function deleteDataOfOneClient($uuid){

    $fullGeneralPath = "models/General.php";
    $fullSelectPath = "models/Delete.php";

    require_once $fullGeneralPath;
    require_once $fullSelectPath;

    $deleteClient = new Delete("user", "WHERE `uuid` = $uuid");
    $deletedClient = $deleteClient->deleteData();
    return $deletedClient;
}
?>