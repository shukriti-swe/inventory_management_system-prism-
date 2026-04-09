<?php

class tktAcc_controller {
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
		$staffid = mysqli_query($this->db->connect(), "SELECT `pdt_code`,`staff_id` 
															FROM `inv_p_pdt_alloc` WHERE `staff_id` LIKE '%$data%' GROUP BY `staff_id`  ");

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

		
		// echo "SELECT * FROM `inv_staff_info` WHERE `id`='$id' ";
		if($staffind){

		   return $staffind;
		} else {
		   return false;
		}
	}
	public function updateEmail($id,$email){
		$update = mysqli_query($this->db->connect(), "UPDATE `inv_staff_info` SET `email` = '$email' WHERE `id`='$id' ");

		if($update){
		   return $update;
		} else {
		   return false;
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
															FROM `inv_p_pdt_alloc` WHERE  `staff_id` = '$staffid' ");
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
		$dept = mysqli_query($this->db->connect(), "SELECT `id`,`dept` FROM `inv_os_dept` WHERE `status` = '1' ORDER BY `id` ASC");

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

		if($topic){
		   return $topic;
		} else {
		   return false;
		}
	}

	public function allPrblm($topicId){
		$prblm = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`porblem` as problem FROM `tkt_prb_cost` t1 
													 WHERE t1.`prb_topic` = '$topicId' 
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

// SELECT `tkt_create`.`id`,
//     `tkt_create`.`ticketcode`,
//     `tkt_create`.`pdtcode`,
//     `tkt_create`.`staffid`,
//     `tkt_create`.`company`,
//     `tkt_create`.`dept`,
//     `tkt_create`.`location`,
//     `tkt_create`.`prblmtype`,
//     `tkt_create`.`prbtopic`,
//     `tkt_create`.`prblm`,
//     `tkt_create`.`prblmdesc`,
//     `tkt_create`.`priority`,
//     `tkt_create`.`status`,
//     `tkt_create`.`createdat`,
//     `tkt_create`.`createdby`,
//     `tkt_create`.`updatedat`,
//     `tkt_create`.`updatedby`
// FROM `db_inventory_mngt`.`tkt_create`;

// SELECT `tkt_timeline`.`id`,
//     `tkt_timeline`.`ticket_id`,
//     `tkt_timeline`.`date`,
//     `tkt_timeline`.`assign_to`,
//     `tkt_timeline`.`prblmtype`,
//     `tkt_timeline`.`prblmid`,
//     `tkt_timeline`.`prblmdesc`,
//     `tkt_timeline`.`forward`,
//     `tkt_timeline`.`forward_id`,
//     `tkt_timeline`.`status`
// FROM `db_inventory_mngt`.`tkt_timeline`;



// SELECT `tkt_log`.`id`,
//     `tkt_log`.`tktcode`,
//     `tkt_log`.`staffinfo`,
//     `tkt_log`.`prblminfo`,
//     `tkt_log`.`prbdesc`,
//     `tkt_log`.`priority`,
//     `tkt_log`.`status`,
//     `tkt_log`.`action_by`,
//     `tkt_log`.`actiontime`,
//     `tkt_log`.`isforward`,
//     `tkt_log`.`forwardid`
// FROM `db_inventory_mngt`.`tkt_log`;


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

	public function insertTicket($pdtcode, $staffid, $email, $compnayName, $company, $deptName, $dept, $locationName, $location, $prblmtypeText, $prblmtype, $prbtopicText, $prbtopic, $prblmText, $prblm, $prblmdesc, $priority, $status,$createdby){
		$rtrnVal = "false";

		$ticketcode = $this->makeid("tkt_create","ticketcode");
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$date = $dt->format("Y-m-d H:i:s");

		if($this->updateEmail($staffid,$email)){

			$insTicket = mysqli_query($this->db->connect(), "INSERT INTO `tkt_create` (`ticketcode`,`pdtcode`,`staffid`,`company`,`dept`,`location`,`prblmtype`,`prbtopic`,`prblm`,`prblmdesc`,`priority`,`status`,`createdat`,`createdby`,`updatedat`,`updatedby`) 
			VALUES('$ticketcode','$pdtcode','$staffid','$company','$dept','$location','$prblmtype','$prbtopic','$prblm','$prblmdesc','$priority','$status','$date','$createdby','$date','$createdby')");
		
	      	if($insTicket){
	       	// echo "true";
	            $staffinfo = $staffid."-".$compnayName."-".$deptName."-".$locationName;
	            $prblmInfo = $prblmtypeText."-".$prbtopicText."-".$prblmText;
	            // if($this->getEmailGroup($location,$dept,$company,$staffid))
	           	
	           	$subject = "[PRISM] Ticket Generate. ID: ".$ticketcode;
	           	$body = "Dear Sir/Madam, <br><br>Your Ticket successfully Generated. <br>
	           			Ticket ID is : <b><i>".$ticketcode."</i></b><br>
	           			Product Code is: <b>".$pdtcode."</b><br><br><br><br>
	           			<i><font color='red'>You will notified after reciving your ticket</font>.</i>";

	           	if($this->emailController($email, $subject, $body))
	           		$rtrnVal = "true;".$ticketcode;


	            $insTktLog = mysqli_query($this->db->connect(), "INSERT INTO `tkt_log` (`tktcode`,`staffinfo`,`prblminfo`,`prbdesc`,`priority`,`status`,`action`,`action_by`,`actiontime`,`isforward`,`forwardid`) 
	           		VALUES('$ticketcode','$staffinfo','$prblmInfo','$prblmdesc','$priority','$status','Insert','$createdby','$date','no','')");

	       	} else {
	           $rtrnVal = "false";
	       	}
		}

// 		$recipients = array(
//    'person1@domain.com' => 'Person One',
//    'person2@domain.com' => 'Person Two',
//    // ..
// );

       	return $rtrnVal;
       	
	}


	// public function isExisted($topic, $problem){
	// 	$isExist = mysqli_query($this->db->connect(), "SELECT * FROM `tkt_prb_cost` WHERE `prblmtype'='$type' AND `porblem`='$problem' ");
	// 	$no_of_rows = mysqli_num_rows($isExist);
	// 	if($no_of_rows > 0){
	// 	   return $isExist;
	// 	} else {
	// 	   return false;
	// 	}
	// }


	public function updateTicket($tktCode, $pdtcode, $staffid, $compnayName, $company, $deptName, $dept, $locationName, $location, $prblmtypeText, $prblmtype, $prbtopicText, $prbtopic, $prblmText, $prblm, $prblmdesc, $priority, $status,$updatedby){

		$rtrnVal = false;

		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		// "INSERT INTO `tkt_create` (`ticketcode`,`pdtcode`,`staffid`,`company`,`dept`,`location`,`prblmtype`,`prbtopic`,`prblm`,`prblmdesc`,`priority`,`status`,`createdat`,`createdby`,`updatedat`,`updatedby`) 
		// 	VALUES('$ticketcode','$pdtcode','$staffid','$company','$dept','$location','$prblmtype','$prbtopic','$prblm','$prblmdesc','$priority','$status','$date','$createdby','$date','$createdby')"

		$updprb = mysqli_query($this->db->connect(), "UPDATE `tkt_create` SET `pdtcode`='$topic',`staffid`='$type', `company`='$porblem',`dept`='$mCost', `location`='$cCost',`prblmtype`='$cPp', `prbtopic`='$srvcWght', `prblm` = '$wPp', `prblmdesc` = '$date',
		 	  `priority`, `status`='$status', `updatedat`= '$date', `updatedby`='$updatedby'  WHERE `ticketcode`='$tktCode'");

		if($insTicket){
       	// echo "true";
           $rtrnVal = true;
           $staffinfo = $staffid."-".$compnayName."-".$deptName."-".$locationName;
           $prblmInfo = $prblmtypeText."-".$prbtopicText."-".$prblmText;
           $insTktLog = mysqli_query($this->db->connect(), "INSERT INTO `tkt_log` (`tktcode`,`staffinfo`,`prblminfo`,`prbdesc`,`priority`,`status`,`action`,`action_by`,`actiontime`,`isforward`,`forwardid`) 
           		VALUES('$tktCode','$staffinfo','$prblmInfo','$prblmdesc','$priority','$status','Update','$createdby','$date','no','')");

       	} else {
       	// echo "false";
       		// echo "UPDATE `tkt_create` SET `pdtcode`='$topic',`staffid`='$type', `company`='$porblem',`dept`='$mCost', `location`='$cCost',`prblmtype`='$cPp', `prbtopic`='$srvcWght', `prblm` = '$wPp', `prblmdesc` = '$date',
		 	  // `priority`, `status`='$status', `updatedat`= '$date', `updatedby`='$updatedby'  WHERE `ticketcode`='$tktCode'";
           $rtrnVal = false;
       	}

		return $rtrnVal;
	}

	public function deleteTicket($tktid){

		$rtrnVal = false;
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$date = $dt->format("Y-m-d H:i:s");
		 // echo $date;
		$delete = mysqli_query($this->db->connect(), "DELETE FROM `tkt_create` WHERE `tktcode`='$tktid'");

	    if($delete){
	        $rtrnVal = true;
	        $insTktLog = mysqli_query($this->db->connect(), "INSERT INTO `tkt_log` (`tktcode`,`action`,`actiontime`) 
           		VALUES('$tktid','Delete','$date')");
	    } else {
	        $rtrnVal = false;
	    }

	    return $rtrnVal;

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
  					// if($type == "Admin" || $type == "Developer")
  					if($type == "Developer")
  					{
  						$check = true;
  						
  					}
  				}
  			}
  		}
  		if($check){
  			$query = "SELECT COUNT(*) as  cnt FROM `tkt_create` WHERE `status` = 'O' ";
  			
  		}else{
  			$query = "SELECT COUNT(*) as  cnt FROM `tkt_create` WHERE `createdby`='$user' AND `status` = 'O' ";
  			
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

	public function openTicketInfo($user,$start_from, $limit){


		$check = false;
		$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
		 // echo $checkadmin;
		$admininfo = mysqli_query($this->db->connect(), $checkadmin);

		if($admininfo != false){
  			if(mysqli_num_rows($admininfo)>0)
  			{	
  				
  				if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
  					$type = $admin['type'] ;
  					// if($type == "Admin" || $type == "Developer")
  					if($type == "Developer")
  					{
  						$check = true;
  						
  					}
  				}
  			}
  		}

  		if($check){
  			$query = "SELECT t1.*,t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` 		as prbType, t8.`porblem` as problem FROM `tkt_create` t1 
						JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
						JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
						JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
						JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
						JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prbtopic`
						JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
						JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
						WHERE t1.`status` = 'O'  ORDER BY `createdat` DESC LIMIT $start_from, $limit";
  			

  		}else{
  			$query = "SELECT t1.*,t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` 		as prbType, t8.`porblem` as problem FROM `tkt_create` t1 
						JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
						JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
						JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
						JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
						JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prbtopic`
						JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
						JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
						WHERE t1.`status` = 'O' AND t1.`createdby` = '$user' ORDER BY `createdat` DESC LIMIT $start_from, $limit";

  			
  		}
  		// echo $query;

  		$getdata = mysqli_query($this->db->connect(), $query);
		 
      	if($getdata){
       	    return $getdata;
       	} else {
           	return false;
       	}
	}

	public function srcOpnTktInfo($user,$srcvalue){

		$check = false;
		$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
		 // echo $checkadmin;
		$admininfo = mysqli_query($this->db->connect(), $checkadmin);

		if($admininfo != false){
  			if(mysqli_num_rows($admininfo)>0)
  			{	
  				
  				if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
  					$type = $admin['type'] ;
  					// if($type == "Admin" || $type == "Developer")
  					if($type == "Developer")
  					{
  						$check = true;
  						
  					}
  				}
  			}
  		}

  		if($check){
  			$query = "SELECT * FROM `tkt_create` WHERE `status` = 'O' 
  						AND (`staffid` LIKE 'srcvalue%' OR `pdtcode` LIKE 'srcvalue%' OR `prblmtype` LIKE 'srcvalue%')
  						ORDER BY `createdat` ASC LIMIT $start_from, $limit ";
  			

  		}else{
  			$query = "SELECT * FROM `tkt_create` WHERE `status` = 'O' AND `createdby` = '$user'
  						AND (`staffid` LIKE 'srcvalue%' OR `pdtcode` LIKE 'srcvalue%' OR `prblmtype` LIKE 'srcvalue%')
  						ORDER BY `createdat` ASC LIMIT $start_from, $limit ";
  		}
  		// echo $query;

  		$getdata = mysqli_query($this->db->connect(), $query);
		 
      	if($getdata){
       	    return $getdata;
       	} else {
           	return false;
       	}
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
		

}
?>