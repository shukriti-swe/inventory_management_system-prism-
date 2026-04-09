<?php

class engrtype_controller {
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

	public function insertEngrType($type){
		$insType = mysqli_query($this->db->connect(), "INSERT INTO `inv_tr_engrtype` (`type`) VALUES('$type')");

		
		$this->db->close($this->db->connect());

		if($insType){
	       	// echo "true";
			return true;

		} else {
	       	// echo "false";
	       	// echo "INSERT INTO `inv_tr_engrtype` (`type`) VALUES('$type')";
			return false;

		}
	}

	public function isExisted($type){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_tr_engrtype` WHERE `type'=$type' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updateEngrType($type, $crntValue){
		$updateType = mysqli_query($this->db->connect(), "UPDATE inv_tr_engrtype SET `type`='$type' WHERE `type`='$crntValue'");

		$this->db->close($this->db->connect());

		if($updateType){
			return true;
		} else {
			echo "UPDATE inv_tr_engrtype SET `type`='$type' WHERE `type`='$crntValue'";
			return false;

		}
	}

	public function EngrTypeInfo(){
		$TypeList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_tr_engrtype` ORDER BY `id` ASC");

		$this->db->close($this->db->connect());

		if($TypeList){	
			return $TypeList;
		} else {
			return false;
		}
	}

	public function deleteEngrType($delType){
		$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_tr_engrtype` WHERE `type`='$delType'");

		$this->db->close($this->db->connect());
		
		if($delete){
			return true;
		} else {
			return false;
		}
	}
	

}
?>