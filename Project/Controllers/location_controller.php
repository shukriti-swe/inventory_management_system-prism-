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

	public function insertLocation($country, $location, $address, $status, $user){
		$insLoc = mysqli_query($this->db->connect(), "INSERT INTO `inv_ls_location` (`country`,`location`,`address`,`status`,`added_by`) VALUES('$country','$location','$address','$status','$user')");

  			// echo "INSERT INTO `inv_ls_location` (`country`,`location`,`address`,`status`,`added_by`) VALUES('$country',$location','$address','$status','$user')";
		$this->db->close($this->db->connect());

		if($insLoc){
	       	// echo "true";
			return true;
		} else {
	       	// echo "false";
			return false;
		}
	}

	public function isExisted($location){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_ls_location` WHERE `location'=$location' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updateLocation($loc_id, $country, $location, $address, $status, $user){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		 $updateLoc = mysqli_query($this->db->connect(), "UPDATE `inv_ls_location` SET `country`='$country',`location`='$location',`address`='$address', `status`='$status', `updated_at` = '$date'  WHERE `id`='$loc_id'");


		 $this->db->close($this->db->connect());

		 if($updateLoc){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function locationInfo(){
			$locationList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_ls_location` ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($locationList){
				return $locationList;
			} else {
				return false;
			}
		}

		public function deleteLocation($loc_id){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_ls_location` WHERE `id`='$loc_id'");

			$this->db->close($this->db->connect());

			if($delete){
				return true;
			} else {
				return false;
			}
		}

		public function allCountry(){
			$country = mysqli_query($this->db->connect(), "SELECT `id`,`country` FROM `inv_ls_country` WHERE `status` = '1' ORDER BY `id` ASC");

			$this->db->close($this->db->connect());
			
			if($country){
				return $country;
			} else {
				return false;
			}
		}
		

	}
	?>