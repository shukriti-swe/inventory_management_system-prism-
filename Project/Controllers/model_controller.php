<?php

class model_controller {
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

	public function insertModel($brandid, $cat_id, $model, $user){
		
		$ins_model = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_pdt_model` (`brand`,`catid`,`model`,`added_by_id`) VALUES('$brandid','$cat_id','$model','$user')");

		$this->db->close($this->db->connect());

		if($ins_model)
			return true;
		else{
			echo "INSERT INTO `inv_p_pdt_model` (`brand`,`catid`,`model`,`added_by_id`) VALUES('$brandid','$cat_id','$model','$user')";
			return false;
		}
		
	}

	public function isExisted($id){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_p_pdt_model` WHERE `id'=$id' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}

	public function updateModel($id, $brandid, $cat_id, $model, $user){

		$up_Model = mysqli_query($this->db->connect(), "UPDATE `inv_p_pdt_model` SET `brand`='$brandid',`catid`='$cat_id', 
			`model`='$model', `added_by_id`='$user'  WHERE `id`='$id'");

		$this->db->close($this->db->connect());

		if($up_Model)
			return true;
		else 
			return false;

	}

	public function modelInfo(){

		$dataview = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`catid`,t2.`cat_name`, t1.`brand` AS brand_id, t3.`brand`, t1.`model`
			FROM `inv_p_pdt_model` t1
			INNER JOIN `inv_p_pdt_cat` t2 
			ON  t1.`catid` = t2.`cat_id`
			INNER JOIN `inv_p_brand_info` t3 
			ON  t1.`brand` = t3.`id` 
			ORDER BY t1.`model` ASC");

		$this->db->close($this->db->connect());


		if($dataview){
			return $dataview;
		} else {
			return false;
		}
	}

	public function deleteModel($id){
		$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_p_pdt_model` WHERE `id`='$id' ");

		$this->db->close($this->db->connect());

		if($delete){
			return true;
		} else {
			return false;
		}
	}

	public function allCategory(){
		$category = mysqli_query($this->db->connect(), "SELECT `cat_id`,`cat_name` FROM `inv_p_pdt_cat` ORDER BY `cat_name` ASC");

		$this->db->close($this->db->connect());

		if($category){
			return $category;
		} else {
			return false;
		}
	}
	public function allBrand(){
		$brand = mysqli_query($this->db->connect(), "SELECT `id`,`brand` FROM `inv_p_brand_info`  ORDER BY `brand` ASC");

		$this->db->close($this->db->connect());

		if($brand){
			return $brand;
		} else {
			return false;
		}
	}
	

}
?>