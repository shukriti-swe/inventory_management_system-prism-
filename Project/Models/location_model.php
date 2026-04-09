<?php

	require_once( '../Controllers/location_controller.php' );
	// $token=$_POST["token"];
  	$loc_cntrl = new category_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($loc_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;


  	if($token == "insert"){
      $country=$_POST["country"];
  		$location=$_POST["location"];
  		$address=$_POST["address"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];

      $country = mysqli_real_escape_string($loc_cntrl->db->connect() , $country);
		  $location = mysqli_real_escape_string($loc_cntrl->db->connect() , $location);
	  	$address = mysqli_real_escape_string($loc_cntrl->db->connect() , $address);
	  	$status = mysqli_real_escape_string($loc_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($loc_cntrl->db->connect() , $user);

  		if($loc_cntrl->insertLocation($country, $location, $address, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
      $loc_id=$_POST["loc_id"];
      $country=$_POST["country"];
  		$location=$_POST["location"];
      $address=$_POST["address"];
      $status=$_POST["status"];
      $user=$_POST["user"];
  		

		  $loc_id = mysqli_real_escape_string($loc_cntrl->db->connect() , $loc_id);
	  	$country = mysqli_real_escape_string($loc_cntrl->db->connect() , $country);
      $location = mysqli_real_escape_string($loc_cntrl->db->connect() , $location);
	  	$address = mysqli_real_escape_string($loc_cntrl->db->connect() , $address);
	  	$status = mysqli_real_escape_string($loc_cntrl->db->connect() , $status);
      $user = mysqli_real_escape_string($loc_cntrl->db->connect() , $user);

  		if($loc_cntrl->updateLocation($loc_id, $country, $location, $address, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$loc_id=$_POST["loc_id"];
	  	$loc_id = mysqli_real_escape_string($loc_cntrl->db->connect() , $loc_id);

  		$delete_data = $loc_cntrl->deleteLocation($loc_id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {


  		$loc_data = $loc_cntrl->locationInfo();
  	
  		$table = "";
  		if($loc_data != false){
  			if(mysqli_num_rows($loc_data)>0)
  			{
  				while($fetch_loc = mysqli_fetch_array($loc_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td>";
  				$table .= $fetch_loc['id'];
  				$table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_loc['country'];
          $table .= "</td>";
  				$table .= "<td><b>";
  				$table .= $fetch_loc['location'];
  				$table .= "</b></td>";
  				$table .= "<td>";
  				$table .= $fetch_loc['address'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_loc['status'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= ($fetch_loc['updated_at'] == "" ? $fetch_loc['created_at'] : $fetch_loc['updated_at']);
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
    elseif($token == "showCountry"){

      $country_data = $loc_cntrl->allCountry();
    
      $option = "";
      if($country_data != false){
        if(mysqli_num_rows($country_data)>0)
      {
         $option .= "<option value='null'>Select Country</option>";
        while($fetch_country = mysqli_fetch_array($country_data,MYSQLI_ASSOC)){
          $option .= "<option value='";
          $option .= $fetch_country['id'];
          $option .= "'>";
          $option .= $fetch_country['country'];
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

