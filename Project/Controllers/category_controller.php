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

	public function insertCategory($cat_name, $cat_short, $cat_desc, $is_serial, $assigntype, $user){
		$insCate = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_pdt_cat` (`cat_name`,`cat_shortname`,`cat_desc`,`catserial`,`assigntype`,`added_by`) VALUES('$cat_name','$cat_short','$cat_desc','$is_serial','$assigntype','$user')");
		 // echo "INSERT INTO `inv_p_pdt_cat` (`cat_name`,`cat_shortname`,`cat_desc`,`catserial`,`assigntype`,`added_by`) VALUES('$cat_name','$cat_short','$cat_desc','$is_serial','$assigntype','$user')";
		
		$this->db->close($this->db->connect());

		if($insCate){
	       	// echo "true";
			return true;
		} else {
	       	// echo "false";
			return false;
		}
	}

	public function isExisted($category){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_p_pdt_cat` WHERE `cat_name'=$category' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updateCategory($id, $cat_name, $cat_short, $cat_desc, $is_serial, $assigntype, $user){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		 $updateCate = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_cat` SET `cat_name`='$cat_name',`cat_shortname`='$cat_short', `cat_desc`='$cat_desc', `catserial`='$is_serial', `assigntype`='$assigntype', `updated_at` = '$date',`added_by`='$user'  WHERE `cat_id`='$id'");
		 // echo "UPDATE `inv_p_pdt_cat` SET `cat_name`='$cat_name',`cat_shortname`='$cat_short', `cat_desc`='$cat_desc', `catserial`='$is_serial', `assigntype`='$assigntype', `updated_at` = '$date',``added_by``='$user'  WHERE `cat_id`='$id'";

		 $this->db->close($this->db->connect());

		 
		 if($updateCate){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function categoryInfo(){
			$categoryList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_p_pdt_cat`  ORDER BY `cat_id` ASC");

			$this->db->close($this->db->connect());

			if($categoryList){
				return $categoryList;
			} else {
				return false;
			}
		}

		public function deleteCategory($cat_id){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_p_pdt_cat` WHERE `cat_id`='$cat_id'");

			$this->db->close($this->db->connect());

			if($delete){
				return true;
			} else {
				return false;
			}
		}
		

	}
	?>