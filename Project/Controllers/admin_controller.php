<?php

class admin_controller {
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

	public function insertAdmin($id, $name, $hrms, $password, $type, $status, $userid){

		if($password == "" || strlen($password) == 0){
			$passwordHash = "";
			$salt = "";
			$encrypt_pass = "";
		}
		else{
			$salt = "misautomationinventory";
			$passwordHash = password_hash($password, PASSWORD_DEFAULT, array(
			    'cost' => 12,
			    'salt' => $salt,
			));
			$encrypt_pass = base64_encode($password);
		}
		


		$insAdm = mysqli_query($this->db->connect(), "INSERT INTO `inv_r_admin` (`staff_id`,`name`, `hrmslogin`, `hash`,`salt`,`encryptPass`,`type`,`status`,`added_by_id`) VALUES('$id','$name','$hrms','$passwordHash','$salt','$encrypt_pass','$type','$status','$userid') ON DUPLICATE KEY UPDATE `hrmslogin`= '$hrms' , `hash`='$passwordHash',`salt`='$salt',`encryptPass`='$encrypt_pass',`type`='$type',`status`='$status',`added_by_id`='$userid'");

  		
  		$this->db->close($this->db->connect());

		if($insAdm){
			// echo "true";
		   return true;
		} else {
			// echo "false";
			// echo "INSERT INTO `inv_r_admin` (`staff_id`,`name`, `hrmslogin`, `hash`,`salt`,`encryptPass`,`type`,`status`,`added_by_id`) VALUES('$id','$name','$hrms','$passwordHash','$salt','$encrypt_pass','$type','$status','$userid') ON DUPLICATE KEY UPDATE `hrmslogin`= '$hrms' , `hash`='$passwordHash',`salt`='$salt',`encryptPass`='$encrypt_pass',`type`='$type',`status`='$status',`added_by_id`='$userid'";
		   return false;
		}
	}

	public function isExisted($id){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_r_admin` WHERE `staff_id`='$id' ");
		// echo "SELECT * FROM `inv_user` WHERE `username`='$username' ";
		// $no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());
		if($isExist){
			if(mysqli_num_rows($isExist)>0){
			   return false;
			} else {
			   return true;
			}
		}else{
			return false;
		}
	}


	public function updateAdmin($id, $type, $status, $userid){
		 $tz = 'Asia/Dhaka';
		 $timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		 $updateAdm= mysqli_query($this->db->connect(), "UPDATE `inv_r_admin` SET `type`='$type',`status`='$status',`added_by_id`='$userid',`updated_at` = '$date'  WHERE `staff_id`='$id' ");

		 $this->db->close($this->db->connect());

	      if($updateAdm){
	           return true;
	       } else {
	           return false;
	       }
	}
	public function adminCount($userid){
		 $check = "false";

		 $checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$userid' ";
		 // echo $checkadmin;
		 $admininfo = mysqli_query($this->db->connect(), $checkadmin);

		 if($admininfo != false){
  			if(mysqli_num_rows($admininfo)>0)
  			{	
  				
  				while($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
  					$type = $admin['type'] ;
  					if($type == "Admin" || $type == "Developer")
  					{
  						$check = "true";
  						
  					}
  				}
  			}
  		 }
  		 // echo $check;
  		 if($check == "true"){
  		 	$query = "SELECT COUNT(*) AS cnt FROM `inv_r_admin` WHERE `type` != 'User' AND `type` != 'Common' AND `type` != 'Developer' ";
  		 	$c = 0;
  		 	$admCount = mysqli_query($this->db->connect(), $query);
	  		if($admCount != false){
				if(mysqli_num_rows($admCount)>0)
				{
		  // print_r(mysqli_fetch_array($admin_data,MYSQLI_ASSOC)
					$fetch_admin = mysqli_fetch_array($admCount,MYSQLI_ASSOC);
					$c = $fetch_admin['cnt'];
					
				}
			}
  		 } 
  		 else{
  		 	 $c = 0;
  		 	 $query = "SELECT * FROM `inv_r_admin` WHERE `added_by_id` = '$userid' AND `type` != 'User' AND `type` != 'Common' AND `type` != 'Developer'";
			 $checkadmlist = mysqli_query($this->db->connect(), $query);

			 if($checkadmlist != false){
	  			if(mysqli_num_rows($checkadmlist)>0)
	  			{	
	  				
	  				while($fetch_admin = mysqli_fetch_array($checkadmlist,MYSQLI_ASSOC)){

  						$id1 = $fetch_admin['staff_id'];
	  					$query .= "UNION ";
	  					$query .= "SELECT * FROM `inv_r_admin` WHERE `added_by_id` = '$id1' AND (`type` != 'User' AND `type` != 'Common' AND `type` != 'Developer') ";
	  					$a = mysqli_query($this->db->connect(), "SELECT * FROM `inv_r_admin` WHERE `added_by_id` = '$id1' ");
	  					if($a != false){
				  			if(mysqli_num_rows($a)>0)
				  			{	
				  				
				  				while($fetch_a = mysqli_fetch_array($a,MYSQLI_ASSOC)){
				  					$id2 = $fetch_admin['staff_id'];
				  					$query .= "UNION ";
				  					$query .= "SELECT * FROM `inv_r_admin` WHERE `added_by_id` = '$id2' AND (`type` != 'User' AND `type` != 'Common' AND `type` != 'Developer') ";
				  				}
					  		}
					  	}		
	  				}
	  			}
	  		}
	  		$admCount = mysqli_query($this->db->connect(), $query);

  		
	  		if($admCount != false){
				if(mysqli_num_rows($admCount)>0)
				{
		  // print_r(mysqli_fetch_array($admin_data,MYSQLI_ASSOC)
					while($fetch_admin = mysqli_fetch_array($admCount,MYSQLI_ASSOC)){
						$c++;
					}
				}
			}
  		 }
		 
  		
  		$this->db->close($this->db->connect());

      	return $c;
	}

	public function adminInfo($userid, $start_from, $limit){
		 $check = "false";

		 $checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$userid' ";
		 // echo $checkadmin;
		 $admininfo = mysqli_query($this->db->connect(), $checkadmin);

		 if($admininfo != false){
  			if(mysqli_num_rows($admininfo)>0)
  			{	
  				
  				while($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
  					$type = $admin['type'] ;
  					if($type == "Admin" || $type == "Developer")
  					{
  						$check = "true";
  						
  					}
  				}
  			}
  		 }
  		 // echo $check;
  		 if($check == "true"){
  		 	 $query = "SELECT * FROM `inv_r_admin` WHERE `type` != 'User' AND `type` != 'Common' AND `type` != 'Developer' ";
  		 } 
  		 else{
  		 	 $query = "SELECT * FROM `inv_r_admin` WHERE `added_by_id` = '$userid' AND `type` != 'User' AND `type` != 'Common' AND `type` != 'Developer'";
			 $checkadmlist = mysqli_query($this->db->connect(), $query);

			 if($checkadmlist != false){
	  			if(mysqli_num_rows($checkadmlist)>0)
	  			{	
	  				
	  				while($fetch_admin = mysqli_fetch_array($checkadmlist,MYSQLI_ASSOC)){

  						$id1 = $fetch_admin['staff_id'];
	  					$query .= "UNION ";
	  					$query .= "SELECT * FROM `inv_r_admin` WHERE `added_by_id` = '$id1' AND `type` != 'User' AND `type` != 'Common' AND `type` != 'Developer' ";
	  					$a = mysqli_query($this->db->connect(), "SELECT * FROM `inv_r_admin` WHERE `added_by_id` = '$id1' ");
	  					if($a != false){
				  			if(mysqli_num_rows($a)>0)
				  			{	
				  				
				  				while($fetch_a = mysqli_fetch_array($a,MYSQLI_ASSOC)){
				  					$id2 = $fetch_admin['staff_id'];
				  					$query .= "UNION ";
				  					$query .= "SELECT * FROM `inv_r_admin` WHERE `added_by_id` = '$id2' AND `type` != 'User' AND `type` != 'Common' AND `type` != 'Developer' ";
				  				}
					  		}
					  	}		
	  				}
	  			}
	  		}
  		 }
		 
  		$query .= "ORDER BY `staff_id` ASC  LIMIT $start_from, $limit";
  		// echo $query;
  		$admList = mysqli_query($this->db->connect(), $query);

  		$this->db->close($this->db->connect());

      	if($admList){
       	    return $admList;
       	} else {
       	    return false;
       	}
	}
	public function srcAdmin($userid, $srcID){
		 $check = "false";

		 $checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$userid' ";
		 // echo $checkadmin;
		 $admininfo = mysqli_query($this->db->connect(), $checkadmin);

		 if($admininfo != false){
  			if(mysqli_num_rows($admininfo)>0)
  			{	
  				
  				while($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
  					$type = $admin['type'] ;
  					if($type == "Admin" || $type == "Developer")
  					{
  						$check = "true";
  						
  					}
  				}
  			}
  		 }
  		 // echo $check;
  		 if($check == "true"){
  		 	 $query = "SELECT * FROM `inv_r_admin` WHERE  `type` != 'User' AND `type` != 'Common' AND `type` != 'Developer' AND (`staff_id` LIKE '%$srcID%' OR `added_by_id` LIKE '%$srcID%' OR `type` LIKE '%$srcID%' OR `status` LIKE '%$srcID%') ";
  		 	 // echo $query;
  		 } 
  		 else{
  		 	 $query = "SELECT * FROM `inv_r_admin` WHERE  `type` != 'User' AND `type` != 'Common' AND `type` != 'Developer' AND (`added_by_id` = '$userid' AND (`staff_id` LIKE '%$srcID%' OR `added_by_id` LIKE '%$srcID%' OR `type` LIKE '%$srcID%' OR `status` LIKE '%$srcID%')) ";
			 $checkadmlist = mysqli_query($this->db->connect(), $query);

			 if($checkadmlist != false){
	  			if(mysqli_num_rows($checkadmlist)>0)
	  			{	
	  				
	  				while($fetch_admin = mysqli_fetch_array($checkadmlist,MYSQLI_ASSOC)){

  						$id1 = $fetch_admin['staff_id'];
	  					$query .= "UNION ";
	  					$query .= "SELECT * FROM `inv_r_admin` WHERE `type` != 'User' AND `type` != 'Common' AND `type` != 'Developer' AND (`added_by_id` = '$id1' AND (`staff_id` LIKE '%$srcID%' OR `added_by_id` LIKE '%$srcID%' OR `type` LIKE '%$srcID%' OR `status` LIKE '%$srcID%')) ";
	  					$a = mysqli_query($this->db->connect(), "SELECT * FROM `inv_r_admin` WHERE `added_by_id` = '$id1' ");
	  					if($a != false){
				  			if(mysqli_num_rows($a)>0)
				  			{	
				  				
				  				while($fetch_a = mysqli_fetch_array($a,MYSQLI_ASSOC)){
				  					$id2 = $fetch_admin['staff_id'];
				  					$query .= "UNION ";
				  					$query .= "SELECT * FROM `inv_r_admin` WHERE  `type` != 'User' AND `type` != 'Common' AND `type` != 'Developer' AND (`added_by_id` = '$id2' AND (`staff_id` LIKE '%$srcID%' OR `added_by_id` LIKE '%$srcID%' OR `type` LIKE '%$srcID%' OR `status` LIKE '%$srcID%')) ";
				  				}
					  		}
					  	}		
	  				}
	  			}
	  		}
  		 }

  		// echo $query;
  		$admList = mysqli_query($this->db->connect(), $query);


  		$this->db->close($this->db->connect());

      	if($admList){
       	    return $admList;
       	} else {
       	    return false;
       	}
	}

	public function deleteAdmin($adm_id){
		 $delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_r_admin` WHERE `staff_id`='$adm_id'");

		 $this->db->close($this->db->connect());

	      if($delete){
	           return true;
	       } else {
	           return false;
	       }
	}

	public function allStaff($data){
		$staffid = mysqli_query($this->db->connect(), "SELECT `inv_staff_info`.`id` as id FROM   `inv_staff_info`
														WHERE  `inv_staff_info`.`id` NOT IN 
														(SELECT `inv_r_admin`.`staff_id` FROM   `inv_r_admin`) 
														AND `inv_staff_info`.`id` NOT LIKE 'C%'
														AND  `inv_staff_info`.`id` LIKE '%$data%' 
														UNION SELECT `inv_r_admin`.`staff_id` as id from `inv_r_admin` 
														WHERE `inv_r_admin`.`type` = 'User' AND  `inv_r_admin`.`staff_id` LIKE '%$data%'");
		
		$this->db->close($this->db->connect());


		if($staffid){
		   return $staffid;
		} else {
		   return false;
		}
	}

	public function indstaff($id){
		$staffind = mysqli_query($this->db->connect(), "SELECT `id`,`fullname`,`location` FROM `inv_staff_info` WHERE `id`='$id' ");

		 $this->db->close($this->db->connect());
		

		if($staffind){
		   return $staffind;
		} else {
		   return false;
		}
	}
		

}
?>