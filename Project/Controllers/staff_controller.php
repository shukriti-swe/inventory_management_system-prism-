<?php

class staff_controller {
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

	public function insertStaff($id, $fullname, $contact1, $contact2, $email, $desg, $group, $company, $dept, $country, $location, $building, $status, $userid){

		$insStaff = mysqli_query($this->db->connect(), "INSERT INTO `inv_staff_info` (`id`,`fullname`,`contact1`,`contact2`,`email`,`desg`,`group`,`company`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`) VALUES('$id','$fullname','$contact1','$contact2','$email','$desg','$group','$company','$dept','$country','$location','$building','$status','$userid')");
		// echo  "INSERT INTO `inv_staff_info` (`id`,`fullname`,`contact1`,`contact2`,`email`,`desg`,`group`,`company`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`) VALUES('$id','$fullname','$contact1','$contact2','$email','$desg','$group','$company','$dept','$country','$location','$building','$status','$userid')";
  		// echo "INSERT INTO `inv_staff_info` (`id`,`fullname`,`contact1`,`contact2`,`email`,`desg`,`group`,`company`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`) VALUES('$id','$fullname','$contact1','$contact2','$email','$desg','$group','$company','$dept','$country','$location','$building','$status','$userid')";
		
		$this->db->close($this->db->connect());

		if($insStaff){
			// echo "true";
			return true;
		} else {
			// echo "INSERT INTO `inv_staff_info` (`id`,`fullname`,`contact1`,`contact2`,`email`,`desg`,`group`,`company`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`) VALUES('$id','$fullname','$contact1','$contact2','$email','$desg','$group','$company','$dept','$country','$location','$building','$status','$userid')";
			return false;
		}
	}

	public function isExisted($staffid){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_staff_info` WHERE `id`='$staffid' ");
		// echo "SELECT * FROM `inv_staff_info` WHERE `id`='$staffid' ";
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


	public function updateStaff($id, $fullname, $contact1, $contact2, $email, $desg, $group, $company, $dept, $country, $location, $building, $status, $userid){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz));
		$dt->setTimestamp($timestamp); 
		$date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		$updateStaff= mysqli_query($this->db->connect(), "UPDATE `inv_staff_info` SET `fullname`='$fullname',`contact1`='$contact1',`contact2`='$contact2',`email`='$email',`desg`='$desg',`group`='$group',`company`='$company',`dept`='$dept',`country`='$country',`location`='$location',`building`='$building',`status`='$status',`added_by_id`='$userid',`updated_at` = '$date'  WHERE `id`='$id'");

		$this->db->close($this->db->connect());
		
		if($updateStaff){
			return true;
		} else {
			return false;
		}
	}
	public function upStaffBuilding($id, $building,  $userid){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz));
		$dt->setTimestamp($timestamp); 
		$date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		$updateStaff= mysqli_query($this->db->connect(), "UPDATE `inv_staff_info` SET `building`='$building',`added_by_id`='$userid',`updated_at` = '$date'  WHERE `id`='$id'");

		if($updateStaff){
			return true;
		} else {
			return false;
		}
	}

	public function staffInfo($start_from, $limit){
		 // $staffList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_staff_info` ORDER BY `id` ASC");
		$staffList = mysqli_query($this->db->connect(), "SELECT t1.`id`, t1.`fullname`,t1.`email`,t1.`contact1`,t1.`contact2`,t1.`desg`,t1.`dept` as dept_id, t4.`dept`, t1.`company` AS com_id,t3.`company`,t1.`building` AS buil_id,t2.`building`, t1.`location` AS loc_id,t5.`location`,t1.`status`,t1.`created_at`,t1.`updated_at`, t1.`added_by_id` FROM `inv_staff_info`t1 
			LEFT JOIN `inv_ls_building` t2 ON t1.`building` = t2.`id`
			JOIN `inv_os_company` t3 ON t1.`company` = t3.`id`
			JOIN `inv_os_dept` t4 ON t1.`dept` = t4.`id`
			JOIN `inv_ls_location` t5 ON t1.`location` = t5.`id`ORDER BY t1.`created_at` DESC
			LIMIT $start_from, $limit ");
		$this->db->close($this->db->connect());

		if($staffList){
			return $staffList;
		} else {
			return false;
		}
	}
	public function srchStaff($srcValue){
		 // $staffList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_staff_info` ORDER BY `id` ASC");
		$staffList = mysqli_query($this->db->connect(), "SELECT t1.`id`, t1.`fullname`,t1.`email`,t1.`contact1`,t1.`contact2`,t1.`desg`,t1.`dept` as dept_id, t4.`dept`, t1.`company` AS com_id,t3.`company`,t1.`building` AS buil_id,t2.`building`, t1.`location` AS loc_id,t5.`location`,t1.`status`,t1.`created_at`,t1.`updated_at`, t1.`added_by_id` FROM `inv_staff_info`t1 
			LEFT JOIN `inv_ls_building` t2 ON t1.`building` = t2.`id`
			JOIN `inv_os_company` t3 ON t1.`company` = t3.`id`
			JOIN `inv_os_dept` t4 ON t1.`dept` = t4.`id`
			JOIN `inv_ls_location` t5 ON t1.`location` = t5.`id`
			WHERE t1.`id` LIKE '%$srcValue%' OR t1.`fullname` LIKE '%$srcValue%' 
			OR t1.`contact1` LIKE '%$srcValue%' OR t1.`company` LIKE '%$srcValue%' ");
		
		$this->db->close($this->db->connect());

		if($staffList){
			return $staffList;
		} else {
			
			return false;
		}
	}

	public function deleteStaff($staff_id){
		$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_staff_info` WHERE `id`='$staff_id'");

		$this->db->close($this->db->connect());
		
		if($delete){
			return true;
		} else {
			return false;
		}
	}

	public function allBuilding($location){
		$building = mysqli_query($this->db->connect(), "SELECT `id`,`building` FROM `inv_ls_building` WHERE `status` = '1' 
			AND `location`='$location' ORDER BY `building` ASC");

		$this->db->close($this->db->connect());

		if($building){
			return $building;
		} else {
			return false;
		}
	}
	public function allLocation(){
		$lcoation = mysqli_query($this->db->connect(), "SELECT `id`,`location` FROM `inv_ls_location` WHERE `status` = '1'  
			ORDER BY `location` ASC");

		$this->db->close($this->db->connect());

		if($lcoation){
			return $lcoation;
		} else {
			return false;
		}
	}
	public function fillLoc_Conuntry($building_id){
		$loc_country = mysqli_query($this->db->connect(), "SELECT t1.`id` AS build_id,t1.`building`,t2.`id` AS loc_id,t2.`location`,t3.`id` AS country_id ,t3.`country` FROM `inv_ls_building` t1 
			JOIN `inv_ls_location` t2 ON t1.`location` = t2.`id`
			JOIN `inv_ls_country` t3 ON t2.`country` = t3.`id`
			WHERE t1.`id` = '$building_id'");

		$this->db->close($this->db->connect());

		if($loc_country){
			return $loc_country;
		} else {
			return false;
		}
	}	
	public function fillBuild_Conuntry($Locaiton_id){
		$build_country = mysqli_query($this->db->connect(), "SELECT t1.`id` AS loc_id,t1.`location`,t2.`id` AS country_id ,t2.`country` FROM `inv_ls_location` t1 
			JOIN `inv_ls_country` t2 ON t1.`country` = t2.`id`
			WHERE t1.`id` = '$Locaiton_id'");

		$this->db->close($this->db->connect());

		if($build_country){
			return $build_country;
		} else {
			return false;
		}
	}	

	public function allCompany(){
		$company = mysqli_query($this->db->connect(), "SELECT `id`,`company` FROM `inv_os_company` WHERE `status` = '1' ORDER BY `company` ASC");

		$this->db->close($this->db->connect());

		if($company){
			return $company;
		} else {
			return false;
		}
	}

	public function fill_group($com_id){
		$group_f = mysqli_query($this->db->connect(), "SELECT t1.`id` AS com_id,t1.`company`,t2.`id` AS group_id,t2.`group`
			FROM `inv_os_company` t1 
			JOIN `inv_os_group` t2 ON t1.`group` = t2.`id`
			WHERE t1.`id` = '$com_id' ");
		$this->db->close($this->db->connect());
		
		if($group_f){
			return $group_f	;
		} else {
			return false;
		}
	}
	public function allDept(){
		$dept = mysqli_query($this->db->connect(), "SELECT `id`,`dept` FROM `inv_os_dept` WHERE `status` = '1' ORDER BY `dept` ASC");

		$this->db->close($this->db->connect());
		
		if($dept){
			return $dept;
		} else {
			return false;
		}
	}


}
?>