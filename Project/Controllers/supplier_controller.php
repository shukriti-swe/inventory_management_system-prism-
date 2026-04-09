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

	function make_supplier_id($table,$field,$prefix,$id_length)
	{
		$query = mysqli_query($this->db->connect(), "SELECT MAX($field) AS `maxid` FROM $table");
		$fetch = mysqli_fetch_array($query,MYSQLI_ASSOC);
		
		$max_id= $fetch['maxid'];
		//echo $max_id;
		$prefix_length= strlen($prefix);
		
		$only_id=substr($max_id,$prefix_length);
		$new_id=(int)($only_id);
		$new_id++;
		
		$zero_count=$id_length-$prefix_length-strlen($new_id);
		$zero= str_repeat("0",$zero_count);	
		
		$made_id=$prefix.$zero.$new_id;
		
		return($made_id);
		
	}

	public function insertSupplier($name, $cn_person, $contact1, $contact2, $email, $address, $status, $user){
		$sup_id= $this->make_supplier_id('inv_supplier','id','SUP-',7);

		$insSup = mysqli_query($this->db->connect(), "INSERT INTO `inv_supplier` (`id`,`name`,`cn_person`,`contact1`,`contact2`,`email`,`address`,`status`,`added_by`) VALUES('$sup_id','$name','$cn_person','$contact1','$contact2','$email','$address','$status','$user')");
		
		$this->db->close($this->db->connect());
		
		if($insSup){
	       	// echo "true";
			return true;
		} else {
	       	// echo "false";
			return false;
		}
	}

	public function isExisted($sup_id){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_supplier` WHERE `id'=$sup_id' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());


		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updateSupplier($sup_id, $name, $cn_person, $contact1, $contact2, $email, $address, $status, $user){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		 $updateSup = mysqli_query($this->db->connect(), "UPDATE `inv_supplier` SET `name`='$name',`cn_person`='$cn_person',`contact1`='$contact1',`contact2`='$contact2',`email`='$email',`address`='$address',`status`='$status',`added_by`='$user',`updated_at` = '$date'  WHERE `id`='$sup_id'");
		 
		 // echo "UPDATE `inv_supplier` SET `name`='$name',`cn_person`='$cn_person',`contact1`='$contact1',`contact2`='$contact2',`email`='$email',`address`='$address',`status`='$status',`added_by`='$user',`updated_at` = '$date'  WHERE `id`='$sup_id'";
		 
		 $this->db->close($this->db->connect());

		 if($updateSup){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function supplierInfo(){
			$supList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_supplier` ORDER BY `id` DESC");

			$this->db->close($this->db->connect());

			if($supList){
				return $supList;
			} else {
				return false;
			}
		}

		public function deleteSupplier($sup_id){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_supplier` WHERE `id`='$sup_id'");

			$this->db->close($this->db->connect());
			
			if($delete){
				return true;
			} else {
				return false;
			}
		}
		

	}
	?>