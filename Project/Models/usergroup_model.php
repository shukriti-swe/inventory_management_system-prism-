<?php

	require_once( '../Controllers/usergroup_controller.php' );
	// $token=$_POST["token"];
  	$usrgrp_cntrl = new userGroup_controller();
  	if(isset($_REQUEST["token"]))
  		$token = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $_REQUEST["token"]);
  	// echo $token;


  	

    if($token == "getadmins"){
      
      $adminid=$_POST["adminid"];
      $adminid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $adminid);

      $sadmin_ids = $usrgrp_cntrl->getAllAdmin($adminid);
     
      $ids = array();
      if($sadmin_ids != false){
          if(mysqli_num_rows($sadmin_ids)>0)
          {
            while($fetch_id = mysqli_fetch_array($sadmin_ids,MYSQLI_ASSOC)){
               $ids[] = $fetch_id['staff_id'];

            }
          }
      }
      echo json_encode($ids);

    }


    else if($token == "getadmin"){

      $adminid=$_POST["adminid"];
      $location=$_POST["location"];
      $company=$_POST["company"];
      $dept=$_POST["dept"];

      $adminid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $adminid);
      $location = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $location);
      $company = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $company);
      $dept = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $dept);

      $sadmin_ids = $usrgrp_cntrl->getAllSAdmin($adminid, $company, $location, $dept);
     
      $ids = array();
      if($sadmin_ids != false){
          if(mysqli_num_rows($sadmin_ids)>0)
          {
            while($fetch_id = mysqli_fetch_array($sadmin_ids,MYSQLI_ASSOC)){
               $ids[] = $fetch_id['staff_id'];

            }
          }
      }
      echo json_encode($ids);

    }

  	else if($token == "getmemberSugg"){

      $headid=$_POST["headid"];
  		$mhead=$_POST["mhead"];
  		$company=$_POST["company"];
  		$locaiton=$_POST["locaiton"];
  		$dept=$_POST["dept"];
  		$data=$_POST["data"];

      $headid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $headid);
  		$mhead = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $mhead);
  		$company = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $company);
  		$locaiton = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $locaiton);
  		$dept = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $dept);
  		$data = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $data);

      $member_ids = $usrgrp_cntrl->getMemberSugg( $headid, $mhead, $company, $locaiton, (int)$dept, $data);


     
     // 	$ids = array();
	    // if($member_ids != false){
	    //     if(mysqli_num_rows($member_ids)>0)
	    //     {
		   //      while($fetch_id = mysqli_fetch_array($member_ids,MYSQLI_ASSOC)){
		   //         $ids[] = $fetch_id['staff_id'];

		   //      }
	    //     }
	    // }
       // echo json_encode($ids);
        echo json_encode($member_ids);
  	}

  	else if ($token == "getmembers") {
        $headid=$_POST["headid"];
        $mhead=$_POST["mhead"];
    		$company=$_POST["company"];
    		$locaiton=$_POST["locaiton"];
    		$dept=$_POST["dept"];

    		$headid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $headid);
        $mhead = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $mhead);
    		$company = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $company);
    		$locaiton = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $locaiton);
    		$dept = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $dept);

        // $member_ids = $usrgrp_cntrl->getALlMember($headid, $mhead, $company, $locaiton, $dept);
      	
  		  // $table = "";
        $table = $usrgrp_cntrl->getALlMember($headid, $mhead, $company, $locaiton, $dept);
        

  		  // if($member_ids != false){
    		// 	if(mysqli_num_rows($member_ids)>0)
    		// 	{
    		// 		$rowCount = 1;
      //       // print_r(mysqli_fetch_array($admin_data,MYSQLI_ASSOC)
    		// 		while($fetch_data = mysqli_fetch_array($member_ids,MYSQLI_ASSOC)){
    		// 			// print_r($fetch_data);
      //   				$table .= "<tr style='text-align: center;' id='rowCount".$fetch_data['staff_id']."'>";
      //   				$table .= "<td id='id'><b>";
      //   				$table .= $fetch_data['staff_id'];
      //   				$table .= "</b></td>";
      //   				$table .= "<td id='namee'>";
      //   				$table .= $fetch_data['name'];
      //   				$table .= "</td>";
  	   //          $table .= "<td id='type'>";
  	   //          $table .= $fetch_data['type'];
  	   //          $table .= "</td>";
  	   //          // $table .= "<td id='company'><b>";
  	   //          // $table .= $fetch_data['company']."<b><br>#".$fetch_data['compid'];
  	   //          // $table .= "</td>";
  	   //          // $table .= "<td id='dept'><b>";
  	   //          // $table .= $fetch_data['dept']."<b><br>#".$fetch_data['deptid'];
  	   //          // $table .= "</td>";
  	   //          // $table .= "<td id='location'><b>";
  	   //          // $table .= $fetch_data['location']."<b><br>#".$fetch_data['locid'];
  	   //          // $table .= "</td>";
      //           $table .= "<td id='button' style='text-align: center;'>";
      //   				$table .= '<a href="javascript:void(0);" onclick="removeRow('.$fetch_data['staff_id'].');"><i class="material-icons">delete_forever</i></a></td></tr>';

      //   				$rowCount++;
    		// 		}
    				
    				
    		// 	}
  		  // }

		  echo $table;
  	}

  	elseif($token == "indadmin"){
      $id = $_POST["id"];

      $id = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $id);

      $staffinfo = $usrgrp_cntrl->getAdminInfo($id);
     
      $admininfo = "";
      if($staffinfo != false){
  		if(mysqli_num_rows($staffinfo)>0)
  		{
  		    if($fetch_staffinfo = mysqli_fetch_array($staffinfo,MYSQLI_ASSOC)){
  		       $admininfo = $fetch_staffinfo['staff_id'].";".$fetch_staffinfo['name'].";".$fetch_staffinfo['type'].";".$fetch_staffinfo['company'].";".$fetch_staffinfo['dept'].";".$fetch_staffinfo['location'].";".$fetch_staffinfo['comid'].
  		       		";".$fetch_staffinfo['locid'].";".$fetch_staffinfo['deptid']."";

  		    }
  		}
      }	
       echo $admininfo;
    }

    elseif($token == "indadminU"){
      $id = $_POST["id"];

      $id = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $id);

      $staffinfo = $usrgrp_cntrl->getAdminInfo($id);
     
      $table = "";
      if($staffinfo != false){
  		if(mysqli_num_rows($staffinfo)>0)
  		{
  		    if($fetch_data = mysqli_fetch_array($staffinfo,MYSQLI_ASSOC)){


  		    	$table .= "<tr style='text-align: center;' id='rowCount".$fetch_data['staff_id']."'>";
    				$table .= "<td id='id'><b>";
    				$table .= $fetch_data['staff_id'];
    				$table .= "</b></td>";
    				$table .= "<td id='namee'>";
    				$table .= $fetch_data['name'];
    				$table .= "</td>";
            $table .= "<td id='type'>";
            $table .= $fetch_data['type'];
            $table .= "</td>";
            $table .= "<td id='company'><b>";
            $table .= $fetch_data['company']."<b><br>#".$fetch_data['comid'];
            $table .= "</td>";
            $table .= "<td id='dept'><b>";
            $table .= $fetch_data['dept']."<b><br>#".$fetch_data['deptid'];
            $table .= "</td>";
            $table .= "<td id='location'><b>";
            $table .= $fetch_data['location']."<b><br>#".$fetch_data['locid'];
            $table .= "</td>";
            $table .= "<td id='button' style='text-align: center;'>";
    				$table .= '<a href="javascript:void(0);" onclick="removeRow('.$fetch_data['staff_id'].');"><i class="fa fa-trash"></i></a></td></tr>';

  		       // $admininfo = $fetch_staffinfo['staff_id'].";".$fetch_staffinfo['name'].";".$fetch_staffinfo['type'].";".$fetch_staffinfo['company'].";".$fetch_staffinfo['dept'].";".$fetch_staffinfo['location'].";".$fetch_staffinfo['comid'].
  		       		// ";".$fetch_staffinfo['locid'].";".$fetch_staffinfo['deptid']."";

  		    }
  		}
      }	
       echo $table;
    }

  	else if($token == "insert"){

      $groupname=$_POST["groupname"];
      $headid=$_POST["headid"];
      $headname=$_POST["headname"];
      $admintype=$_POST["admintype"];
      $company=$_POST["company"];
      $lcoation=$_POST["lcoation"];
      $dept=$_POST["dept"];
      $status=$_POST["status"];
      $userid=$_POST["userid"];

      $groupname = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $groupname);
      $headid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $headid);
      $headname = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $headname);
      $admintype = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $admintype);
      $company = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $company);
      $lcoation = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $lcoation);
      $dept = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $dept);
      $status = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $status);
      $userid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $userid);

      $response = $usrgrp_cntrl->insertGroupInfo($groupname, $headid, $headname, $admintype, $company, $lcoation, $dept, $status, $userid);
      if($response != false){
        echo $response;
      }else{
        echo "false";
      }
      
    }
    else if($token == "insertS"){

      $mainGroupID=$_POST["mainGroupID"];
      $groupname=$_POST["groupname"];
      $headid=$_POST["headid"];
      $headname=$_POST["headname"];
      $members=$_POST["members"];
      $status=$_POST["status"];
      $userid=$_POST["userid"];
      $issuport=$_POST["issuport"];

      $mainGroupID = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $mainGroupID);
      $groupname = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $groupname);
      $headid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $headid);
      $headname = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $headname);
      $members = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $members);
      $status = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $status);
      $userid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $userid);
      $issuport = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $issuport);

      $response = $usrgrp_cntrl->insertSubGroup($mainGroupID, $groupname, $headid, $headname, $members, $status, $userid, $issuport);
      if($response != false){
        echo "true";
      }else{
        echo "false";
      }
      
    }

  	elseif ($token == "update") {

      $groupid=$_POST["groupid"];
      $groupname=$_POST["groupname"];
      $headid=$_POST["headid"];
      $headname=$_POST["headname"];
      $admintype=$_POST["admintype"];
      $company=$_POST["company"];
      $lcoation=$_POST["lcoation"];
      $dept=$_POST["dept"];
      // $members=$_POST["members"];
      $status=$_POST["status"];
      $userid=$_POST["userid"];

      $groupid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $groupid);
      $groupname = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $groupname);
      $headid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $headid);
      $headname = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $headname);
      $admintype = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $admintype);
      $company = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $company);
      $lcoation = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $lcoation);
      $dept = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $dept);
      // $members = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $members);
      $status = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $status);
      $userid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $userid);
    
      if($usrgrp_cntrl->updateGroupInfo($groupid, $groupname, $headid, $headname, $admintype, $company, $lcoation, $dept, $userid, $status)){
        echo "true";
      }else{
        echo "false";
      }
    }

    elseif ($token == "updateS") {

      $groupid=$_POST["groupid"];
      $groupname=$_POST["groupname"];
      $headid=$_POST["headid"];
      $headname=$_POST["headname"];
      $members=$_POST["members"];
      $status=$_POST["status"];
      $userid=$_POST["userid"];
      $mastergrp=$_POST["mastergrp"];
      $issuport=$_POST["issuport"];

      $groupid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $groupid);
      $groupname = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $groupname);
      $headid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $headid);
      $headname = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $headname);
      $members = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $members);
      $status = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $status);
      $userid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $userid);
      $mastergrp = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $mastergrp);
      $issuport = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $issuport);

      $response = $usrgrp_cntrl->updateSubGroup($groupid,$groupname, $headid, $headname, $members, $status, $userid, $masterGrp, $issupport);
      if($response != false){
        echo $response;
      }else{
        echo "false";
      }
    }

  	elseif ($token == "delete") {
  		$grpid=$_POST["grpid"];
      $tkn=$_POST["tkn"];
      $grpid = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $grpid);
	  	$tkn = mysqli_real_escape_string($usrgrp_cntrl->db->connect() , $tkn);

  		$delete_data = $usrgrp_cntrl->deleteGroup($grpid, $tkn);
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

  		$group_data = $usrgrp_cntrl->groupInfo($adm_id,$start_from,$limit);
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";

  		if($group_data != false){
  			if(mysqli_num_rows($group_data)>0)
  			{
          // print_r(mysqli_fetch_array($admin_data,MYSQLI_ASSOC)
  				while($fetch_data = mysqli_fetch_array($group_data,MYSQLI_ASSOC)){
      				$table .= "<tr style='text-align: center;'>";
      				$table .= "<td>";
      				$table .= $fetch_data['id'];
      				$table .= "</td>";
      				$table .= "<td>";
      				$table .= $fetch_data['groupname'];
      				$table .= "</td>";
		          $table .= "<td >";
		          $table .= "<b>".$fetch_data['headname']."</b><br>#".$fetch_data['headid']."<br>#".$fetch_data['admintype'];
		          $table .= "</td>";
		          $table .= "<td><b>";
		          $table .= $fetch_data['comp']."<b><br>#".$fetch_data['company'];
		          $table .= "</td>";
		          $table .= "<td><b>";
		          $table .= $fetch_data['dept']."<b><br>#".$fetch_data['department'];
		          $table .= "</td>";
      				$table .= "</td>";
		          $table .= "<td><b>";
		          $table .= $fetch_data['loc']."<b><br>#".$fetch_data['location'];
		          $table .= "</td>";
      				$table .= "<td style='text-align:left'>";
              if($fetch_data['members'] != ""){
                $json_val = json_decode($fetch_data['members'], true);
                foreach ($json_val as $person_name => $person_a) {
                  $table .= "<b>".$person_a['n']."</b>(".$person_a['i'].")<br>";
                }
              }
              $table .= "";
      				
      				$table .= "</td>";
      				$table .= "<td>";
      				$table .= $fetch_data['status'];
      				$table .= "</td>";
      				$table .= "<td>";
      				$table .= ($fetch_data['updated_at'] == "" ? $fetch_data['created_at'] : $fetch_data['updated_at']);
      				$table .= "</td>";
	            $table .= "<td  style='text-align: right;'>";
      				// $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
      				// 		    <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button></td></tr>";
              $table .= "<button type='button' class='details' id='opnGrpModalUD' title='View Group Details'  style='margin-left:5px; width: 120px; height: 35px; font-size:14px; ' ><i class='fa fa-eye' style='color: black' aria-hidden='true'> <b style=' font-family:arial; font-size:14px'>View <br>Details</b></i></button>
                      <button type='button' class='addS' id='opnGrpModal' title='Add Sub Group' style='margin-left:5px; width: 120px; height: 35px;'><i class='fa fa-plus' style='color: green;' aria-hidden='true'> <b style=' font-family:arial; font-size:14px'>Add <br> Sub-Group</b></i></button></td></tr>";
  				}
  			}
  		}

		  echo $table;
  	}

    elseif ($token == "sviewcnt") {
        $adm_id=$_REQUEST["adm_id"];
        $mastergrp=$_REQUEST["mastergrp"];
        $totalSRow = $usrgrp_cntrl->SubgroupCount($admin_id, $mastergrp);

        return $totalSRow;

    }
    elseif ($token == "sview") {

      $limit = 15;
      if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
      $start_from = ($page-1) * $limit;  

      $adm_id=$_REQUEST["adm_id"];
      $mastergrp=$_REQUEST["mastergrp"];

      $group_data = $usrgrp_cntrl->SubgroupInfo($adm_id,$start_from,$limit, $mastergrp);
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $table = "";

      if($group_data != false){
        if(mysqli_num_rows($group_data)>0)
        {
          // print_r(mysqli_fetch_array($admin_data,MYSQLI_ASSOC)
          while($fetch_sdata = mysqli_fetch_array($group_data,MYSQLI_ASSOC)){
              $table .= "<tr style='text-align: center;'>";
              $table .= "<td>";
              $table .= $fetch_sdata['teamid'];
              $table .= "</td>";
              $table .= "<td>";
              $table .= $fetch_sdata['teamname'];
              $table .= "</td>";
              $table .= "<td >";
              $table .= "<b>".$fetch_sdata['headname']."</b><br>#".$fetch_sdata['headid'];
              $table .= "</td>";
              $table .= "<td style='text-align:left'>";
              $json_val = json_decode($fetch_sdata['participants'], true);
              foreach ($json_val as $person_name => $person_a) {
                $table .= "<b>".$person_a['n']."</b>(".$person_a['i'].")<br>";
              }
              $table .= "</td>";
              $table .= "<td>";
              $table .= $fetch_sdata['status'];
              $table .= "</td>";
              $table .= "<td>";
              $table .= ($fetch_sdata['updated_at'] == "" ? $fetch_sdata['created_at'] : $fetch_sdata['updated_at']);
              $table .= "</td>";
                  // $table .= "<td><b>";
                  // $table .= $fetch_data['added_by_id'];
                  // $table .= "</b></td>";
              $table .= "<td  style='text-align: right;'>";
              $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
                     <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
            
          }
        }
      }

      echo $table;
    }

	elseif ($token == "srchview") {
	     
		$adm_id=$_REQUEST["adm_id"];
		$src_id=$_REQUEST["src_id"];

		$group_data = $usrgrp_cntrl->srcGroup($adm_id, $src_id);
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";

  		if($group_data != false){
  			if(mysqli_num_rows($group_data)>0)
  			{
          // print_r(mysqli_fetch_array($admin_data,MYSQLI_ASSOC)
  				while($fetch_data = mysqli_fetch_array($group_data,MYSQLI_ASSOC)){
      				$table .= "<tr style='text-align: center;'>";
      				$table .= "<td>";
      				$table .= $fetch_data['id'];
      				$table .= "</td>";
      				$table .= "<td><b>";
      				$table .= $fetch_data['groupname'];
      				$table .= "</b></td>";
		            $table .= "<td>";
		            $table .= "<b>".$fetch_data['headname']."</b><br>#".$fetch_data['headid'];
		            $table .= "</td>";
		            $table .= "<td><b>";
		            $table .= $fetch_data['comp']."<b><br>#".$fetch_data['company'];
		            $table .= "</td>";
		            $table .= "<td><b>";
		            $table .= $fetch_data['department']."<b><br>#".$fetch_data['dept'];
		            $table .= "</td>";
      				$table .= "</td>";
		            $table .= "<td><b>";
		            $table .= $fetch_data['location']."<b><br>#".$fetch_data['loc'];
		            $table .= "</td>";
      				$table .= "<td style='text-align:left'>";
      				$json_val = json_decode($fetch_data['members'], true);
  					foreach ($json_val as $person_name => $person_a) {
					    $table .= "<b>".$person_a['n']."</b>(".$person_a['i'].")<br>";
					}
      				$table .= "</td>";
      				$table .= "<td>";
      				$table .= $fetch_data['status'];
      				$table .= "</td>";
      				$table .= "<td>";
      				$table .= ($fetch_data['updated_at'] == "" ? $fetch_data['created_at'] : $fetch_data['updated_at']);
      				$table .= "</td>";
	              	// $table .= "<td><b>";
	              	// $table .= $fetch_data['added_by_id'];
	              	// $table .= "</b></td>";
	              	$table .= "<td  style='text-align: right;'>";
      				$table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
      						    <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
  				}
  			}
  		}

		echo $table;
	}
  	
    

  	else{
  		return false;
  	}
?>

