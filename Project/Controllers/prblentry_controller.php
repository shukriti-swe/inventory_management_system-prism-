<?php

class prb_controller {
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

	public function insertPrb($topic, $type, $porblem, $mCost, $cCost, $cPp, $srvcWght, $wPp, $status, $user){
		$insPrb = mysqli_query($this->db->connect(), "INSERT INTO `tkt_prb_cost` (`prb_topic`,`prblmtype`,`porblem`,`mrktsrvc_cost`,`intersrvc_cost`,`costPpoint`,`srvc_weight`,`weighPtpoint`,`status`,`added_by`) VALUES('$topic','$type','$porblem','$mCost','$cCost','$cPp','$srvcWght','$wPp','$status','$user')");
		
		$this->db->close($this->db->connect());

		if($insPrb){
	       	// echo "true";
			return true;
		} else {
	       	// echo "false";
			echo "INSERT INTO `tkt_prb_cost` (`prb_topic`,`prblmtype`,`porblem`,`mrktsrvc_cost`,`intersrvc_cost`,`costPpoint`,`srvc_weight`,`weighPtpoint`,`status`,`added_by`) VALUES('$topic','$type','$porblem','$mCost','$cCost','$cPp','$srvcWght','$wPp','$status','$user')";
			return false;
		}
	}

	public function isExisted($topic, $problem){
		$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `tkt_prb_cost` WHERE `prblmtype'='$type' AND `porblem`='$problem' ");
		$no_of_rows = mysqli_num_rows($isExist);

		$this->db->close($this->db->connect());

		if($no_of_rows > 0){
			return $isExist;
		} else {
			return false;
		}
	}


	public function updatePrb($id, $topic, $type, $porblem, $mCost, $cCost, $cPp, $srvcWght, $wPp, $status, $user){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		 $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		 $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		 $date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		 $updprb = mysqli_query($this->db->connect(), "UPDATE `tkt_prb_cost` SET `prb_topic`='$topic',`prblmtype`='$type', `porblem`='$porblem',`mrktsrvc_cost`='$mCost', `intersrvc_cost`='$cCost',`costPpoint`='$cPp', `srvc_weight`='$srvcWght', `weighPtpoint` = '$wPp', `updated_at` = '$date',`status`='$status', `added_by`='$user'  WHERE `id`='$id'");

		 
		 $this->db->close($this->db->connect());

		 if($updprb){
		 	return true;
		 } else {
		 	return false;
		 }
		}

		public function deletePrb($id){
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `tkt_prb_cost` WHERE `id`='$id'");

			$this->db->close($this->db->connect());

			if($delete){
				return true;
			} else {
				return false;
			}
		}

		public function countPrb($user){
			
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
				$query = "SELECT COUNT(*) as  cnt FROM `tkt_prb_cost` ";
				

			}else{
				$checkgroup = "SELECT * FROM `tkt_user_group` WHERE `headid` = '$user' ";
			 // echo $checkadmin;
				$groupinfo = mysqli_query($this->db->connect(), $checkadmin);

				if($groupinfo != false){

					$query = "SELECT COUNT(*) as  cnt  FROM `tkt_prb_cost` ";

					if(mysqli_num_rows($groupinfo)>0)
					{	
						
						if($group = mysqli_fetch_array($groupinfo,MYSQLI_ASSOC)){

							$member = $group['members'] ;

							$member_json = json_decode($member, true);
							$query .= " WHERE `added_by` IN ( ";
							foreach ($member_json as $member => $member_val) {
						    // echo $member_val['i'];
								$query .= $member_val['i'].",";
							}

							$query = $query.substr(0, -1);
							$query .= ") ";

						}
					}
					else{
						$query .= " WHERE `added_by` = '$user'  ";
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

		public function prblInfo($user,$start_from, $limit){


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
				$query = "SELECT `tkt_prb_cost`.*,`inv_os_dept`.`dept`,`tkt_prb_topic`.`topic`
				FROM `tkt_prb_cost` 
				INNER JOIN `inv_os_dept` ON `tkt_prb_cost`.`prblmtype`=`inv_os_dept`.`id` 
				INNER JOIN `tkt_prb_topic` ON `tkt_prb_cost`.`prb_topic`=`tkt_prb_topic`.`id` 
				ORDER BY `tkt_prb_topic`.`prblmtype`, 
				CASE `tkt_prb_cost`.`prblmtype`
				WHEN 1 THEN 1
				END ASC LIMIT $start_from, $limit ";
				

			}else{
				$checkgroup = "SELECT * FROM `tkt_user_group` WHERE `headid` = '$user' ";
			 // echo $checkadmin;
				$groupinfo = mysqli_query($this->db->connect(), $checkgroup);

				if($groupinfo != false){

					$query = "SELECT `tkt_prb_cost`.*,`inv_os_dept`.`dept`,`tkt_prb_topic`.`topic`
					FROM `tkt_prb_cost` 
					INNER JOIN `inv_os_dept` ON `tkt_prb_cost`.`prblmtype`=`inv_os_dept`.`id` 
					INNER JOIN `tkt_prb_topic` ON `tkt_prb_cost`.`prb_topic`=`tkt_prb_topic`.`id` ";

					if(mysqli_num_rows($groupinfo)>0)
					{	
						
						if($group = mysqli_fetch_array($groupinfo,MYSQLI_ASSOC)){

							$member = $group['members'] ;

							$member_json = json_decode($member, true);
							$query .= " WHERE `added_by` IN ( ";
							foreach ($member_json as $member => $member_val) {
								
								$query .= $member_val['i'].",";
								echo $query."<br>";
							}

							$query = substr($query, 0, -1);
						// $query = $query
							$query .= ") ORDER BY `tkt_prb_topic`.`prblmtype`, 
							CASE `tkt_prb_cost`.`prblmtype`
							WHEN 1 THEN 1
							END ASC LIMIT $start_from, $limit";

						}
					}
					else{
						$query .= " WHERE `added_by` = '$user' 
						ORDER BY `tkt_prb_topic`.`prblmtype`, 
						CASE `tkt_prb_cost`.`prblmtype`
						WHEN 1 THEN 1
						END ASC  LIMIT $start_from, $limit ";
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

		public function srcPrb($user,$srcvalue){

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
				$query = "SELECT `tkt_prb_cost`.*,`inv_os_dept`.`dept`,`tkt_prb_topic`.`topic`
				FROM `tkt_prb_cost` 
				INNER JOIN `inv_os_dept` ON `tkt_prb_cost`.`prblmtype`=`inv_os_dept`.`id` 
				INNER JOIN `tkt_prb_topic` ON `tkt_prb_cost`.`prb_topic`=`tkt_prb_topic`.`id`  
				WHERE `inv_os_dept`.`dept` LIKE '%$srcvalue%' OR `tkt_prb_cost`.`porblem` LIKE '%$srcvalue%' 
				OR `tkt_prb_topic`.`topic` LIKE '%$srcvalue%' 
				ORDER BY  `tkt_prb_topic`.`prblmtype`, CASE `tkt_prb_topic`.`prblmtype`
				WHEN 1 THEN 1
				END ASC ";
				

			}else{
				$checkgroup = "SELECT * FROM `tkt_user_group` WHERE `headid` = '$user' ";
			 // echo $checkadmin;
				$groupinfo = mysqli_query($this->db->connect(), $checkgroup);

				if($groupinfo != false){

					$query = "SELECT `tkt_prb_cost`.*,`inv_os_dept`.`dept`,`tkt_prb_topic`.`topic`
					FROM `tkt_prb_cost` 
					INNER JOIN `inv_os_dept` ON `tkt_prb_cost`.`prblmtype`=`inv_os_dept`.`id` 
					INNER JOIN `tkt_prb_topic` ON `tkt_prb_cost`.`prb_topic`=`tkt_prb_topic`.`id`    ";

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
							$query .= ") AND (`inv_os_dept`.`dept` LIKE '%$srcvalue%' OR `tkt_prb_cost`.`porblem` LIKE '%$srcvalue%' 
							OR `tkt_prb_topic`.`topic` LIKE '%$srcvalue%' )
							ORDER BY  `tkt_prb_topic`.`prblmtype`, CASE `tkt_prb_topic`.`prblmtype`
							WHEN 1 THEN 1
							END ASC ";

						}
					}
					else{
						$query .= " WHERE `addedby` = '$user' AND 
						(`inv_os_dept`.`dept` LIKE '%$srcvalue%' OR `tkt_prb_cost`.`porblem` LIKE '%$srcvalue%' 
						OR `tkt_prb_topic`.`topic` LIKE '%$srcvalue%' )
						ORDER BY  `tkt_prb_topic`.`prblmtype`, CASE `tkt_prb_topic`.`prblmtype`
						WHEN 1 THEN 1
						END ASC ";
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

		public function allTopic(){
			$topic = mysqli_query($this->db->connect(), "SELECT `id`,`topic` FROM `tkt_prb_topic` 
				ORDER BY  `tkt_prb_topic`.`prblmtype`, 
				CASE `tkt_prb_topic`.`prblmtype`
				WHEN 1 THEN 1
				END ASC ");

			$this->db->close($this->db->connect());

			if($topic){
				return $topic;
			} else {
				return false;
			}
		}

		public function getTopicInfo($id){
			$topicInfo = mysqli_query($this->db->connect(), "SELECT `tkt_prb_topic`.`prblmtype`,`inv_os_dept`.`dept` FROM `tkt_prb_topic` 
				INNER JOIN `inv_os_dept` 
				ON `tkt_prb_topic`.`prblmtype`=`inv_os_dept`.`id` 
				WHERE `tkt_prb_topic`.`id` = '$id' ");
		// echo "SELECT `tkt_prb_topic`.`prblmtype`,`inv_os_dept`.`dept` FROM `tkt_prb_topic` 
		// 											INNER JOIN `inv_os_dept` 
		// 											ON `tkt_prb_topic`.`prblmtype`=`inv_os_dept`.`id` 
		// 											WHERE `tkt_prb_topic`.`id` = '$id' ";

			$this->db->close($this->db->connect());

			if($topicInfo){
				return $topicInfo;
			} else {
				return false;
			}
		}
		

	}
	?>