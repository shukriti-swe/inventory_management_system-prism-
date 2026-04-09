<?php

class brand_controller {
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

	public function insertBrand($brand){
		$insBrand = mysqli_query($this->db->connect(), "INSERT INTO `inv_p_brand_info`(`brand`) VALUES('$brand')");

		
		$this->db->close($this->db->connect());

		if($insBrand){
	       	// echo "true";
			return true;
		} else {
	       	// echo "false";
			return false;
		}
	}

	public function isExisted($brand){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_p_brand_info` WHERE `brand'=$brand' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updateBrand($brand, $crntValue){
		$updateBrand = mysqli_query($this->db->connect(), "UPDATE inv_p_brand_info SET `brand`='$brand' WHERE `brand`='$crntValue'");

		$this->db->close($this->db->connect());

		if($updateBrand){
			return true;
		} else {
			return false;
		}
	}

	public function BrandInfo(){
		$brandList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_p_brand_info` ORDER BY `id` ASC");

		$this->db->close($this->db->connect());

		if($brandList){
			return $brandList;
		} else {
			return false;
		}
	}

	public function deleteBrand($delBrand){
		$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_p_brand_info` WHERE `brand`='$delBrand'");

		$this->db->close($this->db->connect());
		
		if($delete){
			return true;
		} else {
			return false;
		}
	}
	

}
?>