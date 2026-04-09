<?php

  require_once( '../Controllers/dashboard_controller.php' );
  // $token=$_POST["token"];
    $dash_cntrl = new dashboard_controller();

    if(isset($_REQUEST["token"]))

      $token = mysqli_real_escape_string($dash_cntrl->db->connect() , $_REQUEST["token"]);
    // echo $token;

    if($token == "getinfo"){
      $pdt_code=$_POST["pdt_code"];
      $get = $dash_cntrl->getAssignedInfo($pdt_code);
      if($get != false){
        if(mysqli_num_rows($get)>0){

          $fetch = mysqli_fetch_array($get,MYSQLI_ASSOC);
          // echo $fetch_country['id'].$fetch_country['country'];
          echo $fetch['staff_id'];

        }
      }
      
    } 

    elseif ($token == "countProduct") {

        $totalPDT = $dash_cntrl->countAllpdt();
        if($totalPDT > 0){
          echo $totalPDT;
        }
        else{
          echo $totalPDT;
        }
    }

    elseif ($token == "countAProduct") {

        $assignPDT = $dash_cntrl->countAssignpdt();
        if($assignPDT > 0){
          echo $assignPDT;
        }
        else{
          echo $assignPDT;
        }
    }

    elseif ($token == "countNProduct") {

    	$totalPDT = $dash_cntrl->countAllpdt();
    	$assignPDT = $dash_cntrl->countAssignpdt();

        $noAssignPDT = $totalPDT - $assignPDT;
        echo $noAssignPDT;
    }

    elseif ($token == "countOpndata") {
        $user=$_POST["user"];
        $user = mysqli_real_escape_string($dash_cntrl->db->connect() ,$user);
        $countrow = $dash_cntrl->countOpenTicket($user);
        
         echo $countrow;
    }

    elseif ($token == "countSolvedata") {
        $user=$_POST["user"];
        $user = mysqli_real_escape_string($dash_cntrl->db->connect() ,$user);
        $countrow = $dash_cntrl->countSolvingTicket($user);
        if($countrow > 0){
          echo $countrow;
        }
        else{
          echo $countrow;
        }
    }
    elseif ($token == "countPendingData") {
        $user=$_POST["user"];
        $user = mysqli_real_escape_string($dash_cntrl->db->connect() ,$user);
        $countrow = $dash_cntrl->countPendingTicket($user);
        $countrow1 = $dash_cntrl->countForwardTicket($user);
         
        echo $countrow+$countrow1;

    }
    elseif ($token == "countForwardData") {
        $user=$_POST["user"];
        $user = mysqli_real_escape_string($dash_cntrl->db->connect() ,$user);
        $countrow = $dash_cntrl->countForwardTicket($user);
        if($countrow > 0){
          echo $countrow;
        }
        else{
          echo $countrow;
        }
    }

    elseif ($token == "viewTktStatus") {

        $user=$_POST["user"];

      $tkt_status = $dash_cntrl->getTodayTktStatus();
  		// $tkt_status = $dash_cntrl->getTktStatus();
  		
  		$table = "";
  		if($tkt_status != false){
  			if(mysqli_num_rows($tkt_status)>0)
			  {
  				$c = 0;
  				while($fetch_data = mysqli_fetch_array($tkt_status,MYSQLI_ASSOC)){
  					$c++;
  					if($user == $fetch_data['actionby']){
  						$table .= "<tr style='text-align: left; height:15px; background-color:#FAF6B9; padding-left: 5px;  padding-right: 5px; border: 2px #000;'>";
  					}
  					else{
  						$table .= "<tr style='text-align: left; height:15px;  padding-right: 5px; border: 2px #000;'>";
  					}
  						
  					$table .= "<td style='text-align: center; width: 4%;'><b>";
  						if($fetch_data['solved'] == "") 
  							$rank = "";
  						else
  							$rank = $c;

  					$table .= $rank;
  					$table .= "</b></td>";
  					$table .= "<td style=' width: 60%;'>";
  					$table .= $fetch_data['fullname']."(".$fetch_data['actionby'].")";
  					$table .= "</td>";
  					$table .= "<td style='color: #1FAD0B; font-size: 18px; width: 18%;'><b>";
  					if($fetch_data['solved'] == "") 
  						$solve = 0; 
  					else 
  						$solve = $fetch_data['solved'];
  					$table .= $solve;
  					$table .= "</b></td>";
  					$table .= "<td style='color: #C14230; font-size: 18px; width: 18%;'><b>";
  					if($fetch_data['pending'] == "") 
  						$pend = 0; 
  					else 
  						$pend = $fetch_data['pending'];
  					$table .= $pend;
  					$table .= "</b></td>";
  					$table .= "</tr>";
  				
				  }
			  }
        else{
          $table .= "<tr style='text-align: left; height:15px; background-color:#FAF6B9'>";
          $table .= "<td colspan='4'  style='text-align: left; height:15px; color:#ff2000; font-size:18px;'><center><b>No Staff Found.</b></center></td>";
          $table .= "</tr>";
          // echo "";
        }
  		}
		
	
		  echo $table;
  	}

  	elseif ($token == "viewTktStatusChart") {

  		$user=$_POST["user"];
  		$usertype=$_POST["usertype"];
      
      $user = mysqli_real_escape_string($dash_cntrl->db->connect() ,$user);
      $usertype = mysqli_real_escape_string($dash_cntrl->db->connect() ,$usertype);

  		$tkt_status = $dash_cntrl->getTktStatusChart($user,$usertype);
  		
  		$chart = array();
  		if($tkt_status != false){
  			if(mysqli_num_rows($tkt_status)>0)
			{
				$c = 0;
				while($fetch_data = mysqli_fetch_array($tkt_status,MYSQLI_ASSOC)){
					$chart['day'] = substr($fetch_data['dayName'], 0, 3);
					$chart['solved'] = $fetch_data['solved'];
					$chart['pending'] = $fetch_data['pending'];
				}
			}
  		}
		
	
		echo json_encode($chart);
  	}


  	elseif ($token == "getTktLog") {

      $user=$_POST["user"];
      $usertype=$_POST["usertype"];
      
      $user = mysqli_real_escape_string($dash_cntrl->db->connect() ,$user);
      $usertype = mysqli_real_escape_string($dash_cntrl->db->connect() ,$usertype);


  		$tktLog = $dash_cntrl->latestTktLog($user,$usertype);
  		
  		$c = 0;

  		$table = '';
  		if($tktLog != false){
  			if(mysqli_num_rows($tktLog)>0)
  			{	

  				$table .= '<tr>';
  				while($fetch_log = mysqli_fetch_array($tktLog,MYSQLI_ASSOC)){
  					$c ++;
  					$table .= "<td style='width:25%;'><b>";
  					$table .= $fetch_log['ticket_id'];
  					$table .= "</b></td>";
  					$table .= "<td style='width:20%;'><b>";
  					$table .= $fetch_log['action'];
  					$table .= "</b></td>";
  					$table .= "<td style='width:40%;'>";
  					$table .= $fetch_log['fullname']." (".$fetch_log['actionby'].")";
  					$table .= "</td>";
  					$table .= "<td style=''>";
  					$table .= $fetch_log['actionDate'];
  					$table .= "</td>";
  					$table .= "</tr>";
  				
  				}
  				// $table .= '</tbody>';
  			}
  		}
		
		if($c > 0)
			echo $table;
		else
			echo "<center><h5 style='color:#EC7015; font-weight: 500'>No Activity Found Within Last <strong>'10'</strong>  Min. </h5></center>";
  	}

    elseif ($token == "allTicketData") {
        $user=$_POST["user"];
        $user = mysqli_real_escape_string($dash_cntrl->db->connect() ,$user);
        // echo $user;
        $forward = $dash_cntrl->countForwardTicket($user);
        $open = $dash_cntrl->countOpenTicket($user);
        $pending = $dash_cntrl->countPendingTicket($user);
        $solve = $dash_cntrl->countSolvingTicket($user);

        $total =  $open + $forward + $pending + $solve;

        echo $total;
    }



    elseif ($token == "updateStaff") {
        $user=$_POST["user"];
        $email=$_POST["email"];
        $contact=$_POST["contact"];

        $user = mysqli_real_escape_string($dash_cntrl->db->connect() ,$user);
        $email = mysqli_real_escape_string($dash_cntrl->db->connect() ,$email);
        $contact = mysqli_real_escape_string($dash_cntrl->db->connect() ,$contact);

        $update = $dash_cntrl->updateEmail($user,$email,$contact);
        if($update){
          echo "<font color=green><b>Updated</b></font>";
        }
        else{
          echo "<font color=red><b>Couldn't Update</b></font>";
        }
    }

    elseif($token == "showstfid"){
      $data = $_POST["data"];

      $data = mysqli_real_escape_string($dash_cntrl->db->connect() , $data);

      $stff_ids = $dash_cntrl->allStaff($data);
     
      $ids = array();
      if($stff_ids != false){
        if(mysqli_num_rows($stff_ids)>0)
        {
          while($fetch_dept = mysqli_fetch_array($stff_ids,MYSQLI_ASSOC)){
            $ids[] = $fetch_dept['id'];

          
          }
        }
      }
       echo json_encode($ids);
    }

    elseif($token == "indstaff"){
      $id = $_POST["id"];

      $id = mysqli_real_escape_string($dash_cntrl->db->connect() , $id);

      $staffinfo = $dash_cntrl->indstaff($id);
     
      $nameloc = "";
      if($staffinfo != false){
        if(mysqli_num_rows($staffinfo)>0)
        {

          if($fetch_staffinfo = mysqli_fetch_array($staffinfo,MYSQLI_ASSOC)){
            $nameloc = $fetch_staffinfo['fullname'].";".$fetch_staffinfo['contact1'].";".$fetch_staffinfo['email'].";".$fetch_staffinfo['company'].";".$fetch_staffinfo['com_id'].";".$fetch_staffinfo['dept'].";".$fetch_staffinfo['dept_id'].";".$fetch_staffinfo['building'].";".$fetch_staffinfo['buil_id'].";".$fetch_staffinfo['location'].";".$fetch_staffinfo['loc_id'].";".$id.";";

          }
        }
      }
      echo $nameloc;
    }

    elseif($token == "pdtinfo"){
      $pdtid = $_POST["id"];

      $pdtid = mysqli_real_escape_string($dash_cntrl->db->connect() , $pdtid);

      $pdtinfo = $dash_cntrl->indPdtinfo($pdtid);
     
      $pdtdata = "";
      $nameloc = "";
      if($pdtinfo != false){
        if(mysqli_num_rows($pdtinfo)>0)
 // t1.`id`,t1.`serialno`,t1.`modelno`,t1.`spec`,t1.`warranty`,t1.`remarks`, t2.`cat_name`, t3.`brand`, t4.`qty`
        {
          if($fetch_pdtinfo = mysqli_fetch_array($pdtinfo,MYSQLI_ASSOC)){

              $pdtdata = $fetch_pdtinfo['id'].";".$fetch_pdtinfo['serialno'].";".$fetch_pdtinfo['cat_name'].";".$fetch_pdtinfo['brand'].";".$fetch_pdtinfo['modelno'].";".$fetch_pdtinfo['warranty'].";".$fetch_pdtinfo['remarks'].";".$fetch_pdtinfo['spec'].";".$fetch_pdtinfo['staff_id'].";".$fetch_pdtinfo['alloc_remarks'].";";

              $staff = $dash_cntrl->indstaff($fetch_pdtinfo['staff_id']);
     
              
              if($staff != false){
                if(mysqli_num_rows($staff)>0)
                {

                  if($fetch_staff = mysqli_fetch_array($staff,MYSQLI_ASSOC)){
                     $nameloc = $fetch_staff['fullname'].";".$fetch_staff['contact1'].";".$fetch_staff['email'].";".$fetch_staff['company'].";".$fetch_staff['com_id'].";".$fetch_staff['dept'].";".$fetch_staff['dept_id'].";".$fetch_staff['building'].";".$fetch_staff['buil_id'].";".$fetch_staff['location'].";".$fetch_staff['loc_id'].";";

                  }
                }
              }
             

          }
        }
      }
      echo $pdtdata.$nameloc;      // echo $nameloc;
    }

    elseif($token == "allPdtCode"){
      $pdtcode = $_POST["pdtcode"];
      $staffid = $_POST["staffid"];

      $pdtcode = mysqli_real_escape_string($dash_cntrl->db->connect() , $pdtcode);
      $staffid = mysqli_real_escape_string($dash_cntrl->db->connect() , $staffid);

      $pdt_codes = $dash_cntrl->allPdtCode($pdtcode,$staffid);
     
      $pdtcode = array();
      if($pdt_codes != false){
        if(mysqli_num_rows($pdt_codes)>0)
        {
          while($fetch_pdtcode = mysqli_fetch_array($pdt_codes,MYSQLI_ASSOC)){
            // $pdtcode[] = $fetch_pdtcode['pdt_code'].",".$fetch_pdtcode['staff_id'];
            $pdtcode[] = $fetch_pdtcode['pdt_code'];
            // $pdtcode[] = $fetch_pdtcode['serialno'];
          
          }
        }
      }
       echo json_encode($pdtcode);
    }
    elseif ($token == "getMember"){
        $user = $_POST["user"];

        $user = mysqli_real_escape_string($dash_cntrl->db->connect() , $user);

        $member = $dash_cntrl->getMember($user);
        $option = "<option value='null'>Select Staff </option>";

        for($i = 0; $i < count($member); $i++){
           // echo $member[$i]."<br>";
          $option .= "<option value='";
          $option .= $member[$i];
          $option .= "'>";
          $option .= $member[$i];
          $option .= "</option>";
          
          // $classify = $fetch_prblm['classify'];
        }
        echo $option;
        
       
    }
    elseif ($token == "getLocation"){
      

      $lcoaiton = $dash_cntrl->getHeadLocation();
      $locoption = "<option value='null'>Select Location </option>";


      if($locoption != false){
        if(mysqli_num_rows($locoption)>0){

          while($fetch_loc = mysqli_fetch_array($locoption,MYSQLI_ASSOC)){

            $option .= "<option value='";
            $option .= $fetch_loc['locid'];
            $option .= "'>";
            $option .= $fetch_loc['location'];
            $option .= "</option>";
          
          }
        }
      }
    
      echo $option;  
       
    }
    elseif ($token == "getTeam"){

      $locaiton = $_POST["locaiton"];

      $locaiton = mysqli_real_escape_string($dash_cntrl->db->connect() , $locaiton);

      $lcoaiton = $dash_cntrl->getTeambyLoc($locaiton);
      $locoption = "<option value='null'>Select Team </option>";


      if($locoption != false){
        if(mysqli_num_rows($locoption)>0){

          while($fetch_loc = mysqli_fetch_array($locoption,MYSQLI_ASSOC)){
            
            $option .= "<option value='";
            $option .= $fetch_loc['teamid'];
            $option .= "'>";
            $option .= $fetch_loc['teamname'];
            $option .= "</option>";
          
          }
        }
      }
    
      echo $option;  
       
    }

    elseif ($token == "getmisItem"){

      $staffid = $_POST["staffid"];

      $staffid = mysqli_real_escape_string($dash_cntrl->db->connect() , $staffid);

      $misItem = $dash_cntrl->getMisItemInfo($staffid);
      $option = "";


      if($misItem != false){
        if(mysqli_num_rows($misItem)>0){

          while($fetch_misItem = mysqli_fetch_array($misItem,MYSQLI_ASSOC)){
            
            $option .= "<option value='";
            $option .= $fetch_misItem['pdt_code'];
            $option .= "'>";
            $option .= $fetch_misItem['pdt_code'];
            $option .= "</option>";
          
          }
        }
      }
    
      echo $option;  
       
    }

    elseif ($token == "getTotalPoint"){

      $staffid = $_POST["staffid"]; 
      $staffid = mysqli_real_escape_string($dash_cntrl->db->connect() , $staffid);

      $point = $dash_cntrl->getTotalPoint($staffid);
    
      echo $point;  
       
    }
    elseif ($token == "getTodayPoint"){

      $staffid = $_POST["staffid"]; 
      $staffid = mysqli_real_escape_string($dash_cntrl->db->connect() , $staffid);

      $point = $dash_cntrl->getTodayPoint($staffid);
    
      echo $point;  
       
    }
    elseif ($token == "getMonthlyPoint"){

      $staffid = $_POST["staffid"]; 
      $staffid = mysqli_real_escape_string($dash_cntrl->db->connect() , $staffid);

      $point = $dash_cntrl->getMonthlyPoint($staffid);
    
      echo $point;  
       
    }
    elseif ($token == "getYearPoint"){

      $staffid = $_POST["staffid"]; 
      $staffid = mysqli_real_escape_string($dash_cntrl->db->connect() , $staffid);

      $point = $dash_cntrl->getYearPoint($staffid);
    
      echo $point;  
       
    }

    elseif ($token == "getTodayAvgTime"){

      $staffid = $_POST["staffid"]; 
      $staffid = mysqli_real_escape_string($dash_cntrl->db->connect() , $staffid);

      $avgtime = $dash_cntrl->getTodayAvgTime($staffid);
    
      echo $avgtime;  
       
    }

    elseif ($token == "getMonthAvgTime"){

      $staffid = $_POST["staffid"]; 
      $staffid = mysqli_real_escape_string($dash_cntrl->db->connect() , $staffid);

      $avgtime = $dash_cntrl->getMonthlyAvgTime($staffid);
    
      echo $avgtime;  
       
    }

    elseif ($token == "getYearAvgTime"){

      $staffid = $_POST["staffid"]; 
      $staffid = mysqli_real_escape_string($dash_cntrl->db->connect() , $staffid);

      $avgtime = $dash_cntrl->getYearlyAvgTime($staffid);
    
      echo $avgtime;  
       
    }

    elseif ($token == "getTotalAvgTime"){

      $staffid = $_POST["staffid"]; 
      $staffid = mysqli_real_escape_string($dash_cntrl->db->connect() , $staffid);

      $avgtime = $dash_cntrl->getTotalAvgTime($staffid);
    
      echo $avgtime;  
       
    }

    elseif ($token == "generateChart"){

      $admin_id = $_POST["admin_id"]; 
      $type = $_POST["type"]; 

      $admin_id = mysqli_real_escape_string($dash_cntrl->db->connect() , $admin_id);
      $type = mysqli_real_escape_string($dash_cntrl->db->connect() , $type);

      $chart = $dash_cntrl->generateChart($admin_id, $type);
    
      echo $chart;  
       
    }

    elseif ($token == "getPoint"){

      // $firstDate = $_POST["firstDate"]; 
      // $lastDate = $_POST["lastDate"]; 

      // $firstDate = mysqli_real_escape_string($dash_cntrl->db->connect() , $firstDate);
      // $lastDate = mysqli_real_escape_string($dash_cntrl->db->connect() , $lastDate);

      // $pointtable = $dash_cntrl->getAllPoint($firstDate, $lastDate);
      $pointtable = $dash_cntrl->getAllPoint();
      

      $table = '';

      if($pointtable != false){
        if(mysqli_num_rows($pointtable)>0)
        { 

          // $table .= '<tbody>';
          $table .= '<tr>';
          while($fetch_point = mysqli_fetch_array($pointtable,MYSQLI_ASSOC)){

            $table .= "<td  style=' width:44%'>";
            $table .= $fetch_point['fullname']." (".$fetch_point['staffid'].")";
            $table .= "</td>";
            $table .= "<td style='font-size: 1em; width:14%'><b>";
            $table .= $fetch_point['today'];
            $table .= "</b></td>";
            $table .= "<td style='font-size: 1em; width:14%'><b>";
            $table .= $fetch_point['monthly'];
            $table .= "</b></td>";
            $table .= "<td style='font-size: 1em; width:14%'><b>";
            $table .= $fetch_point['yearly'];
            $table .= "</b></td>";
            $table .= "<td style='font-size: 1.2em; width:14%'><b>";
            $table .= $fetch_point['total'];
            $table .= "</b></td>";
            // $table .= "<td>";
            // $table .= $fetch_point['filter'];
            // $table .= "</td>";
            
            $table .= "</tr>";
          
          }
          // $table .= '</tbody>';
        }
      }

      echo $table;  
       
    }


    else{
      return false;
    }



    
?>

