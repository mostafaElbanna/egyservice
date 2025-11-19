<?php
# add an client ..
   if (isset($_GET['name'])) {
       $data['id'] = "";
       $data['name'] = rtrim(ltrim(htmlentities($_GET['name'])));
       $data['email'] = rtrim(ltrim(htmlentities($_GET['link'])));
       $data['national_id'] = rtrim(ltrim(htmlentities($_GET['national_id'])));
       $data['mobile'] = rtrim(ltrim(htmlentities($_GET['mobile'])));
        $data['address'] = rtrim(ltrim(htmlentities($_GET['address'])));

       $addedClient = insertIntoClient($data);


       if ($addedClient == 1) {
        echo '{"sucess":true}';
       }else{
          echo '{"sucess":false}';
       }
   }

   # delete an client
   if (isset($_GET['id']) && is_numeric($_GET['id'])) {
       $Client_id = $_GET['id'];

       $deletedClient = deleteDataOfOneClient($Client_id);


       if ($deletedClient == 1) {
          echo '{"sucess":true}';
       }else{
            echo '{"sucess":false}';
       }
   }

   #update an Client data ..
   if (isset($_GET['id'])) {
       $Client_id = $_GET['id'];
       $deletedClient = deleteDataOfOneClient($Client_id);

       $data['id'] = $Client_id;
       $data['name'] = rtrim(ltrim(htmlentities($_GET['name'])));
       $data['email'] = rtrim(ltrim(htmlentities($_GET['link'])));
       $data['national_id'] = rtrim(ltrim(htmlentities($_GET['national_id'])));
       $data['mobile'] = rtrim(ltrim(htmlentities($_GET['mobile'])));
        $data['address'] = rtrim(ltrim(htmlentities($_GET['address'])));
       $addedClient = insertIntoClient($data);


       if ($addedClient == 1) {
         echo '{"sucess":true}';
      }else{
           echo '{"sucess":false}';
      }
   }


   function selectAllClient(){
       $dir =  dirname(dirname(__FILE__));
       $fullGeneralPath = $dir."/models/General.php";
       $fullSelectPath = $dir."/models/Select.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $selectClients = new Select("client");
       $selectedClients = $selectClients->getAllData();

       return $selectedClients;
   }

   function insertIntoClient($data){
       $dir =  dirname(dirname(__FILE__));
       $fullGeneralPath = $dir."/models/General.php";
       $fullSelectPath = $dir."/models/Insert.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $insertClient = new Insert($data , "client");
       $insertedClient = $insertClient->addData();
       return $insertedClient;
   }

   function deleteDataOfOneClient($Client_id){
       $dir =  dirname(dirname(__FILE__));
       $fullGeneralPath = $dir."/models/General.php";
       $fullSelectPath = $dir."/models/Delete.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $deleteClient = new Delete("client", "WHERE `id` = $Client_id");
       $deletedClient = $deleteClient->deleteData();
       return $deletedClient;
   }



 ?>
