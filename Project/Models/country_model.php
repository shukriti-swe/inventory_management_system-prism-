<?php

	require_once( '../Controllers/country_controller.php' );
	// $token=$_POST["token"];
  	$country_cntrl = new country_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($country_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;


  	if($token == "insert"){
  		$country=$_POST["country"];
  		$details=$_POST["details"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];

		  $country = mysqli_real_escape_string($country_cntrl->db->connect() , $country);
	  	$details = mysqli_real_escape_string($country_cntrl->db->connect() , $details);
	  	$status = mysqli_real_escape_string($country_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($country_cntrl->db->connect() , $user);

  		if($country_cntrl->insertCountry($country, $details, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		} 
  	}
    elseif ($token == "abc") {
      # code...
      $country_cntrl->abc();
    }
  	elseif ($token == "update") {
		$country_id=$_POST["country_id"];
		$country=$_POST["country"];
		$details=$_POST["details"];
		$status=$_POST["status"];
		$user=$_POST["user"];
  		
		$country_id = mysqli_real_escape_string($country_cntrl->db->connect() , $country_id);
	  	$country = mysqli_real_escape_string($country_cntrl->db->connect() , $country);
	  	$details = mysqli_real_escape_string($country_cntrl->db->connect() , $details);
	  	$status = mysqli_real_escape_string($country_cntrl->db->connect() , $status);
     	$user = mysqli_real_escape_string($country_cntrl->db->connect() , $user);

  		if($country_cntrl->updateCountry($country_id, $country, $details, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$country_id=$_POST["country_id"];
	  	$country_id = mysqli_real_escape_string($country_cntrl->db->connect() , $country_id);

  		$delete_data = $country_cntrl->deleteCountry($country_id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {


  		$country_data = $country_cntrl->countryInfo();

  		$table = "";
  		if($country_data != false){
  			if(mysqli_num_rows($country_data)>0)
  			{
  				while($fetch_country = mysqli_fetch_array($country_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td>";
  				$table .= $fetch_country['id'];
  				$table .= "</td>";
  				$table .= "<td><b>";
  				$table .= $fetch_country['country'];
  				$table .= "</b></td>";
  				$table .= "<td>";
  				$table .= $fetch_country['details'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_country['status'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= ($fetch_country['updated_at'] == "" ? $fetch_country['created_at'] : $fetch_country['updated_at']);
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
  	else{
  		return false;
  	}
?>

