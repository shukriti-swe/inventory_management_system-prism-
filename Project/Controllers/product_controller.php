<?php

class product_controller {
	public $db;

	function __construct() {
		require_once '../Controllers/Database/db_connect.php';
		// connecting to database
		$this->db = new DB_Connect();
		$this->db->connect();
	}

	// destructor
	function __destruct() {

	}
	function makeid($table,$field,$catshort)
	{
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$mydate = $dt->format("my");
		$onlymonth = $dt->format("m");
		$onlyy = $dt->format("y");
		$prefix = $catshort."-".$mydate."-";
		$made_id = "";

		$query = mysqli_query($this->db->connect(), "SELECT MAX($field) AS `maxid` FROM $table WHERE $field LIKE '$prefix%' ");
		$fetch = mysqli_fetch_array($query,MYSQLI_ASSOC);
		
		$max_id = $fetch['maxid']; // LAP-0917-0001
		// echo $max_id;
		if($max_id != ""){
			$prefix_length= strlen($prefix);// 9
			$max_id_length= strlen($max_id); // 13

			$only_id=substr($max_id,$prefix_length); // 00001
			$new_id=(int)($only_id);  // 1
			$new_id++;  // 2
			
			$zero_count=$max_id_length-$prefix_length-strlen($new_id); // 13-9-1 = 000
			$zero= str_repeat("0",$zero_count);	
			
			$made_id=$prefix.$zero.$new_id;
		}
		else{
			$mnth = (int)$onlymonth-1;
			while ($mnth != 0) {
				if($mnth > 0 && $mnth <10){
					$src = "0".$mnth;
				}
				else{
					$src = $mnth;
					// echo "<br> ".$src;
				}
				$srcprefix = $catshort."-".$src.$onlyy."-";
				// echo "<br>".$srcprefix;
				$query1 = mysqli_query($this->db->connect(), "SELECT MAX($field) AS `maxid` FROM $table WHERE $field LIKE '$srcprefix%' ");
				$fetch1 = mysqli_fetch_array($query1,MYSQLI_ASSOC);
				// echo "SELECT MAX($field) AS `maxid` FROM $table WHERE $field LIKE '$src%' ";
				$max_id1 = $fetch1['maxid']; // LAP-0817-0011
				if($max_id1 != ""){

					$prefix_length1= strlen($prefix);// 9
					$max_id_length1= strlen($max_id1); // 13

					$only_id1=substr($max_id1,$prefix_length1); // 00001
					// echo "<br>onlyid:".$only_id1;
					$new_id1=(int)($only_id1);  // 1
					$new_id1++;  // 2
					// echo "<br>onlyid:".$new_id1;
					$zero_count1=$max_id_length1-$prefix_length1-strlen($new_id1); // 13-9-1 = 000
					$zero1= str_repeat("0",$zero_count1);	
					
					$made_id=$prefix.$zero1.$new_id1;

					break;
				}else{
					$mnth --;
					// echo $mnth;
				}
				// $made_id=$prefix."0001";
			}
			
		}
		if($made_id == "" || strlen($made_id) == 0)
			$made_id=$prefix."0001";
		// echo $made_id ;
		return($made_id);
		
	}

	public function abc(){

		$chkcat = mysqli_query($this->db->connect(), "SELECT `cat_shortname` FROM `inv_p_pdt_cat` WHERE `cat_id` = '3' ");
		$fetch_cats = mysqli_fetch_array($chkcat,MYSQLI_ASSOC);
		$pdtID= $this->makeid('inv_p_pdt_info','id',$fetch_cats['cat_shortname']);

		// echo $pdtID;
		
	}
	// $category=$_POST["category"];
  // 		$supplier=$_POST["supplier"];
  // 		$brand=$_POST["brand"];
  // 		$modelno=$_POST["modelno"];
  // 		$purchasedate=$_POST["purchasedate"];
  // 		$warrenty=$_POST["warrenty"];
  // 		$qty=$_POST["qty"];
  // 		$uprice=$_POST["uprice"];
  // 		$tprice=$_POST["tprice"];
  // 		$pdtremarks=$_POST["pdtremarks"];
  // 		$purremarks=$_POST["purremarks"];
  // 		$spec=$_POST["spec"];
  // 		$pdt_sl=$_POST["pdt_sl"];

	public function insertPdt($slno, $category, $supplier, $brand, $modelno, $purchasedate, $warrenty, $qty, $uprice, $tprice, $pdtremarks, $purremarks, $spec, $user, $userid){

		$chkcat = mysqli_query($this->db->connect(), "SELECT `cat_shortname` FROM `inv_p_pdt_cat` WHERE `cat_id` = '$category' ");
		$fetch_cats = mysqli_fetch_array($chkcat,MYSQLI_ASSOC);
		$pdt_id = $this->makeid('inv_p_pdt_info','id',$fetch_cats['cat_shortname']);

		if($pdt_id != ""){
			if($slno == ""){
				$insPDT = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_pdt_info` (`id`,`cat_id`,`brand`,`modelno`,`spec`,`remarks`,`warranty`,`recived_date`,`added_by`,`added_byid`,`status`) 
					VALUES('$pdt_id','$category','$brand','$modelno','$spec','$pdtremarks','$warrenty','$purchasedate',
					(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$userid'),'$userid','New')");	
			}else{
				$insPDT = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_pdt_info` (`id`,`serialno`,`cat_id`,`brand`,`modelno`,`spec`,`remarks`,`warranty`,`recived_date`,`added_by`,`added_byid`,`status`) 
					VALUES('$pdt_id','$slno','$category','$brand','$modelno','$spec','$pdtremarks','$warrenty','$purchasedate',
					(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$userid'),'$userid','New')");
			}
			if($insPDT){
				$insPDTS = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_stock` (`pdt_id`,`qty`,`assign_qty`) VALUES('$pdt_id','$qty','0')");

				if($insPDTS){
					$insPurchase = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_pdt_purchase` (`purchase_date`,`pdt_id`,`sup_id`,`qty`,`unit_price`,`t_ammount`,`remarks`,`added_by`) VALUES('$purchasedate','$pdt_id','$supplier','$qty','$uprice','$tprice','$purremarks','$userid')");
					// echo "INSERT INTO `inv_p_pdt_purchase` (`purchase_date`,`pdt_id`,`sup_id`,`qty`,`unit_price`,`t_ammount`,`remarks`,`added_by`) VALUES('$purchasedate','$pdt_id','$supplier','$qty','$uprice','$tprice','$purremarks','$user')";
					
					$this->db->close($this->db->connect());

					if($insPurchase){
						// return "true#".$slno."#".$pdt_id;
						return true;
					}
					else{
						// return "pufalse#".$slno;
						return false;
					}
				}
				else{
					return false;
				}
			} else {
				// echo "false";
				return false;
			}
		}
		else {
			// echo "false";
			return false;
		}
		
		
	}

	public function isExisted($username){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_user` WHERE `username`='$username' ");
		// echo "SELECT * FROM `inv_user` WHERE `username`='$username' ";
		// $no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($isExist){
			if(mysqli_num_rows($isExist)>0){
				return false;
			} else {
				return true;
			}
		}else{
			return false;
		}
	}


	public function updatepdt($pdtid, $slno, $category, $supplier, $brand, $modelno, $purchasedate, $warrenty, $qty, $uprice, $tprice, $pdtremarks, $purremarks, $spec, $user, $userid, $pdtstatus){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		// $chkcat = mysqli_query($this->db->connect(), "SELECT `cat_shortname` FROM `inv_p_pdt_cat` WHERE `cat_id` = '$category' ");
		// $fetch_cats = mysqli_fetch_array($chkcat,MYSQLI_ASSOC);
		// $pdt_id = $this->makeid('inv_p_pdt_info','id',$fetch_cats['cat_shortname']);

		 if($slno == ""){
		 	if($pdtstatus != "null"){
		 		$updatePDT = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_info` SET `cat_id`='$category',`brand`='$brand',`modelno`='$modelno',`spec`='$spec',`remarks`='$pdtremarks',`status`='$pdtstatus',`warranty`='$warrenty',`recived_date`='$purchasedate',`updated_at`='$date',`added_by`=(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$userid'),`added_byid`='$userid' 
		 			WHERE `id` = '$pdtid'");
				// $this->setPdtStatus($pdtid,$pdtstatus);
		 	}else{
		 		$updatePDT = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_info` SET `cat_id`='$category',`brand`='$brand',`modelno`='$modelno',`spec`='$spec',`remarks`='$pdtremarks',`warranty`='$warrenty',`recived_date`='$purchasedate',`updated_at`='$date',`added_by`=(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$userid'),`added_byid`='$userid' 
		 			WHERE `id` = '$pdtid'");
		 	}
		 	
		 	
		 }else{
		 	if($pdtstatus != "null"){
		 		$updatePDT = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_info` SET `cat_id`='$category', `serialno`='$slno', `brand`='$brand',`modelno`='$modelno',`spec`='$spec',`remarks`='$pdtremarks',`status`='$pdtstatus',`warranty`='$warrenty',`recived_date`='$purchasedate',`updated_at`='$date',`added_by`=(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$userid'),`added_byid`='$userid' 
		 			WHERE `id` = '$pdtid' ");

		 	}
		 	else{
		 		$updatePDT = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_info` SET `cat_id`='$category', `serialno`='$slno', `brand`='$brand',`modelno`='$modelno',`spec`='$spec',`remarks`='$pdtremarks',`warranty`='$warrenty',`recived_date`='$purchasedate',`updated_at`='$date',`added_by`=(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$userid'),`added_byid`='$userid' 
		 			WHERE `id` = '$pdtid' ");
		 		
		 	}
		 	
		 	
		 }
		 
		 $this->db->close($this->db->connect());


		 if($updatePDT){
		 	$upPDTS = mysqli_query($this->db->connect(), "UPDATE `inv_p_stock` SET `qty`='$qty' WHERE `pdt_id`='$pdtid'");

		 	if($upPDTS){
		 		$upPurchase = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_purchase` SET `purchase_date` = '$purchasedate',
		 			`sup_id`='$supplier',`qty`='$qty',`unit_price`='$uprice',`t_ammount`='$tprice',`remarks`='$purremarks',
		 			`added_by` = '$userid' WHERE `pdt_id`='$pdtid'");
				// echo "INSERT INTO `inv_p_pdt_purchase` (`purchase_date`,`pdt_id`,`sup_id`,`qty`,`unit_price`,`t_ammount`,`remarks`,`added_by`) VALUES('$purchasedate','$pdt_id','$supplier','$qty','$uprice','$tprice','$purremarks','$user')";
		 		$this->db->close($this->db->connect());

		 		if($upPurchase){

		 			
					// return "true#".$slno."#".$pdt_id;
		 			return true;
		 		}
		 		else{
					// return "pufalse#".$slno;
					//echo "UPDATE `inv_p_pdt_purchase` SET `purchase_date` = '$purchasedate',
					//`sup_id`='$supplier',`qty`='$qty',`unit_price`='$uprice',`t_ammount`='$tprice',`remarks`='$purremarks',
					//`added_by` = '$user' WHERE `pdt_id`='$pdtid'";
		 			return false;
		 		}
		 	}
		 	else{
		 		return false;
		 	}
		 } else {
//			echo "UPDATE `inv_p_pdt_info` SET `cat_id`='$category',`brand`='$brand',`modelno`='$modelno',`spec`='$spec',`remarks`='$pdtremarks',`warranty`='$warrenty',`recived_date`='$purchasedate',
//				`added_by`=(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$userid'),`added_byid`='$userid' 
//				 WHERE `id` = '$pdtid'";
//			// echo "false";
		 	return false;
		 }
		}

		public function afterins($catid, $sl){
			$view = mysqli_query($this->db->connect(), "SELECT * FROM `inv_p_pdt_info` t1 INNER JOIN `inv_p_pdt_cat` t2
				ON t1.`cat_id` = t2.`cat_id` WHERE t2.`cat_name` = '$catid' AND t1.`serialno` = '$sl' ORDER BY t1.`id` DESC");

			$this->db->close($this->db->connect());

			if($view){
				return $view;
			} else {
				return false;
			}
		}

		public function deletedata($pdtid){
			$delete = mysqli_query($this->db->connect(), " DELETE FROM `inv_p_stock` WHERE `pdt_id`='$pdtid'");


			if($delete){
				$delete2 = mysqli_query($this->db->connect(), "DELETE FROM `inv_p_pdt_purchase` WHERE `pdt_id`='$pdtid'");
				if($delete2){
					$delete3 = mysqli_query($this->db->connect(), "DELETE FROM `inv_p_pdt_info` WHERE `id`='$pdtid'");
					$this->db->close($this->db->connect());

					if($delete3){
						return true;
					}else {
						return false;
					}
					// return true;
				}
				else {

					return false;
				}
				
			} 
			else {
				return false;
			}
		}

		public function allCategory(){
			$category = mysqli_query($this->db->connect(), "SELECT `cat_id`,`cat_name` FROM `inv_p_pdt_cat` ORDER BY `cat_id` ASC");

			$this->db->close($this->db->connect());

			if($category){
				return $category;
			} else {
				return false;
			}
		}
		public function serialCheck($cat_id){
			$category = mysqli_query($this->db->connect(), "SELECT `catserial` FROM `inv_p_pdt_cat` WHERE `cat_id`='$cat_id'");

			$this->db->close($this->db->connect());

			if($category){
				return $category;
			} else {
				return false;
			}
		}
		public function allSupplier(){
			$supp = mysqli_query($this->db->connect(), "SELECT `id`,`name` FROM `inv_supplier` WHERE `status` = '1' ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($supp){
				return $supp;
			} else {
				return false;
			}
		}
		public function allBrand(){
			$brand = mysqli_query($this->db->connect(), "SELECT `id`,`brand` FROM `inv_p_brand_info` ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($brand){
				return $brand;
			} else {
				return false;
			}
		}

		public function allModel($brandid, $catid){
			$model = mysqli_query($this->db->connect(), "SELECT `id`,`model` FROM `inv_p_pdt_model` WHERE `brand`='$brandid' 
				AND `catid`='$catid' ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($model){
			// echo "SELECT `id`,`model` FROM `inv_p_pdt_model` WHERE `brand`='$brandid' 
			// AND `catid`='$catid' ORDER BY `id` ASC";
				return $model;
			} else {
				
				return false;
			}
		}

		public function categorySpec($cat_id){
			$cat_spec = mysqli_query($this->db->connect(), "SELECT `cat_item`,`cat_item_value` FROM `inv_p_cat_spec`  
				WHERE `cat_id`='$cat_id' 
				ORDER BY CASE 
				WHEN `cat_item` LIKE  '%Processor%' THEN '1'
				WHEN `cat_item` LIKE  '%RAM%' THEN '2'
				WHEN `cat_item` LIKE  '%Motherboard%' THEN '3' 
				WHEN `cat_item` LIKE  '%HDD%' THEN '4'
				WHEN `cat_item` LIKE  '%DVD%' THEN '5'
				WHEN `cat_item` LIKE  '%Battery%' THEN '6'
				WHEN `cat_item` LIKE  '%Display%' THEN '7' 
				ELSE `cat_item` END ASC ");

			$this->db->close($this->db->connect());

			if($cat_spec){
				return $cat_spec;
			} else {
				return false;
			}
		}
		public function isExistSl($cat_id,$sl){
			$check = mysqli_query($this->db->connect(), "SELECT * FROM `inv_p_pdt_info`  WHERE `cat_id` = '$cat_id' AND `serialno` = '$sl' ");
		// echo "SELECT * FROM `inv_p_pdt_info` WHERE `cat_id` = '$cat_id' AND `serialno` = '$sl' ";

			$this->db->close($this->db->connect());

			if($check){
			// echo "asdas";
				return $check;
			} else {
				return false;
			}
		}
		public function allpdtid($data){

			$id = mysqli_query($this->db->connect(), "SELECT `id` FROM `inv_p_pdt_info` 
				WHERE `id` LIKE '%$data' OR  `serialno` LIKE '$data%'
				ORDER BY `id` ASC LIMIT 20");

			// echo "SELECT `id` FROM `inv_p_pdt_info` 
			// 	WHERE `id` LIKE '%$data%' OR  `serialno` LIKE '%$data%'
			// 	ORDER BY `id` ASC LIMIT 20";

			$this->db->close($this->db->connect());

			if($id){
				return $id;
			} else {
				return false;
			}
		}
		public function allpdtsl($data){
			$id = mysqli_query($this->db->connect(), "SELECT `id` FROM `inv_p_pdt_info` WHERE `serialno` LIKE '%$data%' ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($id){
				return $id;
			} else {
				return false;
			}
		}
		public function indpdtinfo($id){
			$pdtind = mysqli_query($this->db->connect(), "SELECT `inv_p_pdt_info`.`id`,`serialno`,`cat_id`,`inv_p_pdt_info`.`brand`,`inv_p_pdt_info`.`modelno`,`spec`,`warranty`,`inv_p_pdt_info`.
				`remarks` AS pdt_rem,`recived_date`,`inv_p_stock`.`qty`,`pur_id`,`purchase_date`,
				`sup_id`,`unit_price`,`t_ammount`,`inv_p_pdt_purchase`.`remarks`  AS pur_rem, 
				`inv_p_brand_info`.`brand` as brandName, `inv_p_pdt_info`.`status` as pdtstatus,
				`inv_p_pdt_model`.`model` as modelname
				FROM `inv_p_pdt_info`
				INNER JOIN `inv_p_stock` ON `inv_p_stock`.`pdt_id` = `inv_p_pdt_info`.`id`
				INNER JOIN `inv_p_pdt_purchase` ON `inv_p_pdt_purchase`.`pdt_id` = `inv_p_pdt_info`.`id` 
				INNER JOIN `inv_p_brand_info` ON `inv_p_brand_info`.`id` = `inv_p_pdt_info`.`brand`
				LEFT JOIN `inv_p_pdt_model` ON `inv_p_pdt_model`.`id` = `inv_p_pdt_info`.`modelno`
				WHERE `inv_p_pdt_info`.`id` = '$id' ");

		// echo "SELECT `id`,`serialno`,`cat_id`,`brand`,`modelno`,`spec`,`warranty`,`inv_p_pdt_info`.
		// 												`remarks` AS pdt_rem,`recived_date`,`inv_p_stock`.`qty`,`pur_id`,`purchase_date`,
		// 												`sup_id`,`unit_price`,`t_ammount`,`inv_p_pdt_purchase`.`remarks`  AS pur_rem 
		// 												FROM `inv_p_pdt_info`
		// 											INNER JOIN `inv_p_stock` ON `inv_p_stock`.`pdt_id` = `inv_p_pdt_info`.`id`
		// 											INNER JOIN `inv_p_pdt_purchase` ON `inv_p_pdt_purchase`.`pdt_id` = `inv_p_pdt_info`.`id` 
		// 											WHERE `inv_p_pdt_info`.`id` = '$id'";
			
			$this->db->close($this->db->connect());

			if($pdtind){
				return $pdtind;
			} else {
				return false;
			}
		}

		public function getPdtLabel($startid, $endid){

			$startid1 = explode("-",$startid); 
			$endid1 = explode("-",$endid);  

			$startIDPref =  $startid1[0];
			$endIDPref =  $endid1[0]; 

			$startIDYM =  $startid1[1]; 
			$endIDYM =  $endid1[1]; 

			// $startOnlyID =  $startid[2]; 
		 // 	$endOnlyID =  $endid[2]; 

			// $startIDMM = substr($startIDYM, 0, 2); 
			// $startIDYY = substr($startIDYM, 2); 

			// $endIDMM = substr($endIDYM, 0, 2); 
			// $endIDYY = substr($endIDYM, 2); 

			// for($i = $startIDMM; $i <= 12; $i++){
				
			// 	for($j = $startIDYY; $j <= $endIDYY; $j++){

			// 		if($i == $endIDMM){
			// 			break;
			// 		}else{
			// 			$category = $startIDPref."-".$i.$j;
			// 			echo $category."<br>";

			// 			if($i == 12){
			// 				$startIDYY++;
			// 				//$i = 0;
			// 			}
			// 		}
					
					
			// 	}

				
			// }

			if($startIDYM == $endIDYM){
				$dropTemp = mysqli_query($this->db->connect(), "DROP TABLE  IF EXISTS `pdtlabel`");
				if($dropTemp){
				// store pdtinfo to temp table - pdtlabel
					$tempTable = mysqli_query($this->db->connect(), " CREATE TABLE `pdtlabel` 
						as (select * from 
						(SELECT @rn:=@rn+1 AS rank, CONCAT(t3.`name`,' ',DATE_FORMAT(t2.`purchase_date`,'%d/%m/%Y'), ' ', t4.`cat_name`,'-',t5.`brand`,'-',t1.`modelno`,' BDT ',t2.`unit_price`) AS info, 
						t1.`id`,t1.`spec`,t1.`serialno`
						FROM `inv_p_pdt_info` t1
						INNER JOIN `inv_p_pdt_purchase` t2
						ON t1.`id` = t2.`pdt_id`
						INNER JOIN `inv_supplier` t3
						ON t2.`sup_id` = t3.`id`
						INNER JOIN `inv_p_pdt_cat` t4
						ON t1.`cat_id` = t4.`cat_id`
						INNER JOIN `inv_p_brand_info` t5
						ON t1.`brand` = t5.`id`,
						(SELECT @rn:=0) t2
						ORDER BY `recived_date` ASC) t
						where `id` BETWEEN '$startid' AND '$endid')");

// where `id` BETWEEN '$startid' AND '$endid')");
					
					if($tempTable){
					
						$getids = mysqli_query($this->db->connect(), "SELECT * FROM `pdtlabel`  ");
						
						$this->db->close($this->db->connect());

						if($getids){
							return $getids;
						} else {
							return false;
						}

					}
					else{

						return false;
					}
				}
				else{

					return false;
				}

			}else{
				echo "<font color='red'>Please Enter Correct Product ID With Same Category and Year,Month 
				<b>(Example: ".$startIDPref."-".$startIDYM.") </fon></b>";
			}
			


		}

		public function getPdtLabel1($startid, $endid){
			$getStratID = "";
			$getEndID = "";
			$category = substr($startid,0,-9);
		// drop temp table if exits
			$dropTemp = mysqli_query($this->db->connect(), "DROP TABLE  IF EXISTS `pdtlabel`");
			if($dropTemp){
			// store pdtinfo to temp table - pdtlabel
				$tempTable = mysqli_query($this->db->connect(), " CREATE TABLE `pdtlabel` 
					as (select * from 
					(SELECT @rn:=@rn+1 AS rank, CONCAT(t3.`name`,' ',DATE_FORMAT(t2.`purchase_date`,'%d/%m/%Y'), ' ', t4.`cat_name`,'-',t5.`brand`,'-',t1.`modelno`,' BDT ',t2.`unit_price`) AS info, 
					t1.`id`,t1.`spec`,t1.`serialno`
					FROM `inv_p_pdt_info` t1
					INNER JOIN `inv_p_pdt_purchase` t2
					ON t1.`id` = t2.`pdt_id`
					INNER JOIN `inv_supplier` t3
					ON t2.`sup_id` = t3.`id`
					INNER JOIN `inv_p_pdt_cat` t4
					ON t1.`cat_id` = t4.`cat_id`
					INNER JOIN `inv_p_brand_info` t5
					ON t1.`brand` = t5.`id`,
					(SELECT @rn:=0) t2
					ORDER BY `recived_date` ASC) t
					where `id` LIKE '%$category%')");
				
				if($tempTable){
				// check starting point
					$startIDQuery = mysqli_query($this->db->connect(), "SELECT `rank` FROM `pdtlabel` WHERE `id`='$startid'");
					if($startIDQuery != false){
						if(mysqli_num_rows($startIDQuery)>0)
						{
							$fetch_startid = mysqli_fetch_array($startIDQuery,MYSQLI_ASSOC);
							$getStratID = $fetch_startid['rank'];

						// check ending point
							$endIDQuery = mysqli_query($this->db->connect(), "SELECT `rank` FROM `pdtlabel` WHERE `id`='$endid' ");
							if($endIDQuery != false){
								if(mysqli_num_rows($endIDQuery)>0)
								{
									$fetch_endid = mysqli_fetch_array($endIDQuery,MYSQLI_ASSOC);
									$getEndID = $fetch_endid['rank'];

							/// fetch full data
									$getids = mysqli_query($this->db->connect(), "SELECT * FROM `pdtlabel` 
										WHERE `rank` 
										BETWEEN '$getStratID' AND '$getEndID'  ");
									
									$this->db->close($this->db->connect());

									if($getids){
									// echo "SELECT * FROM `pdtlabel` 
															// WHERE `rank` 
															// BETWEEN '$getStratID' AND '$getEndID'  ";
										return $getids;
									} else {
									// echo "SELECT * FROM `pdtlabel` 
															// WHERE `rank` 
															// BETWEEN '$getStratID' AND '$getEndID'  ";
										return false;
									}

								}
								else{
									echo "<b><font color='red'>Please Enter Correct Product ID on Ending Point</fon></b>";
									return false;
								}
							}
							else{
								echo "<b><font color='red'>Please Enter Correct Product ID on Ending Point</fon></b>";
								return false;
							}
						}
						else{
						// echo "SELECT `rank` FROM `pdtlabel` WHERE `id`='$startid'";
							echo "<b><font color='red'>Please Enter Correct Product ID on Starting Point</fon></b>";
							return false;
						}

					}
					else{
					// echo "SELECT `rank` FROM `pdtlabel` WHERE `id`='$startid'";
						echo "<b><font color='red'>Please Enter Correct Product ID on Starting Point</fon></b>";
						return false;
					}
				}
				else{
			// 	echo " CREATE TABLE `pdtlabel` 
			// as (select * from
			// (SELECT @rn:=@rn+1 AS rank, CONCAT('sup_name:',t3.`name`,'#pur_dt:',t2.`purchase_date`,'#', t4.`cat_name`,'-',t5.`brand`,'-',
			// 									t1.`modelno`,'#price:',t2.`unit_price`,'#spec:',t1.`spec`) AS info, 
   //                                              t1.`id`,t1.`serialno` 
			// 		FROM `inv_p_pdt_info` t1
			// 		INNER JOIN `inv_p_pdt_purchase` t2
			// 		ON t1.`id` = t2.`pdt_id`
			// 		INNER JOIN `inv_supplier` t3
			// 		ON t2.`sup_id` = t3.`id`
			// 		INNER JOIN `inv_p_pdt_cat` t4
			// 		ON t1.`cat_id` = t4.`cat_id`
			// 		INNER JOIN `inv_p_brand_info` t5
			// 		ON t1.`brand` = t5.`id`,
			// 		(SELECT @rn:=0) t2
			// 		  ORDER BY `recived_date` ASC) t
			// 		where `id` LIKE '%$category%')";
					return false;
				}
			}
			else{
			// echo "DROP TABLE  IF EXISTS `pdtlabel`";
				return false;
			}

			
		}

		public function setPdtStatus($pdtcode, $status){

			$updatepdt = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_info` SET `status` = '$status' WHERE `id`='$pdtcode' ");

			$this->db->close($this->db->connect());
			
			if($updatepdt){
				return true;
			}else{
				return false;
			}
		}

		public function getproductInfoReport($category){

		}
	}
	?>