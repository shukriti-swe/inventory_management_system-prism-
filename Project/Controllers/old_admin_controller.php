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

	public function insertAdmin($uname, $name, $contact1, $contact2, $email, $password, $type, $location, $department, $status, $user,$userid){
		$salt = "misautomationinventory";
		$passwordHash = password_hash($password, PASSWORD_DEFAULT, array(
			'cost' => 12,
			'salt' => $salt,
		));


		$insAdm = mysqli_query($this->db->connect(), "INSERT INTO `inv_user` (`username`,`name`,`contactno1`,`contactno2`,`email`,`hash`,`salt`,`type`,`location`,`department`,`status`,`added_by`,`added_by_id`) VALUES('$uname','$name','$contact1','$contact2','$email','$passwordHash','$salt','$type','$location','$department','$status','$user','$userid')");

  		// echo "INSERT INTO `inv_user` (`username`,`name`,`contactno1`,`contactno2`,`email`,`hash`,`salt`,`type`,`location`,`department`,`status`,`added_by`,`added_by_id`) VALUES('$uname','$name','$contact1','$contact2','$email','$passwordHash','$salt','$type','$location','$department','$status','$user','$userid')";

		$this->db->close($this->db->connect());

		if($insAdm){
			// echo "true";
			return true;
		} else {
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


	public function updateAdmin($id, $uname, $name, $contact1, $contact2, $email, $type, $location, $department, $status, $user,$userid){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		// $salt = "misautomationinventory";
		// $passwordHash = password_hash($password, PASSWORD_DEFAULT, array(
		//     'cost' => 12,
		//     'salt' => $salt,
		// ));


		 $updateAdm= mysqli_query($this->db->connect(), "UPDATE `inv_user` SET `username`='$uname',`name`='$name',`contactno1`='$contact1',`contactno2`='$contact2',`email`='$email',`type`='$type',`location`='$location',`department`='$department',`status`='$status',`added_by`='$user',`added_by_id`='$userid',`updated_at` = '$date'  WHERE `id`='$id'");

		 $this->db->close($this->db->connect());

		 if($updateAdm){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function adminInfo($userid){
			$admList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_user` WHERE `added_by_id` = '$userid' ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($admList){
				return $admList;
			} else {
				return false;
			}
		}

		public function deleteAdmin($adm_id){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_user` WHERE `id`='$adm_id'");

			$this->db->close($this->db->connect());

			if($delete){
				return true;
			} else {
				return false;
			}
		}

		public function allLocation(){
			$location = mysqli_query($this->db->connect(), "SELECT `id`,`location` FROM `inv_location` ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($location){
				return $location;
			} else {
				return false;
			}
		}
		public function allDept(){
			$dept = mysqli_query($this->db->connect(), "SELECT `id`,`dept` FROM `inv_dept` ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($dept){
				return $dept;
			} else {
				return false;
			}
		}
		

	}
	?>