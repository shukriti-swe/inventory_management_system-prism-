<?php

class useraction_controller {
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

	function in_multiarray($elem, $array,$field)
	{
		$a = false;
		$top = sizeof($array) - 1;
		$bottom = 0;
		while($bottom <= $top)
		{
			if($array[$bottom][$field] == $elem)
				$a =  true;
			else 
				if(is_array($array[$bottom][$field]))
					if(in_multiarray($elem, ($array[$bottom][$field])))
						$a = true;

					$bottom++;
				}        
				return $a;
			}


			public function gertuserinfo($userid){
				$getdata = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`fullname`,t1.`email`,t1.`contact1`,t1.`contact2`,t1.`desg`,t1.`dept` as deptID , t2.`type`,t3.`location`,t4.`company`,t5.`building`,t6.`dept`,t2.`type` FROM  `inv_staff_info` t1 
					INNER JOIN `inv_r_admin` t2 ON t2.`staff_id` = t1.`id`
					INNER JOIN `inv_ls_location` t3 on t3.`id` = t1.`location`
					INNER JOIN `inv_os_company` t4 on t4.`id` = t1.`company`
					INNER JOIN `inv_ls_building` t5 on t5.`id` = t1.`building`
					INNER JOIN `inv_os_dept` t6 on t6.`id` = t1.`dept`
					WHERE t1.`id` = '$userid'");
// 		 echo "SELECT t1.`id`,t1.`fullname`,t1.`email`,t1.`contact1`,t1.`contact2`,t1.`desg`,t2.`type`,t3.`location`,t4.`company`,t5.`building`,t6.`dept` FROM  `inv_staff_info` t1 
// INNER JOIN `inv_r_admin` t2 ON t2.`staff_id` = t1.`id`
// INNER JOIN `inv_ls_location` t3 on t3.`id` = t1.`location`
// INNER JOIN `inv_os_company` t4 on t4.`id` = t1.`company`
// INNER JOIN `inv_ls_building` t5 on t5.`id` = t1.`building`
// INNER JOIN `inv_os_dept` t6 on t6.`id` = t1.`dept`
//  WHERE t1.`id` = '$userid'";
				
				$this->db->close($this->db->connect());

				if($getdata){	
	       	// echo "true";
					return $getdata;
				} else {
	       	// echo "false";
					return false;
				}
			}

			public function logout($userid){

				return "../invlogin/";
			}


			public function getmenuperm($userid){

				$menuarray = array();
				$getmenu = mysqli_query($this->db->connect(), "SELECT t1.`id`,t1.`menuid`, t2.`title`, t2.`url`, t1.`is_create`, t1.`is_read`, t1.`is_update`, t1.`is_delete`, t1.`perm_date` FROM `inv_r_menu_perm` t1
					INNER JOIN `inv_r_menu` t2 ON t1.`menuid` = t2.`id`
					WHERE `userid` = '$userid'");

				

		// $getdata = $user_cntrl->getmenuperm($_SESSION['login_user']);

				$this->db->close($this->db->connect());

				if($getmenu != false){
					if(mysqli_num_rows($getmenu)>0)
					{
						$i = 0;

						while($fetch_data = mysqli_fetch_array($getmenu,MYSQLI_ASSOC)){
							array_push($menuarray,$fetch_data);
					// $array[$i] = $fetch_data;
							$i++;
						}

				// echo json_encode($fetch_data);
					}
				}
				return $menuarray;
	      // if($getmenu){
	      //      return $getmenu;
	      //  } else {
	      //      return false;
	      //  }
			}

			public function deptInfo(){
				$deptList = mysqli_query($this->db->connect(), "SELECT * FROM `inv_os_dept` ORDER BY `id` ASC");

				$this->db->close($this->db->connect());

				if($deptList){
					return $deptList;
				} else {
					return false;
				}
			}

			public function deleteLocation($dept_id){
				$delete = mysqli_query($this->db->connect(), "DELETE FROM `inv_os_dept` WHERE `id`='$dept_id'");

				$this->db->close($this->db->connect());

				if($delete){
					return true;
				} else {
					return false;
				}
			}


			public function getUserGroupInfo($user){


				$token = '"i":"'.$user.'"';
				$getInfo = "";
				$a = array();
				$query = mysqli_query($this->db->connect(), "SELECT t1.`headid`,t1.`participants`,t1.`teamid`,t1.`teamname`,t1.`issupport`,
					t2.`headid` as 'mheadid',t1.`mgrpid`,t2.`groupname` FROM `tsk_team` t1
					INNER JOIN `tkt_user_group` t2 ON t2.`id` = t1.`mgrpid`
					WHERE t1.`participants` LIKE '%$token%' ");

		// echo "SELECT t1.`headid`,t1.`participants`,t1.`teamid`,t1.`teamname`,t1.`issupport`,
		// 											t2.`headid` as 'mheadid',t1.`mgrpid`,t2.`groupname` FROM `tsk_team` t1
		// 											INNER JOIN `tkt_user_group` t2 ON t2.`id` = t1.`mgrpid`
		// 											WHERE t1.`participants` LIKE '%$token%' ";

				$this->db->close($this->db->connect());
				
				if($query){
					if(mysqli_num_rows($query)>0){
						if($fetch_part= mysqli_fetch_array($query,MYSQLI_ASSOC)){

							$a = $fetch_part;

						}
					}

				}

				return json_encode($a);	

			}

		}
		?>