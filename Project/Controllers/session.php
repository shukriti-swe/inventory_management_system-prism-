<?php

class category_controller {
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

	public function session(){
		$user_check=$_SESSION['login_user'];
		$session = mysqli_query($this->db->connect(), "SELECT `name`,`location`,`department`,`email`,`contactno1` FROM `inv_user` `username` = '$user_check'");
		$fetch_session = mysqli_fetch_array($session,MYSQLI_ASSOC)

		$login_session =$fetch_session['username'];
		if(!isset($login_session)){
			
			header('Location: ../invlogin/index.php'); // Redirecting To Home Page
		}

		$this->db->close($this->db->connect());
		


	}
	session();



}

?>