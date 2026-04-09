<?php

class dashboard_controller {
	public $db;
	public $mailCntrl;

	function __construct() {
		require_once '../Controllers/Database/db_connect.php';
		require '../PHPMailer/class.phpmailer.php';

		$this->mailCntrl = new PHPMailer;
		// connecting to database
		$this->db = new DB_Connect();
		$this->db->connect();
	}

	// destructor
	function __destruct() {

	}

				//	  ____
	// Open ------ O |	 Pending
	// Receive --- R |____ 
	// Warranty -- W  ____
	// Repairing - R |   Working
	// Servicing - S |____
	// Close ----- C
	// Damaged --- D

	public function allStaff($data){
		// $staffid = mysqli_query($this->db->connect(), "SELECT `pdt_code`,`staff_id` 
		// 													FROM `inv_p_pdt_alloc` WHERE `staff_id` LIKE '%$data%' GROUP BY `staff_id`  ");
		$staffid = mysqli_query($this->db->connect(), "SELECT `id` 
															FROM `inv_staff_info` WHERE `id` = '$data' GROUP BY `id`  ");
		if($staffid){
		   return $staffid;
		} else {
		   return false;
		}
	}

	public function indstaff($id){
		$staffind = mysqli_query($this->db->connect(), "SELECT t1.`id`, t1.`fullname`,t1.`email`,t1.`contact1`,t1.`desg`,t1.`dept` as dept_id, t4.`dept`, t1.`company` AS com_id,t3.`company`,t1.`building` AS buil_id,t2.`building`, t1.`location` AS loc_id, t5.`location`
		 												FROM `inv_staff_info` t1
														LEFT JOIN `inv_ls_building` t2 ON t1.`building` = t2.`id`
														JOIN `inv_os_company` t3 ON t1.`company` = t3.`id`
														JOIN `inv_os_dept` t4 ON t1.`dept` = t4.`id`
                                                        JOIN `inv_ls_location` t5 ON t1.`location` = t5.`id` 
                                                        WHERE t1.`id`='$id' ");

		

		if($staffind){

		   return $staffind;
		} else {
		   return false;
		}
	}

	public function getTktStatus(){
		$getReport = mysqli_query($this->db->connect(), "SELECT distinct(`assignto`),t3.`fullname`,
														(SELECT count(`id`) FROM tkt_create t2 
															WHERE status = 'C' AND t2.`assignto`=t1.`assignto` 
															AND  DATE(t2.`createdat`) = CURDATE() GROUP BY assignto) AS 'solved',
														(SELECT count(`id`) FROM tkt_create t2 
															WHERE status NOT IN ('O','C','F') and t2.`assignto`=t1.`assignto` 
															AND  DATE(t2.`createdat`) = CURDATE() GROUP BY assignto) AS 'pending'
														FROM tkt_create t1 INNER JOIN `inv_staff_info` t3 ON t3.`id` = t1.`assignto` 
														ORDER BY `solved` DESC");

		if($getReport != false){
  			return $getReport;
  		}else{
  			return false;
  		}
	}


	public function getTktStatusChart($user, $userType){
		if($userType == "Admin" || $userType == "Developer"){
			$getReport = mysqli_query($this->db->connect(), "SELECT DISTINCT(DATE(t1.`updatedat`)) as tktDate,DAYNAME(t1.`updatedat`) as dayName,
															(SELECT count(`id`) FROM tkt_create t2 
																WHERE status = 'C'
																AND  DATE(t2.`updatedat`) = tktDate GROUP BY tktDate) AS 'solved',

															(SELECT count(`id`) FROM tkt_create t2 
																WHERE status NOT IN ('C')
																AND  DATE(t2.`updatedat`) = tktDate GROUP BY tktDate) AS 'pending'
															    
															FROM tkt_create t1
															INNER JOIN `inv_staff_info` t3 ON t3.`id` = $user
															WHERE t1.`updatedat` >= curdate() - INTERVAL DAYOFWEEK(curdate())+6 DAY
															AND t1.`updatedat` < curdate() - INTERVAL DAYOFWEEK(curdate())-1 DAY 
															AND t3.`dept` = t1.`prblmtype`
															ORDER BY tktdate ASC");

		}

		else{
			$getReport = mysqli_query($this->db->connect(), "SELECT DISTINCT(DATE(t1.`updatedat`)) as tktDate,DAYNAME(t1.`updatedat`) as dayName,
															(SELECT count(`id`) FROM tkt_create t2 
																WHERE status = 'C'
																AND  DATE(t2.`updatedat`) = tktDate GROUP BY tktDate) AS 'solved',

															(SELECT count(`id`) FROM tkt_create t2 
																WHERE status NOT IN ('C')
																AND  DATE(t2.`updatedat`) = tktDate GROUP BY tktDate) AS 'pending'
															    
															FROM tkt_create t1
															WHERE t1.`updatedat` >= curdate() - INTERVAL DAYOFWEEK(curdate())+6 DAY
															AND t1.`updatedat` < curdate() - INTERVAL DAYOFWEEK(curdate())-1 DAY 
															AND t1.`assignto` = $user;
															ORDER BY tktdate ASC");

		}		
		if($getReport != false){
  			return $getReport;
  		}else{
  			return false;
  		}
	}

	public function latestTktLog($user, $userType){
		if($userType == "Admin" || $userType == "Developer"){
			$getLog = mysqli_query($this->db->connect(), "SELECT t1.`ticket_id`,t1.`action`,t1.`actionby`,t2.`fullname`,t1.`actionDate`
															FROM `tkt_timeline` t1
															INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`actionby`
															WHERE `actionDate` > NOW() - INTERVAL 15 MINUTE
															");
		}
		else{
			$getLog = mysqli_query($this->db->connect(), "SELECT t1.`ticket_id`,t1.`action`,t1.`actionby`,t2.`fullname`,t1.`actionDate`
															FROM `tkt_timeline` t1
															INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`actionby`
															WHERE `actionDate` > NOW() - INTERVAL 15 MINUTE AND t1.`actionby` = '$user'
															");
		}

		if($getLog != false){
  			return $getLog;
  		}else{
  			return false;
  		}
	}

	public function countAllpdt(){
		$pdtcode = mysqli_query($this->db->connect(), "SELECT (SUM(`qty`)+SUM(`assign_qty`)) as cnt FROM `inv_p_stock`");

		if($pdtcode != false){
  			if(mysqli_num_rows($pdtcode)>0)
  			{	
  				
  				if($fetch = mysqli_fetch_array($pdtcode,MYSQLI_ASSOC)){
  					return $fetch['cnt'];
  				}
  			}
  		}
	}

	public function countAssignpdt(){
		$Apdtcode = mysqli_query($this->db->connect(), "SELECT (SUM(`assign_qty`)) as cnt FROM `inv_p_stock` ");
		
		if($Apdtcode != false){
  			if(mysqli_num_rows($Apdtcode)>0)
  			{	
  				
  				if($fetch = mysqli_fetch_array($Apdtcode,MYSQLI_ASSOC)){
  					return $fetch['cnt'];
  				}
  			}
  		}
	}

	public function allPdtCode($pdtCode, $staffid){

		if($staffid == ""){
			$pdtcode = mysqli_query($this->db->connect(), "SELECT `pdt_code`,`staff_id` 
															FROM `inv_p_pdt_alloc` WHERE `pdt_code` LIKE '%$pdtCode%'  ");
			// echo "SELECT `pdt_code`,`staff_id` FROM `inv_p_pdt_alloc` WHERE `pdt_code` LIKE '%$pdtCode%'";

			if($pdtcode){
			   return $pdtcode;
			} else {
			   return false;
			}
		}else{
			$pdtcode = mysqli_query($this->db->connect(), "SELECT `pdt_code`,`staff_id` 
															FROM `inv_p_pdt_alloc` WHERE  `staff_id` = '$staffid' 
															AND `pdt_code` LIKE '%$pdtCode%'  ");
			// echo "SELECT `pdt_code`,`staff_id` FROM `inv_p_pdt_alloc` WHERE `staff_id` = '$staffid' ";

			if($pdtcode){
			   return $pdtcode;
			} else {
			   return false;
			}
		}

	}

	public function allPdtCode1($staffid, $token){

		$pdtcode = mysqli_query($this->db->connect(), "SELECT `pdt_code`,`staff_id` 
															FROM `inv_p_pdt_alloc` ");

		if($pdtcode){
		   return $pdtcode;
		} else {
		   return false;
		}

	}

	public function indPdtinfo($pdt_code){
		$pdtinfo = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`serialno`,t1.`modelno`,t1.`spec`,t1.`warranty`,t1.`remarks`, t2.`cat_name`, t3.`brand`, t4.`qty`,t5.`staff_id`,t5.`remarks` AS alloc_remarks FROM `inv_p_pdt_info` t1  
			JOIN `inv_p_pdt_cat` t2 ON t1.`cat_id` = t2.`cat_id`
			JOIN `inv_p_brand_info` t3 ON t1.`brand` = t3.`id`
			JOIN `inv_p_stock` t4 ON t1.`id` = t4.`pdt_id` 
			INNER JOIN `inv_p_pdt_alloc` t5 ON t5.`pdt_code` = t1.`id`
			WHERE t1.`id`='$pdt_code' ");

		if($pdtinfo){
		   return $pdtinfo;
		} else {
		   return false;
		}

	}

	public function allDept(){
		$dept = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`dept` FROM `inv_os_dept` t1 
													INNER JOIN `tkt_prb_topic` t2 ON t2.`prblmtype` = t1.`id`
													WHERE t1.`status` = '1'  GROUP BY `id` ");

		if($dept){
		   return $dept;
		} else {
		   return false;
		}
	}

	public function allPrblmTopic($type){
		$topic = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`topic` FROM `tkt_prb_topic` t1 
													INNER JOIN `tkt_prb_cost` t2 ON t2.`prb_topic` = t1.`id`
													WHERE t1.`prblmtype` = '$type' AND t2.`status` = 1   GROUP BY t1.`id` ORDER BY t1.`id` ASC ");
		// echo "SELECT t1.`id`,t1.`topic` FROM `tkt_prb_topic` t1 
		// 											INNER JOIN `tkt_prb_cost` t2 ON t2.`prb_topic` = t1.`id`
		// 											WHERE t1.`prblmtype` = '$type' AND t2.`status` = 1   GROUP BY t1.`id` ORDER BY t1.`id` ASC ";

		if($topic){
		   return $topic;
		} else {
		   return false;
		}
	}

	public function getPrbByTopic($topic){
		$prblm = mysqli_query($this->db->connect(), "SELECT t1.`id` as prbID, t1.`porblem` as problem, t2.`classify`   FROM `tkt_prb_cost` t1 
													 LEFT JOIN `tkt_prb_topic` t2 ON t2.`id` = t1.`prb_topic`
													 WHERE t1.`prb_topic` = '$topic'
													 ORDER BY t1.`id` ASC ");
		// echo "SELECT t1.`id`,t1.`porblem` as problem, t2.`classify`   FROM `tkt_prb_cost` t1 
		// 											 LEFT JOIN `tkt_prb_topic` t2 ON t2.`id` = t1.`prb_topic`
		// 											 WHERE t1.`prb_topic` = '$topic'
		// 											 ORDER BY t1.`id` ASC ";
		if($prblm){
			
		   return $prblm;
		} else {
		   return false;
		}
	}

	public function allPrblm($prbtype){
		$prblm = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`porblem` as problem FROM `tkt_prb_cost` t1 
													 WHERE t1.`prblmtype` = '$prbtype' 
													 ORDER BY t1.`id` ASC ");
		// echo "SELECT t1.`id`,t1.`porblem` as problem FROM `tkt_prb_cost` t1 
		// 											 WHERE t1.`prb_topic` = '$topicId' 
		// 											 ORDER BY t1.`id` ASC ";
		if($prblm){
			
		   return $prblm;
		} else {
		   return false;
		}
	}
	public function getTopic($prblm){
		$topic = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`topic`,t1.`classify` FROM `tkt_prb_topic` t1 
													INNER JOIN `tkt_prb_cost` t2 ON t2.`prb_topic` = t1.`id`
													WHERE t2.`id` = '$prblm' AND t2.`status` = 1   GROUP BY t1.`id` ORDER BY t1.`id` ASC ");

		if($topic){
		   return $topic;
		} else {
		   return false;
		}
	}


	public function getEmailGroup($locatiom,$dept,$company,$staffid){
		$groupmemId = array($staffid);
		$getDataQuery = mysqli_query($this->db->connect(), "SELECT `headid`,`members` FROM `tkt_user_group` 
															WHERE `company`='$company' AND `department`='$dept' 
															AND `location`='$locatiom' AND `status` = 1 ");

		if($getDataQuery != false){
        	if(mysqli_num_rows($getDataQuery)>0)
        	{
          		while($fetch_data = mysqli_fetch_array($getDataQuery,MYSQLI_ASSOC)){
          			// $groupmemId = $fetch_data['headid'];
          			array_push($groupmemId, $fetch_data['headid']);
          			$memJson = json_decode($fetch_data['members'], true); 
          			//[{"i":"209567","n":"Sanower Abedin Bhuiyan"},{"i":"23408","n":"Ahedul Islam"},{"i":"209539","n":"Kazi Md. Salahuddin"}]
          			foreach ($memJson as $obj) {
					    // echo $obj['i'];
					    // $groupmemId = $obj['i'];
					    array_push($groupmemId,$obj['i']);
					}

          		}
          	}
        }

        $groupmemId = array_unique($groupmemId);
        // print_r($groupmemId);

	}

	public function notifySupportEngr($location,$prblmType, $ticketcode, $staffid){
		// $staffid = $staffid;
		// $staffname = "";
		// $getname  = mysqli_query($this->db->connect(), "SELECT `fullname` FROM `inv_staff_info` WHERE `id` = '$staffid' ");
		// if($getname){
		// 	if($fetchfullname = mysqli_fetch_array($getname,MYSQLI_ASSOC)){
		// 		$staffname = $fetchfullname['fullname'];
		// 	}
	
		// }
		// echo $prblmType."#".$location;
		$notifyId = array();
		$checkmGrp = mysqli_query($this->db->connect(), "SELECT `headid`, `members` FROM `tkt_user_group` WHERE `department` = '$prblmType' AND `location` = '$location' ");  // Find out main group by user same location

		if($checkmGrp){
			if(mysqli_num_rows($checkmGrp)>0){

	          	while($fetch_checkmGrp = mysqli_fetch_array($checkmGrp,MYSQLI_ASSOC)){

		          	$notifyId[] = $fetch_checkmGrp['headid'];
		          	$memJson = json_decode($fetch_checkmGrp['members'], true); 

	      			foreach ($memJson as $obj) {
					    $checksGroup = mysqli_query($this->db->connect(), " SELECT `headid`, `participants` FROM `tsk_team` 
					    	WHERE `teamid` = '".$obj['i']."' AND `issupport` = '1' ");
					    if($checksGroup){
							if(mysqli_num_rows($checksGroup)>0){

					          	while($fetch_checksGroup = mysqli_fetch_array($checksGroup,MYSQLI_ASSOC)){
						          	$notifyId[] = $fetch_checksGroup['headid'];
						          	$prtipantsJson = json_decode($fetch_checksGroup['participants'], true); 
						          	foreach ($prtipantsJson as $objs) {
						          		$notifyId[] = $objs['i'];
						          	}

					          	}
					      	}
					    }
					}
	          	
	          	}

			}
		}
		$notifyId = array_unique($notifyId);
		$notifyId = array_values($notifyId);
		// print_r($notifyId);
		$title = "A Ticket is waiting for you.";
		$subtitle = "Ticket Code : ".$ticketcode."-> User: ". $staffid;
		$url = "view_ticket.php";
		$token = $ticketcode;


		for($i = 0; $i<count($notifyId); $i++) {
			// echo $notifyId[$i];
			// echo "INSERT INTO `inv_notification` (`title`,`subtitle`,`baseurl`,`token`,`notifyto`,`status`) VALUES('$title','$subtitle','$url','$token','$notifyId[$i]','Unseen')<br>";
			$notify = mysqli_query($this->db->connect(), "INSERT INTO `inv_notification` (`title`,`subtitle`,`baseurl`,`token`,`notifyto`,`status`,`refeence`) VALUES('$title','$subtitle','$url','$token','$notifyId[$i]','Unseen','Ticket')");
		}

		$title = "A Ticket Generated from you.";
		$subtitle = "Your Ticket Code is: ".$ticketcode;
		$url = "view_ticket.php";
		$token = $ticketcode;
		$notify = mysqli_query($this->db->connect(), "INSERT INTO `inv_notification` (`title`,`subtitle`,`baseurl`,`token`,`notifyto`,`status`,`refeence`) VALUES('$title','$subtitle','$url','$token','$staffid','Unseen','Ticket')");
		
	}



	public function countOpenTicket($user){
		
		$check = "false";
		$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
		 // echo $checkadmin;
		$admininfo = mysqli_query($this->db->connect(), $checkadmin);
		$c = 0;

		if($admininfo != false){
  			if(mysqli_num_rows($admininfo)>0)
  			{	
  				
  				if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
  					$type = $admin['type'] ;
  					// if($type == "Admin" || $type == "Developer")
  					if($type == "Admin" || $type == "Developer" || $user == "16490")
  					// if($type == "Developer")
  					{
  						$check = "true";
  						
  					}elseif ($type == "User" || $type == "Common") {
  						# code...
  						$check = "medium";
  					}
  					else{
  						$check = "false";
  					}

  				}
  			}
  		}
  		if($check == "true"){

			$query = "SELECT COUNT(*) as cnt FROM `tkt_create` t1  
						WHERE t1.`status` = 'O' AND DATE(t1.`createdat`) = CURDATE()";
  			

  		}elseif($check == "medium"){
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
						WHERE t1.`status` = 'O' AND (t1.`createdby` = '$user' OR t1.`staffid` = '$user') AND DATE(t1.`createdat`) = CURDATE()";
  			

  		}else{

			$query = "SELECT COUNT( DISTINCT t1.`ticketcode`) as cnt FROM `tkt_create` t1  
						WHERE t1.`status` = 'O' 
						AND (t1.`location` = (SELECT `location` FROM `inv_staff_info` WHERE `id` = '$user')
						OR t1.`createdby` = '$user'  OR t1.`staffid` = '$user') AND DATE(t1.`createdat`) = CURDATE()";

			// $query = "SELECT COUNT( DISTINCT t1.`ticketcode`) as cnt FROM `tkt_create` t1  
   //                      LEFT JOIN `inv_notification` t2 ON t2.`token` = t1.`ticketcode`
			// 			WHERE t1.`status` = 'O' AND 
			// 			(t1.`createdby` = '$user' OR t2.`notifyto` = '$user') AND t2.`refeence` = 'Ticket' ";

  		}
  		// echo $query;

  		$getdata = mysqli_query($this->db->connect(), $query);

  		if($getdata != false){

			if(mysqli_num_rows($getdata)>0)
			{
				// echo $query;
				$fetch_row = mysqli_fetch_array($getdata,MYSQLI_ASSOC);
				$c = $fetch_row['cnt'];
				$c;
				
			}
		}
		// echo $query;
		 
      	return $c;
	}

	public function countForwardTicket($user){
		
		$check = "false";
		$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
		 // echo $checkadmin;
		$admininfo = mysqli_query($this->db->connect(), $checkadmin);
		$c = 0;

		if($admininfo != false){
  			if(mysqli_num_rows($admininfo)>0)
  			{	
  				
  				if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
  					$type = $admin['type'] ;
  					// if($type == "Admin" || $type == "Developer")
  					if($type == "Admin" || $type == "Developer" || $user == "16490")
  					// if($type == "Developer")
  					{
  						$check = "true";
  						
  					}elseif ($type == "User" || $type == "Common") {
  						# code...
  						$check = "medium";
  					}
  					else{
  						$check = "false";
  					}
  				}
  			}
  		}

  		if($check == "true"){

			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
						WHERE t1.`status` = 'F' AND DATE(t1.`createdat`) = CURDATE()";
  			

  		}elseif($check == "medium"){
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
						WHERE t1.`status` = 'F' AND (t1.`createdby` = '$user' OR t1.`staffid` = '$user') AND DATE(t1.`createdat`) = CURDATE() ";

  		}else{
			$query = "SELECT COUNT( DISTINCT t1.`ticketcode`)  as cnt FROM `tkt_create` t1  
						WHERE t1.`status` = 'F' 
						AND (t1.`location` = (SELECT `location` FROM `inv_staff_info` WHERE `id` = '$user')
						OR t1.`createdby` = '$user'  OR t1.`staffid` = '$user')  AND DATE(t1.`createdat`) = CURDATE() ";

  		}
  		// echo $query;

  		$getdata = mysqli_query($this->db->connect(), $query);

  		if($getdata != false){
			if(mysqli_num_rows($getdata)>0)
			{
				$fetch_row = mysqli_fetch_array($getdata,MYSQLI_ASSOC);
				$c = $fetch_row['cnt'];
				// echo $fetch_row['cnt'];
				
			}
		}
		// echo $query;
		 
      	return $c;
	}

	public function countPendingTicket($user){
		
		$check = "false";
		$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
		 // echo $checkadmin;
		$admininfo = mysqli_query($this->db->connect(), $checkadmin);
		$c = 0;

		if($admininfo != false){
  			if(mysqli_num_rows($admininfo)>0)
  			{	
  				
  				if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
  					$type = $admin['type'] ;
  					// if($type == "Admin" || $type == "Developer")
  					if($type == "Admin" || $type == "Developer")
  					{
  						if($user == '209567' || $user == '13856')
  							$check = "true";
  						else
  							$check = "subadmin";
  					}
  					else if($type == "User" || $type == "Common"){
  						$check = "user";
  					}
  					else{
  						$check = "false";
  					}
  				}
  			}
  		}
  		if($check == "true"){

			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1 
						WHERE t1.`status` NOT IN( 'O', 'F', 'C')  AND DATE(t1.`createdat`) = CURDATE() ";

  		}elseif($check == "subadmin"){

			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1 
						WHERE t1.`status` NOT IN( 'O', 'F', 'C') 
						AND t1.`location` = (SELECT `location` FROM `inv_staff_info` WHERE `id` = '$user')
						AND (t1.`assignto` = '$user' OR t1.`staffid` = '$user') AND DATE(t1.`createdat`) = CURDATE()";

  		}elseif($check == "user"){
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
						WHERE t1.`status` NOT IN( 'O', 'F', 'C') AND (t1.`staffid` = '$user' OR t1.`assignto` = '$user')  AND DATE(t1.`createdat`) = CURDATE() ";
  			
  		}else{
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
						WHERE t1.`status` NOT IN( 'O', 'F', 'C') AND (t1.`assignto` = '$user' OR t1.`staffid` = '$user')  AND DATE(t1.`createdat`) = CURDATE() ";
  			
  		}


  		$getdata = mysqli_query($this->db->connect(), $query);

  		if($getdata != false){
			if(mysqli_num_rows($getdata)>0)
			{
				$fetch_row = mysqli_fetch_array($getdata,MYSQLI_ASSOC);
				$c = $fetch_row['cnt'];
				// echo $fetch_row['cnt'];
				
			}
		}
		// echo $query;
		 
      	return $c;
	}

	public function countSolvingTicket($user){
		
		$check = "false";
		$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
		 // echo $checkadmin;
		$admininfo = mysqli_query($this->db->connect(), $checkadmin);
		$c = 0;

		if($admininfo != false){
  			if(mysqli_num_rows($admininfo)>0)
  			{	
  				
  				if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
  					$type = $admin['type'] ;
  					// if($type == "Admin" || $type == "Developer")
  					if($type == "Admin" || $type == "Developer")
  					{ 
  						if($user == '209567' || $user == '13856' || $user == '16490') 
  							$check = "true";
  						else
  							$check = "subadmin";
  					}
  					else if($type == "User" || $type == "Common"){
  						$check = "user";
  					}
  					else{
  						$check = "false";
  					}
  				}
  			}
  		}
  		if($check == "true"){

			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1 
						WHERE t1.`status`='C' AND DATE(t1.`createdat`) = CURDATE() ";

  		}elseif($check == "subadmin"){

			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1 
						WHERE t1.`status` = 'C' 
						AND t1.`location` = (SELECT `location` FROM `inv_staff_info` WHERE `id` = '$user')
						AND (t1.`assignto` = '$user' OR t1.`staffid` = '$user' OR t1.`createdby` = '$user') AND DATE(t1.`createdat`) = CURDATE()";

  		}elseif($check == "user"){
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
						WHERE t1.`status` = 'C' AND (t1.`staffid` = '$user'  OR t1.`createdby` = '$user') AND DATE(t1.`createdat`) = CURDATE() ";
  			
  		}else{
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
						WHERE t1.`status` = 'C' AND (t1.`assignto` = '$user' OR t1.`staffid` = '$user' OR t1.`createdby` = '$user') AND DATE(t1.`createdat`) = CURDATE() ";
  			
  		}

  		// echo $query;
  		$getdata = mysqli_query($this->db->connect(), $query);

  		if($getdata != false){
			if(mysqli_num_rows($getdata)>0)
			{
				$fetch_row = mysqli_fetch_array($getdata,MYSQLI_ASSOC);
				$c = $fetch_row['cnt'];
				// echo $fetch_row['cnt'];
				
			}
		}
		// echo $query;
		 
      	return $c;
	}


	public function emailController($address, $subject, $body){

		$SmtpServer="mail.mis.prangroup.com";
		$SmtpPort=25; //default
		$SmtpUser="automation@prangroup.com";
		$SmtpPass="aaaaAAAA0000";

		$mail = $this->mailCntrl;

		$mail->isSMTP();                               
		$mail->Host = $SmtpServer;
		$mail->SMTPAuth = false;                          
		$mail->Username = $SmtpUser;                 
		$mail->Password = $SmtpPass; 
		$mail->CharSet = 'utf-8';                    
		$mail->SMTPSecure = '';     
		$mail->Port = 25;                                   
		$mail->From = "automation@prangroup.com";
		$mail->FromName = "PRISM-Support";
		$mail->isHTML(true);

		$mail->addAddress($address, "");
		// foreach($address as $email => $name)
		// {
		//    $mail->addAddress($email, $name);
		//    $mail->addCC("automation16@mis.prangroup.com", "");
		// }

		$mail->Subject = $subject;
		$mail->Body = $body;
		$mail->AltBody = $body;


		if(!$mail->send()) 
		{
			return false;
		    // echo "Mailer Error: " . $mail->ErrorInfo;
		} 
		else 
		{
			return true;
		    // echo "Message has been sent successfully";
		}

		
		
	}

	public function getMember($userid){

		$id = array();
		$checkMainHead = mysqli_query($this->db->connect(), "SELECT `members` FROM `tkt_user_group` WHERE `headid` = '$userid' ");

		if($checkMainHead != false){
			if(mysqli_num_rows($checkMainHead)>0)
  			{	
  				
  				while($fetch_member = mysqli_fetch_array($checkMainHead,MYSQLI_ASSOC)){


  					$json_val = json_decode($fetch_member['members'], true);

  					foreach ($json_val as $person_name => $person_a) {
  						$checkSubHead = mysqli_query($this->db->connect(), "SELECT `headid`,`participants` FROM `tsk_team` 
  							WHERE `teamid` = '".$person_a['i']."' ");
  						// echo  "SELECT `participants` FROM `tsk_team` 
  						// 	WHERE `teamid` = '".$person_a['i']."' ";
						if($checkSubHead != false){
							if(mysqli_num_rows($checkSubHead)>0)
				  			{	
				  				
				  				while($fetch_Smember = mysqli_fetch_array($checkSubHead,MYSQLI_ASSOC)){
				  					$id[] = $fetch_Smember['headid'];
				  					$json_val = json_decode($fetch_Smember['participants'], true);
				  					foreach ($json_val as $person_name => $person_a) {
				  						$id[] = $person_a['i'];
				  						// echo $person_a['i'];
									}

				  				}
				  			}
						}
					}
  					
  					

  				}
  			}
  			else{

			$checkSubHead = mysqli_query($this->db->connect(), "SELECT `participants` FROM `tsk_team` WHERE `headid` = '$userid' ");
			if($checkSubHead != false){
				if(mysqli_num_rows($checkSubHead)>0)
	  			{	
	  				
	  				while($fetch_Smember = mysqli_fetch_array($checkSubHead,MYSQLI_ASSOC)){

	  					$json_val = json_decode($fetch_Smember['participants'], true);
	  					foreach ($json_val as $person_name => $person_a) {
	  						$id[] = $person_a['i'];
	  						// echo $person_a['i'];
						}

	  				}
	  			}
			}
		}

		}
		return $id;



	}


	public function getHeadLocation(){

		$query = "SELECT t1.`headid` , t2.`location` as locid, t3.`location` 
					FROM `tsk_team` t1 
					INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`headid`
					INNER JOIN `inv_ls_location` t3 ON t3.`id` = t2.`location`
					";

		$location = mysqli_query($this->db->connect(), $query);

		if($location){
			return true;
		}else{
			return false;
		}

	}

	public function getTeambyLoc($location){

		$query = "SELECT t1.`teamid` , t1.`teamname`
					FROM `tsk_team` t1 
					INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`headid`
					INNER JOIN `inv_ls_location` t3 ON t3.`id` = t2.`location`
					WHERE t3.`id` = '$locaiton';
					";

		$team = mysqli_query($this->db->connect(), $query);

		if($team){
			return true;
		}else{
			return false;
		}

	}

	public function getDeptbyTeam($team){

		$query = "SELECT t2.`dept` FROM `tsk_team` t1 
					INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`headid`
					WHERE t1.`teamid` = '$team';
					";

		$dept = mysqli_query($this->db->connect(), $query);

		if($dept){
			if(mysqli_num_rows($dept)>0)
  			{	
  				if($fetch_dept = mysqli_fetch_array($dept,MYSQLI_ASSOC)){

  					return $fetch_dept['dept'];
  				}
  			}
  			else{
				return 0;
			}
		}else{
			return 0;
		}

	}

	public function insertForward($tktcode, $frw_by, $location, $team, $replyMsg){
		$frwID = makeFrwid('tkt_forward','id');
		$query = "INSERT INTO `tkt_forward` (`id`,`ticket_id`,`forward_by`,`frw_to_loc`,`frw_to_team`,`reply_msg`,`status`) 
					VALUES ('$frwID',$tktcode','$frw_by','$location','$team','$replyMsg','F')";

		$ins_forward = mysqli_query($this->db->connect(), $query);

		if($ins_forward){
			$insComment = mysqli_query($this->db->connect(), "INSERT INTO `tkt_comment` (`ticketcode`,
				`comment`,`commentby`,`frwmsg`,`closmsg`)
				VALUES ('$tktcode','$replyMsg','$frw_by','1','0' ) ");

			$insTktTimeline = mysqli_query($this->db->connect(), "INSERT INTO `tkt_timeline` (`ticket_id`,`action`,
				`prblmtype`,`prblmdesc`,`forward_id`,`status`)
				VALUES ('$tktcode','Forward','$replyMsg','".getDeptbyTeam($team)."','$frwID','F' ) ");

			return true;
		}else{
			return false;
		}

	}

	public function acceptTicekt($admin, $assignPerson, $ticketcode){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$date = $dt->format("Y-m-d H:i:s");

		$accpet = mysqli_query($this->db->connect(), "UPDATE `tkt_create` SET `assignto` = '$assignPerson' , `updatedat` = '$date', `updatedby` = '$admin', `status` = 'P' WHERE `ticketcode` = '$ticketcode' ");

		if($accpet){

			$insComment = mysqli_query($this->db->connect(), "INSERT INTO `tkt_comment` (`ticketcode`,
				`comment`,`commentby`,`frwmsg`,`closmsg`)
				VALUES ('$tktcode', ' Ticket Accepted by me.' ','$assignPerson','0','0' ) ");

			$insTktTimeline = mysqli_query($this->db->connect(), "INSERT INTO `tkt_timeline` (`ticket_id`,`action`,`assign_to`,`assign_by`,`prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,`forward_id`,`status`) 
           		SELECT '$ticketcode','Accept','$assignPerson','$admin', `prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,'','P' FROM `tkt_timeline` WHERE `ticket_id` = '$ticketcode' ORDER BY `actionDate` DESC LIMIT 1 ");
			// echo  "INSERT INTO `tkt_timeline` (`ticket_id`,`action`,`assign_to`,`assign_by`,`prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,`forward_id`,`status`) 
   //         		SELECT '$ticketcode','Accept','$assignPerson','$admin', `prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,'','P' FROM `tkt_timeline` WHERE `ticket_id` = '$ticketcode' ORDER BY `actionDate` DESC LIMIT 1 ";
		
	

			return true;
		}
		else{
			return false;
		}

	}
	public function closeTicket($admin, $assignPerson, $ticketcode, $replyMsg){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$date = $dt->format("Y-m-d H:i:s");

		$accpet = mysqli_query($this->db->connect(), "UPDATE `tkt_create` SET `assignto` = '$assignPerson' , `updatedat` = '$date', `updatedby` = '$admin', `status` = 'C' WHERE `ticketcode` = '$ticketcode' ");
		// echo "UPDATE `tkt_create` SET `assignto` = '$assignPerson' , `updatedat` = '$date', `updatedby` = '$admin', `status` = 'C' WHERE `ticketcode` = '$ticketcode' ";
		if($accpet){

			$insComment = mysqli_query($this->db->connect(), "INSERT INTO `tkt_comment` (`ticketcode`,
				`comment`,`commentby`,`frwmsg`,`closmsg`)
				VALUES ('$ticketcode','$replyMsg','$assignPerson','0','0' ) ");

			if($insComment){
				$insTktTimeline = mysqli_query($this->db->connect(), "INSERT INTO `tkt_timeline` (`ticket_id`,`action`,`assign_to`,`assign_by`,`prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,`forward_id`,`status`) 
	           		SELECT '$ticketcode','Close','$assignPerson','$admin', `prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,'','C' FROM `tkt_timeline` WHERE `ticket_id` = '$ticketcode' ORDER BY `actionDate` DESC LIMIT 1 ");
				if($insTktTimeline)
					return true;
			}
				
		}
		else{
			return false;
		}

	}

}
?>