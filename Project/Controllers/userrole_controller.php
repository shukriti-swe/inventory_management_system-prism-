<?php

class userrole_controller {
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

	public function insertPerm($menuid, $userid, $is_create, $is_read, $is_update, $is_delete, $added_by_id){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");

		 $insPerm = mysqli_query($this->db->connect(), "INSERT INTO `inv_r_menu_perm` (`menuid`,`userid`,`is_create`,`is_read`,`is_update`,`is_delete`,`perm_date`,`added_by_id`) VALUES('$menuid','$userid','$is_create','$is_read','$is_update','$is_delete', '$date', '$added_by_id') ");
		 // echo  "INSERT INTO `inv_r_menu_perm` (`menuid`,`userid`,`is_create`,`is_read`,`is_update`,`is_delete` `perm_date`, `added_by_id`) VALUES('$menuid','$userid','$is_create','$is_read','$is_update','$is_delete', '$date', '$added_by_id') ";
		 
		 $this->db->close($this->db->connect());

		 if($insPerm){
	       	// echo "true";
		 	return true;
		 } else {
	       	// echo "false";
		 	return false;
		 }

		}

		
		public function isExisted($menuid, $userid){
			$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `inv_r_menu_perm` WHERE `menuid`='$menuid' AND `userid`='$userid'  ");
		// echo "SELECT * FROM `inv_r_menu_perm` WHERE `menuid`='$menuid' AND `userid`='$userid'  ";
			$no_of_rows = mysqli_num_rows($isExist);
			$this->db->close($this->db->connect());

			if($no_of_rows > 0){
			// echo "menu found";
				return true;
			} else {
				return false;
			}
		}


		public function updatePermission($menuid, $userid, $is_create, $is_read, $is_update, $is_delete, $added_by_id){
			$tz = 'Asia/Dhaka';
			$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;
		 if($this->isExisted($menuid, $userid)){
		 	if($is_create == "false" && $is_read == "false" && $is_update == "false" && $is_delete == "false"){
		 		$this->deleteMenuPerm($menuid, $userid);
		 		// if($this->deleteMenuPerm($menuid, $userid))
		 		// 	return true;
		 		// else
		 		// 	return false;

		 	}
		 	else{
		 		$update = mysqli_query($this->db->connect(), "UPDATE `inv_r_menu_perm` SET `is_create`='$is_create', `is_read`='$is_read', `is_update`='$is_update', `is_delete`='$is_delete', `perm_date` = '$date',`added_by_id`='$added_by_id'  WHERE `userid`='$userid' AND `menuid`='$menuid'");

		 		$this->db->close($this->db->connect());

		 		if($update){
		 			return true;	
		 		} else {
		 			return false;
		 		}
		 	}
		 }else{
		 	if($is_create == "true" || $is_read == "true" || $is_update == "true" || $is_delete == "true"){

		 		$ins = mysqli_query($this->db->connect(), "INSERT INTO `inv_r_menu_perm` (`menuid`,`userid`,`is_create`,`is_read`,`is_update`,`is_delete`,`perm_date`,`added_by_id`) VALUES('$menuid','$userid','$is_create','$is_read','$is_update','$is_delete', '$date', '$added_by_id') ");

		 		$this->db->close($this->db->connect());

		 		if($ins){
			       	// echo "true";
		 			return true;
		 		} else {
			       	// echo "false";
		 			return false;
		 		}
		 	}
		 	else{
		 		return true;
		 	}
		 	
		 }
		 
		}

		public function permInfo($userid){
			
			$permission = mysqli_query($this->db->connect(), "SELECT `id`, `menuid`, IF(`is_create` = 'true', 'true', 'false') as isCreate,
				IF(`is_read` = 'true', 'true', 'false') as isRead,
				IF(`is_update` = 'true', 'true', 'false') as isUpdate,
				IF(`is_delete` = 'true', 'true', 'false') as isDelete , `added_by_id`
				FROM `inv_r_menu_perm` WHERE `userid`='$userid'");

			$this->db->close($this->db->connect());

			if($permission){
				return $permission;
			} else {
				return false;
			}
		}

		public function showMenu(){
			$menuList = mysqli_query($this->db->connect(), "SELECT `id`,`title` FROM `inv_r_menu` ORDER BY `id` ASC");
		 // echo "SELECT `id`,`title` FROM `inv_r_menu` ORDER BY `id` ASC";

			$this->db->close($this->db->connect());

			if($menuList){
				return $menuList;
			} else {
				return false;
			}
		}

		public function deleteMenuPerm($menuid, $userid){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_r_menu_perm` WHERE `menuid`='$menuid' AND `userid`='$userid'");


			$this->db->close($this->db->connect());

			if($delete){
				return true;
			} else {
				return false;
			}
		}
		public function allAdmin($data){
			$adminid = mysqli_query($this->db->connect(), "SELECT `staff_id` FROM  `inv_r_admin`
				WHERE  `inv_r_admin`.`staff_id` LIKE '%$data%' AND `inv_r_admin`.`type` != 'User'");

			$this->db->close($this->db->connect());

			if($adminid){
				return $adminid;
			} else {
				return false;
			}
		}

		public function indAdmin($id){
			$adminind = mysqli_query($this->db->connect(), "SELECT `staff_id`,`name`,`type` FROM `inv_r_admin` WHERE `staff_id`='$id' ");

			$this->db->close($this->db->connect());

			if($adminind){
				return $adminind;
			} else {
				return false;
			}
		}


////

		public function adminInfo($userid){
			$query = "SELECT `staff_id` FROM `inv_r_admin` WHERE `added_by_id` = '$userid' AND `inv_r_admin`.`type` != 'User'";
			$checkadmlist = mysqli_query($this->db->connect(), $query);

			if($checkadmlist != false){
				if(mysqli_num_rows($checkadmlist)>0)
				{	
					
					while($fetch_admin = mysqli_fetch_array($checkadmlist,MYSQLI_ASSOC)){
						$id1 = $fetch_admin['staff_id'];
						$query .= "UNION ";
						$query .= "SELECT `staff_id` FROM `inv_r_admin` WHERE `added_by_id` = '$id1' AND `inv_r_admin`.`type` != 'User'";
						$a = mysqli_query($this->db->connect(), "SELECT `staff_id` FROM `inv_r_admin` WHERE `added_by_id` = '$id1' AND `inv_r_admin`.`type` != 'User'");
						if($a != false){
							if(mysqli_num_rows($a)>0)
							{	
								
								while($fetch_a = mysqli_fetch_array($a,MYSQLI_ASSOC)){
									$id2 = $fetch_admin['staff_id'];
									$query .= "UNION ";
									$query .= "SELECT `staff_id` FROM `inv_r_admin` WHERE `added_by_id` = '$id2' AND `inv_r_admin`.`type` != 'User'";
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
		

	}
	?>