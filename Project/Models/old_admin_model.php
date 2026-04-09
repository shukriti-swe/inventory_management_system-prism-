<?php

	require_once( '../Controllers/admin_controller.php' );
	// $token=$_POST["token"];
  	$adm_cntrl = new category_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($adm_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;


  	if($token == "insert"){
  		$name=$_POST["name"];
  		$uname=$_POST["uname"];
  		$contact1=$_POST["contact1"];
  		$contact2=$_POST["contact2"];
  		$email=$_POST["email"];
  		$password=$_POST["password"];
  		$type=$_POST["type"];
  		$location=$_POST["location"];
  		$department=$_POST["department"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];
  		$userid=$_POST["userid"];

		$name = mysqli_real_escape_string($adm_cntrl->db->connect() , $name);
		$uname = mysqli_real_escape_string($adm_cntrl->db->connect() , $uname);
	  	$contact1 = mysqli_real_escape_string($adm_cntrl->db->connect() , $contact1);
	  	$contact2 = mysqli_real_escape_string($adm_cntrl->db->connect() , $contact2);
	  	$email = mysqli_real_escape_string($adm_cntrl->db->connect() , $email);
	  	$password = mysqli_real_escape_string($adm_cntrl->db->connect() , $password);
	  	$type = mysqli_real_escape_string($adm_cntrl->db->connect() , $type);
	  	$location = mysqli_real_escape_string($adm_cntrl->db->connect() , $location);
	  	$department = mysqli_real_escape_string($adm_cntrl->db->connect() , $department);
	  	$status = mysqli_real_escape_string($adm_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($adm_cntrl->db->connect() , $user);
	  	$userid = mysqli_real_escape_string($adm_cntrl->db->connect() , $userid);

	  	if($adm_cntrl->isExisted($uname)){
	  		if($adm_cntrl->insertAdmin($uname, $name, $contact1, $contact2, $email, $password, $type, $location, $department, $status, $user, $userid)){
  				echo "true";
	  		}else{
	  			echo "false";
	  		}
	  	}else{
	  		echo "exits";
	  	}
  		
  	}

  	elseif ($token == "update") {
		$adm_id=$_POST["adm_id"];
		$name=$_POST["name"];
  		$uname=$_POST["uname"];
  		$contact1=$_POST["contact1"];
  		$contact2=$_POST["contact2"];
  		$email=$_POST["email"];
  		$type=$_POST["type"];
  		$location=$_POST["location"];
  		$department=$_POST["department"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];
  		$userid=$_POST["userid"];

		$adm_id = mysqli_real_escape_string($adm_cntrl->db->connect() , $adm_id);
		$name = mysqli_real_escape_string($adm_cntrl->db->connect() , $name);
		$uname = mysqli_real_escape_string($adm_cntrl->db->connect() , $uname);
	  	$contact1 = mysqli_real_escape_string($adm_cntrl->db->connect() , $contact1);
	  	$contact2 = mysqli_real_escape_string($adm_cntrl->db->connect() , $contact2);
	  	$email = mysqli_real_escape_string($adm_cntrl->db->connect() , $email);
	  	$type = mysqli_real_escape_string($adm_cntrl->db->connect() , $type);
	  	$location = mysqli_real_escape_string($adm_cntrl->db->connect() , $location);
	  	$department = mysqli_real_escape_string($adm_cntrl->db->connect() , $department);
	  	$status = mysqli_real_escape_string($adm_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($adm_cntrl->db->connect() , $user);
	  	$userid = mysqli_real_escape_string($adm_cntrl->db->connect() , $userid);
		if($adm_cntrl->isExisted($uname)){
	  		if($adm_cntrl->updateAdmin($adm_id, $uname, $name, $contact1, $contact2, $email, $type, $location, $department, $status, $user, $userid)){
	  			echo "true";
	  		}else{
	  			echo "false";
	  		}
	  	}else{
	  		echo "exits";
	  	}
  	}

  	elseif ($token == "delete") {
  		$adm_id=$_POST["adm_id"];
	  	$adm_id = mysqli_real_escape_string($adm_cntrl->db->connect() , $adm_id);

  		$delete_data = $adm_cntrl->deleteAdmin($adm_id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {
  		$adm_id=$_POST["adm_id"];

  		$admin_data = $adm_cntrl->adminInfo($adm_id);
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($admin_data != false){
  			if(mysqli_num_rows($admin_data)>0)
  			{
  				while($fetch_admin = mysqli_fetch_array($admin_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td>";
  				$table .= $fetch_admin['id'];
  				$table .= "</td>";
  				$table .= "<td><b>";
  				$table .= $fetch_admin['name'].";<br>".$fetch_admin['username'];
  				$table .= "</b></td>";
  				$table .= "<td>";
  				$table .= $fetch_admin['contactno1'].";<br>".$fetch_admin['contactno2'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_admin['email'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_admin['location'].";<br>".$fetch_admin['department'].";<br>".$fetch_admin['type'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_admin['status'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= ($fetch_admin['updated_at'] == "" ? $fetch_admin['created_at'] : $fetch_admin['updated_at']);
  				$table .= "</td><td  style='text-align: right;'>";
  				$table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
                  <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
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
  	elseif($token == "showloc"){

  		$loc_data = $adm_cntrl->allLocation();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$option = "";
  		if($loc_data != false){
  			if(mysqli_num_rows($loc_data)>0)
			{
				$option .= "<option value='null'>Select Location</option>";
				while($fetch_loc = mysqli_fetch_array($loc_data,MYSQLI_ASSOC)){
					$option .= "<option value='";
					$option .= $fetch_loc['id'];
					$option .= "'>";
					$option .= $fetch_loc['location'];
					$option .= "</option>";
				
				}
			}
  		}
  		echo $option;
  	}
  	elseif($token == "showdept"){

  		$dept_data = $adm_cntrl->allDept();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$option = "";
  		if($dept_data != false){
  			if(mysqli_num_rows($dept_data)>0)
			{
				$option .= "<option value='null'>Select Department</option>";
				while($fetch_dept = mysqli_fetch_array($dept_data,MYSQLI_ASSOC)){
					$option .= "<option value='";
					$option .= $fetch_dept['id'];
					$option .= "'>";
					$option .= $fetch_dept['dept'];
					$option .= "</option>";
				
				}
			}
  		}
  		echo $option;
  	}
  	else{
  		return false;
  	}
?>

