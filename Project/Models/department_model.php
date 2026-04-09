<?php

	require_once( '../Controllers/department_controller.php' );
	// $token=$_POST["token"];
  	$dept_cntrl = new category_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($dept_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;


  	if($token == "insert"){
  		$dept=$_POST["dept"];
  		$details=$_POST["details"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];

		$dept = mysqli_real_escape_string($dept_cntrl->db->connect() , $dept);
	  	$details = mysqli_real_escape_string($dept_cntrl->db->connect() , $details);
	  	$status = mysqli_real_escape_string($dept_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($dept_cntrl->db->connect() , $user);

  		if($dept_cntrl->insertDept($dept, $details, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
		$dept_id=$_POST["dept_id"];
		$dept=$_POST["dept"];
		$details=$_POST["details"];
		$status=$_POST["status"];
		$user=$_POST["user"];
  		
		$dept_id = mysqli_real_escape_string($dept_cntrl->db->connect() , $dept_id);
	  	$dept = mysqli_real_escape_string($dept_cntrl->db->connect() , $dept);
	  	$details = mysqli_real_escape_string($dept_cntrl->db->connect() , $details);
	  	$status = mysqli_real_escape_string($dept_cntrl->db->connect() , $status);
     	$user = mysqli_real_escape_string($dept_cntrl->db->connect() , $user);

  		if($dept_cntrl->updateDept($dept_id, $dept, $details, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$dept_id=$_POST["dept_id"];
	  	$dept_id = mysqli_real_escape_string($dept_cntrl->db->connect() , $dept_id);

  		$delete_data = $dept_cntrl->deleteLocation($dept_id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {


  		$dept_data = $dept_cntrl->deptInfo();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($dept_data != false){
  			if(mysqli_num_rows($dept_data)>0)
  			{
  				while($fetch_dept = mysqli_fetch_array($dept_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td>";
  				$table .= $fetch_dept['id'];
  				$table .= "</td>";
  				$table .= "<td><b>";
  				$table .= $fetch_dept['dept'];
  				$table .= "</b></td>";
  				$table .= "<td>";
  				$table .= $fetch_dept['details'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_dept['status'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= ($fetch_dept['updated_at'] == "" ? $fetch_dept['created_at'] : $fetch_dept['updated_at']);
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

