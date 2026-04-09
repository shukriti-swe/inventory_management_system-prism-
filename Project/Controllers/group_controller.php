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

	public function insertGroup($group, $details, $status, $user){
		$insGrp = mysqli_query($this->db->connect(), "INSERT INTO `inv_os_group` (`group`,`details`,`status`,`added_by`) VALUES('$group','$details','$status','$user')");

		
		$this->db->close($this->db->connect());

		if($insGrp){
	       	// echo "true";
			return true;
		} else {
	       	// echo "false";
			return false;
		}
	}

	public function isExisted($group){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_os_group` WHERE `group'=$group' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updateGroup($grp_id, $group, $details, $status, $user){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		 $updateGrp = mysqli_query($this->db->connect(), "UPDATE `inv_os_group` SET `group`='$group',`details`='$details', `status`='$status', `updated_at` = '$date'  WHERE `id`='$grp_id'");

		 $this->db->close($this->db->connect());

		 if($updateGrp){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function groupInfo(){
			$groupList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_os_group` ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($groupList){
				return $groupList;
			} else {
				return false;
			}
		}

		public function deletegroup($grp_id){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_os_group` WHERE `id`='$grp_id'");

			$this->db->close($this->db->connect());
			
			if($delete){
				return true;
			} else {
				return false;
			}
		}
		

	}
	?>