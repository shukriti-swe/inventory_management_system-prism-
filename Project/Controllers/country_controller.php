<?php

class country_controller {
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

	public function insertCountry($country, $details, $status, $user){
		$insCountry = mysqli_query($this->db->connect(), "INSERT INTO `inv_ls_country` (`country`,`details`,`status`,`added_by`) VALUES('$country','$details','$status','$user')");

		$this->db->close($this->db->connect());
		
		if($insCountry){
	       	// echo "true";
			return true;
		} else {
	       	// echo "false";
			return false;
		}
	}

	public function isExisted($country){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_ls_country` WHERE `country'=$country' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updateCountry($country_id, $country, $details, $status, $user){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		 $updateCntry = mysqli_query($this->db->connect(), "UPDATE `inv_ls_country` SET `country`='$country',`details`='$details', `status`='$status', `updated_at` = '$date'  WHERE `id`='$country_id'");

		 $this->db->close($this->db->connect());

		 if($updateCntry){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function countryInfo(){
			$countryList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_ls_country` ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($countryList){
				return $countryList;
			} else {
				return false;
			}
		}

		public function deleteCountry($country_id){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_ls_country` WHERE `id`='$country_id'");

			$this->db->close($this->db->connect());

			if($delete){
				return true;
			} else {
				return false;
			}
		}
		

	}
	?>