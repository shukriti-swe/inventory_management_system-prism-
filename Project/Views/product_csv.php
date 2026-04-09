<?php  

//connect to the database 
// $connect = mysql_connect("localhost","username","password"); 
// mysql_select_db("mydatabase",$connect); //select the table 
// 

// $jsonarray = array();
// require_once( '../Controllers/product_assign_controller.php' );

$item1 = array();

 // online
    define("DB_HOST", "3rdeye.prangroup.com");
    // define("DB_HOST", "172.17.4.154");
    define("DB_USER", "root");
    define("DB_PASSWORD", "1qaz21`");
    define("DB_DATABASE", "db_inventory_mngt");
    $connect=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('Database Not Connect');



// define("DB_HOST", "localhost");
// define("DB_USER", "root");
// define("DB_PASSWORD", "209567");
// define("DB_DATABASE", "db_inventory_mngt");
// $connect=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('Database Not Connect');

// $assign_cntrl = new assign_controller();


    function problemSolve_PointDist($ticketcode, $prblmid, $responsible, $connect){
		
		$query = "INSERT INTO `tkt_prblm_set` (`ticket`,`prblmid`,`setby`,`status`,`responsible`) 
					VALUES('$ticketcode','$prblmid','$responsible','Done','$responsible') 
					ON DUPLICATE KEY UPDATE `ticket`=IF(`status` = 'Done', `ticket`,'$ticketcode'), 
					`prblmid`=IF(`status` = 'Done', `prblmid`,'$prblmid'), 
					`responsible`=IF(`status` = 'Done', `setby`,'$responsible'), 
					`status` = IF(`status` = 'Done', `status`,'Done') ";

		echo $query;

		echo "<br><br>";

		$execute = mysqli_query($connect, $query);

		if($execute){

			$query1 = "INSERT INTO `tkt_point_table` (`staffid`,`purpose`,`tktcode`,`prbid`,`point`) 
					VALUES('$responsible','Solve','$ticketcode','$prblmid',(SELECT IF ((`srvc_weight`/`weighPtpoint`) IS NULL, 0,(`srvc_weight`/`weighPtpoint`)) AS 'point' FROM `tkt_prb_cost` WHERE `id` = '$prblmid')) ";
			$execute1 = mysqli_query($connect, $query1);

			// $this->db->close($this->db->connect());

			return true;
		}
		else{
			return false;
		}


	}



    $query = " SELECT t1.*, t2.createdat, t3.porblem, t3.srvc_weight FROM tkt_prblm_set t1 
				INNER JOIN tkt_create t2 ON t2.ticketcode = t1.ticket
				INNER JOIN tkt_prb_cost t3 ON t3.id = t1.prblmid
				WHERE DATE(t2.createdat) > '2018-03-10' AND t2.status = 'C'  AND t1.status = 'Not Done' ";

	$executesss = mysqli_query($connect, $query);

	if($executesss){
		if(mysqli_num_rows($executesss)>0)
		{
			while($fetch_data = mysqli_fetch_array($executesss,MYSQLI_ASSOC)){
      			
				problemSolve_PointDist($fetch_data['ticket'],$fetch_data['prblmid'],$fetch_data['setby'], $connect);
			}
		}
	}

$status = 1;
$user = "Default";
if (@$_FILES[csv][size] > 0) { 

    //get the csv file 
    $file = @$_FILES[csv][tmp_name]; 
    $handle = fopen($file,"r"); 
    $c = 1;

	$file = fopen($file,"r");
	
	while(! feof($file))
	{


	    $data = (fgetcsv($file));
	    // print_r($data);
	    // $data = (fgetcsv($file));
	  
	    // echo "<pre>";
	    // echo "<br>";
	   //  $staffid = $data[1];
	   //  // echo "<br>";
	   //  $staffname = $data[2];
	   //  // echo "<br>";
	   //  $building = $data[4];
	   //  // echo "<br>";
	   //  $location = $data[6];
	   //  // echo "<br>";
	   //  $pdtcode = $data[7];
	   //  // echo "<br>";
	   //  $serial = $data[8];
	   //  // echo "<br>";
	   //  $category = $data[9];
	   //  // echo "<br>";
	   //  $qty = $data[11];
	   //  // echo "<br>";
	   //  $assigntime = $data[12];
	  	// $assigntime = date("Y-m-d H:i:s", strtotime($assigntime));
	   //  // echo "<br>";
	   //  $remarks = "";
	   //  // echo "<br>";
	   //  $assignby = $data[14];
	   //  // echo "<br>";
	   //  $assignbyname = $data[15];
	    // echo "<br>";
	    // echo "<br>";

		
		// $mm = date("m", strtotime($purchasedate));
		// $yy = date("y", strtotime($purchasedate));
		// $mmyy = $mm.$yy;

	    // $insBuilding = mysqli_query($connect, "INSERT INTO `inv_ls_building` (`location`,`building`,`status`,`added_by`)
	    // VALUES('$location','$building','1','$assignby') 
	    // ON DUPLICATE KEY UPDATE `location`='$location',`building`='$building',`status`='1',`added_by`='$assignby'");
	    // echo "INSERT INTO `inv_ls_building` (`location`,`building`,`status`,`added_by`)
	    // VALUES('$location','$building','1','$assignby') 
	    // ON DUPLICATE KEY UPDATE `location`='$location',`building`='$building',`status`='1',`added_by`='$assignby';";
	    // echo "<br>";
	    //echo "Affected rows: $c" . mysqli_affected_rows($connect); 
	    // $updatestaff = mysqli_query($connect, "UPDATE `inv_staff_info` 
	    // 	SET `building` = (SELECT `id` from `inv_ls_building` WHERE `building` = '$building' AND `location` = '$location') WHERE `id` = '$staffid' ");
	   
	    // $a = 0;
	    // $check = mysqli_affected_rows($connect);
	    // if($check < 1){
	    // 	$staffid1 = "0".$staffid;
	    // 	$updatestaff = mysqli_query($connect, "UPDATE `inv_staff_info` 
	    // 	SET `building` = (SELECT `id` from `inv_ls_building` WHERE `building` = '$building' AND `location` = '$location') WHERE `id` = '$staffid1' ");
	    // 	$a = mysqli_affected_rows($connect);
	    // 	echo "<br>";
	    //  	echo "UPDATE `inv_staff_info` 
	    // 	SET `building` = (SELECT `id` from `inv_ls_building` WHERE `building` = '$building' AND `location` = '$location') WHERE `id` = '$staffid1'; <br> ";
	    // }else{
	    // 	 echo "<br>";
	    //  	echo "UPDATE `inv_staff_info` 
	    // 	SET `building` = (SELECT `id` from `inv_ls_building` WHERE `building` = '$building' AND `location` = '$location') WHERE `id` = '$staffid'; <br> ";
	    // 	$a = 1;
	    // }
	    
	    // echo "Affected rows: $c ---- >" . $a; 


	     
	    // echo "INSERT INTO `inv_p_pdt_alloc` (`alloc_to`,`staff_id`,`dept`,`company`,`building`,`location`,`pdt_code`,`qty`,`remarks`,`allocated_by`,`allocated_by_id`) 
	    // 	VALUES('to_staff','$staffid',
	    // 			(SELECT `dept` from `inv_staff_info` WHERE `id` = '$staffid'),
	    // 			(SELECT `company` from `inv_staff_info` WHERE `id` = '$staffid'),
	    // 			(SELECT `building` from `inv_staff_info` WHERE `id` = '$staffid'),
	    // 			(SELECT `location` from `inv_staff_info` WHERE `id` = '$staffid'),'$pdtcode','$qty','$remarks',
	    // 			'$assignbyname','$assignby')
	    // 			ON DUPLICATE KEY UPDATE 
					// `alloc_to`='to_staff',
					// `staff_id`='$staffid',
					// `dept`=(SELECT `dept` from `inv_staff_info` WHERE `id` = '$staffid'),
					// `company`=(SELECT `company` from `inv_staff_info` WHERE `id` = '$staffid'),
					// `building`=(SELECT `building` from `inv_staff_info` WHERE `id` = '$staffid'),
					// `location`=(SELECT `location` from `inv_staff_info` WHERE `id` = '$staffid'),
					// `pdt_code`='$pdtcode',
					// `qty`='1',
					// `remarks`='',
					// `allocated_by`='$assignbyname',
					// `allocated_by_id`='$assignby'";
	 
	  //   $assignpdt = mysqli_query($connect, "INSERT INTO `inv_p_pdt_alloc` (`alloc_to`,`staff_id`,`dept`,`company`,`building`,`location`,`pdt_code`,`qty`,`remarks`,`allocated_by`,`allocated_by_id`) 
	  //   	VALUES('to_staff','$staffid',
	  //   			(SELECT `dept` from `inv_staff_info` WHERE `id` = '$staffid'),
	  //   			(SELECT `company` from `inv_staff_info` WHERE `id` = '$staffid'),
	  //   			(SELECT `building` from `inv_staff_info` WHERE `id` = '$staffid'),
	  //   			(SELECT `location` from `inv_staff_info` WHERE `id` = '$staffid'),'$pdtcode','$qty','$remarks',
	  //   			'$assignbyname','$assignby')
	  //   			ON DUPLICATE KEY UPDATE 
			// 		`alloc_to`='to_staff',
			// 		`staff_id`='$staffid',
			// 		`dept`=(SELECT `dept` from `inv_staff_info` WHERE `id` = '$staffid'),
			// 		`company`=(SELECT `company` from `inv_staff_info` WHERE `id` = '$staffid'),
			// 		`building`=(SELECT `building` from `inv_staff_info` WHERE `id` = '$staffid'),
			// 		`location`=(SELECT `location` from `inv_staff_info` WHERE `id` = '$staffid'),
			// 		`pdt_code`='$pdtcode',
			// 		`qty`='1',
			// 		`remarks`='',
			// 		`allocated_by`='$assignbyname',
			// 		`allocated_by_id`='$assignby'");	
		

			// if($assignpdt){
			// 	$updatestck = mysqli_query($connect, "UPDATE `inv_p_stock` SET `assign_qty` = $qty, `qty`= `qty`-$qty WHERE `pdt_id`='$pdt_code' ");

			// 	if($updatestck){
					
			// 		echo "true";
			// 	}
			// 	else{
			// 		// echo "UPDATE `inv_p_stock` SET `assign_qty` = $qty, `qty`= `qty`-$qty WHERE `pdt_id`='$pdt_code' ";
			// 		$assignpdt = mysqli_query($connect, "DELETE FROM `inv_p_pdt_alloc` WHERE `staff_id` = '$staff_id' AND `pdt_id`='$pdt_code' ");	
			// 		echo "false";
			// 	}
			// } else {
			// 	echo "<br>";
			// 	echo "INSERT INTO `inv_p_pdt_alloc` (`alloc_to`,`staff_id`,`dept`,`company`,`building`,`location`,`pdt_code`,`qty`,`remarks`,`allocated_by`,`allocated_by_id`) 
	  //   	VALUES('to_staff','$staffid',
	  //   			(SELECT `dept` from `inv_staff_info` WHERE `id` = '$staffid'),
	  //   			(SELECT `company` from `inv_staff_info` WHERE `id` = '$staffid'),
	  //   			(SELECT `building` from `inv_staff_info` WHERE `id` = '$staffid'),
	  //   			(SELECT `location` from `inv_staff_info` WHERE `id` = '$staffid'),'$pdtcode','$qty','$remarks',
	  //   			'$assignbyname','$assignby')
	  //   			ON DUPLICATE KEY UPDATE 
			// 		`alloc_to`='to_staff',
			// 		`staff_id`='$staffid',
			// 		`dept`=(SELECT `dept` from `inv_staff_info` WHERE `id` = '$staffid'),
			// 		`company`=(SELECT `company` from `inv_staff_info` WHERE `id` = '$staffid'),
			// 		`building`=(SELECT `building` from `inv_staff_info` WHERE `id` = '$staffid'),
			// 		`location`=(SELECT `location` from `inv_staff_info` WHERE `id` = '$staffid'),
			// 		`pdt_code`='$pdtcode',
			// 		`qty`='1',
			// 		`remarks`='',
			// 		`allocated_by`='$assignbyname',
			// 		`allocated_by_id`='$assignby'";
			// 	// echo "false";
			//    return false;
			// }
			//    $c++;
	    // print_r($data);

// echo $c;
	    $catgory = '4'; //Desktop 
	    $old_id = trim($data[0]);
	    $id_pref = explode("-", $old_id);
	    $only_id = $id_pref[1]; 
		
		if(strlen($only_id) == 3){
			$only_id = "0".$only_id;
		}
		else if(strlen($only_id) == 2){
			$only_id = "00".$only_id;
		}
		else if(strlen($only_id) == 1){
			$only_id = "000".$only_id;
		}
		else{
			$only_id = $only_id;
		}
		echo $only_id;
		echo "------";
	    
		$purchasedate = trim($data[1]);
		// $originalDate = $purchasedate;
		$newDate = date("Y-m-d H:i:s", strtotime($purchasedate));
		$mm = date("m", strtotime($purchasedate));
		$yy = date("y", strtotime($purchasedate));
		$mmyy = $mm.$yy;

		echo $newDate;
		echo "------";

		// $newid = "COM-".$mmyy."-".$only_id;
		// $newid = "MON-".$mmyy."-".$only_id;
		$newid = "LAP-".$mmyy."-".$only_id;

		echo $newid;
		echo "------";

		$brandmodel = trim($data[4]);
		$brandmodel  = explode("#", $brandmodel);
		$brandid = $brandmodel[0];

		echo $brandid;
		echo "------";

		$model = $brandmodel[1];
		
		echo $model;
		echo "------";

		$supplier = trim($data[2]);
		
		echo $supplier;
		echo "------";

		// $slno = "sl-".$newid;
		$slno = trim($data[3]);
		
		echo $slno;
		echo "------";

		// $rate = 0;
		$rate = trim($data[5]);
		
		echo $rate;
		echo "------";

		$qty = 1;
		
		echo $qty;
		echo "------";

		$total = ($rate * $qty);
		
		echo $total;
		echo "------";

		$spec = trim($data[6]);
		
		echo $spec;
		echo "------";

		echo "<br>";

		// // $brandid = ;
		// $av = str_replace('\\', '', trim($data[6]));
		// $brandjson = json_decode($av, true);
		// foreach($brandjson as $value){
		// 	if($value["item"] == "Monitor"){
		// 		$brandid = $value["value"];
		// 	}
  //          // echo $pdtcode = $code_qty["pdtcode"];
  //       }
		// echo $brandid;
		// echo "------";
		
		echo "<br>";

		$query = "INSERT INTO `inv_p_pdt_info` (`id`,`serialno`,`cat_id`,`brand`,`modelno`,`spec`,`warranty`,`recived_date`,`added_by`,`added_byid`) VALUES('$newid','$slno','$catgory',(SELECT id from inv_p_brand_info WHERE id = '$brandid'),'$model','$spec','$newDate','$newDate','Default','209567')
			ON DUPLICATE KEY UPDATE `serialno`='$slno',`cat_id`='$catgory',`brand`=(SELECT id from inv_p_brand_info WHERE id = '$brandid'),`modelno`='$model',`spec`='$spec',`warranty`='$newDate',`recived_date`='$newDate',`added_by`='Default',`added_byid`='209567'";
		echo $query;
		$insPDT = mysqli_query($connect,$query);

		if($insPDT){
			 echo "Affected rows: $newid" . mysqli_affected_rows($connect);
			$insPDTS = mysqli_query($connect, "INSERT INTO `inv_p_stock` (`pdt_id`,`qty`,`assign_qty`) VALUES('$newid','$qty','0') 
				ON DUPLICATE KEY UPDATE `pdt_id`='$newid',`qty`='$qty',`assign_qty`='0'");
// 		echo "<br>";
// echo "INSERT INTO `inv_p_stock` (`pdt_id`,`qty`,`assign_qty`) VALUES('$newid','$qty','0')";
// echo "<br>";
// echo ;
			if($insPDTS){
				echo "Affected rows: $newid" . mysqli_affected_rows($connect);
				$insPurchase = mysqli_query($connect, "INSERT INTO `inv_p_pdt_purchase` (`purchase_date`,`pdt_id`,`sup_id`,`qty`,`unit_price`,`t_ammount`,`remarks`,`added_by`) 
					VALUES('$purchasedate','$newid',(SELECT `id` FROM `inv_supplier` WHERE `name` LIKE '$supplier%'),'$qty','$rate','$total','','Default')
					ON DUPLICATE KEY UPDATE `purchase_date`='$purchasedate',`pdt_id`='$newid',`sup_id`=(SELECT `id` FROM `inv_supplier` WHERE `name` LIKE '$supplier%'),`qty`='$qty',`unit_price`='$rate',`t_ammount`='$total',`remarks`='',`added_by`='Default'");
				if($insPurchase){
					echo "Affected rows: $newid # $supplier". mysqli_affected_rows($connect);
					// return "true#".$slno."#".$pdt_id;
					// return true;
				}
				else{
					echo "Not Affected rows: $newid # $supplier". mysqli_affected_rows($connect);
				}
			}
			else{
				echo "INSERT INTO `inv_p_pdt_purchase` (`purchase_date`,`pdt_id`,`sup_id`,`qty`,`unit_price`,`t_ammount`,`remarks`,`added_by`) 
					VALUES('$purchasedate','$newid',(SELECT `id` FROM `inv_supplier` WHERE `name` LIKE '$supplier%'),'$qty','$rate','$total','','Default')
					ON DUPLICATE KEY UPDATE `purchase_date`='$purchasedate',`pdt_id`='$newid',`sup_id`=(SELECT `id` FROM `inv_supplier` WHERE `name` LIKE '$supplier%'),`qty`='$qty',`unit_price`='$rate',`t_ammount`='$total',`remarks`='',`added_by`='Default'";
				echo "2jhasjsdNot Affected rows: $newid" . mysqli_affected_rows($connect);
			}
		} else {
			echo "Not Affected rows: $newid" . mysqli_affected_rows($connect);
		}

		echo "<br>";



	    // $c ++;



   //   $sup_id= make_supplier_id('inv_supplier','id','SUP-',7);
   //   echo $sup_id;
   //   $ifexits = mysqli_query($connect, "SELECT `id` FROM  `inv_supplier` WHERE `name`='$data[0]' ");
   //   if(mysqli_num_rows($ifexits)>0)
   //   {

   //   }else{
   //   	$insSup = mysqli_query($connect, "INSERT INTO `inv_supplier` (`id`,`name`,`cn_person`,`contact1`,`contact2`,`address`,`status`,`added_by`) VALUES('$sup_id','$data[0]','$data[1]','$data[3]','$data[4]','$data[2]','$status','$user')");
		 // echo "INSERT INTO `inv_supplier` (`id`,`name`,`cn_person`,`contact1`,`contact2`,`address`,`status`,`added_by`) VALUES('$sup_id','$data[0]','$data[1]','$data[3]','$data[4]','$data[2]','$status','$user')";
			
	  //     if($insSup){
	  //      	// echo "true";
	  //          // return true;
	  //          echo "Affected rows: $sup_id" . mysqli_affected_rows($connect);
	  //      } else {
	  //      	// echo "false";
	  //          // return false;
	  //      }
   //   }
	 


    // print json_encode(fgetcsv($file));
		
		// $con =  mysqli_query($connect, "INSERT INTO  `db_inventory_mngt`.`inv_p_brand_info`(`brand`)
		// 			VALUES('$data[0]') ON DUPLICATE KEY UPDATE `brand` = '$data[0]'");
  //       echo "Affected rows: $c" . mysqli_affected_rows($connect);
	}


fclose($file);

    //redirect 
    // header('Location: csv_to_mysql.php?success=1'); die; 

} 

?> 

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 
<html xmlns="http://www.w3.org/1999/xhtml"> 
<head> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" /> 
<title>Import a CSV File with PHP and MySQL</title> 
</head> 

<body> 

<?php if (!empty(@$_GET[success])) { echo "<b>Your file has been imported.</b><br><br>"; } //generic success notice ?> 

<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1"> 
  Choose your file: <br /> 
  <input name="csv" type="file" id="csv" /> 
  <input type="submit" name="Submit" value="Submit" /> 
</form> 

</body> 
</html> 