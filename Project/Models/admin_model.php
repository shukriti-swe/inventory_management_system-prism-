<?php

	require_once( '../Controllers/admin_controller.php' );
	// $token=$_POST["token"];
  	$adm_cntrl = new admin_controller();
  	if(isset($_REQUEST["token"]))
  		$token = mysqli_real_escape_string($adm_cntrl->db->connect() , $_REQUEST["token"]);
  	// echo $token;


  	if($token == "insert"){
  		$id=$_POST["id"];
  		$name=$_POST["name"];
      $hrms=$_POST["hrms"];
  		$password=$_POST["password"];
  		$type=$_POST["type"];
  		$status=$_POST["status"];
  		$userid=$_POST["userid"];

		  $id = mysqli_real_escape_string($adm_cntrl->db->connect() , $id);
	  	$name = mysqli_real_escape_string($adm_cntrl->db->connect() , $name);
      $hrms = mysqli_real_escape_string($adm_cntrl->db->connect() , $hrms);
	  	$password = mysqli_real_escape_string($adm_cntrl->db->connect() , $password);
	  	$type = mysqli_real_escape_string($adm_cntrl->db->connect() , $type);
	  	$status = mysqli_real_escape_string($adm_cntrl->db->connect() , $status);
	  	$userid = mysqli_real_escape_string($adm_cntrl->db->connect() , $userid);
      if($adm_cntrl->insertAdmin($id, $name, $hrms, $password, $type, $status, $userid)){
          echo "true";
        }else{
          echo "false";
        }
	  	// if($adm_cntrl->isExisted($id)){
	  		
	  	// }else{
	  	// 	echo "exits";
	  	// }
  		
  	}

  	elseif ($token == "update") {
		
      $id=$_POST["id"];
  		$type=$_POST["type"];
  		$status=$_POST["status"];
  		$userid=$_POST["userid"];

		  $id = mysqli_real_escape_string($adm_cntrl->db->connect() , $id);
	  	$type = mysqli_real_escape_string($adm_cntrl->db->connect() , $type);
	  	$status = mysqli_real_escape_string($adm_cntrl->db->connect() , $status);
	  	$userid = mysqli_real_escape_string($adm_cntrl->db->connect() , $userid);

		
  		if($adm_cntrl->updateAdmin($id, $type, $status, $userid)){
  			echo "true";
  		}else{
  			echo "false";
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
      $limit = 15;
      if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
      $start_from = ($page-1) * $limit;  

  		$adm_id=$_REQUEST["adm_id"];

  		$admin_data = $adm_cntrl->adminInfo($adm_id,$start_from,$limit);
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";

  		if($admin_data != false){
  			if(mysqli_num_rows($admin_data)>0)
  			{
          // print_r(mysqli_fetch_array($admin_data,MYSQLI_ASSOC)
  				while($fetch_admin = mysqli_fetch_array($admin_data,MYSQLI_ASSOC)){

  					// echo "<br>".$fetch_admin['id']."-->".$fetch_admin['username'];
            if($fetch_admin['staff_id'] != "209567"){
      				$table .= "<tr style='text-align: center;'>";
      				$table .= "<td>";
      				$table .= $fetch_admin['staff_id'];
      				$table .= "</td>";
      				$table .= "<td><b>";
      				$table .= $fetch_admin['name'];
      				$table .= "</b></td>";
              $table .= "<td>";
              $table .= $fetch_admin['hrmslogin'];
              $table .= "</td>";
      				$table .= "<td>";
      				$table .= $fetch_admin['type'];
      				$table .= "</td>";
      				$table .= "<td>";
      				$table .= $fetch_admin['status'];
      				$table .= "</td>";
      				$table .= "<td>";
      				$table .= ($fetch_admin['updated_at'] == "" ? $fetch_admin['created_at'] : $fetch_admin['updated_at']);
      				$table .= "</td>";
              $table .= "<td><b>";
              $table .= $fetch_admin['added_by_id'];
              $table .= "</b></td>";
              $table .= "<td  style='text-align: right;'>";
      				$table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
      						    <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
            }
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
     
      $adm_id=$_REQUEST["adm_id"];
      $src_id=$_REQUEST["src_id"];

      $admin_data = $adm_cntrl->srcAdmin($adm_id,$src_id);
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $table = "";

      if($admin_data != false){
        if(mysqli_num_rows($admin_data)>0)
        {
          // print_r(mysqli_fetch_array($admin_data,MYSQLI_ASSOC)
          while($fetch_admin = mysqli_fetch_array($admin_data,MYSQLI_ASSOC)){

            // echo "<br>".$fetch_admin['id']."-->".$fetch_admin['username'];
            if($fetch_admin['staff_id'] != "209567"){
              $table .= "<tr style='text-align: center;'>";
              $table .= "<td>";
              $table .= $fetch_admin['staff_id'];
              $table .= "</td>";
              $table .= "<td><b>";
              $table .= $fetch_admin['name'];
              $table .= "</b></td>";
              $table .= "<td>";
              $table .= $fetch_admin['hrmslogin'];
              $table .= "</td>";
              $table .= "<td>";
              $table .= $fetch_admin['type'];
              $table .= "</td>";
              $table .= "<td>";
              $table .= $fetch_admin['status'];
              $table .= "</td>";
              $table .= "<td>";
              $table .= ($fetch_admin['updated_at'] == "" ? $fetch_admin['created_at'] : $fetch_admin['updated_at']);
              $table .= "</td>";
              $table .= "<td><b>";
              $table .= $fetch_admin['added_by_id'];
              $table .= "</b></td>";
              $table .= "<td  style='text-align: right;'>";
              $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
                      <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
            }
          }
        }
      }

      echo $table;
    }
  	
  	elseif($token == "showstfid"){
      $data = $_POST["data"];

      $data = mysqli_real_escape_string($adm_cntrl->db->connect() , $data);

      $stff_ids = $adm_cntrl->allStaff($data);
     
      $ids = array();
      if($stff_ids != false){
        if(mysqli_num_rows($stff_ids)>0)
        {
          while($fetch_id = mysqli_fetch_array($stff_ids,MYSQLI_ASSOC)){
            $ids[] = $fetch_id['id'];

          }
        }
      }
       echo json_encode($ids);
    }
    
    elseif($token == "indstaff"){
      $id = $_POST["id"];

      $id = mysqli_real_escape_string($adm_cntrl->db->connect() , $id);

      $staffinfo = $adm_cntrl->indstaff($id);
     
      $nameloc = "";
      if($staffinfo != false){
        if(mysqli_num_rows($staffinfo)>0)
        {
          if($fetch_staffinfo = mysqli_fetch_array($staffinfo,MYSQLI_ASSOC)){
            $nameloc = $fetch_staffinfo['fullname'].";".$fetch_staffinfo['location'].";";

          }
        }
      }
       echo $nameloc;
    }

  	else{
  		return false;
  	}
?>

