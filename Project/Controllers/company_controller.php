<?php

class category_controller {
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

	public function insertCompany($company, $group, $details, $status, $user){
		$insCom = mysqli_query($this->db->connect(), "INSERT INTO `inv_os_company` (`company`,`group`,`details`,`status`,`added_by`) VALUES('$company', '$group', '$details', '$status', '$user')");

		$this->db->close($this->db->connect());

		
		if($insCom){
	       	// echo "true";
			return true;
		} else {
	       	// echo "false";
			return false;
		}
	}

	public function isExisted($company){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_os_company` WHERE `company'=$company' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updateCompany($company_id, $group, $company, $details, $status, $user){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		 $updateCom = mysqli_query($this->db->connect(), "UPDATE `inv_os_company` SET `company`='$company',`group`='$group',`details`='$details', `status`='$status', `updated_at` = '$date'  WHERE `id`='$company_id'");

		 $this->db->close($this->db->connect());

		 if($updateCom){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function companyInfo(){
			$comList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_os_company` ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($comList){
				return $comList;
			} else {
				return false;
			}
		}

		public function deletecompany($company_id){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_os_company` WHERE `id`='$company_id'");

			$this->db->close($this->db->connect());

			if($delete){
				return true;
			} else {
				return false;
			}
		}
		public function allGroup(){
			$group = mysqli_query($this->db->connect(), "SELECT `id`,`group` FROM `inv_os_group` WHERE `status` = '1' ORDER BY `group` ASC");

			$this->db->close($this->db->connect());

			if($group){
				return $group;
			} else {
				return false;
			}
		}
		

	}
	?>