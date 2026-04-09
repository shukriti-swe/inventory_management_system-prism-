<?php

class building_controller {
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

	public function insertBuilding($location, $building, $address, $status, $user){
		$insLBuild = mysqli_query($this->db->connect(), "INSERT INTO `inv_ls_building` (`location`,`building`,`details`,`status`,`added_by`) VALUES('$location','$building','$address','$status','$user')");

		$this->db->close($this->db->connect());

		if($insLBuild){
	       	// echo "true";
			return true;
		} else {
	       	// echo "false";
			return false;
		}
	}

	public function isExisted($building){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_ls_building` WHERE `building'=$building' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updateBuilding($build_id, $location, $building, $address, $status, $user){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		 $updateBuild = mysqli_query($this->db->connect(), "UPDATE `inv_ls_building` SET `location`='$location',`building`='$building',`details`='$address', `status`='$status', `updated_at` = '$date'  WHERE `id`='$build_id'");
		 // echo "UPDATE `inv_ls_building` SET `location`='$location',`building`='$building',`details`='$address', `status`='$status', `updated_at` = '$date'  WHERE `id`='$build_id'";

		 $this->db->close($this->db->connect());

		 if($updateBuild){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function buildingInfo(){
			$buildingList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_ls_building` ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($buildingList){
				return $buildingList;
			} else {
				return false;
			}
		}

		public function deleteBuilding($build_id){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_ls_building` WHERE `id`='$build_id'");

			$this->db->close($this->db->connect());

			if($delete){
				return true;
			} else {
				return false;
			}
		}

		public function allLocation(){
			$location = mysqli_query($this->db->connect(), "SELECT `id`,`location` FROM `inv_ls_location` WHERE `status`='1' ORDER BY `location` ASC");

			$this->db->close($this->db->connect());
			
			if($location){
				return $location;
			} else {
				return false;
			}
		}
		

	}
	?>