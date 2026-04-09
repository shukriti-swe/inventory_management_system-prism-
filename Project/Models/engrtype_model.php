<?php

	require_once( '../Controllers/engrtype_controller.php' );
	$type=$_POST["type"];
  	$token=$_POST["token"];

  	$type_cntrl = new engrtype_controller();

  	$type = mysqli_real_escape_string($type_cntrl->db->connect() , $type);
  	$token = mysqli_real_escape_string($type_cntrl->db->connect() , $token);

  	if($token == "insert"){
  		if($type_cntrl->insertEngrType($type)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
  		$crnt_type = $_POST["crnttype"];
  		$crnt_type = mysqli_real_escape_string($type_cntrl->db->connect() , $crnt_type);
  		if($type_cntrl->updateEngrType($type, $crnt_type)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$delete_data = $type_cntrl->deleteEngrType($type);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {
  		$type_data = $type_cntrl->EngrTypeInfo();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($type_data != false){
  			if(mysqli_num_rows($type_data)>0)
			{
				while($fetch_type = mysqli_fetch_array($type_data,MYSQLI_ASSOC)){
				$table .= "<tr style='text-align: center;'>";
				$table .= "<td>";
				$table .= $fetch_type['id'];
				$table .= "</td>";
				$table .= "<td><b>";
				$table .= $fetch_type['type'];
				$table .= "</b></td><td  style='text-align: right;'>";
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

