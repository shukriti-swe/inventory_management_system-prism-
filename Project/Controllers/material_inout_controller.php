<?php

class materialIO_controller {
	public $db;
	public $mailCntrl;

	function __construct() {
		require_once '../Controllers/Database/db_connect.php';

		// connecting to database
		$this->db = new DB_Connect();
		$this->db->connect();
	}

	// destructor
	function __destruct() {

	}	

	public function insertData($sender,$reciever,$item,$remarks,$qty){
		$getnotify = mysqli_query($this->db->connect(), "INSERT INTO `tkt_materialio` (`sender`,`reciever`,`item`,`remarks`,
			`qty`,`updatedat`)
			VALUES ('$sender','$reciever','$item','$remarks','$qty',NOW()) ");

		// echo "INSERT INTO `tkt_materialio` (`sender`,`reciever`,`item`,`remarks`,
		// 																				`qty`,`updatedat`)
		// 													VALUES ('$sender','$reciever','$item','$remarks','$qty',NOW()) ";
		
		$this->db->close($this->db->connect());

		if($getnotify)
			return true;
		else
			return true;
	}

	public function recieveDate($id,$item){
		$recieve = mysqli_query($this->db->connect(), "UPDATE `tkt_materialio` SET `reiceve` = '1',`reicevedDate` = NOW() ,
			`updatedat` = NOW()
			WHERE `id` = '$id' AND `item` = '$item' ");
		$this->db->close($this->db->connect());
		
		if($recieve)
			return true;
		else
			return true;
	}
	public function warrantyDate($id,$item){
		$warranty = mysqli_query($this->db->connect(), "UPDATE `tkt_materialio` SET `warranty` = '1',`warrantyDate` = NOW(),
			`updatedat` = NOW() 
			WHERE `id` = '$id' AND `item` = '$item' ");
		$this->db->close($this->db->connect());
		
		if($warranty)
			return true;
		else
			return true;
	}
	public function repairDate($id,$item){
		$repair = mysqli_query($this->db->connect(), "UPDATE `tkt_materialio` SET `repair` = '1',`repairDate` = NOW(),
			`updatedat` = NOW() 
			WHERE `id` = '$id' AND `item` = '$item' ");
		$this->db->close($this->db->connect());
		
		if($repair)
			return true;
		else
			return true;
	}
	public function damageDate($id,$item){
		$damage = mysqli_query($this->db->connect(), "UPDATE `tkt_materialio` SET `damage` = '1',`damageDate` = NOW(),
			`updatedat` = NOW() 
			WHERE `id` = '$id' AND `item` = '$item' ");
		if($damage)
			return true;
		else
			return true;
	}

	public function returnDate($id,$item){
		$return = mysqli_query($this->db->connect(), "UPDATE `tkt_materialio` SET `return` = '1',`returnDate` = NOW(),
			`updatedat` = NOW() 
			WHERE `id` = '$id' AND `item` = '$item' ");
		$this->db->close($this->db->connect());
		
		if($return)
			return true;
		else
			return true;
	}

	public function confirmDate($id,$item){
		$return = mysqli_query($this->db->connect(), "UPDATE `tkt_materialio` SET `confirm` = '1',`confirmDate` = NOW(),
			`updatedat` = NOW() 
			WHERE `id` = '$id' AND `item` = '$item' ");
		$this->db->close($this->db->connect());
		
		if($return)
			return true;
		else
			return true;
	}

	public function countData($user){

		$countData = mysqli_query($this->db->connect(), "SELECT COUNT(*) as cnt FROM `tkt_materialio`
			WHERE `reciever` = '$user' OR `sender` = '$user' ");
		$count = 0; 
		$this->db->close($this->db->connect());
		
		if($countData != false){
			if(mysqli_num_rows($countData)>0)
			{
				while($fetchData = mysqli_fetch_array($countData,MYSQLI_ASSOC)){
					$count = (int) $fetchData['cnt'];
				}
			}
		}

		return $count;

	}

	public function viewData($user, $start_from, $limit){

		$getData = mysqli_query($this->db->connect(), "SELECT t1.*,t2.`fullname` as r_name, t3.`fullname` as s_name 
			FROM `tkt_materialio` t1
			LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`reciever`
			LEFT JOIN `inv_staff_info` t3 ON t3.`id` = t1.`sender`
			WHERE t1.`reciever` = '$user' OR t1.`sender` = '$user' 
			ORDER BY `updatedat` DESC
			LIMIT $start_from, $limit");

		// echo "SELECT * FROM `tkt_materialio`
		// 												 WHERE `reciever` = '$user' OR `sender` = '$user' 
		// 												 ORDER BY `updatedat` DESC
		// 												 LIMIT $start_from, $limit";
		
		$this->db->close($this->db->connect());

		if($getData)
			return $getData;
		else
			return false;
	}

	public function srcData($user, $srcQuery){
		$getsrcData = mysqli_query($this->db->connect(), "SELECT * FROM `tkt_materialio`
			WHERE `reciever` = '$user' OR `sender` = '$user' 
			AND $srcQuery 
			ORDER BY `updatedat` DESC ");
		
		$this->db->close($this->db->connect());

		if($getsrcData)
			return $getsrcData;
		else
			return false;
	}

	public function allStaff($data,$user){
		$staffid = mysqli_query($this->db->connect(), "SELECT `id`,`fullname` FROM `inv_staff_info`
			WHERE (`id` LIKE '%$data%' OR `fullname` LIKE '%$data%') 
			AND `id` != '$user' ");
		
		$this->db->close($this->db->connect());

		if($staffid){
			return $staffid;
		} else {
			return false;
		}
	}

	public function indstaff($id){
		$staffind = mysqli_query($this->db->connect(), "SELECT `id`,`fullname`,`location`,`email`,`contact1`,`contact2` FROM `inv_staff_info` WHERE `id`='$id' ");

		$this->db->close($this->db->connect());
		

		if($staffind){
			return $staffind;
		} else {
			return false;
		}
	}

	
}
?>