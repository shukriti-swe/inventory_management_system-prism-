<?php

	require_once( '../Controllers/staff_controller.php' );
	// $token=$_POST["token"];
  	$staff_cntrl = new staff_controller();
  	if(isset($_REQUEST["token"]))
  		$token = mysqli_real_escape_string($staff_cntrl->db->connect() , $_REQUEST["token"]);
  	// echo $token;

  	if($token == "insert"){
  		$id=$_POST["id"];
  		$fullname=$_POST["fullname"];
  		$contact1=$_POST["contact1"];
  		$contact2=$_POST["contact2"];
  		$email=$_POST["email"];
  		$desg=$_POST["desg"];
      $group=$_POST["group"];
  		$company=$_POST["company"];
      $dept=$_POST["dept"];
      $country=$_POST["country"];
      $location=$_POST["location"];
  		$building=$_POST["building"];
  		$status=$_POST["status"];
  		$userid=$_POST["userid"];

		  $id = mysqli_real_escape_string($staff_cntrl->db->connect() , $id);
		  $fullname = mysqli_real_escape_string($staff_cntrl->db->connect() , $fullname);
	  	$contact1 = mysqli_real_escape_string($staff_cntrl->db->connect() , $contact1);
	  	$contact2 = mysqli_real_escape_string($staff_cntrl->db->connect() , $contact2);
	  	$email = mysqli_real_escape_string($staff_cntrl->db->connect() , $email);
	  	$desg = mysqli_real_escape_string($staff_cntrl->db->connect() , $desg);
      $group = mysqli_real_escape_string($staff_cntrl->db->connect() , $group);
	  	$company = mysqli_real_escape_string($staff_cntrl->db->connect() , $company);
      $dept = mysqli_real_escape_string($staff_cntrl->db->connect() , $dept);
      $country = mysqli_real_escape_string($staff_cntrl->db->connect() , $country);
      $location = mysqli_real_escape_string($staff_cntrl->db->connect() , $location);
	  	$building = mysqli_real_escape_string($staff_cntrl->db->connect() , $building);
	  	$status = mysqli_real_escape_string($staff_cntrl->db->connect() , $status);
	  	$userid = mysqli_real_escape_string($staff_cntrl->db->connect() , $userid);

	  	if($staff_cntrl->isExisted($id)){
	  		if($staff_cntrl->insertStaff($id, $fullname, $contact1, $contact2, $email, $desg, $group, $company, $dept, $country, $location, $building, $status, $userid)){
  				echo "true";
	  		}else{
	  			echo "false";
	  		}
	  	}else{
	  		echo "exits";
	  	}
  		
  	}

  	elseif ($token == "update") {
		  $id=$_POST["id"];
      $fullname=$_POST["fullname"];
      $contact1=$_POST["contact1"];
      $contact2=$_POST["contact2"];
      $email=$_POST["email"];
      $desg=$_POST["desg"];
      $group=$_POST["group"];
      $company=$_POST["company"];
      $dept=$_POST["dept"];
      $country=$_POST["country"];
      $location=$_POST["location"];
      $building=$_POST["building"];
      $status=$_POST["status"];
      $userid=$_POST["userid"];

      $id = mysqli_real_escape_string($staff_cntrl->db->connect() , $id);
      $fullname = mysqli_real_escape_string($staff_cntrl->db->connect() , $fullname);
      $contact1 = mysqli_real_escape_string($staff_cntrl->db->connect() , $contact1);
      $contact2 = mysqli_real_escape_string($staff_cntrl->db->connect() , $contact2);
      $email = mysqli_real_escape_string($staff_cntrl->db->connect() , $email);
      $desg = mysqli_real_escape_string($staff_cntrl->db->connect() , $desg);
      $group = mysqli_real_escape_string($staff_cntrl->db->connect() , $group);
      $company = mysqli_real_escape_string($staff_cntrl->db->connect() , $company);
      $dept = mysqli_real_escape_string($staff_cntrl->db->connect() , $dept);
      $country = mysqli_real_escape_string($staff_cntrl->db->connect() , $country);
      $location = mysqli_real_escape_string($staff_cntrl->db->connect() , $location);
      $building = mysqli_real_escape_string($staff_cntrl->db->connect() , $building);
      $status = mysqli_real_escape_string($staff_cntrl->db->connect() , $status);
      $userid = mysqli_real_escape_string($staff_cntrl->db->connect() , $userid);

  		if($staff_cntrl->updateStaff($id, $fullname, $contact1, $contact2, $email, $desg, $group, $company, $dept, $country, $location, $building, $status, $userid)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$staff_id=$_POST["staff_id"];
	  	$staff_id = mysqli_real_escape_string($staff_cntrl->db->connect() , $staff_id);

  		$delete_data = $staff_cntrl->deleteStaff($staff_id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}
    elseif ($token == "updatebuild") {
      $id=$_POST["id"];
      $building=$_POST["building"];
      $userid=$_POST["userid"];

      $id = mysqli_real_escape_string($staff_cntrl->db->connect() , $id);
      $building = mysqli_real_escape_string($staff_cntrl->db->connect() , $building);
      $userid = mysqli_real_escape_string($staff_cntrl->db->connect() , $userid);

      if($staff_cntrl->upStaffBuilding($id, $building, $userid)){
        echo "true";
      }else{
        echo "false";
      }
    }

    elseif ($token == "delete") {
      $staff_id=$_POST["staff_id"];
      $staff_id = mysqli_real_escape_string($staff_cntrl->db->connect() , $staff_id);

      $delete_data = $staff_cntrl->deleteStaff($staff_id);
      if ($delete_data) {
        echo "true";
      }
      else{
        echo "false";
      }

    }

  	elseif ($token == "view") {
      $limit = 15;
      if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
      $start_from = ($page-1) * $limit;  

  		$staff_data = $staff_cntrl->staffInfo($start_from,$limit);
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($staff_data != false){
  			if(mysqli_num_rows($staff_data)>0)
  			{
  				while($fetch_staff = mysqli_fetch_array($staff_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td><b><font color='red'>";
  				$table .= $fetch_staff['id'];
  				$table .= "</font></b></td>";
  				$table .= "<td><b>";
  				$table .= $fetch_staff['fullname'];
  				$table .= "</b></td>";
  				$table .= "<td>";
  				$table .= $fetch_staff['contact1'].";<br>".$fetch_staff['contact2'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_staff['email'];
  				$table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_staff['desg'];
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_staff['company']."</b>#".$fetch_staff['com_id'];
          $table .= "</td>";
  				$table .= "<td><b>";
  				$table .= $fetch_staff['building']."</b>#".$fetch_staff['buil_id'];
  				$table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_staff['location']."</b>#".$fetch_staff['loc_id'];
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_staff['dept']."</b>#".$fetch_staff['dept_id'];
          $table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_staff['status'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= ($fetch_staff['updated_at'] == "" ? $fetch_staff['created_at'] : $fetch_staff['updated_at']);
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
    elseif ($token == "srchview") {
     
      
      $staff_data = $staff_cntrl->srchStaff($_REQUEST['srcvalue']);
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $table = "";
      if($staff_data != false){
        if(mysqli_num_rows($staff_data)>0)
        {
          while($fetch_staff = mysqli_fetch_array($staff_data,MYSQLI_ASSOC)){
          $table .= "<tr style='text-align: center;'>";
          $table .= "<td><b><font color='red'>";
          $table .= $fetch_staff['id'];
          $table .= "</font></b></td>";
          $table .= "<td><b>";
          $table .= $fetch_staff['fullname'];
          $table .= "</b></td>";
          $table .= "<td>";
          $table .= $fetch_staff['contact1'].";<br>".$fetch_staff['contact2'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_staff['email'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_staff['desg'];
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_staff['company']."</b>#".$fetch_staff['com_id'];
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_staff['building']."</b>#".$fetch_staff['buil_id'];
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_staff['location']."</b>#".$fetch_staff['loc_id'];
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_staff['dept']."</b>#".$fetch_staff['dept_id'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_staff['status'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= ($fetch_staff['updated_at'] == "" ? $fetch_staff['created_at'] : $fetch_staff['updated_at']);
          $table .= "</td><td  style='text-align: right;'>";
          $table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
                  <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
    // onclick="return onEdit(this)";
          }
        }
      }
    
    // $table .= "</tbody></table>";

    // $script = "<script> $(document).ready( function () {
  //                $('#bootstrap-table').bdt({
    //                  showEntriesPerPageField: 1,
    //            showSearchForm: 1,
    //                });
    //            });</script>";
    echo $table;
    }
  	elseif($token == "showBuilding"){
      $locaiton_id=$_POST["locaiton_id"];
      $locaiton_id = mysqli_real_escape_string($staff_cntrl->db->connect() , $locaiton_id);

  		$build_data = $staff_cntrl->allBuilding($locaiton_id);
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$option = "";
  		if($build_data != false){
        $option .= "<option value='null'>Select Building</option>";
  			if(mysqli_num_rows($build_data)>0)
  			{
  				
  				while($fetch_build = mysqli_fetch_array($build_data,MYSQLI_ASSOC)){
  					$option .= "<option value='";
  					$option .= $fetch_build['id'];
  					$option .= "'>";
  					$option .= $fetch_build['building'];
  					$option .= "</option>";
  				
  				}
  			}
  		}
  		echo $option;
  	}
    elseif($token == "showLocation"){

      $loc_data = $staff_cntrl->allLocation();
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $option = "";
      if($loc_data != false){
        $option .= "<option value='null'>Select Location</option>";
        if(mysqli_num_rows($loc_data)>0)
        {
          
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
    elseif($token == "f_building"){

      $building_id=$_POST["building_id"];
      $building_id = mysqli_real_escape_string($staff_cntrl->db->connect() , $building_id);

      $loc_country_data = $staff_cntrl->fillLoc_Conuntry($building_id);
      $value = "";
      if($loc_country_data != false){
        if(mysqli_num_rows($loc_country_data)>0)
      {
        while($fetch_data = mysqli_fetch_array($loc_country_data,MYSQLI_ASSOC)){
          $option = $fetch_data['loc_id'].";".$fetch_data['location'].";".$fetch_data['country_id'].";".$fetch_data['country'];
        
        }
      }
      }
      echo $option;
    }
    elseif($token == "f_location"){

      $locaiton_id=$_POST["locaiton_id"];
      $locaiton_id = mysqli_real_escape_string($staff_cntrl->db->connect() , $locaiton_id);

      $country_data = $staff_cntrl->fillBuild_Conuntry($locaiton_id);
      $value = "";
      if($country_data != false){
        if(mysqli_num_rows($country_data)>0)
      {
        while($fetch_data = mysqli_fetch_array($country_data,MYSQLI_ASSOC)){
          $option = $fetch_data['country_id'].";".$fetch_data['country'];
        
        }
      }
      }
      echo $option;
    }
  	elseif($token == "showdept"){

  		$dept_data = $staff_cntrl->allDept();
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
    elseif($token == "showCompany"){

      $comp_data = $staff_cntrl->allCompany();
     
      $option = "";
      if($comp_data != false){
        if(mysqli_num_rows($comp_data)>0)
      {
        $option .= "<option value='null'>Select Company</option>";
        while($fetch_comp = mysqli_fetch_array($comp_data,MYSQLI_ASSOC)){
          $option .= "<option value='";
          $option .= $fetch_comp['id'];
          $option .= "'>";
          $option .= $fetch_comp['company'];
          $option .= "</option>";
        
        }
      }
      }
      echo $option;
    }
    elseif($token == "f_company"){

      $company_id=$_POST["company_id"];
      $company_id = mysqli_real_escape_string($staff_cntrl->db->connect() , $company_id);

      $group_data = $staff_cntrl->fill_group($company_id);
      $value = "";
      if($group_data != false){
        if(mysqli_num_rows($group_data)>0)
      {
        while($fetch_data = mysqli_fetch_array($group_data,MYSQLI_ASSOC)){
          $option = $fetch_data['group_id'].";".$fetch_data['group'];
        
        }
      }
      }
      echo $option;
    }
    
  	else{
  		return false;
  	}
?>

