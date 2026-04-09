<?php

	require_once( '../Controllers/company_controller.php' );
	// $token=$_POST["token"];
  	$company_cntrl = new category_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($company_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;


  	if($token == "insert"){
  		$company=$_POST["company"];
      $group=$_POST["group"];
  		$details=$_POST["details"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];

		  $company = mysqli_real_escape_string($company_cntrl->db->connect() , $company);
      $group = mysqli_real_escape_string($company_cntrl->db->connect() , $group);
	  	$details = mysqli_real_escape_string($company_cntrl->db->connect() , $details);
	  	$status = mysqli_real_escape_string($company_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($company_cntrl->db->connect() , $user);

  		if($company_cntrl->insertCompany($company, $group, $details, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
  		$company_id=$_POST["company_id"];
  		$company=$_POST["company"];
      $group=$_POST["group"];
  		$details=$_POST["details"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];
  		
		  $company_id = mysqli_real_escape_string($company_cntrl->db->connect() , $company_id);
	  	$company = mysqli_real_escape_string($company_cntrl->db->connect() , $company);
      $group = mysqli_real_escape_string($company_cntrl->db->connect() , $group);
	  	$details = mysqli_real_escape_string($company_cntrl->db->connect() , $details);
	  	$status = mysqli_real_escape_string($company_cntrl->db->connect() , $status);
     	$user = mysqli_real_escape_string($company_cntrl->db->connect() , $user);

  		if($company_cntrl->updateCompany($company_id, $group, $company, $details, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$company_id=$_POST["company_id"];
	  	$company_id = mysqli_real_escape_string($company_cntrl->db->connect() , $company_id);

  		$delete_data = $company_cntrl->deletecompany($company_id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {


  		$company_data = $company_cntrl->companyInfo();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($company_data != false){
  			if(mysqli_num_rows($company_data)>0)
  			{
  				while($fetch_company = mysqli_fetch_array($company_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td>";
  				$table .= $fetch_company['id'];
  				$table .= "</td>";
  				$table .= "<td><b>";
  				$table .= $fetch_company['company'];
  				$table .= "</b></td>";
          $table .= "<td>";
          $table .= $fetch_company['group'];
          $table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_company['details'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_company['status'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= ($fetch_company['updated_at'] == "" ? $fetch_company['created_at'] : $fetch_company['updated_at']);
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
    elseif($token == "showGroup"){

      $group_data = $company_cntrl->allGroup();
    
      $option = "";
      if($group_data != false){
        if(mysqli_num_rows($group_data)>0)
      {
        // $option .= "<option value='null'>Select Group</option>";
        while($fetch_brand = mysqli_fetch_array($group_data,MYSQLI_ASSOC)){
          $option .= "<option value='";
          $option .= $fetch_brand['id'];
          $option .= "'>";
          $option .= $fetch_brand['group'];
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

