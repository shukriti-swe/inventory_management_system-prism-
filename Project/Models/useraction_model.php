<?php
	session_start();
	require_once( '../Controllers/useraction.php' );
	// $token=$_POST["token"];
  	$user_cntrl = new useraction_controller();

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

function logss($userid){
	$user_cntrl = new useraction_controller();
	// echo $userid;
	$getdata2 = $user_cntrl->gertuserinfo($userid);
	// $dataarray = new array();
	if($getdata2 != false){
		if(mysqli_num_rows($getdata2)>0)
		{
			while($fetch_data2 = mysqli_fetch_array($getdata2,MYSQLI_ASSOC)){

				$name = $fetch_data2['fullname'];
			}

			// echo $name;

		}
	}

	
	$ip = getRealIpAddr();
	// echo "<br>"+$ip;
	$activity = "Logout from ".$ip;
	// echo "<br>"+$activity;
	$logs = mysqli_query($user_cntrl->db->connect(), "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
		VALUES('$userid','$name','$ip','$activity')");
	// echo "INSERT INTO  `inv_admin_logs` (`id`,`name`,`activeip`,`activity`) 
			// VALUES('$userid','$name','$ip','$activity')";
}

  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($user_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;

  	if($token == "getinfo"){
  		$userid=$_POST["userid"];

		$userid = mysqli_real_escape_string($user_cntrl->db->connect() , $userid);

		$getdata = $user_cntrl->gertuserinfo($userid);
		// $dataarray = new array();
		if($getdata != false){
  			if(mysqli_num_rows($getdata)>0)
			{
				$fetch_data = mysqli_fetch_array($getdata,MYSQLI_ASSOC);

				echo json_encode($fetch_data);
			}
		}
  		
  	}

  	else if($token == "getmenu"){
  		$array = array();

  		$userid=$_POST["userid"];

		$userid = mysqli_real_escape_string($user_cntrl->db->connect() , $userid);

		$getdata = $user_cntrl->getmenuperm($userid);
		// $dataarray = new array();
		if($getdata != false){
  			if(mysqli_num_rows($getdata)>0)
			{
				$i = 0;

				while($fetch_data = mysqli_fetch_array($getdata,MYSQLI_ASSOC)){
					array_push($array,$fetch_data);
					// $array[$i] = $fetch_data;
					$i++;
				}

				// echo json_encode($fetch_data);
			}
		}
		echo '<pre>';
print_r($array);
echo '</pre>';
// for($k = 0; $k < count($array); $k++){
// 	// echo $array[$k]['menuid'];
// 	// echo "--->";
// 	// echo $array[$k]['is_delete'];
// 	// echo "<br>";
// 	if (in_array("pdt_assign_entry.php", $array[$k]['url']))
// 	  {
// 	  echo "Match found";
// 	  }
// 	else
// 	  {
// 	  echo "Match not found";
// 	  }
// }
echo in_multiarray("602", $array,"id");




		// echo "<br>"+$array[0]['url'];
  		
  	}

  	elseif ($token == "logout") {
  		$userid=$_POST["userid"];

	  	$userid = mysqli_real_escape_string($user_cntrl->db->connect() , $userid);
      
 // 
	  	$abc = $user_cntrl->logout($userid);
  		if($abc != "false"){
  			if(isset($_SESSION['login_user'])){
  				logss($_SESSION['login_user']);
	  			session_destroy();
	  			$days = 30;
				 setcookie ("rememberme","", time() - ($days * 24 * 60 * 60 * 1000));
	  			echo $abc;


				
	  		}
	  		else{
	  			echo "false";
	  		}
  			// header($abc);
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$id=$_POST["id"];
	  	$id = mysqli_real_escape_string($user_cntrl->db->connect() , $id);

  		$delete_data = $user_cntrl->deleteCategory($id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}


  	elseif ($token == "view") {


  		$cate_data = $user_cntrl->categoryInfo();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($cate_data != false){
  			if(mysqli_num_rows($cate_data)>0)
			{
				while($fetch_cate = mysqli_fetch_array($cate_data,MYSQLI_ASSOC)){
				$table .= "<tr style='text-align: center;'>";
				$table .= "<td>";
				$table .= $fetch_cate['cat_id'];
				$table .= "</td>";
				$table .= "<td><b>";
				$table .= $fetch_cate['cat_name'];
				$table .= "</b></td>";
				$table .= "<td>";
				$table .= $fetch_cate['cat_shortname'];
				$table .= "</td>";
				$table .= "<td>";
				$table .= $fetch_cate['cat_desc'];
				$table .= "</td>";
		        $table .= "<td>";
		        $table .= $fetch_cate['catserial'];
		        $table .= "</td>";
		        $table .= "<td>";
		        $table .= $fetch_cate['assigntype'];
		        $table .= "</td>";
				$table .= "<td>";
				$table .= ($fetch_cate['updated_at'] == "" ? $fetch_cate['created_at'] : $fetch_cate['updated_at']);
				$table .= "</td><td  style='text-align: right;'>";
				$table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
						    <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button></td></tr>";
	// onclick="return onEdit(this)";
				}
			}
  		}
		
		// $table .= "</tbody></table>";

		// $script = "<script> $(document).ready( function () {
  //       					$('#bootstrap-table').bdt({
		// 			            showEntriesPerPageField: 1,
		// 						showSearchForm: 1,
		// 			        	});
		// 			    	});</script>";
		echo $table;
  	}
  	elseif($token == "checkUGroup"){
  		$user=$_POST["user"];

	  	$user = mysqli_real_escape_string($user_cntrl->db->connect() , $user);
  		
  		$groupData = $user_cntrl->getUserGroupInfo($user);

  		echo $groupData;
  	}
  	else{
  		return false;
  	}
?>

