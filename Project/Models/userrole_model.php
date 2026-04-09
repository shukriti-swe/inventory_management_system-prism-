<?php

	require_once( '../Controllers/userrole_controller.php' );
	// $token=$_POST["token"];
  	$role_cntrl = new userrole_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($role_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;

  	if($token == "insert"){
  		$menuid=$_POST["menuid"];
  		$userid=$_POST["userid"];
  		$is_create=$_POST["is_create"];
        $is_read = $_POST["is_read"];
        $is_update = $_POST["is_update"];
  		$is_delete=$_POST["is_delete"];
  		$added_by_id = $_POST["added_by_id"];

		$menuid = mysqli_real_escape_string($role_cntrl->db->connect() , $menuid);
	  	$userid = mysqli_real_escape_string($role_cntrl->db->connect() , $userid);
	  	$is_create = mysqli_real_escape_string($role_cntrl->db->connect() , $is_create);
        $is_read = mysqli_real_escape_string($role_cntrl->db->connect() , $is_read);
        $is_update = mysqli_real_escape_string($role_cntrl->db->connect() , $is_update);
	  	$is_delete = mysqli_real_escape_string($role_cntrl->db->connect() , $is_delete);
	  	$added_by_id = mysqli_real_escape_string($role_cntrl->db->connect() , $added_by_id);

  		if($role_cntrl->insertPerm($menuid, $userid, $is_create, $is_read, $is_update, $is_delete, $added_by_id)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
  		$menuid=$_POST["menuid"];
  		$userid=$_POST["userid"];
  		$is_create=$_POST["is_create"];
        $is_read = $_POST["is_read"];
        $is_update = $_POST["is_update"];
  		$is_delete=$_POST["is_delete"];
  		$added_by_id = $_POST["added_by_id"];

		$menuid = mysqli_real_escape_string($role_cntrl->db->connect() , $menuid);
	  	$userid = mysqli_real_escape_string($role_cntrl->db->connect() , $userid);
	  	$is_create = mysqli_real_escape_string($role_cntrl->db->connect() , $is_create);
        $is_read = mysqli_real_escape_string($role_cntrl->db->connect() , $is_read);
        $is_update = mysqli_real_escape_string($role_cntrl->db->connect() , $is_update);
	  	$is_delete = mysqli_real_escape_string($role_cntrl->db->connect() , $is_delete);
	  	$added_by_id = mysqli_real_escape_string($role_cntrl->db->connect() , $added_by_id);

  		if($role_cntrl->updatePermission($menuid, $userid, $is_create, $is_read, $is_update, $is_delete, $added_by_id)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$id=$_POST["id"];
	  	$id = mysqli_real_escape_string($role_cntrl->db->connect() , $id);

  		$delete_data = $role_cntrl->deleteCategory($id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {
  		$userid=$_POST["userid"];
  		$userid = mysqli_real_escape_string($role_cntrl->db->connect() , $userid);
  		$perm_data = $role_cntrl->permInfo($userid);
  		$data = array();

  		if($perm_data != false){
  			if(mysqli_num_rows($perm_data)>0)
			{
				while($fetch_perm = mysqli_fetch_array($perm_data,MYSQLI_ASSOC)){
					$data[] = $fetch_perm;
				}
			}
  		}
		
		echo json_encode($data);

  	}
  	elseif($token == "showMenu"){

      $menudata = $role_cntrl->showMenu();
      $value = "";
      if($menudata != false){
        if(mysqli_num_rows($menudata)>0)
      	{
      		return $menudata;
	        // while($fetch_menu = mysqli_fetch_array($menudata,MYSQLI_ASSOC)){
	        //   $value = $fetch_menu['id'].";".$fetch_menu['title'];
        
        	// }
      	}
      }
      // echo $value;
    }

    elseif($token == "showstfid"){
      $data = $_POST["data"];

      $data = mysqli_real_escape_string($role_cntrl->db->connect() , $data);

      $stff_ids = $role_cntrl->allAdmin($data);
     
      $ids = array();
      if($stff_ids != false){
        if(mysqli_num_rows($stff_ids)>0)
        {
          while($fetch_id = mysqli_fetch_array($stff_ids,MYSQLI_ASSOC)){
            $ids[] = $fetch_id['staff_id'];

          
          }
        }
      }
      echo json_encode($ids);
    }
    
    elseif($token == "indstaff"){
      $id = $_POST["id"];

      $id = mysqli_real_escape_string($role_cntrl->db->connect() , $id);

      $staffinfo = $role_cntrl->indAdmin($id);
     
      $nameloc = "";
      if($staffinfo != false){
        if(mysqli_num_rows($staffinfo)>0)
        {
          if($fetch_staffinfo = mysqli_fetch_array($staffinfo,MYSQLI_ASSOC)){
            $nameloc = $fetch_staffinfo['staff_id'].";".$fetch_staffinfo['name'].";".$fetch_staffinfo['type']."";

          }
        }
      }
       echo $nameloc;
    }
    elseif ($token == "view1") {
	
  		$adm_id=$_POST["adm_id"];

  		$admin_data = $role_cntrl->adminInfo($adm_id);
  		$data = array();

  		$table = "";
  		if($admin_data != false){
  			if(mysqli_num_rows($admin_data)>0)
  			{
  				while($fetch_admin = mysqli_fetch_array($admin_data,MYSQLI_ASSOC)){
					$data[] = $fetch_admin['staff_id'];
				}
  				
  			}
  		}
  		echo json_encode($data);
		
	
  	}


  	else{
  		return false;
  	}



?>

