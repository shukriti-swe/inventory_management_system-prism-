<?php

	require_once( '../Controllers/group_controller.php' );
	// $token=$_POST["token"];
  	$group_cntrl = new category_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($group_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;


  	if($token == "insert"){
  		$group=$_POST["group"];
  		$details=$_POST["details"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];

		  $group = mysqli_real_escape_string($group_cntrl->db->connect() , $group);
	  	$details = mysqli_real_escape_string($group_cntrl->db->connect() , $details);
	  	$status = mysqli_real_escape_string($group_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($group_cntrl->db->connect() , $user);

  		if($group_cntrl->insertGroup($group, $details, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
  		$group_id=$_POST["group_id"];
  		$group=$_POST["group"];
  		$details=$_POST["details"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];
  		
		  $group_id = mysqli_real_escape_string($group_cntrl->db->connect() , $group_id);
	  	$group = mysqli_real_escape_string($group_cntrl->db->connect() , $group);
	  	$details = mysqli_real_escape_string($group_cntrl->db->connect() , $details);
	  	$status = mysqli_real_escape_string($group_cntrl->db->connect() , $status);
     	$user = mysqli_real_escape_string($group_cntrl->db->connect() , $user);

  		if($group_cntrl->updateGroup($group_id, $group, $details, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$group_id=$_POST["group_id"];
	  	$group_id = mysqli_real_escape_string($group_cntrl->db->connect() , $group_id);

  		$delete_data = $group_cntrl->deletegroup($group_id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {


  		$group_data = $group_cntrl->groupInfo();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($group_data != false){
  			if(mysqli_num_rows($group_data)>0)
  			{
  				while($fetch_group = mysqli_fetch_array($group_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td>";
  				$table .= $fetch_group['id'];
  				$table .= "</td>";
  				$table .= "<td><b>";
  				$table .= $fetch_group['group'];
  				$table .= "</b></td>";
  				$table .= "<td>";
  				$table .= $fetch_group['details'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_group['status'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= ($fetch_group['updated_at'] == "" ? $fetch_group['created_at'] : $fetch_group['updated_at']);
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
  	else{
  		return false;
  	}
?>

