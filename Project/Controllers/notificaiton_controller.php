<?php

class notificaiton_controller {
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

	public function getNotification($userid, $lastid){

		// echo $lastid;
		if($lastid > 0){	
			$getnotify = mysqli_query($this->db->connect(), "SELECT * FROM `inv_notification` 
														WHERE `notifyto` = '$userid' ORDER BY `status` DESC, `createdat` DESC
												        LIMIT 100");
			// echo "SELECT * FROM `inv_notification` 
			// 											WHERE `notifyto` = '$userid' ORDER BY `status` DESC, `createdat` DESC
			// 									        LIMIT 100";
		}
		else{
			$getnotify = mysqli_query($this->db->connect(), "SELECT * FROM `inv_notification` 
														WHERE `notifyto` = '$userid' AND `id` > $lastid ORDER BY `status` DESC, `createdat` DESC
												        LIMIT 100");

			// echo "SELECT * FROM `inv_notification` 
			// 											WHERE `notifyto` = '$userid' AND `id` > $lastid ORDER BY `status` DESC, `createdat` DESC
			// 									        LIMIT 100";
		}
		

		$this->db->close($this->db->connect());

		if($getnotify){
		   return $getnotify;
		} else {
		   return false;
		}
	}
	public function countUnseen($userid){


		$getRow = mysqli_query($this->db->connect(), "SELECT count(*) cnt FROM `inv_notification` 
														WHERE `notifyto` = '$userid' AND `status` = 'Unseen' 
														ORDER BY `status` DESC, `createdat` DESC
												        LIMIT 100");
		
		$this->db->close($this->db->connect());
		
		if($getRow){
		   return $getRow;
		} else {
		   return false;
		}
	}
	public function updateStatus($id){

		$upstatus = mysqli_query($this->db->connect(), "UPDATE `inv_notification` 
														SET `status` = 'Seen' WHERE `id` = '$id' 
														ORDER BY `status` DESC, `createdat` DESC
												        LIMIT 100");
		$this->db->close($this->db->connect());
		
		if($upstatus){
		   return true;
		} else {
		   return false;
		}
	}

	
		

}
?>