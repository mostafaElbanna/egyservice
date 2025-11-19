<?php

 #insert an Order data ..
   if (isset($_GET['user_id'])) {
      #order.................
       $data['user_id'] = $_GET['user_id'];
       $data['id_second_service'] = $_GET['id_second_service'];
      $data['name'] = $_GET['name'];
       $data['ssn'] =$_GET['ssn'];
       $data['mobile1'] = $_GET['mobile1'];
       $data['mobile2'] = $_GET['mobile2'];
       $data['email'] = $_GET['email'];
       $data['address'] = $_GET['address'];
       $data['day'] =date('d');
       $data['month'] =date('m');
       $data['year'] = date('Y');
    $data['date']=date('Y-m-d');
      $Order_id = insertIntoOrder($data);
       #insert Order Data.......................... 
           $orderData['order_id']=$Order_id;
       $OrderData_id = insertIntoOrderData($orderData);

         #insert into feature data...... 
      
         $id_feature=$_GET['id_feature'];
         $content=$_GET['data'];
         $addedOrder=0;
        for ($i=0; $i < count($content) ; $i++) {
   $featureData['id_order_data']=$OrderData_id;
//echo $id_feature[$i] .'<br>';
    $featureData['id_feature']=$id_feature[$i];
   $featureData['data']=$content[$i];
//echo $content[$i] .'<br>';
       $addedOrder = insertIntoFeatureData($featureData);
         }

       if ($addedOrder == 1) {
         echo '{"sucess":true}';
      }else{
           echo '{"sucess":false}';
      }
   }
    function insertIntoOrder($data){
     $fullGeneralPath = "models/General.php";
       $fullSelectPath = "models/Insert.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $insertOrder = new Insert($data , "orders");
       $insertedOrder = $insertOrder->addDataAndGetLast();
  
       return $insertedOrder;
   }
  function insertIntoOrderData($orderData)
   {
      $fullGeneralPath = "models/General.php";
       $fullSelectPath = "models/Insert.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $insertOrderData = new Insert($orderData , "order_data");
       $insertedOrderData = $insertOrderData->addDataAndGetLast();
  
       return $insertedOrderData;
   }
    function insertIntoFeatureData($featureData){
     //  $dir =  dirname(dirname(__FILE__));
     $fullGeneralPath = "models/General.php";
       $fullSelectPath = "models/Insert.php";

       require_once $fullGeneralPath;
       require_once $fullSelectPath;

       $insertFeatureData = new Insert($featureData , "feature_data");
       $insertedFeatureData = $insertFeatureData->addData();
       return $insertedFeatureData;
   }
?>