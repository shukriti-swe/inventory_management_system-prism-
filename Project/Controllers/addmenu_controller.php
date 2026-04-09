<?php

class menu_controller {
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

	public function insertMenu($title, $url){
		$insert= mysqli_query($this->db->connect(), "INSERT INTO `inv_r_menu`(`title`,`url`) VALUES('$title','$url')");

			
		if($insert){
			// echo "true";
		   return true;
		} else {
			// echo "false";
		   return false;
		}

		mysql_close($this->db->close());
	}

	public function updateMenu($id, $title, $url){
		$updateBrand = mysqli_query($this->db->connect(), "UPDATE inv_r_menu SET `title`='$title' , `url`='$url' WHERE `id`='$id'");

		if($updateBrand){
		   return true;
		} else {
		   return false;
		}
		mysql_close($this->db->close());
	}

	public function MenuInfo(){
		$brandList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_r_menu` ORDER BY `id` ASC");

		if($brandList){
		   return $brandList;
		} else {
		   return false;
		}
		mysql_close($this->db->close());
	}

	public function deleteMenu($id){
		$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_r_menu` WHERE `id`='$id'");

		if($delete){
		   return true;
		} else {
		   return false;
		}
		mysql_close($this->db->close());
	}
		

}
?>