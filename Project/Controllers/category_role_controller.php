<?php

class category_role_controller {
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
// (`cat_id`,
// `catserial`,
// `cat_item`,
// `cat_item_value`,
// `added_by`)
	public function insertCateRole($cat_id, $cat_item, $item_value, $user){
		
		$inscat_role = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_cat_spec` (`cat_id`,`cat_item`,`cat_item_value`,`added_by`) VALUES('$cat_id','$cat_item','$item_value','$user')");

		$this->db->close($this->db->connect());

		if($inscat_role)
			return true;
		else
			return false;
		 // $update_Cat =  mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_cat` SET `catserial`='$isSerial' WHERE `cat_id`='$cat_id'");
		
	      // if($update_Cat){
	       	// echo "true";
		
	       // } else {
	       	// echo "false";
	           // return false;
	       // }
	}

	public function isExisted($id){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_p_cat_spec` WHERE `cat_id'=$id' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}
// ($cat_id, $is_sl, $cat_item ,$cat_new_item, $item_value, $user)

	public function updateCateRole($cat_id, $cat_item ,$cat_new_item, $item_value, $user){

		 // $update_Cat =  mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_cat` SET `catserial`='$isSerial' WHERE `cat_id`='$cat_id'");
		$updateCateRole = mysqli_query($this->db->connect(), "UPDATE `inv_p_cat_spec` SET `cat_item`='$cat_new_item',`cat_item_value`='$item_value', `added_by`='$user'  WHERE `cat_id`='$cat_id' AND `cat_item`='$cat_item'");

		$this->db->close($this->db->connect());

		if($updateCateRole)
			return true;
		else 
			return false;
	      // if($update_Cat){
		
	      //  } else{
	      //  		return false;
	      //  }
	}

	public function categoryRoleInfo(){

		
		$cateRoleList = mysqli_query($this->db->connect(), "SELECT t1.`cat_id`, t2.`cat_name`,t1.`cat_item`,t1.`cat_item_value` FROM `inv_p_cat_spec` t1
			INNER JOIN `inv_p_pdt_cat` t2
			ON  t1.cat_id = t2.cat_id ORDER BY t1.`cat_id` ASC");


		$this->db->close($this->db->connect());


		if($cateRoleList){
			return $cateRoleList;
		} else {
			return false;
		}
	}

	public function deleteCateRole($cat_id, $cat_item_name){
		$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_p_cat_spec` WHERE `cat_id`='$cat_id' AND `cat_item`='$cat_item_name'");

		$this->db->close($this->db->connect());

		if($delete){
			return true;
		} else {
			return false;
		}
	}

	public function allCategory(){
		$category = mysqli_query($this->db->connect(), "SELECT `cat_id`,`cat_name` FROM `inv_p_pdt_cat` ORDER BY `cat_shortname` ASC");

		$this->db->close($this->db->connect());
		
		if($category){
			return $category;
		} else {
			return false;
		}
	}
	

}
?>