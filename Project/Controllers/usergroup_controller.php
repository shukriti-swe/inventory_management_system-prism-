<?php

class userGroup_controller {

	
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

	// make Group ID
	function make_group_id($table,$field,$prefix,$id_length)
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

	// make Sub Group ID
	function make_Sgroup_id($table,$field,$prefix,$id_length)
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


// Get All Admin
	public function getAllAdmin($data){
		$getdata = mysqli_query($this->db->connect(), "	SELECT t1.`staff_id` FROM `inv_r_admin` t1
														LEFT JOIN `tkt_user_group` t2 ON  t2.`headid` = t1.`staff_id`
														WHERE (t1.`type` = 'Admin' OR t1.`type` = 'Sub-Admin' OR t1.`type` = 'Developer')
														AND (t1.`staff_id` LIKE '$data%')
														AND  t2.`headid` IS NULL");

			$this->db->close($this->db->connect());

		if($getdata){
			return $getdata;
		}
		else{
			return false;
		}

	}
// Get All Admin, Sub-Admin
	public function getAllSAdmin($data, $company, $locaiton, $dept){
		// $getdata = mysqli_query($this->db->connect(), "	SELECT t1.`staff_id` FROM `inv_r_admin` t1
		// 												LEFT JOIN `tkt_user_group` t2 ON  t2.`headid` = t1.`staff_id`
		// 												WHERE (t1.`type` = 'Sub-Admin' OR t1.`type` = 'Admin' OR t1.`type` = 'Developer')
		// 												AND  t2.`headid` IS NULL");
		$getdata = mysqli_query($this->db->connect(), "SELECT t1.`staff_id` FROM `inv_r_admin` t1
													INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staff_id`
													WHERE (t1.`type` = 'Sub-Admin' OR t1.`type` = 'Admin' OR t1.`type` = 'Developer')
													AND (t2.`company` = '$company' AND t2.`location` = '$locaiton' AND t2.`dept` = '$dept')
													AND (t1.`staff_id` LIKE '$data%')
													AND t1.`staff_id` NOT IN (SELECT `headid` from `tsk_team`)
													");

			$this->db->close($this->db->connect());
		
		if($getdata){
			return $getdata;
		}
		else{
			return false;
		}

	}
// Get All Member
	public function getALlMember( $headid, $mhead, $company, $locaiton, $dept){
		$ids = array();
		$exitsMembers = array();
		$admInfo = mysqli_query($this->db->connect(), "SELECT t1.*,t2.`company` as compid, t3.`company`,
															t2.`dept` as deptid, t4.`dept`, 
															t2.`location` as locid, t5.`location` FROM `inv_r_admin` t1
														INNER JOIN `inv_staff_info` t2
														ON t1.`staff_id` = t2.`id`
														INNER JOIN `inv_os_company` t3 
														ON t2.`company` = t3.`id`
														INNER JOIN `inv_os_dept` t4
														ON t2.`dept` = t4.`id`
														INNER JOIN `inv_ls_location` t5 
														ON t2.`location` = t5.`id`
														WHERE t2.`company`='$company' AND t2.`location`='$locaiton' 
														AND t2.`dept`='$dept' AND t1.`staff_id` NOT IN ('$headid', '$mhead')
														AND t1.`staff_id` NOT IN (SELECT `headid` from `tsk_team`)
														AND t1.`type` != 'User' AND t1.`type` != 'Common'  ");

		$existingMember = mysqli_query($this->db->connect(), "SELECT `participants` FROM `tsk_team`");
			$this->db->close($this->db->connect());

		if($existingMember){
			if(mysqli_num_rows($existingMember)>0)
	        {

		        while($fetch_member = mysqli_fetch_array($existingMember,MYSQLI_ASSOC)){
		           $exitsMembers[] = $fetch_member['participants'];
		           $json_val = json_decode($fetch_member['participants'], true);
  					foreach ($json_val as $person_name => $person_a) {
  						$exitsMembers[] = $person_a['i'];
  						// echo $person_a['i'];
					}

		        }
	        }
		}
		 $table = "";
		// print_r($exitsMembers);

			$this->db->close($this->db->connect());

		if($admInfo){
			if(mysqli_num_rows($admInfo)>0)
	        {
	        	$rowCount = 1;
		        while($fetch_data = mysqli_fetch_array($admInfo,MYSQLI_ASSOC)){
		           
		            if (in_array($fetch_data['staff_id'], $exitsMembers)) {
					   // echo "found";
					}else{
						$table .= "<tr style='text-align: center;' id='rowCount".$fetch_data['staff_id']."'>";
        				$table .= "<td id='id'><b>";
        				$table .= $fetch_data['staff_id'];
        				$table .= "</b></td>";
        				$table .= "<td id='namee'>";
        				$table .= $fetch_data['name'];
        				$table .= "</td>";
		  	            $table .= "<td id='type'>";
		  	            $table .= $fetch_data['type'];
		  	            $table .= "</td>";
		  	            // $table .= "<td id='company'><b>";
		  	            // $table .= $fetch_data['company']."<b><br>#".$fetch_data['compid'];
		  	            // $table .= "</td>";
		  	            // $table .= "<td id='dept'><b>";
		  	            // $table .= $fetch_data['dept']."<b><br>#".$fetch_data['deptid'];
		  	            // $table .= "</td>";
		  	            // $table .= "<td id='location'><b>";
		  	            // $table .= $fetch_data['location']."<b><br>#".$fetch_data['locid'];
		  	            // $table .= "</td>";
		                $table .= "<td id='button' style='text-align: center;'>";
		        				$table .= '<a href="javascript:void(0);" onclick="removeRow('.$fetch_data['staff_id'].');"><i class="material-icons">delete_forever</i></a></td></tr>';

        				$rowCount++;
						$ids[] = $fetch_data['staff_id'];
					}
		        }
	        }
	        // print_r($ids);
		   return $table;
		} else {

		   return false;
		}

		// if($admInfo){
		//    return $admInfo;
		// } else {

		//    return false;
		// }
	}
// Get All Member Suggestion
	public function getMemberSugg( $headid, $mhead, $company, $locaiton, $dept, $data ){
		// echo $dept;
		$ids = array();
		$exitsMembers = array();
		$admInfo = mysqli_query($this->db->connect(), "SELECT t1.*,t2.`company` as compid, t3.`company`,
															t2.`dept` as deptid, t4.`dept`, 
															t2.`location` as locid, t5.`location` FROM `inv_r_admin` t1
														INNER JOIN `inv_staff_info` t2
														ON t1.`staff_id` = t2.`id`
														INNER JOIN `inv_os_company` t3 
														ON t2.`company` = t3.`id`
														INNER JOIN `inv_os_dept` t4
														ON t2.`dept` = t4.`id`
														INNER JOIN `inv_ls_location` t5 
														ON t2.`location` = t5.`id`
														WHERE t2.`company`='$company' AND t2.`location`='$locaiton' 
														AND t2.`dept`='$dept' AND t1.`staff_id` NOT IN ('$headid', '$mhead')
														AND t1.`staff_id` NOT IN (SELECT `headid` from `tsk_team`)
														AND t1.`type` != 'User' AND t1.`type` != 'Common' 
														AND t1.`staff_id` LIKE '$data%' ");

		// echo "SELECT t1.*,t2.`company` as compid, t3.`company`,
		// 													t2.`dept` as deptid, t4.`dept`, 
		// 													t2.`location` as locid, t5.`location` FROM `inv_r_admin` t1
		// 												INNER JOIN `inv_staff_info` t2
		// 												ON t1.`staff_id` = t2.`id`
		// 												INNER JOIN `inv_os_company` t3 
		// 												ON t2.`company` = t3.`id`
		// 												INNER JOIN `inv_os_dept` t4
		// 												ON t2.`dept` = t4.`id`
		// 												INNER JOIN `inv_ls_location` t5 
		// 												ON t2.`location` = t5.`id`
		// 												WHERE t2.`company`='$company' AND t2.`location`='$locaiton' 
		// 												AND t2.`dept`='$dept' AND t1.`staff_id`!='$headid' 
		// 												AND t1.`staff_id` NOT IN (SELECT `headid` from `tsk_team`)
		// 												AND t1.`type` != 'User' AND t1.`type` != 'Common' 
		// 												AND t1.`staff_id` LIKE '$data%' ";
		$existingMember = mysqli_query($this->db->connect(), "SELECT `participants` FROM `tsk_team`");

			$this->db->close($this->db->connect());

		if($existingMember){
			if(mysqli_num_rows($existingMember)>0)
	        {

		        while($fetch_member = mysqli_fetch_array($existingMember,MYSQLI_ASSOC)){
		           $exitsMembers[] = $fetch_member['participants'];
		           $json_val = json_decode($fetch_member['participants'], true);
  					foreach ($json_val as $person_name => $person_a) {
  						$exitsMembers[] = $person_a['i'];
  						// echo $person_a['i'];
					}

		        }
	        }
		}
		// print_r($exitsMembers);
			$this->db->close($this->db->connect());

		if($admInfo){
			if(mysqli_num_rows($admInfo)>0)
	        {
		        while($fetch_id = mysqli_fetch_array($admInfo,MYSQLI_ASSOC)){
		           
		            if (in_array($fetch_id['staff_id'], $exitsMembers)) {
					   // echo "found";
					}else{
						$ids[] = $fetch_id['staff_id'];
					}
		        }
	        }
	        // print_r($ids);
		   return $ids;
		} else {

		   return false;
		}
		
	}
// Get admin Info
	public function getAdminInfo($id){
		$admInfo = mysqli_query($this->db->connect(), "SELECT t1.`staff_id`,t1.`name`,t1.`type`,t3.`company`,t2.`company` as comid,
														t4.`dept`,t2.`dept` as deptid, t5.`location`, t2.`location` as locid
														FROM `inv_r_admin` t1
													    INNER JOIN `inv_staff_info` t2 
													    ON t1.`staff_id` = t2.`id` 
													    JOIN `inv_os_company` t3 
														ON t2.`company` = t3.`id`
														JOIN `inv_os_dept` t4
														ON t2.`dept` = t4.`id`
														JOIN `inv_ls_location` t5 
														ON t2.`location` = t5.`id` WHERE `staff_id`='$id' ");

			$this->db->close($this->db->connect());

		if($admInfo){
		   return $admInfo;
		} else {
		   return false;
		}
	}
// Insert Group
	public function insertGroup($groupname, $headid, $headname, $admintype, $company, $lcoation, $dept, $status, $userid){
		$groupID= $this->make_group_id('tkt_user_group','id','GRP-',8);
		$insGrp = mysqli_query($this->db->connect(), "INSERT INTO `tkt_user_group` (`id`,`groupname`,`headid`,`headname`,`admintype`,`company`,`department`,`location`,`status`,`added_by_id`) VALUES('$groupID','$groupname','$headid','$headname','$admintype','$company','$dept','$lcoation','$status','$userid') ");

			$this->db->close($this->db->connect());
  		
		if($insGrp){
		   return $headid."#".$groupname."#".$groupID;
		} else {
			// echo "INSERT INTO `tkt_user_group` (`id`,`groupname`,`headid`,`headname`,`admintype`,`company`,`department`,`location`,`status`,`added_by_id`) VALUES('$groupID','$groupname','$headid','$headname','$admintype','$company','$dept','$lcoation','$status','$userid') ";
		   return false;
		}
	}

// Insert SubGroup

	public function insertSubGroup($mainGroupID, $groupname, $headid, $headname, $members, $status, $userid, $issupport){
		$groupID= $this->make_Sgroup_id('tsk_team','teamid','SGP-',8);
		$insGrp = mysqli_query($this->db->connect(), "INSERT INTO `tsk_team` (`teamid`,`teamname`,`headid`,`headname`,`participants`,`status`,`added_by`,`mgrpid`,`issupport`) VALUES('$groupID','$groupname','$headid','$headname','$members','$status','$userid','$mainGroupID','$issupport') ");
		// echo "INSERT INTO `tsk_team` (`teamid`,`teamname`,`headid`,`headname`,`participants`,`status`,`added_by`) VALUES('$groupID','$groupname','$headid','$headname','$members','$status','$userid') ";
  		 
			$this->db->close($this->db->connect());

		if($insGrp){
			if($this->addSGtoG($mainGroupID, $groupID, $groupname, $userid))
		   		return true;
		} else {
			
		   return false;
		}
	}

// Update SubGroup
	public function updateSubGroup($groupid, $groupname, $headid, $headname, $members, $status, $userid, $masterGrp, $issupport){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$date = $dt->format("Y-m-d H:i:s");

		$groupID= $this->make_group_id('tkt_user_group','id','GRP-',8);

		$updateGrp = mysqli_query($this->db->connect(), "UPDATE `tsk_team` SET `teamname` = '$groupname',
			`headid`='$headid', `headname`='$headname',`participants`='$members', `updated_at`='$date', 
			`added_by_id`='$userid', `status` = '$status' , `mgrpid` = '$masterGrp',`issupport` = '$issupport'
			WHERE `id`='$groupid' ");

			$this->db->close($this->db->connect());

		if($updateGrp){
		   	return true;
		} else {
			return false;
		}
	}
// OLD Insert Group Controller
	public function insertGroupInfo($groupname, $headid, $headname, $admintype, $company, $lcoation, $dept, $status, $userid){
		$groupID= $this->make_group_id('tkt_user_group','id','GRP-',8);
		$insGrp = mysqli_query($this->db->connect(), "INSERT INTO `tkt_user_group` (`id`,`groupname`,`headid`,`headname`,`admintype`,`company`,`department`,`location`,`status`,`added_by_id`) VALUES('$groupID','$groupname','$headid','$headname','$admintype','$company','$dept','$lcoation','$status','$userid') ");

  		 
			$this->db->close($this->db->connect());

		if($insGrp){
		   return $headid."#".$groupname."#".$groupID;
		} else {
		   return false;
		}
	}

// Add subgroup to group
	public function addSGtoG($groupid, $subgroupid, $subgroupName, $userid){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$date = $dt->format("Y-m-d H:i:s");
		// echo "asdasdasd-".$groupid;
		$memberObj = array();
		$item = array();
		$item['i'] = $subgroupid;
		$item['n'] = $subgroupName;

		array_push($memberObj, $item);
		
		$groupID= $this->make_group_id('tkt_user_group','id','GRP-',8);
		// cass 1: ""
		// case 2:[{"i":"23408","n":"Ahedul Islam"}] 
		$exitsmember = "";
		$getMember = mysqli_query($this->db->connect(), "SELECT `members` FROM  `tkt_user_group`  WHERE `id`='$groupid' ");

			$this->db->close($this->db->connect());

		if($getMember){

			if(mysqli_num_rows($getMember)>0)
  			{
  				$fetch_Member = mysqli_fetch_array($getMember,MYSQLI_ASSOC);
  				$exitsmember = $fetch_Member["members"];

  			}
		}

		if($exitsmember != ""){
            $json_val = json_decode($exitsmember, true);
            foreach ($json_val as $person_name => $person_a) {
            	// echo $person_a['i'];
            	$item['i'] = $person_a['i'];
				$item['n'] = $person_a['n'];
            }
        }

        array_push($memberObj, $item);

        $members = json_encode($memberObj);
		$updateGrp = mysqli_query($this->db->connect(), "UPDATE `tkt_user_group` SET 
			`members`='$members', `updated_at`='$date', `added_by_id`='$userid' WHERE `id`='$groupid' ");
	//	echo "UPDATE `tkt_user_group` SET 
			//`members`='$members', `updated_at`='$date', `added_by_id`='$userid' WHERE `id`='$groupid' ";

			$this->db->close($this->db->connect());

		if($updateGrp){
		   	return true;
		} else {
			return false;
		}

	}

// OLD update group Controller
	public function updateGroupInfo($groupid, $groupname, $headid, $headname, $admintype, $company, $lcoation, $dept, $userid, $status){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$date = $dt->format("Y-m-d H:i:s");

		$updateGrp = mysqli_query($this->db->connect(), "UPDATE `tkt_user_group` SET `groupname` = '$groupname',`headid`='$headid',
			`headname`='$headname',`admintype`='$admintype',`company`='$company',`department`='$dept',`location`='$lcoation', 
			`updated_at`='$date', `added_by_id`='$userid', `status` = '$status' WHERE `id`='$groupid' ");

			$this->db->close($this->db->connect());

		if($updateGrp){
		   	return true;
		} else {
			return false;
		}
	}

// Group count
	public function groupCount($userid){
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
  		 	$query = "SELECT COUNT(*) AS cnt FROM `tkt_user_group`  ";
  		 	$c = 0;
  		 	$groupCount = mysqli_query($this->db->connect(), $query);
	  		if($groupCount != false){
				if(mysqli_num_rows($groupCount)>0)
				{
		  // print_r(mysqli_fetch_array($admin_data,MYSQLI_ASSOC)
					$fetch_admin = mysqli_fetch_array($groupCount,MYSQLI_ASSOC);
					$c = $fetch_admin['cnt'];
					
				}
			}
  		 } 
  		else{
  		 	$c = 0;
  		 	$query = "SELECT COUNT(*) AS cnt FROM `tkt_user_group` WHERE `added_by_id` = '$userid'  ";
  		 	$groupCount = mysqli_query($this->db->connect(), $query);
	  		if($groupCount != false){
				if(mysqli_num_rows($groupCount)>0)
				{
					$fetch_admin = mysqli_fetch_array($groupCount,MYSQLI_ASSOC);
					$c = $fetch_admin['cnt'];
					
				}
			}
  		}
		
			$this->db->close($this->db->connect());


      	return $c;
	}
// SubGroup count
	public function SubgroupCount($userid, $masterGrp){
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
  		 	$query = "SELECT COUNT(*) AS cnt FROM `tsk_team` WHERE `mgrpid` = '$masterGrp' ";
  		 	$c = 0;
  		 	$groupCount = mysqli_query($this->db->connect(), $query);
	  		if($groupCount != false){
				if(mysqli_num_rows($groupCount)>0)
				{
		  // print_r(mysqli_fetch_array($admin_data,MYSQLI_ASSOC)
					$fetch_admin = mysqli_fetch_array($groupCount,MYSQLI_ASSOC);
					$c = $fetch_admin['cnt'];
					
				}
			}
  		 } 
  		else{
  		 	$c = 0;
  		 	$query = "SELECT COUNT(*) AS cnt FROM `tsk_team` WHERE `added_by` = '$userid' AND `mgrpid` = '$masterGrp' ";
  		 	$groupCount = mysqli_query($this->db->connect(), $query);
	  		if($groupCount != false){
				if(mysqli_num_rows($groupCount)>0)
				{
					$fetch_admin = mysqli_fetch_array($groupCount,MYSQLI_ASSOC);
					$c = $fetch_admin['cnt'];
					
				}
			}
  		}
		 
			$this->db->close($this->db->connect());

      	return $c;
	}

// Group Info

	public function groupInfo($userid, $start_from, $limit){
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
  		 	$query = " SELECT t1.*,t2.`company` as comp,t3.`dept`,t4.`location` as loc FROM `tkt_user_group` t1
						JOIN `inv_os_company` t2 
						ON t1.`company` = t2.`id`
						JOIN `inv_os_dept` t3 
						ON t1.`department` = t3.`id`
						JOIN `inv_ls_location` t4 
						ON t1.`location` = t4.`id` 
						ORDER BY t1.`created_at` DESC LIMIT $start_from, $limit ";
  		 	$groupList = mysqli_query($this->db->connect(), $query);
	  		
  		 } 
  		else{
  		 	$query = "SELECT t1.*,t2.`company` as comp,t3.`dept`,t4.`location` as loc FROM `tkt_user_group` t1
						JOIN `inv_os_company` t2 
						ON t1.`company` = t2.`id`
						JOIN `inv_os_dept` t3 
						ON t1.`department` = t3.`id`
						JOIN `inv_ls_location` t4 
						ON t1.`location` = t4.`id` 
						WHERE t1.`added_by_id` = '$userid' ORDER BY t1.`created_at` DESC LIMIT $start_from, $limit  ";
  		 	
  		}
  		// echo $query;
  		$groupList = mysqli_query($this->db->connect(), $query);

			$this->db->close($this->db->connect());

      	if($groupList){
       	    return $groupList;
       	} else {
       	    return false;
       	}
	}

	// SubGroup Info

	public function SubgroupInfo($userid, $start_from, $limit, $masterGrp){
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
  		 	$query = " SELECT * FROM `tsk_team` WHERE `mgrpid` = '$masterGrp'
						ORDER BY `created_at` DESC LIMIT $start_from, $limit ";
  		 	$groupList = mysqli_query($this->db->connect(), $query);
	  		
  		 } 
  		else{
  		 	$query = "SELECT * FROM `tsk_team`  
						WHERE `added_by` = '$userid' AND `mgrpid` = '$masterGrp' 
						ORDER BY `created_at` DESC LIMIT $start_from, $limit  ";
  		 	
  		}
  		// echo $query;
  		$groupList = mysqli_query($this->db->connect(), $query);

			$this->db->close($this->db->connect());

      	if($groupList){
       	    return $groupList;
       	} else {
       	    return false;
       	}
	}

// Search Data on Group
	public function srcGroup($userid, $srcID){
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
  		 	 $query = "SELECT t1.*,t2.`company` as comp,t3.`dept`,t4.`location` as loc FROM `tkt_user_group` t1
						JOIN `inv_os_company` t2 
						ON t1.`company` = t2.`id`
						JOIN `inv_os_dept` t3 
						ON t1.`department` = t3.`id`
						JOIN `inv_ls_location` t4 
						ON t1.`location` = t4.`id` 
						WHERE t1.`id` LIKE '%$srcID%' OR t1.`groupname` LIKE '%$srcID%' 
						OR t1.`headid` LIKE '%$srcID%' OR t1.`status` LIKE '%$srcID%'";
  		 	 // echo $query;
  		 } 
  		 else{
  		 	 $query = "SELECT t1.*,t2.`company` as comp,t3.`dept`,t4.`location` as loc FROM `tkt_user_group` t1
						JOIN `inv_os_company` t2 
						ON t1.`company` = t2.`id`
						JOIN `inv_os_dept` t3 
						ON t1.`department` = t3.`id`
						JOIN `inv_ls_location` t4 
						ON t1.`location` = t4.`id` 
						WHERE t1.`added_by_id` = '$userid' AND 
						(t1.`id` LIKE '%$srcID%' OR t1.`groupname` LIKE '%$srcID%' 
						OR t1.`headid` LIKE '%$srcID%' OR t1.`status` LIKE '%$srcID%')";
			 
  		 }

  		// echo $query;
  		$srcGrouplist = mysqli_query($this->db->connect(), $query);

			$this->db->close($this->db->connect());

      	if($srcGrouplist){
       	    return $srcGrouplist;
       	} else {
       	    return false;
       	}
	}

// Search Data on SubGroup
	public function srcSubGroup($userid, $srcID){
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
  		 	 $query = "SELECT * FROM `tsk_team`
						WHERE `teamid` LIKE '%$srcID%' OR `teamname` LIKE '%$srcID%' 
						OR `headid` LIKE '%$srcID%' OR `teamname` LIKE '%$srcID%' OR `status` LIKE '%$srcID%'";
  		 	 // echo $query;
  		 } 
  		 else{
  		 	 $query = "SELECT * FROM `tsk_team` 
						WHERE `added_by` = '$userid' AND 
						(`teamid` LIKE '%$srcID%' OR `teamname` LIKE '%$srcID%' 
						OR `headid` LIKE '%$srcID%' OR `teamname` LIKE '%$srcID%' OR `status` LIKE '%$srcID%')";
			 
  		 }

  		// echo $query;
  		$srcGrouplist = mysqli_query($this->db->connect(), $query);

			$this->db->close($this->db->connect());
  		
      	if($srcGrouplist){
       	    return $srcGrouplist;
       	} else {
       	    return false;
       	}
	}

// Delete Group	
	public function deleteGroup($grpID, $tkn){
		if($tkn == "Group")
		 	$delete = mysqli_query($this->db->connect(), "DELETE FROM `tkt_user_group` WHERE `id`='$grpID'");
		else
			$delete = mysqli_query($this->db->connect(), "DELETE FROM `tsk_team` WHERE `teamid`='$grpID'");

			$this->db->close($this->db->connect());
		
	      if($delete){
	           return true;
	       } else {
	           return false;
	       }
	}

}
?>