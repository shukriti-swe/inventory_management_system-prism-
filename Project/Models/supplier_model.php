<?php

	require_once( '../Controllers/supplier_controller.php' );
	// $token=$_POST["token"];
  	$sup_cntrl = new category_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($sup_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;


  	if($token == "insert"){
  		$name=$_POST["name"];
      $cnperson=$_POST["cnperson"];
  		$contact1=$_POST["contact1"];
  		$contact2=$_POST["contact2"];
  		$email=$_POST["email"];
  		$address=$_POST["address"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];

		  $name = mysqli_real_escape_string($sup_cntrl->db->connect() , $name);
      $cnperson = mysqli_real_escape_string($sup_cntrl->db->connect() , $cnperson);
	  	$contact1 = mysqli_real_escape_string($sup_cntrl->db->connect() , $contact1);
	  	$contact2 = mysqli_real_escape_string($sup_cntrl->db->connect() , $contact2);
	  	$email = mysqli_real_escape_string($sup_cntrl->db->connect() , $email);
	  	$address = mysqli_real_escape_string($sup_cntrl->db->connect() , $address);
	  	$status = mysqli_real_escape_string($sup_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($sup_cntrl->db->connect() , $user);



  		if($sup_cntrl->insertSupplier($name, $cnperson, $contact1, $contact2, $email, $address, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
		  $sup_id=$_POST["sup_id"];
		  $name=$_POST["name"];
      $cnperson=$_POST["cnperson"];
		  $contact1=$_POST["contact1"];
  		$contact2=$_POST["contact2"];
  		$email=$_POST["email"];
  		$address=$_POST["address"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];
  		
		  $name = mysqli_real_escape_string($sup_cntrl->db->connect() , $name);
      $cnperson = mysqli_real_escape_string($sup_cntrl->db->connect() , $cnperson);
		  $sup_id = mysqli_real_escape_string($sup_cntrl->db->connect() , $sup_id);
	  	$contact1 = mysqli_real_escape_string($sup_cntrl->db->connect() , $contact1);
	  	$contact2 = mysqli_real_escape_string($sup_cntrl->db->connect() , $contact2);
	  	$email = mysqli_real_escape_string($sup_cntrl->db->connect() , $email);
	  	$address = mysqli_real_escape_string($sup_cntrl->db->connect() , $address);
	  	$status = mysqli_real_escape_string($sup_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($sup_cntrl->db->connect() , $user);

  		if($sup_cntrl->updateSupplier($sup_id, $name, $cnperson, $contact1, $contact2, $email, $address, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$sup_id=$_POST["sup_id"];
	  	$sup_id = mysqli_real_escape_string($sup_cntrl->db->connect() , $sup_id);

  		$delete_data = $sup_cntrl->deleteSupplier($sup_id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {


  		$sup_data = $sup_cntrl->supplierInfo();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($sup_data != false){
  			if(mysqli_num_rows($sup_data)>0)
  			{
  				while($fetch_supp = mysqli_fetch_array($sup_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td>";
  				$table .= $fetch_supp['id'];
  				$table .= "</td>";
  				$table .= "<td><b>";
  				$table .= $fetch_supp['name'];
  				$table .= "</b></td>";
          $table .= "<td><b>";
          $table .= $fetch_supp['cn_person'];
          $table .= "</b></td>";
  				$table .= "<td>";
  				$table .= $fetch_supp['contact1'].";<br>".$fetch_supp['contact2'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_supp['email'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_supp['address'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_supp['status'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= ($fetch_supp['updated_at'] == "" ? $fetch_supp['created_at'] : $fetch_supp['updated_at']);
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

