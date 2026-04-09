<?php

class prbtopic_controller {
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

	public function insertPrbTopic($type, $topic, $classify, $desc,  $user){
		$insprbtpc = mysqli_query($this->db->connect(), "INSERT INTO `tkt_prb_topic` (`prblmtype`,`topic`,`classify`,`desc`,`addedby`) VALUES('$type','$topic','$classify','$desc','$user')");
		
		$this->db->close($this->db->connect());

		if($insprbtpc){
	       	// echo "true";
			return true;
		} else {
	       	// echo "false";
	       	// echo "INSERT INTO `tkt_prb_topic` (`prblmtype`,`topic`,`desc`,`addedby`) VALUES('$type','$topic','$desc','$user')";
			return false;
		}
	}

	public function isExisted($type, $topic){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `tkt_prb_topic` WHERE `prblmtype'='$type' AND `topic`='$topic' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updatePrbtopic($id, $type, $topic, $classify, $desc,  $user){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		 $updprbtpc = mysqli_query($this->db->connect(), "UPDATE `tkt_prb_topic` SET `prblmtype`='$type',`topic`='$topic', `desc`='$desc', `updated_at` = '$date', `classify`='$classify', `addedby`='$user'  WHERE `id`='$id'");

		 $this->db->close($this->db->connect());

		 
		 if($updprbtpc){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function deletePrbTpc($id){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `tkt_prb_topic` WHERE `id`='$id'");

			$this->db->close($this->db->connect());

			if($delete){
				return true;
			} else {
				return false;
			}
		}

		public function countprblmtopic($user){
			
			$check = false;
			$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
		 // echo $checkadmin;
			$admininfo = mysqli_query($this->db->connect(), $checkadmin);
			$c = 0;

			if($admininfo != false){
				if(mysqli_num_rows($admininfo)>0)
				{	
					
					if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
						$type = $admin['type'] ;
						if($type == "Admin" || $type == "Developer")
						{
							$check = true;
							
						}
					}
				}
			}
			if($check){
				$query = "SELECT COUNT(*) as  cnt FROM `tkt_prb_topic` ";
				

			}else{
				$checkgroup = "SELECT * FROM `tkt_user_group` WHERE `headid` = '$user' ";
			 // echo $checkadmin;
				$groupinfo = mysqli_query($this->db->connect(), $checkadmin);

				if($groupinfo != false){

					$query = "SELECT COUNT(*) as  cnt  FROM `tkt_prb_topic` ";

					if(mysqli_num_rows($groupinfo)>0)
					{	
						
						if($group = mysqli_fetch_array($groupinfo,MYSQLI_ASSOC)){

							$member = $group['members'] ;

							$member_json = json_decode($member, true);
							$query .= " WHERE `addedby` IN ( ";
							foreach ($member_json as $member => $member_val) {
						    // echo $member_val['i'];
								$query .= $member_val['i'].",";
							}

							$query = $query.substr(0, -1);
							$query .= ")";

						}
					}
					else{
						$query .= " WHERE `addedby` = '$user'  ";
					}
				}
			}
  		// echo $query;

			$getdata = mysqli_query($this->db->connect(), $query);

			if($getdata != false){
				if(mysqli_num_rows($getdata)>0)
				{
					$fetch_row = mysqli_fetch_array($getdata,MYSQLI_ASSOC);
					$c = $fetch_row['cnt'];
					
				}
			}
			
			$this->db->close($this->db->connect());

			return $c;
		}

		public function prblmtopicinfo($user,$start_from, $limit){

			$check = false;
			$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
		 // echo $checkadmin;
			$admininfo = mysqli_query($this->db->connect(), $checkadmin);

			if($admininfo != false){
				if(mysqli_num_rows($admininfo)>0)
				{	
					
					if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
						$type = $admin['type'] ;
						if($type == "Admin" || $type == "Developer")
						{
							$check = true;
							
						}
					}
				}
			}
			if($check){
				$query = "SELECT `tkt_prb_topic`.*,`inv_os_dept`.`dept` 
				FROM `tkt_prb_topic` 
				INNER JOIN `inv_os_dept` ON `tkt_prb_topic`.`prblmtype`=`inv_os_dept`.`id` 
				ORDER BY `tkt_prb_topic`.`prblmtype`, 
				CASE `tkt_prb_topic`.`prblmtype`
				WHEN 1 THEN 1
				END ASC LIMIT $start_from, $limit ";
				

			}else{
				$checkgroup = "SELECT * FROM `tkt_user_group` WHERE `headid` = '$user' ";
			 // echo $checkadmin;
				$groupinfo = mysqli_query($this->db->connect(), $checkgroup);

				if($groupinfo != false){

					$query = "SELECT `tkt_prb_topic`.*,`inv_os_dept`.`dept` 
					FROM `tkt_prb_topic` 
					INNER JOIN `inv_os_dept` ON `tkt_prb_topic`.`prblmtype`=`inv_os_dept`.`id` ";

					if(mysqli_num_rows($groupinfo)>0)
					{	
						
						if($group = mysqli_fetch_array($groupinfo,MYSQLI_ASSOC)){

							$member = $group['members'] ;

							$member_json = json_decode($member, true);
							$query .= " WHERE `addedby` IN ( ";
							foreach ($member_json as $member => $member_val) {
								
								$query .= $member_val['i'].",";
								echo $query."<br>";
							}

							$query = substr($query, 0, -1);
						// $query = $query
							$query .= ") ORDER BY `prblmtype`='MIS', `prblmtype` ASC LIMIT $start_from, $limit";

						}
					}
					else{
						$query .= " WHERE `addedby` = '$user' ORDER BY `prblmtype`='MIS', `prblmtype` ASC LIMIT $start_from, $limit ";
					}
				}
			}
  		// echo $query;

			$getdata = mysqli_query($this->db->connect(), $query);
			
			$this->db->close($this->db->connect());

			if($getdata){
				return $getdata;
			} else {
				return false;
			}
		}

		public function srcprbtopic($user,$srcvalue){

			$check = false;
			$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
		 // echo $checkadmin;
			$admininfo = mysqli_query($this->db->connect(), $checkadmin);

			if($admininfo != false){
				if(mysqli_num_rows($admininfo)>0)
				{	
					
					if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
						$type = $admin['type'] ;
						if($type == "Admin" || $type == "Developer")
						{
							$check = true;
							
						}
					}
				}
			}
			if($check){
				$query = "SELECT `tkt_prb_topic`.*,`inv_os_dept`.`dept` 
				FROM `tkt_prb_topic` 
				INNER JOIN `inv_os_dept` ON `tkt_prb_topic`.`prblmtype`=`inv_os_dept`.`id` 
				WHERE `inv_os_dept`.`dept`  LIKE '%$srcvalue%' OR `tkt_prb_topic`.`topic` LIKE '%$srcvalue%' 
				ORDER BY  `tkt_prb_topic`.`prblmtype`, CASE `tkt_prb_topic`.`prblmtype`
				WHEN 1 THEN 1
				END ASC ";
				

			}else{
				$checkgroup = "SELECT * FROM `tkt_user_group` WHERE `headid` = '$user' ";
			 // echo $checkadmin;
				$groupinfo = mysqli_query($this->db->connect(), $checkgroup);

				if($groupinfo != false){

					$query = "SELECT `tkt_prb_topic`.*,`inv_os_dept`.`dept` 
					FROM `tkt_prb_topic` 
					INNER JOIN `inv_os_dept` ON `tkt_prb_topic`.`prblmtype`=`inv_os_dept`.`id`  ";

					if(mysqli_num_rows($groupinfo)>0)
					{	
						
						if($group = mysqli_fetch_array($groupinfo,MYSQLI_ASSOC)){

							$member = $group['members'] ;

							$member_json = json_decode($member, true);
							$query .= " WHERE `addedby` IN ( ";
							foreach ($member_json as $member => $member_val) {
						    // echo $member_val['i'];
								$query .= $member_val['i'].",";
							}

							$query = $query.substr(0, -1);
							$query .= ") AND (`prblmtype` LIKE '%$srcvalue%' OR `topic` LIKE '%$srcvalue%') 
							ORDER BY  `tkt_prb_topic`.`prblmtype`, CASE `tkt_prb_topic`.`prblmtype`
							WHEN 1 THEN 1
							END ASC ";

						}
					}
					else{
						$query .= " WHERE `addedby` = '$user' AND (`prblmtype` LIKE '%$srcvalue%' OR `topic` LIKE '%$srcvalue%') 
						ORDER BY  `tkt_prb_topic`.`prblmtype`, CASE `tkt_prb_topic`.`prblmtype`
						WHEN 1 THEN 1
						END ASC  ";
					}
				}
			}
  		// echo $query;

			$getdata = mysqli_query($this->db->connect(), $query);
			
			$this->db->close($this->db->connect());

			if($getdata){
				return $getdata;
			} else {
				return false;
			}
		}

		public function allDept(){
			$dept = mysqli_query($this->db->connect(), "SELECT `id`,`dept` FROM `inv_os_dept` WHERE `status` = '1' ORDER BY `id` ASC");

			$this->db->close($this->db->connect());

			if($dept){
				return $dept;
			} else {
				return false;
			}
		}
		

	}
	?>