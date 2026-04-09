
<?php

    echo "sss";die();

session_start();

	// online
	define("DB_HOST", "3rdeye.prangroup.com");
	// define("DB_HOST", "172.17.4.154");
	define("DB_USER", "root");
	define("DB_PASSWORD", "1qaz21`");
	define("DB_DATABASE", "db_inventory_mngt");
	$connect=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('Database Not Connect');


// off line 

// define("DB_HOST", "localhost");
// define("DB_USER", "root");
// define("DB_PASSWORD", "209567");
// define("DB_DATABASE", "db_inventory_mngt");
// $connect=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('Database Not Connect');
// include('../Models/login.php'); // Includes Login Script

function getRealIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    {
      $ip=$_SERVER['HTTP_CLIENT_IP'];
    }
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
      $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else
    {
      $ip=$_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

function staffadd($staffid, $connect){
	ini_set('default_socket_timeout', 10);
	$staffinfo = file_get_contents("http://172.17.4.235:90/hrisapi.svc/Staff/".$staffid);
	if(!$staffinfo){
		$staffinfo = file_get_contents("http://103.206.184.71:90/hrisapi.svc/Staff/".$staffid);
	}
	$staffarray = json_decode($staffinfo, true);
	if($staffarray['StaffResult'] != "[]"){
		$stfinf = json_decode($staffarray['StaffResult'], true);
	if($stfinf[0]['ID'] != ""){

		// print_r ($stfinf);
		$sta = "0";
		$id = $stfinf[0]['ID'];
		$name = $stfinf[0]['NAME'];
		$contactno = $stfinf[0]['CONTACTNO'];
		$email = $stfinf[0]['EMAIL'];
		$company = $stfinf[0]['COMPANY'];
		$group = $stfinf[0]['GROUPNAME'];
		$dept = $stfinf[0]['DEPARTMENT'];
		$locname = $stfinf[0]['LOCATIONNAME'];
		$desg = $stfinf[0]['DESIGNATION'];
		$status = $stfinf[0]['STATUS'];

		if($status == "Active")
		{
			$sta = "1";
		}
		if($contactno == ""){
			$contactno = "000";
		}
		
		// echo "ID--->".$id."<br>";
		// echo "NAME--->".$name."<br>";
		// echo "CONTACTNO--->".$contactno."<br>";
		// echo "EMAIL--->".$email."<br>";
		// echo "COMPANY--->".$company."<br>";
		// echo "GROUPNAME--->".$group."<br>";
		// echo "DEPARTMENT--->".$dept."<br>";
		// echo "LOCATIONNAME--->".$locname."<br>";
		// echo "DESIGNATION--->".$desg."<br>";
		// echo "STATUS--->".$status."<br>";
	/// group
		$groupq = mysqli_query($connect, "INSERT INTO `inv_os_group` (`group`,`status`,`added_by`) 
					VALUES ('$group','1','user') ON DUPLICATE KEY UPDATE `group` = '$group', `status` = '1', `added_by`='user'");
		if($groupq){

			// echo "1";
			$getGid = mysqli_query( $connect, "SELECT `id` FROM `inv_os_group` WHERE `group`='$group' ");
			
			if(mysqli_num_rows($getGid) > 0){
				// echo "2";
				$fetchGid = mysqli_fetch_array($getGid, MYSQLI_ASSOC);
				$groupids = $fetchGid['id'];
			/// company
				$companyq = mysqli_query($connect, "INSERT INTO `inv_os_company` (`group`,`company`,`status`,`added_by`)  VALUES ('$groupids','$company','1','user') ON DUPLICATE KEY UPDATE `group` = '$groupids', `company`='$company',`status` = '1', `added_by`='user'");
				if($companyq){
					// echo "3";
					$getCid = mysqli_query( $connect, "SELECT `id` FROM `inv_os_company` WHERE `company`='$company' ");
					
					if(mysqli_num_rows($getCid) > 0){
						// echo "4";
						$fetchCid = mysqli_fetch_array($getCid, MYSQLI_ASSOC);
						$compnayids = $fetchCid['id'];
					/// location
						$locq = mysqli_query($connect, "INSERT INTO `inv_ls_location` (`country`,`location`,`status`,`added_by`)  VALUES ('1','$locname','1','user') ON DUPLICATE KEY UPDATE `country` = '1', `location`='$locname',`status` = '1', `added_by`='user'");
						if($locq){
							// echo "5";
							$getLid = mysqli_query( $connect, "SELECT `id` FROM `inv_ls_location` WHERE `location`='$locname' ");
							
							if(mysqli_num_rows($getLid) > 0){
								// echo "6";
								$fetchLid = mysqli_fetch_array($getLid, MYSQLI_ASSOC);
								$locationids = $fetchLid['id'];

							/// department
								$deptq = mysqli_query($connect, "INSERT INTO `inv_os_dept` (`dept`,`status`,`added_by`)  
									VALUES ('$dept','1','user') ON DUPLICATE KEY UPDATE `dept`='$dept',`status` = '1', `added_by`='user'");
								if($deptq){
									// echo "7";
									$getDid = mysqli_query( $connect, "SELECT `id` FROM `inv_os_dept` WHERE `dept`='$dept' ");
									
									if(mysqli_num_rows($getDid) > 0){
										// echo "8";
										$fetchDid = mysqli_fetch_array($getDid, MYSQLI_ASSOC);
										$deptids = $fetchDid['id'];


										$staffq = mysqli_query( $connect, "INSERT INTO `inv_staff_info`
													(`id`,`fullname`,`email`,`contact1`,`desg`,`group`,`company`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`)
													VALUES('$id','$name','$email','$contactno','$desg','$groupids','$compnayids','$deptids','1',
													'$locationids','1','$sta','0')");
										// echo "INSERT INTO `inv_staff_info`
										// 			(`id`,`fullname`,`email`,`contact1`,`desg`,`group`,`company`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`)
										// 			VALUES('$id','$name','$email','$contactno','$desg','$groupids','$compnayids','$deptids','1',
										// 			'$locationids','1','$sta','0')";
										
										if($staffq){
											// echo "9";
											$adminq = mysqli_query( $connect, "INSERT INTO `inv_r_admin` (`staff_id`,`name`,`hrmslogin`,`type`,`status`,`added_by_id`) VALUES ('$id','$name','true','User','1','0')");
											if($adminq){
												// echo "10";
												return true;
											}
											else{
												// echo "INSERT INTO `inv_r_admin` (`staff_id`,`name`,`hrmslogin`,`type`,`status`,`added_by_id`) VALUES ('$id','$name','true','User','1','0')";
												return false;
											}
										}
										else{
											return false;
											// echo "False INSERT INTO `inv_staff_info`
											// 		(`id`,`fullname`,`email`,`contact1`,`desg`,`group`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`)
											// 		VALUES('$id','$name','$email','$contactno','$desg','$group','$dept','1',
											// 		'$locname','1','$sta','0')";
										}
										
									}
									else{
										return false;
										// echo  "SELECT `id` FROM `inv_os_dept` WHERE `dept`='$dept' ";
									}
								}
								else{
									return false;
									// echo "INSERT INTO `inv_os_dept` (`dept`,`status`,`added_by`)  
										 // VALUES ('$dept','1','user') ON DUPLICATE KEY UPDATE `dept`='$dept',`status` = '1', `added_by`='user'";
								}

								
							}
							else{
								return false;
								// echo  "SELECT `id` FROM `inv_ls_location` WHERE `location`='$locname' ";
							}
						}
						else{
							return false;
							// echo "INSERT INTO `inv_ls_location` (`country`,`location`,`status`,`added_by`)  VALUES ('1','$company','1','user') ON DUPLICATE KEY UPDATE `country` = '1', `location`='$locname',`status` = '1', `added_by`='user'";
						}

					}
					else{
						return false;
						// echo  "SELECT `id` FROM `inv_os_company` WHERE `company`='$company' ";
					}
				}
				else{
					return false;
					// echo "INSERT INTO `inv_os_company` (`group`,`company`,`status`,`added_by`)  VALUES ('$groupids','$company','1','user') ON DUPLICATE KEY UPDATE `group` = '$groupids', `company`='$company',`status` = '1', `added_by`='user'";
				}

			}
			else{
				return false;
				// echo "SELECT `id` FROM `inv_os_group` WHERE `group`='$group' ";
			}
		}
		else{
			return false;
			// echo "INSERT INTO `inv_os_group` (`group`,`status`,`added_by`) 
					 // VALUES ('$group','1','user') ON DUPLICATE KEY UPDATE `group` = '$group', `status` = '1', `added_by`='user'";
		}
		mysqli_close($connect);

	}
	}
	
}

function chekHRIS($staffid, $password){
	ini_set('default_socket_timeout', 10);
	$json = file_get_contents("http://172.17.4.235:90/hrisapi.svc/ValidateUserLogin/".$staffid."/".$password."");
	if(!$json){
		$json = file_get_contents("http://103.206.184.71:90/hrisapi.svc/ValidateUserLogin/".$staffid."/".$password."");
	}	
	$array = json_decode($json, true);
	$array['ValidateUserLoginResult'];
	if($array['ValidateUserLoginResult'] == "Success"){
		// echo "123";
		return true;

	}
	else{
		
		// echo "asd";
		return false;
	}
}


$user_ip = getRealIpAddr();

if(isset($_SESSION['login_user'])){

	echo $_SESSION['login_user'];
	header("location: ../index.php");
}
else{
		
		$error=''; // Variable To Store Error Message
		if (isset($_POST['submit'])) {
		if (empty($_POST['staffid'])  || empty($_POST['password']) 
			|| $_POST['staffid'] == 'Staff ID' ||  $_POST['password'] == 'password') {
			// echo "asd";
			$error = "<font color='red'>Please Insert ID & Password.</font>";
		}
		else{
			$staffid=$_POST['staffid'];
			$password=$_POST['password'];
			$staffid = stripslashes($staffid);
			$password = stripslashes($password);
			$staffid = mysqli_real_escape_string($connect , $staffid);
			$password = mysqli_real_escape_string($connect , $password);

			$login = mysqli_query($connect, "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$staffid' ");

			// echo "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$staffid' ";
			if(mysqli_num_rows($login)>0){
				$fetch_login = mysqli_fetch_array($login,MYSQLI_ASSOC);

				if($fetch_login['hrmslogin'] == "true"){

					if(chekHRIS($staffid, $password)){
						$_SESSION['login_user']=$staffid;

						if(isset($_GET['ref'])){
							header("location: ".base64_decode($_GET['ref']));
						}else{
							header("location: ../index.php"); 
						}

						$name = $fetch_login['name'];
						$ip = getRealIpAddr();
						$activity = "(HRMS)Login from ".$ip;
						$logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
							VALUES('$staffid','$name','$ip','$activity')");
						
					}
					// $json = file_get_contents("http://172.17.4.235:90/hrisapi.svc/ValidateUserLogin/".$staffid."/".$password."");

					// $array = json_decode($json, true);
					// if($array['ValidateUserLoginResult'] == "Success"){
						
					// }
					else{
						$userchek = true;
						$error = "<font color='red'>Your Password is invalid</font>";
						// $ip = getRealIpAddr();
						// $activity = "(HRMS)Login Attempt for ".$staffid." from ".$ip;
						// $logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
						// 	VALUES('$staffid','','$ip','$activity')");
					}

				}else{
					if(password_verify($password, $fetch_login['hash']) && base64_decode($fetch_login['encryptPass']) == $password) {
						echo $fetch_login['hash'];
						$_SESSION['login_user']=$staffid; // Initializing Session

						if(isset($_GET['ref'])){
							header("location: ".base64_decode($_GET['ref']));
						}else{
							header("location: ../index.php"); 
						}


						// $tz = 'Asia/Dhaka';
						// $timestamp = time();
						// $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
						// $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
						// $date = $dt->format("Y-m-d H:i:s");

						$name = $fetch_login['name'];
						$ip = getRealIpAddr();
						$activity = "Login from ".$ip;
						$logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
							VALUES('$staffid','$name','$ip','$activity')");
					}else {

						$json = file_get_contents("http://172.17.4.235:90/hrisapi.svc/ValidateUserLogin/".$staffid."/".$password."");
						if(!$json){
							$json = file_get_contents("http://103.206.184.71:90/hrisapi.svc/ValidateUserLogin/".$staffid."/".$password."");
						}
						
						$array = json_decode($json, true);
						if($array['ValidateUserLoginResult'] == "Success"){
							$_SESSION['login_user']=$staffid; // Initializing Session
							if(isset($_GET['ref'])){
								header("location: ".base64_decode($_GET['ref']));
							}else{
								header("location: ../index.php"); 
							}

							$name = $fetch_login['name'];
							$ip = getRealIpAddr();
							$activity = "(HRMS)Login from ".$ip;
							$logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
								VALUES('$staffid','$name','$ip','$activity')");
						}
						else{
							$userchek = true;
							$error = "<font color='red'>Your Password is invalid</font>";
						}
						
					}
				}
				
			}
			
			
			else{

				if(staffadd($staffid,$connect)){
					if(chekHRIS($staffid, $password)){
						$_SESSION['login_user']=$staffid; // Initializing Session
						header("location: ../index.php"); // Redirecting To Other Page

						$name = $fetch_login['name'];
						$ip = getRealIpAddr();
						$activity = "(HRMS)Login from ".$ip;
						$logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
							VALUES('$staffid','$name','$ip','$activity')");
					}
					// $json = file_get_contents("http://172.17.4.235:90/hrisapi.svc/ValidateUserLogin/".$staffid."/".$password."");

					// $array = json_decode($json, true);
					// if($array['ValidateUserLoginResult'] == "Success"){
						
					// }
					else{
						$userchek = true;
						$error = "<font color='red'>Your Password is invalid</font>";
						// $ip = getRealIpAddr();
						// $activity = "(HRMS)Login Attempt for ".$staffid." from ".$ip;
						// $logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
						// 	VALUES('$staffid','','$ip','$activity')");
					}
				}else{
					$userchek = false;
					$error = "<font color='red'>No User Found. Please try agian.</font>";
				}
				
			}
		}
	}

	mysqli_close($connect);


?>
<!doctype html>
<html lang="en-US">
<head>

	<meta charset="utf-8"> 

	<title>Login</title>
	<link rel="icon" type="image/png" href="../assets/img/logo.png"/>
	<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Varela+Round">

	<!--[if lt IE 9]>
		<script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->
<style type="text/css">
	@charset "utf-8";
/* CSS Document */

/* ---------- FONTAWESOME ---------- */
/* ---------- http://fortawesome.github.com/Font-Awesome/ ---------- */
/* ---------- http://weloveiconfonts.com/ ---------- */

@import url(http://weloveiconfonts.com/api/?family=fontawesome);

/* ---------- ERIC MEYER'S RESET CSS ---------- */
/* ---------- http://meyerweb.com/eric/tools/css/reset/ ---------- */

@import url(http://meyerweb.com/eric/tools/css/reset/reset.css);

/* ---------- FONTAWESOME ---------- */

[class*="fontawesome-"]:before {
  font-family: 'FontAwesome', sans-serif;
}

/* ---------- GENERAL ---------- */

body {
	background-color: #C0C0C0;
	color: #1f1f1f;
	font-family: "Varela Round", Arial, Helvetica, sans-serif;
	font-size: 16px;
	line-height: 1.5em;
}

input {
	border: none;
	font-family: inherit;
	font-size: inherit;
	font-weight: inherit;
	line-height: inherit;
	-webkit-appearance: none;
}

/* ---------- LOGIN ---------- */

#login {
	margin: 50px auto;
	width: 500px;
}

#login h2 {
	background-color: #3C8BDA;
	-webkit-border-radius: 20px 20px 0 0;
	-moz-border-radius: 20px 20px 0 0;
	border-radius: 20px 20px 0 0;
	color: #fff;
	font-size: 28px;
	padding: 20px 26px;
}

#login h2 span[class*="fontawesome-"] {
	margin-right: 14px;
}

#login fieldset {
	background-color: #fff;
	-webkit-border-radius: 0 0 20px 20px;
	-moz-border-radius: 0 0 20px 20px;
	border-radius: 0 0 20px 20px;
	padding: 20px 70px;
}

#login fieldset p {
	color: #000;
	margin-bottom: 14px;
}

#login fieldset p:last-child {
	margin-bottom: 0;
}

#login fieldset input {
	-webkit-border-radius: 3px;
	-moz-border-radius: 3px;
	border-radius: 3px;
}

#login fieldset input[type="text"], #login fieldset input[type="password"] {
	background-color: #eee;
	color: #777;
	padding: 4px 10px;
	width: 328px;
}

#login fieldset input[type="submit"] {
	background-color: #33cc77;
	color: #fff;
	display: block;
	margin: 0 auto;
	padding: 4px 0;
	width: 100px;
}

#login fieldset input[type="submit"]:hover {
	background-color: #28ad63;
}
</style>

</head>

<body>

	<div id="login">

		<h2><span class="fontawesome-lock"></span>Sign In</h2>

		<!-- <form action="../Models/login.php" method="POST"> -->
		<form  method="POST">
			

			<fieldset>
				<p><label for="text"><font color="#E16B02">You can access this system, by using new </font><font color="red" style="font-weight: bold;"><br>'HRIS login credential'.</font></label></p>
				<p><label for="text">Staff ID</label></p>
				<!-- onBlur="if(this.value=='')this.value='Staff ID'" onFocus="if(this.value=='Staff ID')this.value=''" -->
				<p><input type="text" name="staffid" id="staffid" placeholder="Staff ID" autocomplete="off" style="color: #49068C" value="<?php if(isset($staffid) && $userchek == true) echo $staffid;?>" ></p> <!-- JS because of IE support; better: placeholder="mail@address.com" -->

				<p><label for="password">Password</label></p>
				<!-- onBlur="if(this.value=='')this.value='password'" onFocus="if(this.value=='password')this.value=''" -->
				<p><input type="password" name="password" id="password" placeholder="Password" style="color: #49068C" autocomplete="off" ></p> <!-- JS because of IE support; better: placeholder="password" -->

				<p><input type="submit" name="submit" value="Sign In"></p>
				<span><center><b><?php echo $error ?></b></center></span>
			</fieldset>

		</form>

	</div> <!-- end login -->

</body>	
</html>
<?php
	}

?>