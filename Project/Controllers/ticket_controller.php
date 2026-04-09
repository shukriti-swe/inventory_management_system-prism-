<?php

class ticekt_controller {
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

	function makeid($table,$field)
	{
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$mydate = $dt->format("my");
		$onlymonth = $dt->format("m");
		$onlyy = $dt->format("y");
		$prefix = "T".$onlyy."-";  // T17-

		$query = mysqli_query($this->db->connect(), "SELECT MAX($field) AS `maxid` FROM $table WHERE $field LIKE '$prefix%' ");
		$fetch = mysqli_fetch_array($query,MYSQLI_ASSOC);
		
		$max_id = $fetch['maxid']; // T17-00001
		// echo $max_id;
		if($max_id != ""){
			$prefix_length= strlen($prefix);// 4
			$max_id_length= strlen($max_id); // 9

			$only_id=substr($max_id,$prefix_length); // 00001

			// $iddd = explode("-", $only_id);
			// echo $only_id = $iddd[1];

			$new_id=(int)($only_id);  // 1
			$new_id++;  // 2
			
			$zero_count=$max_id_length-$prefix_length-strlen($new_id); // 9-4-1 = 0000
			$zero= str_repeat("0",$zero_count);	
			
			$made_id=$prefix.$zero.$new_id;
		}
		else{
			
			$made_id=$prefix."00001";
			// $made_id=$prefix."0001";
		}
		return($made_id);
		
	}


	function makeForwardid($table,$field)
	{

		// echo "SELECT MAX($field) AS `maxid` FROM $table";
		$query = mysqli_query($this->db->connect(), "SELECT MAX($field) AS `maxid` FROM $table");
		$fetch = mysqli_fetch_array($query,MYSQLI_ASSOC);
		
		$max_id = $fetch['maxid'];
		// echo $max_id;
		if($max_id != ""){


			$new_id=(int)($max_id);  // 1
			$new_id++;  // 2
			
			
			$made_id=$new_id;
		}
		else{
			
			$made_id=1;
			// $made_id=$prefix."0001";
		}
		return($made_id);
		
	}

	public function allStaff($data){
		// $staffid = mysqli_query($this->db->connect(), "SELECT `pdt_code`,`staff_id` 
		// 													FROM `inv_p_pdt_alloc` WHERE `staff_id` LIKE '%$data%' GROUP BY `staff_id`  ");
		$staffid = mysqli_query($this->db->connect(), "SELECT `id` 
			FROM `inv_staff_info` WHERE `id` = '$data' GROUP BY `id`  ");
		
		$this->db->close($this->db->connect());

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

		
		$this->db->close($this->db->connect());

		if($staffind){

			return $staffind;
		} else {
			return false;
		}
	}
	public function updateEmail($id,$email, $contactno){

		if($email != "" && $contactno != ""){
			$update = mysqli_query($this->db->connect(), "UPDATE `inv_staff_info` SET `email` = '$email' , `contact1` = '$contactno' WHERE `id`='$id' ");
		}elseif($email != ""){
			$update = mysqli_query($this->db->connect(), "UPDATE `inv_staff_info` SET `email` = '$email'  WHERE `id`='$id' ");
		}elseif($contactno != ""){
			$update = mysqli_query($this->db->connect(), "UPDATE `inv_staff_info` SET `contact1` = '$contactno' WHERE `id`='$id' ");
		}
		// $update = mysqli_query($this->db->connect(), "UPDATE `inv_staff_info` SET `email` = '$email' , `contact1` = '$contactno' WHERE `id`='$id' ");
		// echo  "UPDATE `inv_staff_info` SET `email` = '$email' , `contact1` = '$contactno' WHERE `id`='$id' ";
		
		$this->db->close($this->db->connect());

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

			$this->db->close($this->db->connect());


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

			$this->db->close($this->db->connect());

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

		$this->db->close($this->db->connect());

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

		$this->db->close($this->db->connect());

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

		$this->db->close($this->db->connect());

		if($dept){
			return $dept;
		} else {
			return false;
		}
	}

	public function allPrblmTopic($type){
		$topic = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`topic` FROM `tkt_prb_topic` t1 
			INNER JOIN `tkt_prb_cost` t2 ON t2.`prb_topic` = t1.`id`
			WHERE t1.`prblmtype` = '$type' AND t2.`status` = 1   GROUP BY t1.`id` ORDER BY t1.`topic` ASC ");
		// echo "SELECT t1.`id`,t1.`topic` FROM `tkt_prb_topic` t1 
		// 											INNER JOIN `tkt_prb_cost` t2 ON t2.`prb_topic` = t1.`id`
		// 											WHERE t1.`prblmtype` = '$type' AND t2.`status` = 1   GROUP BY t1.`id` ORDER BY t1.`id` ASC ";

		$this->db->close($this->db->connect());

		if($topic){
			return $topic;
		} else {
			return false;
		}
	}

	public function getPrbByTopic($topic){
		$prblm = mysqli_query($this->db->connect(), "SELECT t1.`id` as prbID, t1.`porblem` as problem, t2.`classify`   FROM `tkt_prb_cost` t1 
			LEFT JOIN `tkt_prb_topic` t2 ON t2.`id` = t1.`prb_topic`
			WHERE t1.`prb_topic` = '$topic' AND t1.`status` = 1 
			ORDER BY problem ASC ");
		// echo "SELECT t1.`id`,t1.`porblem` as problem, t2.`classify`   FROM `tkt_prb_cost` t1 
		// 											 LEFT JOIN `tkt_prb_topic` t2 ON t2.`id` = t1.`prb_topic`
		// 											 WHERE t1.`prb_topic` = '$topic'
		// 											 ORDER BY t1.`id` ASC ";
		
		$this->db->close($this->db->connect());

		if($prblm){
			
			return $prblm;
		} else {
			return false;
		}
	}

	public function allPrblm($prbtype){
		$prblm = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`porblem` as problem FROM `tkt_prb_cost` t1 
			WHERE t1.`prblmtype` = '$prbtype'  AND t1.`status` = 1 
			ORDER BY problem ASC ");
		// echo "SELECT t1.`id`,t1.`porblem` as problem FROM `tkt_prb_cost` t1 
		// 											 WHERE t1.`prb_topic` = '$topicId' 
		// 											 ORDER BY t1.`id` ASC ";
		
		$this->db->close($this->db->connect());
		
		if($prblm){
			
			return $prblm;
		} else {
			return false;
		}
	}
	public function getTopic($prblm){
		$topic = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`topic`,t1.`classify` FROM `tkt_prb_topic` t1 
			INNER JOIN `tkt_prb_cost` t2 ON t2.`prb_topic` = t1.`id`
			WHERE t2.`id` = '$prblm' AND t2.`status` = 1   GROUP BY t1.`id` ORDER BY t1.`topic` ASC ");
		$this->db->close($this->db->connect());

		if($topic){
			return $topic;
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

		$this->db->close($this->db->connect());

        // print_r($groupmemId);

	}

	// public function insertTicket($pdtcode, $staffid, $email, $compnayName, $company, $deptName, $dept, $locationName, $location, $prblmtypeText, $prblmtype,  $prblmText, $prblm, $prblmdesc, $prbtopicText, $prbtopic, $priority, $status,$createdby , $contactno){
	public function insertTicket($pdtcode, $staffid, $email, $compnayName, $company, $deptName, $dept, $locationName, $location, $prblmtypeText, $prblmtype,  $prblm, $prblmdesc, $prbtopicText, $prbtopic, $priority, $status, $createdby , $contactno, $tktcreType){
		$rtrnVal = "false";

		$ticketcode = $this->makeid("tkt_create","ticketcode");
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$date = $dt->format("Y-m-d H:i:s");

		// if($this->updateEmail($staffid,$email, $contactno)){

		$insTicket = mysqli_query($this->db->connect(), "INSERT INTO `tkt_create` (`ticketcode`,`pdtcode`,`staffid`,`company`,`dept`,`location`,`prblmtype`, `prblm`,`prblmdesc`,`priority`,`status`,`createdat`,`createdby`,`updatedat`,`updatedby`) 
			VALUES('$ticketcode','$pdtcode','$staffid','$company','$dept','$location','$prblmtype','$prbtopic','$prblmdesc','$priority','$status','$date','$createdby','$date','$createdby')");
		
		if($insTicket){
       	// echo "true";
			$staffinfo = $staffid."-".$compnayName."-".$deptName."-".$locationName;
			$prblmInfo = $prblmtypeText."-".$prbtopicText."-".$prblm;
            // if($this->getEmailGroup($location,$dept,$company,$staffid))
			
			$subject = "[PRISM] Ticket Generate. ID: ".$ticketcode;
			$body = "Dear Sir/Madam, <br><br>Your Ticket successfully Generated. <br>
			Ticket ID is : <b><i>".$ticketcode."</i></b><br>
			Product Code is: <b>".$pdtcode."</b><br><br><br><br>
			<i><font color='red'>You will notified after reciving your ticket</font>.</i>";

           	// if($this->emailController($email, $subject, $body))
			

           	// echo $prblm;
			$prblm = str_replace('\\', '', $prblm);
			$prblmjson = json_decode($prblm, true);
           	// print_r($prblmjson);
			$prbID = "";
			for($i = 0; $i < count($prblmjson); $i++){
				$prbID .= $prblmjson[$i]['id'].",";
 		        // echo $prblmjson[$i]['prblm']."<br>";
				$setPrblm =  mysqli_query($this->db->connect(), "INSERT INTO tkt_prblm_set 
					(`ticket`,`prblmid`,`setby`,`status`) 
					VALUES('$ticketcode','".$prblmjson[$i]['id']."','$createdby','Not Done')");
				
			}


			$insTktTimeline = mysqli_query($this->db->connect(), "INSERT INTO `tkt_timeline` (`ticket_id`,`action`,`assign_to`,`assign_by`,`prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,`forward_id`,`status`,`actionby`) 
				VALUES('$ticketcode','Create','','','$prblmtype','$prbtopic','$prbID','$prblmdesc','','O','$createdby')");

			if($tktcreType == "User" || $tktcreType == "Common"){
				$this->notifySupportEngr($location,$prblmtype,$ticketcode, $staffid);

			}else{
				$this->acceptTicekt($createdby, $createdby, $ticketcode);
			}

			$rtrnVal = "true;".$ticketcode;

            // $insTktLog = mysqli_query($this->db->connect(), "INSERT INTO `tkt_log` (`tktcode`,`staffinfo`,`prblminfo`,`prbdesc`,`priority`,`status`,`action`,`action_by`,`actiontime`,`isforward`,`forwardid`) 
           	// 	VALUES('$ticketcode','$staffinfo','$prblmInfo','$prblmdesc','$priority','$status','Insert','$createdby','$date','no','')");

			
            // echo "INSERT INTO `tkt_timeline` (`ticket_id`,`assign_to`,`assign_by`,`prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,`forward_id`,`status`) 
           	// 	VALUES('$ticketcode','','','$prblmtype','$prbtopic','$prbID','$prblmdesc','','O')";


		} else {
			
			$rtrnVal = "false";
		}
		// }

// 		$recipients = array(
//    'person1@domain.com' => 'Person One',
//    'person2@domain.com' => 'Person Two',
//    // ..
// );

		$this->db->close($this->db->connect());

		return $rtrnVal;
		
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

		$this->db->close($this->db->connect());

		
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


	public function teamMemberList($staffID){
		$notifyId = array();
		$notifyId[] = "'".$staffID."'";
		$checkmGrp = mysqli_query($this->db->connect(), "SELECT `headid`, `members` FROM `tkt_user_group` WHERE `headid` = '$staffID'"); 


		if($checkmGrp){
			if(mysqli_num_rows($checkmGrp)>0){

				while($fetch_checkmGrp = mysqli_fetch_array($checkmGrp,MYSQLI_ASSOC)){

					$notifyId[] = "'".$fetch_checkmGrp['headid']."'";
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
										$notifyId[] = "'".$objs['i']."'";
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

		$memberID = "";
		for($i = 0; $i < count($notifyId); $i++){
			$memberID .= $notifyId[$i].",";
		}

		$memberID = substr($memberID, 0, -1);  

		return $memberID;
	}


	public function updateTicket($tktCode, $pdtcode, $staffid, $email, $compnayName, $company, $deptName, $dept, $locationName, $location, $prblmtypeText, $prblmtype, $prblmText, $prblm, $prblmdesc, $prbtopicText, $prbtopic, $priority, $status, $updatedby,  $contactno){

		$rtrnVal = "false";

		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$date = $dt->format("Y-m-d H:i:s");
		 // echo $date;

		// "INSERT INTO `tkt_create` (`ticketcode`,`pdtcode`,`staffid`,`company`,`dept`,`location`,`prblmtype`, `prblm`,`prblmdesc`,`priority`,`status`,`createdat`,`createdby`,`updatedat`,`updatedby`) 
			// VALUES('$ticketcode','$pdtcode','$staffid','$company','$dept','$location','$prblmtype','$prblm','$prblmdesc','$priority','$status','$date','$createdby','$date','$createdby')"

		$updTkt = mysqli_query($this->db->connect(), "UPDATE `tkt_create` 
			SET `pdtcode`='$pdtcode',`staffid`='$staffid', 
			`company`='$company',`dept`='$dept', 
			`location`='$location',`prblmtype`='$prblmtype', 
			`prblm` = '$prbtopic', `prblmdesc` = '$prblmdesc',
			`priority`='$priority', `status`='$status', `updatedat`= '$date', 
			`updatedby`='$updatedby'  WHERE `ticketcode`='$tktCode'");

		// echo "UPDATE `tkt_create` 
		// 											SET `pdtcode`='$pdtcode',`staffid`='$staffid', 
		// 												`company`='$company',`dept`='$dept', 
		// 												`location`='$location',`prblmtype`='$prblmtype', 
		// 												`prblm` = '$prblm', `prblmdesc` = '$prblmdesc',
		//  	 											`priority`='$priority', `status`='$status', `updatedat`= '$date', 
		//  	 											`updatedby`='$updatedby'  WHERE `ticketcode`='$tktCode'";

		if($updTkt){
       	// echo "true";
			$this->updateEmail($staffid,$email, $contactno);
			$rtrnVal = "true";
			$staffinfo = $staffid."-".$compnayName."-".$deptName."-".$locationName;
			$prblmInfo = $prblmtypeText."-".$prbtopicText."-".$prblmText;
			$insTktLog = mysqli_query($this->db->connect(), "INSERT INTO `tkt_log` (`tktcode`,`staffinfo`,`prblminfo`,`prbdesc`,`priority`,`status`,`action`,`action_by`,`actiontime`,`isforward`,`forwardid`) 
				VALUES('$tktCode','$staffinfo','$prblmInfo','$prblmdesc','$priority','$status','Update','$updatedby','$date','no','')");

		} else {
       	// echo "false";
       		// echo "UPDATE `tkt_create` SET `pdtcode`='$topic',`staffid`='$type', `company`='$porblem',`dept`='$mCost', `location`='$cCost',`prblmtype`='$cPp', `prbtopic`='$srvcWght', `prblm` = '$wPp', `prblmdesc` = '$date',
		 	  // `priority`, `status`='$status', `updatedat`= '$date', `updatedby`='$updatedby'  WHERE `ticketcode`='$tktCode'";
			$rtrnVal = "false";
		}

		$this->db->close($this->db->connect());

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
		$delete = mysqli_query($this->db->connect(), "DELETE FROM `tkt_create` WHERE `ticketcode`='$tktid'");
		if($delete){
			$rtrnVal = true;
			$insTktLog = mysqli_query($this->db->connect(), "INSERT INTO `tkt_log` (`tktcode`,`action`,`actiontime`) 
				VALUES('$tktid','Delete','$date')");
		} else {
			$rtrnVal = false;
		}

		$this->db->close($this->db->connect());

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
		
		$this->db->close($this->db->connect());
		

		return $c;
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
			WHERE t1.`status` = 'O' ";
			

		}elseif($check == "medium"){
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
			INNER JOIN inv_os_dept t2 on t1.prblmtype = t2.id
			WHERE t1.`status` = 'O' AND (t1.`createdby` = '$user' OR t1.`staffid` = '$user') ";
			// echo $query;
			

		}else{

			$query = "SELECT COUNT( DISTINCT t1.`ticketcode`) as cnt FROM `tkt_create` t1  
			WHERE t1.`status` = 'O' AND (t1.`prblmtype` = (SELECT `dept` FROM `inv_staff_info` WHERE `id` = '$user')
			OR t1.`createdby` = '$user'  OR t1.`staffid` = '$user') ";
			// echo $query;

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
			WHERE t1.`status` = 'F' ";
			

		}elseif($check == "medium"){
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
			WHERE t1.`status` = 'F' AND (t1.`createdby` = '$user' OR t1.`staffid` = '$user') ";

		}else{
			$query = "SELECT COUNT( DISTINCT t1.`ticketcode`)  as cnt FROM `tkt_create` t1  
			WHERE t1.`status` = 'F' 
			AND (t1.`location` = (SELECT `location` FROM `inv_staff_info` WHERE `id` = '$user')
			OR t1.`createdby` = '$user'  OR t1.`staffid` = '$user') ";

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
					WHERE t1.`status` NOT IN( 'O', 'F', 'C') ";

		}elseif($check == "subadmin"){
			$members = $this->teamMemberList($user);
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1 
			WHERE t1.`status` NOT IN( 'O', 'F', 'C') 
			AND t1.`location` = (SELECT `location` FROM `inv_staff_info` WHERE `id` = '$user')
			AND (t1.`assignto` IN ($members) OR t1.`staffid` = '$user')";

		}elseif($check == "user"){
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
			WHERE t1.`status` NOT IN( 'O', 'F', 'C') AND (t1.`staffid` = '$user' OR t1.`assignto` = '$user') ";
			
		}else{
			// $this->teamMemberList($user);
			$members = $this->teamMemberList($user);
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
			WHERE t1.`status` NOT IN( 'O', 'F', 'C') AND (t1.`assignto` IN ($members) OR t1.`staffid` = '$user') ";
			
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
					if($type == "Admin" || $type == "Developer" )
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
			WHERE t1.`status`='C' ";

		}elseif($check == "subadmin"){

			$members = $this->teamMemberList($user);
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1 
			WHERE t1.`status` = 'C' 
			AND t1.`location` = (SELECT `location` FROM `inv_staff_info` WHERE `id` = '$user')
			AND (t1.`assignto` IN ($members) OR t1.`staffid` = '$user' OR t1.`createdby` = '$user')";

		}elseif($check == "user"){
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
			WHERE t1.`status` = 'C' AND (t1.`staffid` = '$user'  OR t1.`createdby` = '$user') ";
			
		}else{
			//$this->teamMemberList($user);
			$members = $this->teamMemberList($user);
			$query = "SELECT COUNT(*) as cnt  FROM `tkt_create` t1  
			WHERE t1.`status` = 'C' AND (t1.`assignto` IN ($members) OR t1.`staffid` = '$user' OR t1.`createdby` IN ($members)) ";
			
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


		$check = "false";
		$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
		 // echo $checkadmin;
		$admininfo = mysqli_query($this->db->connect(), $checkadmin);

		if($admininfo != false){
			if(mysqli_num_rows($admininfo)>0)
			{	
				
				if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
					$type = $admin['type'] ;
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
			$query = "SELECT t1.*,  t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic FROM `tkt_create` t1 
			LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
			LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
			LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
			LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
			LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
						-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
						LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
						LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
						WHERE t1.`status` = 'O' GROUP BY t1.`ticketcode`  
						ORDER BY t1.`createdat` DESC, FIELD(t1.`createdby`,'$user') DESC 
						LIMIT $start_from, $limit";

						

					}elseif($check == "medium"){
						$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic  FROM `tkt_create` t1 
						LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
						LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
						LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
						LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
						LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
						-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
						LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
						LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
						WHERE t1.`status` = 'O' AND (t1.`createdby` = '$user' OR t1.`staffid` = '$user')
						ORDER BY t1.`createdat` DESC, FIELD(t1.`createdby`,'$user') DESC 
						LIMIT $start_from, $limit";
						

					}else{
						$query = "SELECT t1.*, t1.`createdat` as tktCrtDate,t10. `name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, 
						t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType,
						t6.`id` as prbtopic FROM `tkt_create` t1 
						LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
						LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
						LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
						LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
						LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
						-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
						LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
                        -- JOIN `inv_notification`  t9 ON t9.`token` = t1.`ticketcode`
                        LEFT JOIN `inv_r_admin` t10 ON t10.`staff_id` = t1.`assignto`
                        WHERE t1.`status` = 'O'  
                        AND ((t1.`prblmtype` = (SELECT `dept` FROM `inv_staff_info` WHERE `id` = '$user')
                        OR t1.`createdby` = '$user')) GROUP BY t1.`ticketcode`  
                        ORDER BY t1.`createdat` DESC, FIELD(t1.`createdby`,'$user') DESC 
                        LIMIT $start_from, $limit";

                        
                    }
  		// echo $query;

                    $getdata = mysqli_query($this->db->connect(), $query);
                    
                    if($getdata){
                    	return $getdata;
                    } else {
                    	return false;
                    }
                }


        public function srcOpenTicketInfo($user,$ticketID){


        	$check = "false";
        	$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
 // echo $checkadmin;
        	$admininfo = mysqli_query($this->db->connect(), $checkadmin);

        	if($admininfo != false){
        		if(mysqli_num_rows($admininfo)>0)
        		{	
        			
        			if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
        				$type = $admin['type'] ;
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
        		$query = "SELECT t1.*,  t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic FROM `tkt_create` t1 
        		LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
        		LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
        		LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
        		LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
        		LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'O'  
				AND (t1.`ticketcode` LIKE  '%$ticketID%' OR t1.`prblmdesc` LIKE  '$ticketID%' OR t1.`assignto` LIKE  '%$ticketID%') 
				GROUP BY t1.`ticketcode`
				ORDER BY  t1.`createdat` DESC, FIELD(t1.`createdby`,'$user') DESC";

				

			}elseif($check == "medium"){
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic  FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'O' AND (t1.`createdby` = '$user' OR t1.`staffid` = '$user'))
				AND (t1.`ticketcode` LIKE  '%$ticketID%' OR t1.`prblmdesc` LIKE  '$ticketID%' OR t1.`assignto` LIKE  '%$ticketID%') 
				ORDER BY  t1.`createdat` DESC, FIELD(t1.`createdby`,'$user') DESC";
				

			}else{
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate,t10. `name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, 
				t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType,
				t6.`id` as prbtopic FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
                -- JOIN `inv_notification`  t9 ON t9.`token` = t1.`ticketcode`
                LEFT JOIN `inv_r_admin` t10 ON t10.`staff_id` = t1.`assignto`
                WHERE t1.`status` = 'O'  
                AND (t1.`ticketcode` LIKE  '%$ticketID%' OR t1.`prblmdesc` LIKE  '$ticketID%' OR t1.`assignto` LIKE  '%$ticketID%') 
                AND (t1.`prblmtype` = (SELECT `dept` FROM `inv_staff_info` WHERE `id` = '$user')
                OR t1.`createdby` = '$user' ) GROUP BY t1.`ticketcode`  
                ORDER BY  t1.`createdat` DESC, FIELD(t1.`createdby`,'$user') DESC";

                
            }
	// echo $query;

            $getdata = mysqli_query($this->db->connect(), $query);
            
            if($getdata){
            	return $getdata;
            } else {
            	return false;
            }
        }

        public function forwardTicketInfo($user,$start_from, $limit){


        	$check = "false";
        	$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
 // echo $checkadmin;
        	$admininfo = mysqli_query($this->db->connect(), $checkadmin);

        	if($admininfo != false){
        		if(mysqli_num_rows($admininfo)>0)
        		{	
        			
        			if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
        				$type = $admin['type'] ;
        				if($type == "Admin" || $type == "Developer")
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
        		$query = "SELECT t1.*,  t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic, t10.`fullname` as upByName FROM `tkt_create` t1 
        		LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
        		LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
        		LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
        		LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
        		LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				LEFT JOIN `inv_staff_info` t10 ON t10.`id` = t1.`updatedby` 
				WHERE t1.`status` = 'F' GROUP BY t1.`ticketcode`  
				ORDER BY  t1.`updatedat` DESC , FIELD(t1.`createdby`,'$user') DESC
				LIMIT $start_from, $limit";

				

			}elseif($check == "medium"){
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic,  
				t10.`fullname` as upByName	FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				LEFT JOIN `inv_staff_info` t10 ON t10.`id` = t1.`updatedby` 
				WHERE t1.`status` = 'F' AND t1.`createdby` = '$user' 
				ORDER BY  t1.`updatedat` DESC , FIELD(t1.`createdby`,'$user') DESC
				LIMIT $start_from, $limit";
				

			}else{
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate,t10. `name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, 
				t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType,
				t6.`id` as prbtopic, t11.`fullname` as upByName FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
                -- JOIN `inv_notification`  t9 ON t9.`token` = t1.`ticketcode`
                LEFT JOIN `inv_r_admin` t10 ON t10.`staff_id` = t1.`assignto`
                LEFT JOIN `inv_staff_info` t11 ON t11.`id` = t1.`updatedby` 
                WHERE t1.`status` = 'F'  
                AND (t1.`location` = (SELECT `location` FROM `inv_staff_info` WHERE `id` = '$user')
                OR t1.`createdby` = '$user' ) GROUP BY t1.`ticketcode`  
				ORDER BY  t1.`updatedat` DESC , FIELD(t1.`createdby`,'$user') DESC
                LIMIT $start_from, $limit";

                
            }
	// echo $query;

            $getdata = mysqli_query($this->db->connect(), $query);
            
            if($getdata){
            	return $getdata;
            } else {
            	return false;
            }
        }

        public function countforwardByTicketInfo($user){

    		$query = "SELECT COUNT(*) as cnt FROM `tkt_timeline` t1
						INNER JOIN `tkt_create` t2 ON t2.`ticketcode` = t1.`ticket_id`
						WHERE t1.`actionby` = '$user' AND t1.`status` = 'F' AND t2.`status` NOT IN ('O') 
						ORDER BY t2.`status` DESC";

	// echo $query;

            $getdata = mysqli_query($this->db->connect(), $query);
            
            if($getdata){
            	if(mysqli_num_rows($getdata)>0)
        		{	
        			
        			if($fetch_datat = mysqli_fetch_array($getdata,MYSQLI_ASSOC)){

            			return $fetch_datat['cnt'];
        			}
        		}
            } else {
            	return 0;
            }
        }

        public function forwardByTicketInfo($user){

    		$query = "SELECT t2.*, t1.`actionDate`, t3.`fullname` as assigntoname, t4.`fullname` as username FROM `tkt_timeline` t1
						INNER JOIN `tkt_create` t2 ON t2.`ticketcode` = t1.`ticket_id`
                        INNER JOIN `inv_staff_info` t3 ON t3.`id` = t2.`assignto`
                        INNER JOIN `inv_staff_info` t4 ON t4.`id` = t2.`staffid`
						WHERE t1.`actionby` = '$user' AND t1.`status` = 'F' AND t2.`status` NOT IN ('O') 
						ORDER BY t2.`status` DESC, t1.`actionDate` DESC";

	// echo $query;

            $getdata = mysqli_query($this->db->connect(), $query);
            
            if($getdata){
            	return $getdata;
            } else {
            	return false;
            }
        }

        public function srcForwardTicketInfo($user,$ticketID){


        	$check = "false";
        	$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$user' ";
 // echo $checkadmin;
        	$admininfo = mysqli_query($this->db->connect(), $checkadmin);

        	if($admininfo != false){
        		if(mysqli_num_rows($admininfo)>0)
        		{	
        			
        			if($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
        				$type = $admin['type'] ;
        				if($type == "Admin" || $type == "Developer")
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
        		$query = "SELECT t1.*,  t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic FROM `tkt_create` t1 
        		LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
        		LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
        		LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
        		LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
        		LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'F'  
				AND (t1.`ticketcode` LIKE  '$ticketID%' OR t1.`prblmdesc` LIKE  '$ticketID%' OR t1.`assignto` LIKE  '$ticketID%'  OR t1.`pdtcode` LIKE '$ticketID%' OR t1.`staffid` LIKE '$ticketID%') 
				GROUP BY t1.`ticketcode` 
				ORDER BY t1.`updatedat` DESC, FIELD(t1.`createdby`,'$user') DESC LIMIT 30 ";

				

			}elseif($check == "medium"){
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic  FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'F' AND t1.`createdby` = '$user'  
				AND (t1.`ticketcode` LIKE  '$ticketID%' OR t1.`prblmdesc` LIKE  '$ticketID%' OR t1.`assignto` LIKE  '$ticketID%'  OR t1.`pdtcode` LIKE '$ticketID%' OR t1.`staffid` LIKE '$ticketID%') 
				ORDER BY  t1.`updatedat` DESC, FIELD(t1.`createdby`,'$user') DESC LIMIT 30";
				

			}else{
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate,t10. `name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, 
				t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType,
				t6.`id` as prbtopic FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
                -- JOIN `inv_notification`  t9 ON t9.`token` = t1.`ticketcode`
                LEFT JOIN `inv_r_admin` t10 ON t10.`staff_id` = t1.`assignto`
                WHERE t1.`status` = 'F'  
                AND (t1.`location` = (SELECT `location` FROM `inv_staff_info` WHERE `id` = '$user')
                OR t1.`createdby` = '$user' ) GROUP BY t1.`ticketcode`   
                AND (t1.`ticketcode` LIKE  '$ticketID%' OR t1.`prblmdesc` LIKE  '$ticketID%' OR t1.`assignto` LIKE  '$ticketID%'  OR t1.`pdtcode` LIKE '$ticketID%' OR t1.`staffid` LIKE '$ticketID%') 
                ORDER BY  t1.`updatedat` DESC, FIELD(t1.`createdby`,'$user') DESC LIMIT 30";

                
            }
	// echo $query;

            $getdata = mysqli_query($this->db->connect(), $query);
            
            if($getdata){
            	return $getdata;
            } else {
            	return false;
            }
        }


        public function pendingTicketInfo($user,$start_from, $limit){


        	$check = "false";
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
        					if($user == '209567' || $user == '13856' || $user == "16490")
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
	// echo $check;
        	if($check == "true"){
        		$query = "SELECT t1.*,  t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic FROM `tkt_create` t1 
        		LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
        		LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
        		LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
        		LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
        		LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` NOT IN( 'O', 'F', 'C') GROUP BY t1.`ticketcode`  
				ORDER BY  t1.`createdat` DESC , FIELD(t1.`assignto`,t1.`createdby`,'$user') DESC
				LIMIT $start_from, $limit";


			}elseif($check == "subadmin"){

				$members = $this->teamMemberList($user);
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic  FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` NOT IN( 'O', 'F', 'C') 
				AND t1.`location` = (SELECT `location` FROM `inv_staff_info` 
				WHERE `id` = '$user')
				AND (t1.`assignto` IN ($members) OR t1.`staffid` = '$user')
				ORDER BY  t1.`createdat` DESC , FIELD(t1.`assignto`,t1.`createdby`,'$user') DESC
				LIMIT $start_from, $limit";
				

			}elseif($check == "user"){
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic  FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` NOT IN( 'O', 'F', 'C') 
				AND t1.`staffid` = '$user'
				ORDER BY  t1.`createdat` DESC LIMIT $start_from, $limit";
				

			}else{

				$members = $this->teamMemberList($user);
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t10.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, 
				t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType,
				t6.`id` as prbtopic FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_notification`  t9 ON t9.`token` = t1.`ticketcode`
				LEFT JOIN `inv_r_admin` t10 ON t10.`staff_id` = t1.`assignto`
				WHERE t1.`status` NOT IN( 'O', 'F', 'C')
				AND (t1.`assignto` IN ($members) OR t1.`staffid` = '$user')
				GROUP BY t1.`ticketcode`  
				ORDER BY  t1.`createdat` DESC , FIELD(t1.`assignto`,t1.`createdby`,'$user') DESC
				LIMIT $start_from, $limit";
				
			}
	// echo $query;

			$getdata = mysqli_query($this->db->connect(), $query);
			
			if($getdata){
				return $getdata;
			} else {
				return false;
			}
		}

		public function srcPendingTicketInfo($user,$ticketID){


			$check = "false";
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
							if($user == '209567' || $user == '13856' || $user == "16490")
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
	// echo $check;
			if($check == "true"){
				$query = "SELECT t1.*,  t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` NOT IN( 'O', 'F', 'C')  
				AND (t1.`ticketcode` LIKE  '%$ticketID%' OR t1.`prblmdesc` LIKE  '%$ticketID%' OR t1.`assignto` LIKE  '%$ticketID%' OR t1.`pdtcode` LIKE '%$ticketID%' OR t1.`staffid` LIKE '$ticketID%' OR  t2.`fullname`  LIKE '%$ticketID%' OR  t9.`name`  LIKE '%$ticketID%') 
				GROUP BY t1.`ticketcode` 
				ORDER BY  t1.`createdat` DESC , FIELD(t1.`assignto`,t1.`createdby`,'$user') DESC 
				LIMIT 30 ";

				

			}elseif($check == "subadmin"){
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic  FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` NOT IN( 'O', 'F', 'C') 
				AND t1.`location` = (SELECT `location` FROM `inv_staff_info` 
				WHERE `id` = '$user')
				AND (t1.`assignto` = '$user' OR t1.`staffid` = '$user') 
				AND (t1.`ticketcode` LIKE  '%$ticketID%' OR t1.`prblmdesc` LIKE  '%$ticketID%' OR t1.`assignto` LIKE  '%$ticketID%' OR t1.`pdtcode` LIKE '%$ticketID%' OR t1.`staffid` LIKE '$ticketID%' OR  t2.`fullname`  LIKE '%$ticketID%' OR  t9.`name`  LIKE '%$ticketID%') 
				ORDER BY  t1.`createdat` DESC , FIELD(t1.`assignto`,t1.`createdby`,'$user') DESC 
				LIMIT 30 ";
				

			}elseif($check == "user"){
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic  FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` NOT IN( 'O', 'F', 'C') 
				AND t1.`staffid` = '$user' 
				AND (t1.`ticketcode` LIKE  '%$ticketID%' OR t1.`prblmdesc` LIKE  '%$ticketID%' OR t1.`assignto` LIKE  '%$ticketID%' OR t1.`pdtcode` LIKE '%$ticketID%' OR t1.`staffid` LIKE '$ticketID%' OR  t2.`fullname`  LIKE '%$ticketID%' OR  t9.`name`  LIKE '%$ticketID%') 
				ORDER BY  t1.`createdat` DESC  LIMIT 30";
				

			}else{
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t10.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, 
				t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType,
				t6.`id` as prbtopic FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_notification`  t9 ON t9.`token` = t1.`ticketcode`
				LEFT JOIN `inv_r_admin` t10 ON t10.`staff_id` = t1.`assignto`
				WHERE t1.`status` NOT IN( 'O', 'F', 'C')
				AND (t1.`assignto` = '$user' OR t1.`staffid` = '$user') 
				AND (t1.`ticketcode` LIKE  '%$ticketID%' OR t1.`prblmdesc` LIKE  '%$ticketID%' OR t1.`assignto` LIKE  '%$ticketID%' OR t1.`pdtcode` LIKE '%$ticketID%' OR t1.`staffid` LIKE '$ticketID%' OR  t2.`fullname`  LIKE '%$ticketID%'  OR  t10.`name`  LIKE '%$ticketID%') 
				GROUP BY t1.`ticketcode`  
				ORDER BY  t1.`createdat` DESC , FIELD(t1.`assignto`,t1.`createdby`,'$user') DESC
				LIMIT 30";
				
			}
	// echo $query;

			$getdata = mysqli_query($this->db->connect(), $query);
			
			if($getdata){
				return $getdata;
			} else {
				return false;
			}
		}


		public function solvingTicketInfo($user,$start_from, $limit){


			$check = "false";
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
							if($user == '209567' || $user == '13856' || $user == "16490")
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
				$query = "SELECT t1.*,  t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'C' GROUP BY t1.`ticketcode`  
				ORDER BY  FIELD(t1.`createdby`,'$user') DESC, t1.`updatedat` DESC 
				LIMIT $start_from, $limit";

				

			}elseif($check == "subadmin"){

				$members = $this->teamMemberList($user);
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic  FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'C' 
				AND t1.`location` = (SELECT `location` FROM `inv_staff_info` 
				WHERE `id` = '$user')
				AND (t1.`assignto` IN ($members) OR t1.`staffid` = '$user' OR t1.`createdby` = '$user')
				ORDER BY  FIELD(t1.`createdby`,'$user') DESC, t1.`updatedat` DESC 
				LIMIT $start_from, $limit";
				

			}elseif($check == "user"){
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic  FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'C'
				AND (t1.`staffid` = '$user'  OR t1.`createdby` = '$user')
				ORDER BY  FIELD(t1.`createdby`,'$user') DESC, t1.`updatedat` DESC 
				LIMIT $start_from, $limit";
				

			}else{

				$members = $this->teamMemberList($user);
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t10.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, 
				t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType,
				t6.`id` as prbtopic FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_notification`  t9 ON t9.`token` = t1.`ticketcode`
				LEFT JOIN `inv_r_admin` t10 ON t10.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'C'
				AND (t1.`assignto` IN ($members) OR t1.`staffid` = '$user' OR t1.`createdby` = '$user')
				GROUP BY t1.`ticketcode`  
				ORDER BY  FIELD(t1.`createdby`,'$user') DESC, t1.`updatedat` DESC 
				LIMIT $start_from, $limit";
				
			}
	// echo $query;

			$getdata = mysqli_query($this->db->connect(), $query);
			
			if($getdata){
				return $getdata;
			} else {
				return false;
			}
		}

		public function srcSolvingTicketInfo($user,$ticketID){


			$check = "false";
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
							if($user == '209567' || $user == '13856' || $user == "16490")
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
				$query = "SELECT t1.*,  t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'C' 
				AND (t1.`ticketcode` LIKE  '$ticketID%' OR t1.`prblmdesc` LIKE  '$ticketID%' OR t1.`assignto` LIKE  '$ticketID%'  OR t1.`pdtcode` LIKE '$ticketID%' OR t1.`staffid` LIKE '$ticketID%') 
				GROUP BY t1.`ticketcode` 
				ORDER BY t1.`updatedat` DESC, FIELD(t1.`createdby`,'$user') DESC LIMIT 30";

				

			}elseif($check == "subadmin"){
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic  FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'C' 
				AND t1.`location` = (SELECT `location` FROM `inv_staff_info` 
				WHERE `id` = '$user')
				AND (t1.`assignto` = '$user' OR t1.`staffid` = '$user' OR t1.`createdby` = '$user') 
				AND (t1.`ticketcode` LIKE  '$ticketID%' OR t1.`prblmdesc` LIKE  '$ticketID%' OR t1.`assignto` LIKE  '$ticketID%' OR t1.`pdtcode` LIKE '$ticketID%' OR t1.`staffid` LIKE '$ticketID%') 
				ORDER BY  FIELD(t1.`createdby`,'$user') DESC, t1.`updatedat` DESC LIMIT 30";
				

			}elseif($check == "user"){
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t9.`name`, t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t6.`id` as prbtopic  FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_r_admin` t9 ON t9.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'C'  
				AND (t1.`ticketcode` LIKE  '$ticketID%' OR t1.`prblmdesc` LIKE  '$ticketID%' OR t1.`assignto` LIKE  '$ticketID%'  OR t1.`pdtcode` LIKE '$ticketID%' OR t1.`staffid` LIKE '$ticketID%') 
				AND (t1.`staffid` = '$user'  OR t1.`createdby` = '$user')
				ORDER BY t1.`updatedat` DESC, FIELD(t1.`createdby`,'$user') DESC LIMIT 30";
				

			}else{
				$query = "SELECT t1.*, t1.`createdat` as tktCrtDate, t10.`name`, t2.`fullname`,t2.`id` as 'staffidd',t3.`location` as locname, t4.`dept` as deptname, 
				t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType,
				t6.`id` as prbtopic FROM `tkt_create` t1 
				LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				-- LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t1.`prblm`
				LEFT JOIN `inv_notification`  t9 ON t9.`token` = t1.`ticketcode`
				LEFT JOIN `inv_r_admin` t10 ON t10.`staff_id` = t1.`assignto`
				WHERE t1.`status` = 'C' 
				AND (t1.`ticketcode` LIKE  '$ticketID%' OR t1.`prblmdesc` LIKE  '$ticketID%' OR t1.`assignto` LIKE  '$ticketID%'  OR t1.`pdtcode` LIKE '$ticketID%' OR t1.`staffid` LIKE '$ticketID%') 
				AND (t1.`assignto` = '$user' OR t1.`staffid` = '$user' OR t1.`createdby` = '$user')
				GROUP BY t1.`ticketcode`  
				ORDER BY t1.`updatedat` DESC, FIELD(t1.`createdby`,'$user') DESC LIMIT 30";
				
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
				$query = "SELECT t1.*,t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` 		as prbType, t8.`porblem` as problem, t6.`id` as prbtopic FROM `tkt_create` t1 
				JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t8.`prb_topic`
				WHERE t1.`status` = 'O' AND (t1.`ticketcode` LIKE '$srcvalue%' 
				OR t1.`prblmtype` LIKE '$srcvalue%'  OR t1.`pdtcode` LIKE '$srcvalue%' OR t1.`staffid` LIKE '$srcvalue%') ORDER BY `createdat` DESC LIMIT 30";
				

			}else{
				$query = "SELECT t1.*,t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, t8.`porblem` as problem, t6.`id` as prbtopic  FROM `tkt_create` t1 
				JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
				JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
				JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
				JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
				JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
				LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
				LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t8.`prb_topic`
				WHERE t1.`status` = 'O' AND t1.`createdby` = '$user' AND (t1.`ticketcode` LIKE '$srcvalue%' 
				OR t1.`prblmtype` LIKE '$srcvalue%'  OR t1.`pdtcode` LIKE '$srcvalue%' OR t1.`staffid` LIKE '$srcvalue%') 
				ORDER BY `createdat` DESC LIMIT 30";

				
			}

	// if($check){
	// 	$query = "SELECT * FROM `tkt_create` WHERE `status` = 'O' 
			
	// 				ORDER BY `createdat` ASC";
			

	// }else{
	// 	$query = "SELECT * FROM `tkt_create` WHERE `status` = 'O' AND `createdby` = '$user'
	// 				AND (`ticketcode` LIKE '$srcvalue%' OR `pdtcode` LIKE '$srcvalue%' OR `prblmtype` LIKE '$srcvalue%')
	// 				ORDER BY `createdat` ASC ";
	// }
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

		public function emailController1($displayname, $address, $cc, $subject, $body){

			$checkfile = false;

			if(isset($_FILES['file'])){
			      $errors= array();
			      $file_name = $_FILES['file']['name'];
			      $file_size = $_FILES['file']['size'];
			      $file_tmp = $_FILES['file']['tmp_name'];
			      $file_type = $_FILES['file']['type'];
			      // $file_ext=strtolower(end(explode('.',$_FILES['file']['name'])));
			      
			      // $expensions= array("jpeg","jpg","png","pdf","pdf");
			      
			      // if(in_array($file_ext,$expensions)=== false){
			      //    $errors[]="extension not allowed, please choose a PDF, JPEG or PNG file.";
			      // }
			      
			      if($file_size > 25000000) {
			         $errors[]='File size must be less than 25 MB';
			         $checkfile = false;
			      }
			      
			      if(empty($errors)==true) {
			         move_uploaded_file($file_tmp,"../uploads/".$file_name); //The folder where you would like your file to be saved
			         //echo "Success";
			         $checkfile = true;
			      }else{
			         print_r($errors);
			      }
		   	}


			$SmtpServer="172.17.2.29";
			// $SmtpServer="mail.rfl.prangroup.com";
			$SmtpPort=25; //default
			//$SmtpUser="automation@mis.prangroup.com";
			// $SmtpUser="automation@rfl.prangroup.com";
			//$SmtpPass="aaaaAAAA0000";

			$mail = $this->mailCntrl;

			$mail->isSMTP();                               
			$mail->Host = $SmtpServer;
			$mail->SMTPAuth = false;                          
			//$mail->Username = $SmtpUser;                 
			//$mail->Password = $SmtpPass; 
			$mail->CharSet = 'utf-8';                    
			$mail->SMTPSecure = '';     
			$mail->Port = 25;                                   
			$mail->From = "automation@mis.prangroup.com";       
			// $mail->From = "automation@rfl.prangroup.com";
			$mail->FromName = $displayname;
			$mail->isHTML(true);
			// $mail->SMTPDebug = 1

			if(isset($_FILES['file'])){
				$mail->addAttachment("../uploads/".$file_name);
			}

			$address = explode(",", $address);
			if(count($address) > 0){
				for($i = 0; $i < count($address); $i++)
				{
				   $mail->addAddress($address[$i], "");
				}
			}

			
			if($cc != ""){
				$cc = explode(",", $cc);
				if(count($cc) > 0){
					for($i = 0; $i < count($cc); $i++)
					{
					   //$mail->addAddress($email, $name);
					   $mail->addCC($cc[$i], "");
					   // echo $cc[$i];
					}
				}
			}


			$mail->Subject = $subject;
			$mail->Body = $body;
			$mail->AltBody = $body;


			if(!$mail->send()) 
			{
				if($checkfile)
					unlink("../uploads/".$file_name);
				return false;
			    // echo "Mailer Error: " . $mail->ErrorInfo;
			} 
			else 
			{
				if($checkfile)
					unlink("../uploads/".$file_name);
				return true;
			    // echo "Message has been sent successfully";
			}

		
		
		}

	public function getMember($userid){

		$id = array();
		$checkMainHead = mysqli_query($this->db->connect(), "SELECT `headid`,`headname`,`members` FROM `tkt_user_group` WHERE `headid` = '$userid' ");

		if($checkMainHead != false){
			if(mysqli_num_rows($checkMainHead)>0)
			{	
				
				while($fetch_member = mysqli_fetch_array($checkMainHead,MYSQLI_ASSOC)){


					$json_val = json_decode($fetch_member['members'], true);
					$id[] = $fetch_member['headid'];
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


		$this->db->close($this->db->connect());
		

		return $id;



	}



	public function getMember_f_report($userid){

		$id = array();
		
		$namestaff = mysqli_query($this->db->connect(), "SELECT `id`,`fullname` FROM `inv_staff_info` WHERE `id` = '$userid' ");
		if($namestaff != false){
			if(mysqli_num_rows($namestaff)>0)
			{	
				if($fetch_name = mysqli_fetch_array($namestaff,MYSQLI_ASSOC)){
					$id[] = $fetch_name['id']." - ".$fetch_name['fullname'];
				}
			}
		}

		$checkMainHead = mysqli_query($this->db->connect(), "SELECT `headid`,`headname`,`members` FROM `tkt_user_group` WHERE `headid` = '$userid' ");

		if($checkMainHead != false){
			if(mysqli_num_rows($checkMainHead)>0)
			{	
				
				while($fetch_member = mysqli_fetch_array($checkMainHead,MYSQLI_ASSOC)){


					$json_val = json_decode($fetch_member['members'], true);
					$id[] = $fetch_member['headid']." - ".$fetch_member['headname'];

					foreach ($json_val as $person_name => $person_a) {
						$checkSubHead = mysqli_query($this->db->connect(), "SELECT `headid`,`headname`,`participants` FROM `tsk_team` 
							WHERE `teamid` = '".$person_a['i']."' ");
  						// echo  "SELECT `participants` FROM `tsk_team` 
  						// 	WHERE `teamid` = '".$person_a['i']."' ";
						if($checkSubHead != false){
							if(mysqli_num_rows($checkSubHead)>0)
							{	
								
								while($fetch_Smember = mysqli_fetch_array($checkSubHead,MYSQLI_ASSOC)){
									$id[] = $fetch_Smember['headid']." - ".$fetch_Smember['headname'];
									$json_val = json_decode($fetch_Smember['participants'], true);
									foreach ($json_val as $person_name => $person_a) {
										$id[] = $person_a['i']." - ".$person_a['n'];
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
								$id[] = $person_a['i']." - ".$person_a['n'];
	  						// echo $person_a['i'];
							}

						}
					}
				}
			}

		}

		$this->db->close($this->db->connect());
		
		return array_unique($id);

	}

	public function getAllMember($userid){

		$id = array();
		$checkMainHead = mysqli_query($this->db->connect(), "SELECT `headid`,`headname`,`members` FROM `tkt_user_group` WHERE `members` != '' AND `department` = (SELECT `dept` FROM `inv_staff_info` WHERE `id` = '$userid' )");

		if($checkMainHead != false){
			if(mysqli_num_rows($checkMainHead)>0)
			{	
				
				while($fetch_member = mysqli_fetch_array($checkMainHead,MYSQLI_ASSOC)){


					$json_val = json_decode($fetch_member['members'], true);
					$id[] = $fetch_member['headid']." - ".$fetch_member['headname'];

					foreach ($json_val as $person_name => $person_a) {
						$checkSubHead = mysqli_query($this->db->connect(), "SELECT `headid`,`headname`,`participants` FROM `tsk_team` 
							WHERE `teamid` = '".$person_a['i']."' AND `participants` != '' ");
  						// echo  "SELECT `participants` FROM `tsk_team` 
  						// 	WHERE `teamid` = '".$person_a['i']."' ";
						if($checkSubHead != false){
							if(mysqli_num_rows($checkSubHead)>0)
							{	
								
								while($fetch_Smember = mysqli_fetch_array($checkSubHead,MYSQLI_ASSOC)){
									$id[] = $fetch_Smember['headid']." - ".$fetch_Smember['headname'];
									$json_val = json_decode($fetch_Smember['participants'], true);
									foreach ($json_val as $person_name => $person_a) {
										$id[] = $person_a['i']." - ".$person_a['n'];
				  						// echo $person_a['i'];
									}

								}
							}
						}
					}
					
					

				}
			}
			else{

				$checkSubHead = mysqli_query($this->db->connect(), "SELECT t1.`participants` FROM `tsk_team` t1
												INNER JOIN `tkt_user_group` t2 ON t1.`mgrpid` = t2.`id`
												WHERE t2.`department` = (SELECT `dept` FROM `inv_staff_info` WHERE `id` = '$userid')
												");
				if($checkSubHead != false){
					if(mysqli_num_rows($checkSubHead)>0)
					{	
						
						while($fetch_Smember = mysqli_fetch_array($checkSubHead,MYSQLI_ASSOC)){

							$json_val = json_decode($fetch_Smember['participants'], true);
							foreach ($json_val as $person_name => $person_a) {
										$id[] = $person_a['i']." - ".$person_a['n'];
	  						// echo $person_a['i'];
							}

						}
					}
				}
			}

		}

		$this->db->close($this->db->connect());

		return array_unique($id);

	}

	public function isGroupHead($staffid){

	}


	public function getHeadLocation(){

		$query = "SELECT t1.`headid` , t2.`location` as locid, t3.`location` 
		FROM `tsk_team` t1 
		INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`headid`
		INNER JOIN `inv_ls_location` t3 ON t3.`id` = t2.`location` 
		GROUP BY locid";

		$location = mysqli_query($this->db->connect(), $query);
		$this->db->close($this->db->connect());
		if($location){
			return $location;
		}else{
			return false;
		}

	}

	public function getTeambyLoc($location){

		$query = "SELECT t1.`teamid` , t1.`teamname`
		FROM `tsk_team` t1 
		INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`headid`
		INNER JOIN `inv_ls_location` t3 ON t3.`id` = t2.`location`
		WHERE t3.`id` = '$location';
		";

		$team = mysqli_query($this->db->connect(), $query);
		$this->db->close($this->db->connect());
		if($team){
			return $team;
		}else{
			return false;
		}

	}

	public function getTeamMembyLoc($location){

		$query = "SELECT t1.`headid`,t1.`headname`,t1.`participants`,t1.`teamid` , t1.`teamname`
		FROM `tsk_team` t1 
		INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`headid`
		INNER JOIN `inv_ls_location` t3 ON t3.`id` = t2.`location`
		WHERE t3.`id` = '$location';
		";

		$teamMembers = mysqli_query($this->db->connect(), $query);
		$this->db->close($this->db->connect());
		if($teamMembers){
			return $teamMembers;
		}else{
			return false;
		}

	}

	public function getTeamMember($team){

		$query = "SELECT `headid`,`headname`,`participants` FROM `tsk_team` WHERE `teamid` = '$team'";

		$teamMember = mysqli_query($this->db->connect(), $query);
		$this->db->close($this->db->connect());
		if($teamMember){
			return $teamMember;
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
			$this->db->close($this->db->connect());
		}else{
			$this->db->close($this->db->connect());
			return 0;
		}

	}

	public function insertForward($tktcode, $frw_by, $location, $team, $replyMsg){
		$frwID = $this->makeForwardid("tkt_forward","id");
		$query = "INSERT INTO `tkt_forward` (`id`,`ticket_id`,`forward_by`,`frw_to_loc`,`frw_to_team`,`reply_msg`,`status`) 
		VALUES ('$frwID','$tktcode','$frw_by','$location','$team','$replyMsg','F')";
		// echo $query;
		$ins_forward = mysqli_query($this->db->connect(), $query);

		if($ins_forward){

			$tz = 'Asia/Dhaka';
			$timestamp = time();
			$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
			$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
			$date = $dt->format("Y-m-d H:i:s");

			$updateStatus = mysqli_query($this->db->connect(), "UPDATE `tkt_create` SET `assignto` = '' , `updatedat` = '$date', `updatedby` = '$frw_by', `status` = 'F' WHERE `ticketcode` = '$tktcode' ");

			if($updateStatus){

				$insComment = mysqli_query($this->db->connect(), "INSERT INTO `tkt_comment` (`ticketcode`,
					`comment`,`commentby`,`frwmsg`,`closmsg`)
					VALUES ('$tktcode','$replyMsg','$frw_by','1','0' ) ");

				$insTktTimeline = mysqli_query($this->db->connect(), "INSERT INTO `tkt_timeline` (`ticket_id`,`action`,
					`prblmtype`,`prblmdesc`,`forward_id`,`status`,`actionby`)
					VALUES ('$tktcode','Forward','".$this->getDeptbyTeam($team)."','$replyMsg','$frwID','F','$frw_by' ) ");



				return true;
			}

			$this->db->close($this->db->connect());

			
		}else{
			$this->db->close($this->db->connect());
			return false;
		}

	}

	public function notifYacceptuser($tktcode, $title, $assignto, $assign_by ){

		$title = "A Ticket Is Assigned To You By ".$assign_by;
		$subtitle = "Ticket Code : ".$tktcode;
		$url = "tktcode.php";
		$token = $ticketcode;

		$notify = mysqli_query($this->db->connect(), "INSERT INTO `inv_notification` (`title`,`subtitle`,`baseurl`,`token`,`notifyto`,`status`,`refeence`) VALUES('$title','$subtitle','$url','$token','$assignto','Unseen','Ticket')");

		$this->db->close($this->db->connect());
	}	


	public function comment($ticketcode, $comment, $commentby){
		$tz = 'Asia/Dhaka';
		$timestamp = time();
		$dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
		$dt->setTimestamp($timestamp); //adjust the object to correct timestamp
		$date = $dt->format("Y-m-d H:i:s");

		$insComment = mysqli_query($this->db->connect(), "INSERT INTO `tkt_comment` (`ticketcode`,
				`comment`,`commentby`,`frwmsg`,`closmsg`)
				VALUES ('$ticketcode', '$comment','$commentby','0','0') ");

		$this->db->close($this->db->connect());

		if($insComment){
			return true;
		}
		else{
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
				VALUES ('$ticketcode', ' Ticket Accepted by me.', '$assignPerson','0','0' ) ");

			$insTktTimeline = mysqli_query($this->db->connect(), "INSERT INTO `tkt_timeline` (`ticket_id`,`action`,`assign_to`,`assign_by`,`prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,`forward_id`,`status`,`actionby`) 
				SELECT '$ticketcode','Accept','$assignPerson','$admin', `prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,'','P','$admin' FROM `tkt_timeline` WHERE `ticket_id` = '$ticketcode' ORDER BY `actionDate` DESC LIMIT 1 ");


			
			if($insTktTimeline){
				return true;
			}else{
				return false;

			}

			


			$this->db->close($this->db->connect());
		}
		else{
			$this->db->close($this->db->connect());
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

			$closingPoint = "INSERT INTO `tkt_point_table` (`staffid`,`purpose`,`tktcode`,`point`) 
					VALUES('$assignPerson','Accept','$ticketcode',2.5 ),
					('$assignPerson','Close','$ticketcode',2.5 )";
			// echo $closingPoint;
			$executeClosingPoint = mysqli_query($this->db->connect(), $closingPoint);

			
			if($insComment){
				$insTktTimeline = mysqli_query($this->db->connect(), "INSERT INTO `tkt_timeline` (`ticket_id`,`action`,`assign_to`,`assign_by`,`prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,`forward_id`,`status`,`actionby`) 
					SELECT '$ticketcode','Close','$assignPerson','$admin', `prblmtype`,`prblmcat`,`prblmids`,`prblmdesc`,'','C','$admin' FROM `tkt_timeline` WHERE `ticket_id` = '$ticketcode' ORDER BY `actionDate` DESC LIMIT 1 ");
				if($insTktTimeline)
					return true;
			}

			
			$this->db->close($this->db->connect());
		}
		else{
			$this->db->close($this->db->connect());
			return false;
		}



	}


	public function countTicketStatusStaff($staffid, $startDate, $endDate){
		$staffid = str_replace('\\',"",$staffid);
		$statistic = array();
		$status = "";
		// Get Only TicketStatus
		$query = "SELECT t1.`actionby`,t1.`fullname`, count(t1.`ticket_id`) as total,
								(SELECT count(`ticket_id`) FROM `ticketstatus` t2 
									WHERE t2.`status` = 'C' AND t2.`actionby`=t1.`actionby` 
									AND DATE(t2.`actionDate`) BETWEEN '$startDate' AND '$endDate' 
					                GROUP BY t1.`actionby`) AS 'solved',
								(SELECT count(`ticket_id`) FROM `ticketstatus` t2 
									WHERE t2.`status` IN ('P','W','F') AND t2.`actionby`=t1.`actionby` 
									AND DATE(t2.`actionDate`) BETWEEN '$startDate' AND '$endDate' 
									GROUP BY t1.`actionby`) AS 'pending'
					FROM `ticketstatus` t1
					WHERE t1.`actionby` IN ($staffid) AND DATE(t1.`actionDate`) BETWEEN '$startDate' AND '$endDate' 
					GROUP BY `actionby`, `fullname`";

		// echo $query;
		$getStatistic =  mysqli_query($this->db->connect(), $query);

		$total = 0;
		$pending = 0;
		$solved = 0;
		if($getStatistic){
			if(mysqli_num_rows($getStatistic)>0)
			{
				while($fetch_statistic = mysqli_fetch_array($getStatistic,MYSQLI_ASSOC)){
					$total = $total + $fetch_statistic['total'];
					$pending = $pending + $fetch_statistic['pending'];
					$solved = $solved + $fetch_statistic['solved'];
				}

				$statistic ['total'] = $total;
				$statistic ['solved'] = $solved;
				$statistic ['pending'] = $pending;
				$status = $fetch_statistic['total'].";".$fetch_statistic['solved'].";".$fetch_statistic['pending'];
			}
			else{
				$statistic ['total'] = 0;
				$statistic ['solved'] = 0;
				$statistic ['pending'] = 0;
			}
		}


		/// avgTimeTaken
		$avgQuery = "SELECT IFNULL(tsTkt, 0) as tsTkt, IFNULL(tTime, 0) as tTime, IFNULL(SEC_TO_TIME((tTime/tsTkt)), '0:0:0') as avgtime FROM (
						SELECT COUNT(ticket_id) as tsTkt, SUM(diff) as tTime FROM (
							SELECT `actionby`,`fullname`,`ticket_id`, TIMEDIFF(slvdate,crtdate) as diff FROM
							(
								SELECT t1.`actionby`,t1.`fullname`, t1.`ticket_id`,
								(SELECT t2.`actionDate` FROM `tkt_timeline` t2 WHERE t2.`ticket_id` = t1.`ticket_id` AND t2.`status` = 'P' LIMIT 1) AS 'crtdate',
								(SELECT t2.`actionDate` FROM `tkt_timeline` t2 WHERE t2.`ticket_id` = t1.`ticket_id` AND t2.`status` = 'C' LIMIT 1) AS 'slvdate'
								FROM `ticketstatus` t1
								WHERE t1.`status`='C' AND t1.`actionby`  IN ($staffid) 
								AND DATE(t1.`actionDate`) BETWEEN '$startDate' AND '$endDate' 
							) estdtime
							
						) tTkt_Time
					)avgtime";

		$getAvgTime =  mysqli_query($this->db->connect(), $avgQuery);

		if($getAvgTime){
			if(mysqli_num_rows($getAvgTime)>0)
			{
				if($fetch_avg = mysqli_fetch_array($getAvgTime,MYSQLI_ASSOC)){
					
					$stringTime = explode(":", $fetch_avg['avgtime']);
					$stringTime = $stringTime[0]."h ".$stringTime[1]."m";


					$statistic ['totaltkt'] = $fetch_avg['tsTkt'];
					$statistic ['totaltime'] = $fetch_avg['tTime'];
					$statistic ['avgtime'] = $stringTime;
					$status .= ";".$stringTime.";".$fetch_avg['tsTkt'].";".$fetch_avg['tTime'];
				}
			}
		}
		$this->db->close($this->db->connect());

		return json_encode($statistic);


	}


	public function getTicketInfoStatusInd($staffid, $startDate, $endDate, $type){
		// $staffids = array();
		// $staffids = $this->getMember($staffid);
// TIMEDIFF(t2.`updatedat`,t2.`createdat`)

		$staffid = str_replace('\\',"",$staffid);
		$type = stripslashes($type);
		$TicketsInfoQuery = "SELECT  t1.`ticket_id`, t2.`staffid`, t2.`prblmdesc`, t2.`createdat`, t2.`updatedat`, t2.`status`, 
							t1.`actionby`,TIMEDIFF(t2.`updatedat`,t2.`createdat`) takentime
							FROM `ticketstatus` t1
							INNER JOIN `tkt_create` t2 ON t2.`ticketcode` = t1.`ticket_id`
							WHERE t1.`actionby` IN ($staffid) AND DATE(t1.`actionDate`) 
							BETWEEN '$startDate' AND '$endDate' AND t2.`status` IN ($type) ORDER BY `takentime` DESC";


		$getTicketsInfo =  mysqli_query($this->db->connect(), $TicketsInfoQuery);

		if($getTicketsInfo){
			return $getTicketsInfo;
		}
		else{
			return false;
		}
		$this->db->close($this->db->connect());

	}


	public function getTicketSummuryInd($staffid, $startDate, $endDate){
		// $staffids = array();
		// $staffids = $this->getMember($staffid);
// TIMEDIFF(t2.`updatedat`,t2.`createdat`)

		$staffid = str_replace('\\',"",$staffid);
		$type = stripslashes($type);


		$TicketsInfoQuery = "SELECT t2.porblem, getPointTkt.prblmids, count(t2.porblem) AS tasks FROM
							(
								SELECT DATE(t1.created_at) actionDate, t1.staffid as assign_to, t1.prbid as prblmids
								FROM tkt_point_table t1
								WHERE t1.purpose = 'Solve' AND t1.staffid = '$staffid'
								AND DATE(t1.created_at) BETWEEN  '$startDate' AND '$endDate'
							) getPointTkt
							INNER JOIN tkt_prb_cost t2 ON prblmids = t2.id
							GROUP BY t2.id ";

// $TicketsInfoQuery = "select t2.porblem, prblmids, count(1) as tasks from ( 
// 						SELECT substring_index(
// 						      substring_index(prblmids, ',', n), 
// 						      ',', 
// 						      -1
// 						    ) as prblmids FROM(
// 								SELECT  DATE(t1.actionDate) actionDate, t1.assign_to, GROUP_CONCAT( t1.prblmids SEPARATOR '') prblmids FROM tkt_timeline t1
								
// 								WHERE t1.status = 'C' AND t1.assign_to = '$staffid'
// 								AND DATE(t1.actionDate) BETWEEN '$startDate' AND '$endDate'
// 								GROUP BY DATE(t1.`actionDate`)
// 						) R
// 							join number
// 						    on char_length(prblmids) 
// 						      - char_length(replace(prblmids, ',', '')) 
// 						      >= n - 1
// 						) T
// 						INNER JOIN `tkt_prb_cost` t2 ON prblmids = t2.`id`
// 						group by 1";

		// $TicketsInfoQuery = "SELECT `actionby`,`updatedat`,REPLACE(prbdesc, '<p><strong>Problems</strong></p>', '') as prblmdesc  FROM (

		// 		SELECT  t1.`ticket_id`, t2.`staffid`, t2.`prblmdesc`, t2.`createdat`, t2.`updatedat`, t2.`status`, 
		// 					t1.`actionby`,TIMEDIFF(t2.`updatedat`,t2.`createdat`) takentime,
  //                           GROUP_CONCAT( t2.`prblmdesc` SEPARATOR '') AS prbdesc
		// 					FROM `ticketstatus` t1
		// 					INNER JOIN `tkt_create` t2 ON t2.`ticketcode` = t1.`ticket_id`
		// 					WHERE t1.`actionby` IN ($staffid) AND DATE(t1.`actionDate`) 
		// 					BETWEEN '$startDate' AND '$endDate' AND t2.`status` IN ('C') 
  //                           GROUP BY DATE(t2.`createdat`), t1.`actionby` ORDER BY `takentime` DESC) R";


		$getTicketsInfo =  mysqli_query($this->db->connect(), $TicketsInfoQuery);

		if($getTicketsInfo){
			return $getTicketsInfo;
		}
		else{
			return false;
		}
		$this->db->close($this->db->connect());

	}

	public function getSelectedProblem($ticketID){

		$query = "SELECT t1.`prblmid`, t2.`porblem`, t1.`status`,t2.`srvc_weight`,t1.`responsible`, t3.`fullname` FROM `tkt_prblm_set` t1 
					INNER JOIN `tkt_prb_cost` t2 ON t2.`id` = t1.`prblmid` 
					LEFT JOIN `inv_staff_info` t3 ON t3.`id` = t1.`responsible`
					WHERE t1.`ticket` = '$ticketID' AND t2.`status` = 1 
					ORDER BY t1.`status` ASC";

		$getSelectedProblem = mysqli_query($this->db->connect(), $query);

		if($getSelectedProblem){
			return $getSelectedProblem;
		}
		else{
			return false;
		}
		$this->db->close($this->db->connect());

	}

	public function getCategorizedProblem($ticketID){

		$query = "SELECT * FROM `tkt_prb_cost` WHERE `prb_topic` = (SELECT `prblm` FROM `tkt_create` WHERE `ticketcode` = '$ticketID') 
					AND `status` = 1 ";

		$getCategorizedProblem = mysqli_query($this->db->connect(), $query);

		if($getCategorizedProblem){
			return $getCategorizedProblem;
		}
		else{
			return false;
		}
		$this->db->close($this->db->connect());

		
	}

	public function getOtherProblem($ticketID){

		// $query = "SELECT t1.`id`, t1.`porblem`, t2.`topic`,t1.`srvc_weight` FROM `tkt_prb_cost` t1
		// 			INNER JOIN `tkt_prb_topic` t2 ON t2.`id` = t1.`prb_topic`
		// 			WHERE t1.`prb_topic` NOT IN (SELECT `prblm` FROM `tkt_create` WHERE `ticketcode` = '$ticketID') 
		// 			AND t1.`status` = 1  ";

		$query = "SELECT t1.`id`, t1.`porblem`, t2.`topic`,t1.`srvc_weight` FROM `tkt_prb_cost` t1
					INNER JOIN `tkt_prb_topic` t2 ON t2.`id` = t1.`prb_topic`
					AND t1.`status` = 1  ORDER BY t2.`topic` ASC";

		$getOtherProblem = mysqli_query($this->db->connect(), $query);

		$this->db->close($this->db->connect());
		if($getOtherProblem){
			return $getOtherProblem;
		}
		else{
			return false;
		}


	}


	public function problemSolve_PointDist($ticketcode, $prblmid, $responsible){
		$query = "INSERT INTO `tkt_prblm_set` (`ticket`,`prblmid`,`setby`,`status`,`responsible`) 
					VALUES('$ticketcode','$prblmid','$responsible','Done','$responsible') 
					ON DUPLICATE KEY UPDATE `ticket`=IF(`status` = 'Done', `ticket`,'$ticketcode'), 
					`prblmid`=IF(`status` = 'Done', `prblmid`,'$prblmid'), 
					`responsible`=IF(`status` = 'Done', `setby`,'$responsible'), 
					`status` = IF(`status` = 'Done', `status`,'Done') ";

		echo $query;

		echo "<br><br>";

		$execute = mysqli_query($this->db->connect(), $query);

		$this->db->close($this->db->connect());

		if($execute){

			$query1 = "INSERT INTO `tkt_point_table` (`staffid`,`purpose`,`tktcode`,`prbid`,`point`) 
					VALUES('$responsible','Solve','$ticketcode','$prblmid',(SELECT IF ((`srvc_weight`/`weighPtpoint`) IS NULL, 0,(`srvc_weight`/`weighPtpoint`)) AS 'point' FROM `tkt_prb_cost` WHERE `id` = '$prblmid')) ";
			$execute1 = mysqli_query($this->db->connect(), $query1);

			$this->db->close($this->db->connect());

			return true;
		}
		else{
			return false;
		}


	}

}
?>