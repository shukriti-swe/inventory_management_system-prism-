<?php

class assign_controller {
	public $db;
	public $staff_cntrl;
	public $adm_cntrl;

	function __construct() {
		require_once '../Controllers/Database/db_connect.php';
		require_once( '../Controllers/staff_controller.php' );
		require_once( '../Controllers/admin_controller.php' );

		$this->adm_cntrl = new admin_controller();
		$this->staff_cntrl = new staff_controller();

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
		$mydate = $dt->format("dmy");

		$prefix = $catshort.$mydate."-";

		$query = mysqli_query($this->db->connect(), "SELECT MAX($field) AS `maxid` FROM $table WHERE $field LIKE '$prefix%' ");
		$fetch = mysqli_fetch_array($query,MYSQLI_ASSOC);
		
		$max_id = $fetch['maxid']; 
		//echo $max_id;
		if($max_id != ""){ // max id = C281017-001
			$prefix_length= strlen($prefix);// 8
			$max_id_length= strlen($max_id); // 11

			$only_id=substr($max_id,$prefix_length); // 001
			$new_id=(int)($only_id);  // 1
			$new_id++;  // 2
			
			$zero_count=$max_id_length-$prefix_length-strlen($new_id); // 11-8-1 = 00
			$zero= str_repeat("0",$zero_count);	
			
			$made_id=$prefix.$zero.$new_id;
		}
		else{
			$made_id=$prefix."001";
		}
		return($made_id);
		
	}

	public function check(){
		$cmnstaffid = $this->makeid('inv_staff_info','id',"C");
		echo $cmnstaffid;
	}

	public function assignPDT($alloc_to, $staff_id, $deptid, $dept, $companyid, $company, $buildingid, $building, $locationid, $location, $pdt_code, $qty, $remarks, $allocated_by, $allocated_by_id){

	//// to_staff start
		if($alloc_to == "to_staff"){
			$assignpdt = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_pdt_alloc` (`alloc_to`,`staff_id`,`dept`,`company`,`building`,`location`,`pdt_code`,`qty`,`remarks`,`allocated_by`,`allocated_by_id`) VALUES('$alloc_to','$staff_id','$deptid','$companyid','$buildingid','$locationid','$pdt_code','$qty','$remarks',(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$allocated_by_id'),'$allocated_by_id')");	
			


			$this->db->close($this->db->connect());

			if($assignpdt){
				$updatestck = mysqli_query($this->db->connect(), "UPDATE `inv_p_stock` SET `assign_qty` = $qty, `qty`= `qty`-$qty WHERE `pdt_id`='$pdt_code' ");

				$updatepdt = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_info` SET `status` = 'Used' WHERE `id`='$pdt_code' ");

				if($updatestck){
					
					return true;
				}
				else{
					// echo "UPDATE `inv_p_stock` SET `assign_qty` = $qty, `qty`= `qty`-$qty WHERE `pdt_id`='$pdt_code' ";
					$assignpdt = mysqli_query($this->db->connect(), "DELETE FROM `inv_p_pdt_alloc` WHERE `staff_id` = '$staff_id' AND `pdt_id`='$pdt_code' ");	
					return false;
				}
			} else {
				// echo "INSERT INTO `inv_p_pdt_alloc` (`alloc_to`,`staff_id`,`dept`,`company`,`building`,`location`,`pdt_code`,`qty`,`remarks`,`allocated_by`,`allocated_by_id`) VALUES('$alloc_to','$staff_id','$deptid','$companyid','$buildingid','$locationid','$pdt_code','$qty','$remarks',(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$allocated_by_id'),'$allocated_by_id')";
				// echo "false";
				return false;
			}
		}
	//// to_Dept start
		else if($alloc_to == "to_department"){

			$cmnstaffid = $this->makeid('inv_staff_info','id',"C");
			$fullname = "CommonStaff ".$dept."-".$company;
			$contact1 = "null".$cmnstaffid;
			$contact2 ="";
			$email = "";
			$desg = $dept."-".$company;
			$status = "1";

			$group = $this->fetchgroup($companyid);
			if($group == "null")
				$group = "1";

			$country = $this->fetchcountry($locationid);
			if($country == "null")
				$country = "1";
	//// ins staff
			if($this->staff_cntrl->insertStaff($cmnstaffid, $fullname, $contact1, $contact2, $email, $desg, $group, $companyid, $deptid, $country, $locationid, $buildingid, $status, $allocated_by_id)){
		//// ins admin
				if($this->adm_cntrl->insertAdmin($cmnstaffid, $fullname, "false", "12345", "Common", $status, $allocated_by_id)){
				////  assign pdt	
					$assignpdt = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_pdt_alloc` (`alloc_to`,`staff_id`,`dept`,`company`,`building`,`location`,`pdt_code`,`qty`,`remarks`,`allocated_by`,`allocated_by_id`) VALUES('$alloc_to','$cmnstaffid','$deptid','$companyid','$buildingid','$locationid','$pdt_code','$qty','$remarks',(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$allocated_by_id'),'$allocated_by_id')");	
					
					// echo "INSERT INTO `inv_p_pdt_alloc` (`alloc_to`,`staff_id`,`dept`,`company`,`building`,`location`,`pdt_code`,`qty`,`remarks`,`allocated_by`,`allocated_by_id`) VALUES('$alloc_to','$cmnstaffid','$deptid','$companyid','$buildingid','$locationid','$pdt_code','$qty','$remarks','$allocated_by','$allocated_by_id')";

					$this->db->close($this->db->connect());

					if($assignpdt){
					// update stock
						$updatestck = mysqli_query($this->db->connect(), "UPDATE `inv_p_stock` SET `assign_qty` = $qty, `qty`= `qty`-$qty WHERE `pdt_id`='$pdt_code' ");
						// echo "UPDATE `inv_p_stock` SET `assign_qty` = $qty, `qty`= `qty`-$qty WHERE `pdt_id`='$pdt_code' )";

						if($updatestck){
							return true;
						}
						else{
							$assignpdt = mysqli_query($this->db->connect(), "DELETE FROM `inv_p_pdt_alloc` WHERE `staff_id` = '$staff_id' AND `pdt_id`='$pdt_code' ");	
							$this->staff_cntrl->deleteStaff($cmnstaffid);
							// echo "UPDATE `inv_p_stock` SET `assign_qty` = $qty, `qty`= `qty`-$qty WHERE `pdt_id`='$pdt_code' "
							return false;
						}
					} else {
						$this->staff_cntrl->deleteStaff($cmnstaffid);
						// echo "INSERT INTO `inv_p_pdt_alloc` (`alloc_to`,`staff_id`,`dept`,`company`,`building`,`location`,`pdt_code`,`qty`,`remarks`,`allocated_by`,`allocated_by_id`) VALUES('$alloc_to','$cmnstaffid','$deptid','$companyid','$buildingid','$locationid','$pdt_code','$qty','$remarks',(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$allocated_by_id'),'$allocated_by_id')";
						return false;
					}

				}
				else{
					echo "adminprb";
					$this->staff_cntrl->deleteStaff($cmnstaffid);
				}

			}

		}
//// to_Dept end
		else{
			return false;
		}
		

		
		
	}

	public function fetchgroup($companyid){
		$group = mysqli_query($this->db->connect(), "SELECT t2.`id`, t2.`group`,t1.`company` FROM `inv_os_company` t1
			INNER JOIN `inv_os_group` t2 ON t1.`group` = t2.`id`
			WHERE t1.`id` = '$companyid' ");

		$this->db->close($this->db->connect());

		if($group){
			if(mysqli_num_rows($group)>0){

				$fetch_group = mysqli_fetch_array($group,MYSQLI_ASSOC);
  				// echo $fetch_group['id'].$fetch_group['group'];
				return $fetch_group['id'];

			}
		}else{
			return "null";
		}
	}
	public function fetchcountry($locationid){
		$countryy = mysqli_query($this->db->connect(), "SELECT t2.`id`, t1.`location`, t2.`country` FROM `inv_ls_location` t1 
			INNER JOIN `inv_ls_country` t2 ON t1.`country` = t2.`id`
			WHERE t1.`id` = '$locationid' ");	

		$this->db->close($this->db->connect());

		if($countryy){
			if(mysqli_num_rows($countryy)>0){

				$fetch_country = mysqli_fetch_array($countryy,MYSQLI_ASSOC);
  				// echo $fetch_country['id'].$fetch_country['country'];
				return $fetch_country['id'];

			}
		}else{
			return "null";
		}
	}
	
	public function getAssignedInfo($pdt_code){
		$get = mysqli_query($this->db->connect(), "SELECT `staff_id` FROM `inv_p_pdt_alloc` WHERE `pdt_code` = '$pdt_code' ");	

		$this->db->close($this->db->connect());

		if($get){
			return $get;
		}else{
			return false;
		}
	}


	// public function isExisted($username){
	// 	$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_user` WHERE `username`='$username' ");
		// echo "SELECT * FROM `inv_user` WHERE `username`='$username' ";
		// $no_of_rows = mysqli_num_rows($isExist);
	// 	if($isExist){
	// 		if(mysqli_num_rows($isExist)>0){
	// 		   return false;
	// 		} else {
	// 		   return true;
	// 		}
	// 	}else{
	// 		return false;
	// 	}
	// }


	public function updateAdmin($id, $uname, $name, $contact1, $contact2, $email, $type, $location, $department, $status, $user,$userid){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");


		 $updateAdm= mysqli_query($this->db->connect(), "UPDATE `inv_user` SET `username`='$uname',`name`='$name',`contactno1`='$contact1',`contactno2`='$contact2',`email`='$email',`type`='$type',`location`='$location',`department`='$department',`status`='$status',`added_by`=(SELECT `fullname` from `inv_staff_info` WHERE `id` = '$userid'),`added_by_id`='$userid',`updated_at` = '$date'  WHERE `id`='$id'");

		 $this->db->close($this->db->connect());

		 if($updateAdm){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function assignInfo($adminid, $start_from, $limit){

			$assignlist = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`staff_id`,t2.`fullname`,t1.`location` as locid,
					t6.`building`,t7.`location`,t1.`building` as buildid, t1.`pdt_code`,t3.`serialno`,t4.`cat_name`,t1.`qty`,t1.`alloation_date`,t1.`remarks`,t1.`allocated_by_id`,t1.`allocated_by`,t3.`status` FROM `inv_p_pdt_alloc` t1 
					JOIN `inv_staff_info` t2
					ON t1.`staff_id` = t2.`id`
					JOIN `inv_p_pdt_info`t3
					ON t1.`pdt_code` = t3.`id` 
					JOIN `inv_p_pdt_cat` t4
					ON t3.`cat_id` = t4.`cat_id`
					JOIN `inv_ls_building`t6
					ON t6.`id` = t2.`building`
					JOIN `inv_ls_location` t7
					ON t7.`id` = t2.`location`
					ORDER BY t1.`alloation_date` DESC LIMIT $start_from, $limit ");

			// $check = false;
			// $checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$adminid' ";
		 // // echo $checkadmin;
			// $admininfo = mysqli_query($this->db->connect(), $checkadmin);


			// if($admininfo != false){
			// 	if(mysqli_num_rows($admininfo)>0)
			// 	{	
					
			// 		while($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
			// 			$type = $admin['type'] ;
			// 			if($type == "Admin" || $type == "Developer" || $type == "Store-Admin")
			// 			{
			// 				$check = true;
							
			// 			}
			// 		}
			// 	}
			// }

			// if($check){
			// 	$assignlist = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`staff_id`,t2.`fullname`,t1.`location` as locid,
			// 		t6.`building`,t7.`location`,t1.`building` as buildid, t1.`pdt_code`,t3.`serialno`,t4.`cat_name`,t1.`qty`,t1.`alloation_date`,t1.`remarks`,t1.`allocated_by_id`,t1.`allocated_by`,t3.`status` FROM `inv_p_pdt_alloc` t1 
			// 		JOIN `inv_staff_info` t2
			// 		ON t1.`staff_id` = t2.`id`
			// 		JOIN `inv_p_pdt_info`t3
			// 		ON t1.`pdt_code` = t3.`id` 
			// 		JOIN `inv_p_pdt_cat` t4
			// 		ON t3.`cat_id` = t4.`cat_id`
			// 		JOIN `inv_ls_building`t6
			// 		ON t6.`id` = t2.`building`
			// 		JOIN `inv_ls_location` t7
			// 		ON t7.`id` = t2.`location`
			// 		ORDER BY t1.`alloation_date` DESC LIMIT $start_from, $limit ");
			// // echo "SELECT t1.`id`,t1.`staff_id`,t2.`fullname`,t1.`location`,t1.`pdt_code`,t3.`serialno`,t4.`cat_name`,t1.`qty`,t1.`alloation_date`,t1.`remarks`,t1.`allocated_by_id`,t5.`fullname` AS assignperson FROM `inv_p_pdt_alloc` t1 
			// // JOIN `inv_staff_info` t2
			// // ON t1.`staff_id` = t2.`id`
			// // JOIN `inv_p_pdt_info`t3
			// // ON t1.`pdt_code` = t3.`id` 
			// // JOIN `inv_p_pdt_cat` t4
			// // ON t3.`cat_id` = t4.`cat_id`
			// // ORDER BY t1.`alloation_date` DESC LIMIT $start_from, $limit ";
			// }
			// else{
			// 	$assignlist = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`staff_id`,t2.`fullname`,t1.`location` as locid,
			// 		t6.`building`,t7.`location`,t1.`building` as buildid, t1.`pdt_code`,t3.`serialno`,t4.`cat_name`,t1.`qty`,t1.`alloation_date`,t1.`remarks`,t1.`allocated_by_id`,t1.`allocated_by`,t3.`status` FROM `inv_p_pdt_alloc` t1 
			// 		JOIN `inv_staff_info` t2
			// 		ON t1.`staff_id` = t2.`id`
			// 		JOIN `inv_p_pdt_info`t3
			// 		ON t1.`pdt_code` = t3.`id` 
			// 		JOIN `inv_p_pdt_cat` t4
			// 		ON t3.`cat_id` = t4.`cat_id`
			// 		JOIN `inv_ls_building`t6
			// 		ON t6.`id` = t2.`building`
			// 		JOIN `inv_ls_location`t7
			// 		ON t7.`id` = t2.`location`
			// 		WHERE t1.`allocated_by_id` = '$adminid' ORDER BY t1.`alloation_date` DESC LIMIT $start_from, $limit ");
			// // echo "SELECT t1.`id`,t1.`staff_id`,t2.`fullname`,t1.`location`,t1.`pdt_code`,t3.`serialno`,t1.`qty`,t1.`alloation_date`,t1.`remarks` FROM `inv_p_pdt_alloc` t1 
			// // JOIN `inv_staff_info` t2
			// // ON t1.`staff_id` = t2.`id`
			// // JOIN `inv_p_pdt_info`t3
			// // ON t1.`pdt_code` = t3.`id` ORDER BY t1.`alloation_date` WHERE t1.`allocated_by_id` = $adminid DESC ";
			// }

			$this->db->close($this->db->connect());

			if($assignlist){
				return $assignlist;
			} else {
				return false;
			}
		}

		public function srchAssigndata($adminid, $srcValue){

			$assignSrcList = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`staff_id`,t2.`fullname`,t1.`location` as locid,
					t6.`building`,t7.`location`,t1.`building` as buildid, t1.`pdt_code`,t3.`serialno`,t4.`cat_name`,t1.`qty`,t1.`alloation_date`,t1.`remarks`,t1.`allocated_by_id`,t1.`allocated_by`,t3.`status` FROM `inv_p_pdt_alloc` t1 
					LEFT JOIN `inv_staff_info` t2
					ON t1.`staff_id` = t2.`id`
					LEFT JOIN `inv_p_pdt_info`t3
					ON t1.`pdt_code` = t3.`id` 
					LEFT JOIN `inv_p_pdt_cat` t4
					ON t3.`cat_id` = t4.`cat_id`
					LEFT JOIN `inv_ls_building`t6
					ON t6.`id` = t2.`building`
					LEFT JOIN `inv_ls_location`t7
					ON t7.`id` = t2.`location` WHERE t1.`staff_id` LIKE '%$srcValue%' OR t1.`pdt_code` LIKE '%$srcValue%' 
					OR t2.`fullname` LIKE '%$srcValue%' ORDER BY t1.`alloation_date` DESC ");
			echo "";
			
			// $check = false;
			// $checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$adminid' ";
		 // // echo $checkadmin;
			// $admininfo = mysqli_query($this->db->connect(), $checkadmin);

			// if($admininfo != false){
			// 	if(mysqli_num_rows($admininfo)>0)
			// 	{	
					
			// 		while($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
			// 			$type = $admin['type'] ;
			// 			if($type == "Admin" || $type == "Developer" || $type == "Store-Admin")
			// 			{
			// 				$check = true;
							
			// 			}
			// 		}
			// 	}
			// }
			
			// if($check){
			// 	$assignSrcList = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`staff_id`,t2.`fullname`,t1.`location` as locid,
			// 		t6.`building`,t7.`location`,t1.`building` as buildid, t1.`pdt_code`,t3.`serialno`,t4.`cat_name`,t1.`qty`,t1.`alloation_date`,t1.`remarks`,t1.`allocated_by_id`,t1.`allocated_by`,t3.`status` FROM `inv_p_pdt_alloc` t1 
			// 		JOIN `inv_staff_info` t2
			// 		ON t1.`staff_id` = t2.`id`
			// 		JOIN `inv_p_pdt_info`t3
			// 		ON t1.`pdt_code` = t3.`id` 
			// 		JOIN `inv_p_pdt_cat` t4
			// 		ON t3.`cat_id` = t4.`cat_id`
			// 		JOIN `inv_ls_building`t6
			// 		ON t6.`id` = t2.`building`
			// 		JOIN `inv_ls_location`t7
			// 		ON t7.`id` = t2.`location` WHERE t1.`staff_id` LIKE '%$srcValue%' OR t1.`pdt_code` LIKE '%$srcValue%' 
			// 		OR t2.`fullname` LIKE '%$srcValue%' ORDER BY t1.`alloation_date` DESC ");
			// // echo "SELECT t1.`id`,t1.`staff_id`,t2.`fullname`,t1.`location`,t1.`pdt_code`,t3.`serialno`,t1.`qty`,t1.`alloation_date`,t1.`remarks` FROM `inv_p_pdt_alloc` t1 
			// // JOIN `inv_staff_info` t2
			// // ON t1.`staff_id` = t2.`id`
			// // JOIN `inv_p_pdt_info`t3
			// // ON t1.`pdt_code` = t3.`id` ORDER BY t1.`alloation_date` DESC ";
			// }
			// else{
			// 	$assignSrcList = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`staff_id`,t2.`fullname`,t1.`location` as locid,
			// 		t6.`building`,t7.`location`,t1.`building` as buildid, t1.`pdt_code`,t3.`serialno`,t4.`cat_name`,t1.`qty`,t1.`alloation_date`,t1.`remarks`,t1.`allocated_by_id`,t1.`allocated_by`,t3.`status` FROM `inv_p_pdt_alloc` t1 
			// 		JOIN `inv_staff_info` t2
			// 		ON t1.`staff_id` = t2.`id`
			// 		JOIN `inv_p_pdt_info`t3
			// 		ON t1.`pdt_code` = t3.`id` 
			// 		JOIN `inv_p_pdt_cat` t4
			// 		ON t3.`cat_id` = t4.`cat_id`
			// 		JOIN `inv_ls_building`t6
			// 		ON t6.`id` = t2.`building`
			// 		JOIN `inv_ls_location`t7
			// 		ON t7.`id` = t2.`location` WHERE t1.`allocated_by_id` = '$adminid' AND (t1.`staff_id` LIKE '%$srcValue%' OR t1.`pdt_code` LIKE '%$srcValue%' 
			// 		OR t2.`fullname` LIKE '%$srcValue%') ORDER BY t1.`alloation_date` DESC ");
			// // echo "SELECT t1.`id`,t1.`staff_id`,t2.`fullname`,t1.`location`,t1.`pdt_code`,t3.`serialno`,t1.`qty`,t1.`alloation_date`,t1.`remarks` FROM `inv_p_pdt_alloc` t1 
			// // JOIN `inv_staff_info` t2
			// // ON t1.`staff_id` = t2.`id`
			// // JOIN `inv_p_pdt_info`t3
			// // ON t1.`pdt_code` = t3.`id` ORDER BY t1.`alloation_date` WHERE t1.`allocated_by_id` = $adminid DESC ";
			// }

			$this->db->close($this->db->connect());


			if($assignSrcList){
				return $assignSrcList;
			} else {
				return false;
			}

			
		}

		public function restoreAssign($id,$pdtid){



			$deleteAlloc = mysqli_query($this->db->connect(), "DELETE FROM `inv_p_pdt_alloc` WHERE `id`='$id' AND `pdt_code` = '$pdtid' ");
		// echo "DELETE FROM `inv_p_pdt_alloc` WHERE `id`='$id' AND `pdt_code` = '$pdtid' ";
			
			$this->db->close($this->db->connect());


			if($deleteAlloc){
		  	// else{
				$updatestck = mysqli_query($this->db->connect(), "UPDATE `inv_p_stock` SET `qty`= `assign_qty`, `assign_qty` = '0' WHERE `pdt_id`='$pdtid' ");

				
				$this->db->close($this->db->connect());

				if($updatestck){
					return true;
				}
				else{
					// echo "UPDATE `inv_p_stock` SET `qty`= `assign_qty`, `assign_qty` = '0' WHERE `pdt_id`='$pdtid' ";
					return false;
				}
		  	// }
				
			// echo "UPDATE `inv_p_stock` SET `qty`= `assign_qty`, `assign_qty` = '0' WHERE `pdt_id`='$pdtid' ";
				
				
			} else {
				return false;
			}
		}

		public function allLocation(){
			$location = mysqli_query($this->db->connect(), "SELECT `id`,`location` FROM `inv_ls_location` WHERE `status` = '1' ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($location){
				return $location;
			} else {
				return false;
			}
		}
		public function allBuilding(){
			$building = mysqli_query($this->db->connect(), "SELECT `id`,`building` FROM `inv_ls_building` WHERE `status` = '1' ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($building){
				return $building;
			} else {
				return false;
			}
		}
		public function allDept(){
			$dept = mysqli_query($this->db->connect(), "SELECT `id`,`dept` FROM `inv_os_dept` WHERE `status` = '1' ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($dept){
				return $dept;
			} else {
				return false;
			}
		}
		public function allCompany(){
			$company = mysqli_query($this->db->connect(), "SELECT `id`,`company` FROM `inv_os_company` WHERE `status` = '1' ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($company){
				return $company;
			} else {
				return false;
			}
		}
		public function buildinglocation($id){
			$loc_building = mysqli_query($this->db->connect(), "SELECT `id`,`building`,`location` FROM `inv_ls_building` WHERE `location`='$id' ");

			$this->db->close($this->db->connect());

			if($loc_building){
				return $loc_building;
			} else {
				return false;
			}
		}
		
		public function allPdtCodeSl($data){
// 		$pdtcodesl = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`serialno` FROM `inv_p_pdt_info` t1
// INNER JOIN `inv_p_stock` t2 on t1.`id`= t2.`pdt_id`
// WHERE t1.`id`  LIKE '%%' AND t2.`qty` > 0 ORDER BY t1.`recived_date` DESC");

			$pdtcodesl = mysqli_query($this->db->connect(), "SELECT t1.`id` FROM `inv_p_pdt_info` t1
				INNER JOIN `inv_p_stock` t2 on t1.`id`= t2.`pdt_id`
				WHERE t1.`id`  LIKE '%$data%' AND t2.`qty` > 0 AND t1.`id` NOT LIKE 'EXT%' 
				AND t1.`status` NOT IN ('Damage', 'Lost')
				ORDER BY t1.`recived_date` DESC");

			$this->db->close($this->db->connect());

			if($pdtcodesl){
				return $pdtcodesl;
			} else {
				return false;
			}
		}

		public function indPdtinfo($idsl){
			$pdtcodesl = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`serialno`,t1.`modelno`,t1.`spec`,t1.`warranty`,t1.`remarks`, t2.`cat_name`, t3.`brand`, t4.`qty` FROM `inv_p_pdt_info` t1  
				JOIN `inv_p_pdt_cat` t2 ON t1.`cat_id` = t2.`cat_id`
				JOIN `inv_p_brand_info` t3 ON t1.`brand` = t3.`id`
				JOIN `inv_p_stock` t4 ON t1.`id` = t4.`pdt_id` 
				WHERE t1.`id`='$idsl' OR t1.`serialno`='$idsl' ");

			$this->db->close($this->db->connect());

			if($pdtcodesl){
			// echo "SELECT t1.`id`,t1.`serialno`,t1.`modelno`,t1.`spec`,t1.`warranty`,t1.`remarks`, t2.`cat_name`, t3.`brand`, t4.`qty` FROM `inv_p_pdt_info` t1  
			// JOIN `inv_p_pdt_cat` t2 ON t1.`cat_id` = t2.`cat_id`
			// JOIN `inv_p_brand_info` t3 ON t1.`brand` = t3.`id`
			// JOIN `inv_p_stock` t4 ON t1.`id` = t4.`pdt_id` 
			// WHERE t1.`id`='$idsl' OR t1.`serialno`='$idsl' ";
				return $pdtcodesl;
			} else {
				return false;
			}
		}

		public function allStaff($data){
			$data = strtolower($data);
			
			$staffid = mysqli_query($this->db->connect(), "SELECT `id` FROM `inv_staff_info` WHERE LOWER(`id`) = '$data' AND `id` NOT LIKE 'C%' ORDER BY `id` ASC");
            // print_r($staffid);die();
			$this->db->close($this->db->connect());

			if($staffid){
				return $staffid;
			} else {
				return false;
			}
		}

		public function indstaff($id){
		// $staffind = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`fullname`,t1.`contact1`,t2.`dept`,t3.`company`,t4.`building` FROM `inv_staff_info` t1 
		// 	INNER JOIN `inv_os_dept` t2 ON t1.`dept` = t2.`id`
		// 	INNER JOIN `inv_os_company` t3 ON t1.`company` = t3.`id`
		// 	INNER JOIN `inv_ls_building` t4 ON t1.`building` = t4.`id`
		// 	 WHERE t1.`id`='209567'  ");
			$staffind = mysqli_query($this->db->connect(), "SELECT * FROM `inv_staff_info`  WHERE `id`='$id'  ");

			$this->db->close($this->db->connect());

			if($staffind){
				return $staffind;
			} else {
				return false;
			}
		}

		public function staffhrm($staffid){
            $curl = curl_init();

			curl_setopt_array($curl, array(
				CURLOPT_URL => 'http://hris.prangroup.com:8696/StaffInformation/getStaffPersonalInfo?staffId='.$staffid,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					'Authorization: Basic YXV0aDoxMlByYW5AMTIzNDU2JA==',
					"Content-Length: 0",
				),
			));
			$response = curl_exec($curl);
			curl_close($curl);

			$staffinfo = json_decode($response, true);

			$stfinf = $staffinfo['staff_personal_details'];

			if(count($stfinf) == 0){
				echo "nouser";
			}
			else{
		        // if($stfinf[0]['ID'] != ""){
			    // print_r ($stfinf);die();
				$sta = "0";
				$id = $stfinf[0]['staff_id'];
				$name = $stfinf[0]['employee_name'];
				$contactno = $stfinf[0]['contactno'];
				$email = $stfinf[0]['email'];
				$company = $stfinf[0]['company'];
				$group = $stfinf[0]['groupname'];
				$dept = $stfinf[0]['department'];
				$locname = $stfinf[0]['locationname'];
				$desg = $stfinf[0]['designation'];
				$status = $stfinf[0]['status'];

				if($status == "Active")
				{
					$sta = "1";
				}
				if($contactno == ""){
					$contactno = "000";
				}

		/// group
				$groupq = mysqli_query($this->db->connect(), "INSERT INTO `inv_os_group` (`group`,`status`,`added_by`) 
					VALUES ('$group','1','user') ON DUPLICATE KEY UPDATE `group` = '$group', `status` = '1', `added_by`='user'");
				if($groupq){

//				 echo "1";
					$getGid = mysqli_query( $this->db->connect(), "SELECT `id` FROM `inv_os_group` WHERE `group`='$group' ");
					
					if(mysqli_num_rows($getGid) > 0){
//					 echo "2";
						$fetchGid = mysqli_fetch_array($getGid, MYSQLI_ASSOC);
						$groupids = $fetchGid['id'];
				/// company
						$companyq = mysqli_query($this->db->connect(), "INSERT INTO `inv_os_company` (`group`,`company`,`status`,`added_by`)  VALUES ('$groupids','$company','1','user') ON DUPLICATE KEY UPDATE `group` = '$groupids', `company`='$company',`status` = '1', `added_by`='user'");
						if($companyq){
//						 echo "3";
							$getCid = mysqli_query( $this->db->connect(), "SELECT `id` FROM `inv_os_company` WHERE `company`='$company' ");
							
							if(mysqli_num_rows($getCid) > 0){
//							 echo "4";
								$fetchCid = mysqli_fetch_array($getCid, MYSQLI_ASSOC);
								$compnayids = $fetchCid['id'];
						/// location
								$locq = mysqli_query($this->db->connect(), "INSERT INTO `inv_ls_location` (`country`,`location`,`status`,`added_by`)  VALUES ('1','$locname','1','user') ON DUPLICATE KEY UPDATE `country` = '1', `location`='$locname',`status` = '1', `added_by`='user'");
								if($locq){
//								 echo "5";
									$getLid = mysqli_query( $this->db->connect(), "SELECT `id` FROM `inv_ls_location` WHERE `location`='$locname' ");
									
									if(mysqli_num_rows($getLid) > 0){
//									 echo "6";
										$fetchLid = mysqli_fetch_array($getLid, MYSQLI_ASSOC);
										$locationids = $fetchLid['id'];

								/// department
										$deptq = mysqli_query($this->db->connect(), "INSERT INTO `inv_os_dept` (`dept`,`status`,`added_by`)  
											VALUES ('$dept','1','user') ON DUPLICATE KEY UPDATE `dept`='$dept',`status` = '1', `added_by`='user'");
										if($deptq){
//										 echo "7";
											$getDid = mysqli_query( $this->db->connect(), "SELECT `id` FROM `inv_os_dept` WHERE `dept`='$dept' ");
											
											if(mysqli_num_rows($getDid) > 0){
//											 echo "8";
												$fetchDid = mysqli_fetch_array($getDid, MYSQLI_ASSOC);
												$deptids = $fetchDid['id'];


												$staffq = mysqli_query( $this->db->connect(), "INSERT INTO `inv_staff_info`
													(`id`,`fullname`,`email`,`contact1`,`desg`,`group`,`company`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`)
													VALUES('$id','$name','$email','$contactno','$desg','$groupids','$compnayids','$deptids','1',
													'$locationids','1','$sta','0')");
//											 echo "INSERT INTO `inv_staff_info`
//											 			(`id`,`fullname`,`email`,`contact1`,`desg`,`group`,`company`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`)
//											 			VALUES('$id','$name','$email','$contactno','$desg','$groupids','$compnayids','$deptids','1',
//											 			'$locationids','1','$sta','0')";
//											
												if($staffq){
//												 echo "9";
													$adminq = mysqli_query( $this->db->connect(), "INSERT INTO `inv_r_admin` (`staff_id`,`name`,`hrmslogin`,`type`,`status`,`added_by_id`) VALUES ('$id','$name','true','User','1','0')");
													if($adminq){
//													 echo "10";
														$staffinfoo  = $this->indstaff($id);
														if($staffinfoo != false)
															return $staffinfoo;
														else
															return false;

													// return true;
													}
													else{
													// echo "INSERT INTO `inv_r_admin` (`staff_id`,`name`,`hrmslogin`,`type`,`status`,`added_by_id`) VALUES ('$id','$name','true','User','1','0')";
														return false;
													}
												}
												else{
													return false;
												// echo "False INSERT INTO `inv_staff_info`
												// 		(`id`,`fullname`,`email`,`contact1`,`desg`,`group`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`)
												// 		VALUES('$id','$name','$email','$contactno','$desg','$group','$dept','1',
												// 		'$locname','1','$sta','0')";
												}
												
											}
											else{
												return false;
											// echo  "SELECT `id` FROM `inv_os_dept` WHERE `dept`='$dept' ";
											}
										}
										else{
											return false;
										// echo "INSERT INTO `inv_os_dept` (`dept`,`status`,`added_by`)  
											 // VALUES ('$dept','1','user') ON DUPLICATE KEY UPDATE `dept`='$dept',`status` = '1', `added_by`='user'";
										}

										
									}
									else{
										return false;
									// echo  "SELECT `id` FROM `inv_ls_location` WHERE `location`='$locname' ";
									}
								}
								else{
									return false;
								// echo "INSERT INTO `inv_ls_location` (`country`,`location`,`status`,`added_by`)  VALUES ('1','$company','1','user') ON DUPLICATE KEY UPDATE `country` = '1', `location`='$locname',`status` = '1', `added_by`='user'";
								}

							}
							else{
								return false;
							// echo  "SELECT `id` FROM `inv_os_company` WHERE `company`='$company' ";
							}
						}
						else{
							return false;
						// echo "INSERT INTO `inv_os_company` (`group`,`company`,`status`,`added_by`)  VALUES ('$groupids','$company','1','user') ON DUPLICATE KEY UPDATE `group` = '$groupids', `company`='$company',`status` = '1', `added_by`='user'";
						}

					}
					else{
						return false;
					// echo "SELECT `id` FROM `inv_os_group` WHERE `group`='$group' ";
					}
				}
				else{
					return false;
				// echo "INSERT INTO `inv_os_group` (`group`,`status`,`added_by`) 
						 // VALUES ('$group','1','user') ON DUPLICATE KEY UPDATE `group` = '$group', `status` = '1', `added_by`='user'";
				}
			}
		}


		public function updateLog($staffid,$pdtCode){
			$log = mysqli_query( $this->db->connect(), "INSERT INTO `pdt_alloc_log`
				(`staffid`,`pdtcode`,`action`)
				VALUES('$staffid','$pdtCode','ReAssign')");

			$this->db->close($this->db->connect());

			if($log){
				$updatepdt = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_info` SET `status` = 'Used' WHERE `id`='$pdt_code' ");

				return true;
			}
			else{
				return false;
			}
		}

		public function updateLog1($staffid,$pdtCode,$action){
			$log = mysqli_query( $this->db->connect(), "INSERT INTO `pdt_alloc_log`
				(`staffid`,`pdtcode`,`action`)
				VALUES('$staffid','$pdtCode','$action')");

			

			$this->db->close($this->db->connect());

			if($log){
				$updatepdt = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_info` SET `status` = 'Used & Re-Store' WHERE `id`='$pdt_code' ");
				return true;
			}
			else{
				return false;
			}
		}

		public function pdtLogApi($staffid){
			echo "hello test";
		}
		

	}
	?>