<?php

	require_once( '../Controllers/building_controller.php' );
	// $token=$_POST["token"];
  	$build_cntrl = new building_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($build_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;


  	if($token == "insert"){
       
  		$location=$_POST["location"];
  	 	$building=$_POST["building"];
  		$address=$_POST["address"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];

        $building = mysqli_real_escape_string($build_cntrl->db->connect() , $building);
		$location = mysqli_real_escape_string($build_cntrl->db->connect() , $location);
	  	$address = mysqli_real_escape_string($build_cntrl->db->connect() , $address);
	  	$status = mysqli_real_escape_string($build_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($build_cntrl->db->connect() , $user);

  		if($build_cntrl->insertBuilding($location, $building, $address, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
      	$build_id=$_POST["build_id"];
      	$location=$_POST["location"];
  	 	$building=$_POST["building"];
  		$address=$_POST["address"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];

  		

		$build_id = mysqli_real_escape_string($build_cntrl->db->connect() , $build_id);
		$building = mysqli_real_escape_string($build_cntrl->db->connect() , $building);
      	$location = mysqli_real_escape_string($build_cntrl->db->connect() , $location);
	  	$address = mysqli_real_escape_string($build_cntrl->db->connect() , $address);
	  	$status = mysqli_real_escape_string($build_cntrl->db->connect() , $status);
      	$user = mysqli_real_escape_string($build_cntrl->db->connect() , $user);

  		if($build_cntrl->updateBuilding($build_id, $location, $building, $address, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$build_id=$_POST["build_id"];
	  	$build_id = mysqli_real_escape_string($build_cntrl->db->connect() , $build_id);

  		$delete_data = $build_cntrl->deleteBuilding($build_id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {


  		$build_data = $build_cntrl->buildingInfo();
  	
  		$table = "";
  		if($build_data != false){
  			if(mysqli_num_rows($build_data)>0)
  			{
  				while($fetch_build = mysqli_fetch_array($build_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td>";
  				$table .= $fetch_build['id'];
  				$table .= "</td>";
	            $table .= "<td>";
	            $table .= $fetch_build['location'];
	            $table .= "</td>";
  				$table .= "<td><b>";
  				$table .= $fetch_build['building'];
  				$table .= "</b></td>";
  				$table .= "<td>";
  				$table .= $fetch_build['details'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_build['status'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= ($fetch_build['updated_at'] == "" ? $fetch_build['created_at'] : $fetch_build['updated_at']);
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
    elseif($token == "showLocation"){

      $location_data = $build_cntrl->allLocation();
    
      $option = "";
      if($location_data != false){
        if(mysqli_num_rows($location_data)>0)
      {
      	$option .= "<option value='null'>Select Location</option>";
        while($fetch_location = mysqli_fetch_array($location_data,MYSQLI_ASSOC)){
          $option .= "<option value='";
          $option .= $fetch_location['id'];
          $option .= "'>";
          $option .= $fetch_location['location'];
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

