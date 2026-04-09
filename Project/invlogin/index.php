<?php

session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// online
// define("DB_HOST", "3rdeye.prangroup.com");
// define("DB_HOST", "172.17.4.154");
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASSWORD", "1qaz21`");
define("DB_DATABASE", "db_inventory_mngt");
$connect = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE) or die('Database Not Connect');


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
		$ip = $_SERVER['HTTP_CLIENT_IP'];
	} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
	{
		$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
	} else {
		$ip = $_SERVER['REMOTE_ADDR'];
	}
	return $ip;
}

// Encrypt cookie
function encryptCookie($value)
{
	$key = 'prismcookie';
	$newvalue = base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, md5($key), $value, MCRYPT_MODE_CBC, md5(md5($key))));
	echo $newvalue;
	//return( $newvalue );
}

// Decrypt cookie
function decryptCookie($value)
{
	$key = 'prismcookie';
	$newvalue = rtrim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, md5($key), base64_decode($value), MCRYPT_MODE_CBC, md5(md5($key))), "\0");
	return ($newvalue);
}

// function file_get_contents($url){
// 	$ch = curl_init();
// 	curl_setopt($ch, CURLOPT_URL, $url);
// 	curl_setopt($ch, CURLOPT_RETURNTRANSFER, value)
// }

function staffadd($staffid, $connect)
{
	ini_set('default_socket_timeout', 10);
	// $staffinfo = file_get_contents("http://hris.prangroup.com:8686/api/hrisapi.svc/Staff/".$staffid);
	$staffinfo = file_get_contents("http://hris.prangroup.com:8686/api/hrisapi.svc/Staff/" . $staffid);
	// if(!$staffinfo){
	// 	$staffinfo = file_get_contents("http://103.206.184.71:90/hrisapi.svc/Staff/".$staffid);
	// }
	$staffarray = json_decode($staffinfo, true);
	print_r($staffarray);
	if ($staffarray['StaffResult'] != "[]") {
		$stfinf = json_decode($staffarray['StaffResult'], true);
		if ($stfinf[0]['ID'] != "") {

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

			if ($status == "Active") {
				$sta = "1";
			}
			if ($contactno == "") {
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
			if ($groupq) {

				// echo "1";
				$getGid = mysqli_query($connect, "SELECT `id` FROM `inv_os_group` WHERE `group`='$group' ");

				if (mysqli_num_rows($getGid) > 0) {
					// echo "2";
					$fetchGid = mysqli_fetch_array($getGid, MYSQLI_ASSOC);
					$groupids = $fetchGid['id'];
					/// company
					$companyq = mysqli_query($connect, "INSERT INTO `inv_os_company` (`group`,`company`,`status`,`added_by`)  VALUES ('$groupids','$company','1','user') ON DUPLICATE KEY UPDATE `group` = '$groupids', `company`='$company',`status` = '1', `added_by`='user'");
					if ($companyq) {
						// echo "3";
						$getCid = mysqli_query($connect, "SELECT `id` FROM `inv_os_company` WHERE `company`='$company' ");

						if (mysqli_num_rows($getCid) > 0) {
							// echo "4";
							$fetchCid = mysqli_fetch_array($getCid, MYSQLI_ASSOC);
							$compnayids = $fetchCid['id'];
							/// location
							$locq = mysqli_query($connect, "INSERT INTO `inv_ls_location` (`country`,`location`,`status`,`added_by`)  VALUES ('1','$locname','1','user') ON DUPLICATE KEY UPDATE `country` = '1', `location`='$locname',`status` = '1', `added_by`='user'");
							if ($locq) {
								// echo "5";
								$getLid = mysqli_query($connect, "SELECT `id` FROM `inv_ls_location` WHERE `location`='$locname' ");

								if (mysqli_num_rows($getLid) > 0) {
									// echo "6";
									$fetchLid = mysqli_fetch_array($getLid, MYSQLI_ASSOC);
									$locationids = $fetchLid['id'];

									/// department
									$deptq = mysqli_query($connect, "INSERT INTO `inv_os_dept` (`dept`,`status`,`added_by`)  
									VALUES ('$dept','1','user') ON DUPLICATE KEY UPDATE `dept`='$dept',`status` = '1', `added_by`='user'");
									if ($deptq) {
										// echo "7";
										$getDid = mysqli_query($connect, "SELECT `id` FROM `inv_os_dept` WHERE `dept`='$dept' ");

										if (mysqli_num_rows($getDid) > 0) {
											// echo "8";
											$fetchDid = mysqli_fetch_array($getDid, MYSQLI_ASSOC);
											$deptids = $fetchDid['id'];


											$staffq = mysqli_query($connect, "INSERT INTO `inv_staff_info`
													(`id`,`fullname`,`email`,`contact1`,`desg`,`group`,`company`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`)
													VALUES('$id','$name','$email','$contactno','$desg','$groupids','$compnayids','$deptids','1',
													'$locationids','1','$sta','0')");
											// echo "INSERT INTO `inv_staff_info`
											// 			(`id`,`fullname`,`email`,`contact1`,`desg`,`group`,`company`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`)
											// 			VALUES('$id','$name','$email','$contactno','$desg','$groupids','$compnayids','$deptids','1',
											// 			'$locationids','1','$sta','0')";

											if ($staffq) {
												// echo "9";
												$adminq = mysqli_query($connect, "INSERT INTO `inv_r_admin` (`staff_id`,`name`,`hrmslogin`,`type`,`status`,`added_by_id`) VALUES ('$id','$name','true','User','1','0')");
												if ($adminq) {
													// echo "10";
													return true;
												} else {
													// echo "INSERT INTO `inv_r_admin` (`staff_id`,`name`,`hrmslogin`,`type`,`status`,`added_by_id`) VALUES ('$id','$name','true','User','1','0')";
													return false;
												}
											} else {
												return false;
												// echo "False INSERT INTO `inv_staff_info`
												// 		(`id`,`fullname`,`email`,`contact1`,`desg`,`group`,`dept`,`country`,`location`,`building`,`status`,`added_by_id`)
												// 		VALUES('$id','$name','$email','$contactno','$desg','$group','$dept','1',
												// 		'$locname','1','$sta','0')";
											}
										} else {
											return false;
											// echo  "SELECT `id` FROM `inv_os_dept` WHERE `dept`='$dept' ";
										}
									} else {
										return false;
										// echo "INSERT INTO `inv_os_dept` (`dept`,`status`,`added_by`)  
										// VALUES ('$dept','1','user') ON DUPLICATE KEY UPDATE `dept`='$dept',`status` = '1', `added_by`='user'";
									}
								} else {
									return false;
									// echo  "SELECT `id` FROM `inv_ls_location` WHERE `location`='$locname' ";
								}
							} else {
								return false;
								// echo "INSERT INTO `inv_ls_location` (`country`,`location`,`status`,`added_by`)  VALUES ('1','$company','1','user') ON DUPLICATE KEY UPDATE `country` = '1', `location`='$locname',`status` = '1', `added_by`='user'";
							}
						} else {
							return false;
							// echo  "SELECT `id` FROM `inv_os_company` WHERE `company`='$company' ";
						}
					} else {
						return false;
						// echo "INSERT INTO `inv_os_company` (`group`,`company`,`status`,`added_by`)  VALUES ('$groupids','$company','1','user') ON DUPLICATE KEY UPDATE `group` = '$groupids', `company`='$company',`status` = '1', `added_by`='user'";
					}
				} else {
					return false;
					// echo "SELECT `id` FROM `inv_os_group` WHERE `group`='$group' ";
				}
			} else {
				return false;
				// echo "INSERT INTO `inv_os_group` (`group`,`status`,`added_by`) 
				// VALUES ('$group','1','user') ON DUPLICATE KEY UPDATE `group` = '$group', `status` = '1', `added_by`='user'";
			}
		}
	}
}

function chekHRIS($staffid, $password)
{

	// $url = "http://hris.prangroup.com:8696/Login/LoginHris/";

	// $headers = array(
	// 	"Authorization: Basic YXV0aDoxMlByYW5AMTIzNDU2JA==",
	// 	"Content-Type: application/json",
	// );

	// $fields = [
	// 	'username' => $staffid,
	// 	'password' => $password,
	// ];

	// $postdata = json_encode($fields);

	// $ch = curl_init();
	// curl_setopt($ch, CURLOPT_URL, $url);
	// curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
	// curl_setopt($ch, CURLOPT_POST, count($fields));
	// curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata);
	// curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	// curl_setopt($ch, CURLOPT_TIMEOUT, 10);

	// $response = json_decode(curl_exec($ch));

	// if ($response->status && $response->status == "Success") {
	// 	return true;
	// }
	// return false;


	///////////////////////

	$url = 'http://hrisapi.prangroup.com:8083/v1/Login/HrisLogin';
	$curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
            "UserName" : "' . $staffid . '",
            "Password" : "' . $password . '"
             }',
            CURLOPT_HTTPHEADER => array(
                'S_KEYL: RxsJ4LQdkVFTv37rYfW9b6',
                'Content-Type: application/json',
                'Cookie: ASP.NET_SessionId=tt1k0ic3iqdopesy5w5k5v4u'
            ),
            CURLOPT_USERPWD => "auth:12Pran@123456$",
        ));

        $response = curl_exec($curl);
        curl_close($curl);

		$response = json_decode($response);
		// print_r($response);
        if ($response->succesS_MESSAGE && $response->succesS_MESSAGE == "LOGIN_SUCCESS") { 
			return true;
		}
		return false;

}


$user_ip = getRealIpAddr();

if (isset($_SESSION['login_user'])) {

	echo $_SESSION['login_user'];
	header("location: ../index.php");
} else if (isset($_COOKIE['rememberme'])) {

	// // Decrypt cookie variable value
	$userid = decryptCookie($_COOKIE['rememberme']);

	// $sql_query = "select count(*) as cntUser,id from users where id='".$userid."'";
	// $result = mysqli_query($con,$sql_query);
	// $row = mysqli_fetch_array($result);

	// $count = $row['cntUser'];

	// if( $count > 0 ){
	//  $_SESSION['userid'] = $userid; 
	//  header('Location: home.php');
	//  exit;
	// }

	$_SESSION['login_user'] = $userid;
	// echo $_SESSION['login_user'];
	header("location: ../index.php");
} else {

	$error = ''; // Variable To Store Error Message
	if (isset($_POST['submit'])) {
		// echo "check";die();
		if (
			empty($_POST['staffid'])  || empty($_POST['password'])
			|| $_POST['staffid'] == 'Staff ID' ||  $_POST['password'] == 'password'
		) {
			// echo "asd";
			$error = "<font color='red'>Please Insert ID & Password.</font>";
		} else {
			
			$staffid = $_POST['staffid'];
			$password = $_POST['password'];
			$staffid = stripslashes($staffid);
			$password = stripslashes($password);
			// print_r($password); die();
			$staffid = mysqli_real_escape_string($connect, $staffid);
			$password = mysqli_real_escape_string($connect, $password);

			$login = mysqli_query($connect, "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$staffid' ");

			// echo "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$staffid' ";
			if (mysqli_num_rows($login) > 0) {
				$fetch_login = mysqli_fetch_array($login, MYSQLI_ASSOC);

				// print_r($fetch_login); 
				// die();
				if ($fetch_login['hrmslogin'] == "true") {
					
					if (chekHRIS($staffid, $password)) {
						// echo "check ok";die();

						$_SESSION['login_user'] = $staffid;


						// echo $value = encryptCookie($staffid);
						// 			setcookie ("rememberme",$value,time()+ ($days * 24 * 60 * 60 * 1000), "/", 1) or die("asdasdasd");

						if (isset($_GET['ref'])) {
							header("location: " . base64_decode($_GET['ref']));
						} else {
							header("location: ../index.php");
						}

						$name = $fetch_login['name'];
						$ip = getRealIpAddr();
						$activity = "(HRMS)Login from " . $ip;
						$logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
							VALUES('$staffid','$name','$ip','$activity')");
					}
					// $json = file_get_contents("http://172.17.4.235:90/hrisapi.svc/ValidateUserLogin/".$staffid."/".$password."");

					// $array = json_decode($json, true);
					// if($array['ValidateUserLoginResult'] == "Success"){

					// }
					else {
						$userchek = true;
						$error = "<font color='red'>Your Password is invalid</font>";
						// $ip = getRealIpAddr();
						// $activity = "(HRMS)Login Attempt for ".$staffid." from ".$ip;
						// $logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
						// 	VALUES('$staffid','','$ip','$activity')");
					}
				} else {
					if (password_verify($password, $fetch_login['hash']) && base64_decode($fetch_login['encryptPass']) == $password) {
						// echo $fetch_login['hash'];
						$_SESSION['login_user'] = $staffid; // Initializing Session

						// echo $value = encryptCookie($staffid);
						// 			setcookie ("rememberme",$value,time()+ ($days * 24 * 60 * 60 * 1000), "/", 1) or die("asdasdasd");

						if (isset($_GET['ref'])) {
							header("location: " . base64_decode($_GET['ref']));
						} else {
							header("location: ../index.php");
						}


						// $tz = 'Asia/Dhaka';
						// $timestamp = time();
						// $dt = new DateTime("now", new DateTimeZone($tz)); //first argument "must" be a string
						// $dt->setTimestamp($timestamp); //adjust the object to correct timestamp
						// $date = $dt->format("Y-m-d H:i:s");

						$name = $fetch_login['name'];
						$ip = getRealIpAddr();
						$activity = "Login from " . $ip;
						$logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
							VALUES('$staffid','$name','$ip','$activity')");
					} else {
						echo "check cc";die();
						$json = file_get_contents("http://hris.prangroup.com:8686/api/hrisapi.svc/ValidateUserLogin/" . $staffid . "/" . $password . "");
						// if(!$json){
						// 	$json = file_get_contents("http://103.206.184.71:90/hrisapi.svc/ValidateUserLogin/".$staffid."/".$password."");
						// }

						$array = json_decode($json, true);
						if ($array['ValidateUserLoginResult'] == "Success") {

							$_SESSION['login_user'] = $staffid; // Initializing Session


							// echo $value = encryptCookie($staffid);
							// 			setcookie ("rememberme",$value,time()+ ($days * 24 * 60 * 60 * 1000), "/", 1) or die("asdasdasd");

							if (isset($_GET['ref'])) {
								header("location: " . base64_decode($_GET['ref']));
							} else {
								header("location: ../index.php");
							}

							$name = $fetch_login['name'];
							$ip = getRealIpAddr();
							$activity = "(HRMS)Login from " . $ip;
							$logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
								VALUES('$staffid','$name','$ip','$activity')");
						} else {
							$userchek = true;
							// echo "22";
							$error = "<font color='red'>Your Password is invalid</font>";
						}
					}
				}
			} else {

				if (staffadd($staffid, $connect)) {
					if (chekHRIS($staffid, $password)) {


						$_SESSION['login_user'] = $staffid; // Initializing Session

						// echo $value = encryptCookie($staffid);
						// 			setcookie ("rememberme",$value,time()+ ($days * 24 * 60 * 60 * 1000), "/", 1) or die("asdasdasd");

						header("location: ../index.php"); // Redirecting To Other Page

						$name = $fetch_login['name'];
						$ip = getRealIpAddr();
						$activity = "(HRMS)Login from " . $ip;
						$logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
							VALUES('$staffid','$name','$ip','$activity')");
					}
					// $json = file_get_contents("http://172.17.4.235:90/hrisapi.svc/ValidateUserLogin/".$staffid."/".$password."");

					// $array = json_decode($json, true);
					// if($array['ValidateUserLoginResult'] == "Success"){

					// }
					else {
						$userchek = true;
						$error = "<font color='red'>Your Password is invalid</font>";
						// $ip = getRealIpAddr();
						// $activity = "(HRMS)Login Attempt for ".$staffid." from ".$ip;
						// $logs = mysqli_query($connect, "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
						// 	VALUES('$staffid','','$ip','$activity')");
					}
				} else {
					$userchek = false;
					$error = "<font color='red'>No User Found. Please try agian.</font>";
				}
			}
		}
	}





?>
	<!DOCTYPE html>
	<html lang="en">

	<head>
		<title>PRISM Log In</title>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<!--===============================================================================================-->

		<link rel="icon" type="image/png" href="../assets/img/logo.png" />
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="css/util.css">
		<link rel="stylesheet" type="text/css" href="css/main.css">
		<!--===============================================================================================-->
	</head>

	<body>

		<div class="limiter">
			<div class="container-login100">
				<div class="wrap-login100">
					<div class="login100-pic js-tilt" data-tilt>
						<p style="font-size: 1.1em"><label for="text">
								<font color="#E16B02">You can access this system, by using new </font>
								<font color="red" style="font-weight: bold;"> 'HRIS login credential'.</font>
							</label></p>
						<img src="../assets/img/logo.png" style="width: 88%" alt="IMG">
					</div>


					<form method="POST">
						<span class="login100-form-title">
							<b>PRISM</b> Sign In



						</span>
						Under development mis
						<div class="wrap-input100 validate-input" data-validate="Valid email is required: ex: 123456">
							<input class="input100" type="text" name="staffid" id="staffid" placeholder="Staff ID" autocomplete="off" value="<?php if (isset($staffid) && $userchek == true) echo $staffid; ?>">
							<span class="focus-input100"></span>
							<span class="symbol-input100">
								<i class="fa fa-user" aria-hidden="true"></i>
							</span>
						</div>

						<div class="wrap-input100 validate-input" data-validate="Password is required. Use HRIS Password">
							<input class="input100" type="password" name="password" id="password" placeholder="Password" style="color: #49068C" autocomplete="off">
							<span class="focus-input100"></span>
							<span class="symbol-input100">
								<i class="fa fa-lock" aria-hidden="true"></i>
							</span>
						</div>

						<div class="container-login100-form-btn">
							<input class="login100-form-btn" type="submit" name="submit" value="Sign In">
							<!-- <button class="login100-form-btn">
							Login
						</button> -->
						</div>

						<div class="text-center p-t-12">
							<!-- <span class="txt1">
							Forgot
						</span>
						<a class="txt2" href="#">
							Username / Password?
						</a> -->

							<span> 
								<center><b><?php echo $error ?></b></center>
							</span>
						</div>

						<div class="text-center p-t-136" style="display: none">
							<a class="txt2" href="#">
								Create your Account
								<i class="fa fa-long-arrow-right m-l-5" aria-hidden="true"></i>
							</a>
						</div>
					</form>
				</div>
			</div>
		</div>




		<!--===============================================================================================-->
		<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
		<!--===============================================================================================-->
		<script src="vendor/bootstrap/js/popper.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<!--===============================================================================================-->
		<script src="vendor/select2/select2.min.js"></script>
		<!--===============================================================================================-->
		<script src="vendor/tilt/tilt.jquery.min.js"></script>
		<script>
			$('.js-tilt').tilt({
				scale: 1.1
			})
		</script>
		<!--===============================================================================================-->
		<script src="js/main.js"></script>

	</body>

	</html>
<?php
}

?>