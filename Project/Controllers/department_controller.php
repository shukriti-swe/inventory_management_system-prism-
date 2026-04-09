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

	public function insertDept($dept, $details, $status, $user){
		$insDept = mysqli_query($this->db->connect(), "INSERT INTO `inv_os_dept` (`dept`,`details`,`status`,`added_by`) VALUES('$dept','$details','$status','$user')");

		
		$this->db->close($this->db->connect());

		if($insDept){
	       	// echo "true";
			return true;
		} else {
	       	// echo "false";
			return false;
		}
	}

	public function isExisted($dept){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_os_dept` WHERE `dept'=$dept' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updateDept($dept_id, $dept, $details, $status, $user){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		 $updateDept = mysqli_query($this->db->connect(), "UPDATE `inv_os_dept` SET `dept`='$dept',`details`='$details', `status`='$status', `updated_at` = '$date'  WHERE `id`='$dept_id'");

		 $this->db->close($this->db->connect());

		 if($updateDept){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function deptInfo(){
			$deptList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_os_dept` ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($deptList){
				return $deptList;
			} else {
				return false;
			}
		}

		public function deleteLocation($dept_id){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_os_dept` WHERE `id`='$dept_id'");

			$this->db->close($this->db->connect());
			
			if($delete){
				return true;
			} else {
				return false;
			}
		}
		

	}
	?>