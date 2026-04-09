<?php

	require_once( '../Controllers/material_inout_controller.php' );
  	$token=$_REQUEST["token"];

  	$material_cntrl = new materialIO_controller();

  	$token = mysqli_real_escape_string($material_cntrl->db->connect() , $token);

  	if($token == "insert"){
  		$sender = $_POST["sender"];
  		$reciever = $_POST["reciever"];
  		$item = $_POST["item"];
  		$qty = $_POST["qty"];
  		$remarks = $_POST["remarks"];
  		$sender = mysqli_real_escape_string($material_cntrl->db->connect() , $sender);
  		$reciever = mysqli_real_escape_string($material_cntrl->db->connect() , $reciever);
  		$item = mysqli_real_escape_string($material_cntrl->db->connect() , $item);
  		$qty = mysqli_real_escape_string($material_cntrl->db->connect() , $qty);
  		$remarks = mysqli_real_escape_string($material_cntrl->db->connect() , $remarks);

  		if($material_cntrl->insertData($sender,$reciever,$item,$remarks,$qty)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "recieve") {

  		$id = $_POST["id"];
  		$item = $_POST["item"];
  		$id = mysqli_real_escape_string($material_cntrl->db->connect() , $id);
  		$item = mysqli_real_escape_string($material_cntrl->db->connect() , $item);
  		
  		if($material_cntrl->recieveDate($id,$item)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "warranty") {

  		$id = $_POST["id"];
  		$item = $_POST["item"];
  		$id = mysqli_real_escape_string($material_cntrl->db->connect() , $id);
  		$item = mysqli_real_escape_string($material_cntrl->db->connect() , $item);
  		
  		if($material_cntrl->warrantyDate($id,$item)){
  			echo "true";
  		}else{
  			echo "false";
  		}

  	}

  	elseif ($token == "repair") {
  		
  		$id = $_POST["id"];
  		$item = $_POST["item"];
  		$id = mysqli_real_escape_string($material_cntrl->db->connect() , $id);
  		$item = mysqli_real_escape_string($material_cntrl->db->connect() , $item);
  		
  		if($material_cntrl->repairDate($id,$item)){
  			echo "true";
  		}else{
  			echo "false";
  		}

  	}

  	elseif ($token == "damage") {
  		
  		$id = $_POST["id"];
  		$item = $_POST["item"];
  		$id = mysqli_real_escape_string($material_cntrl->db->connect() , $id);
  		$item = mysqli_real_escape_string($material_cntrl->db->connect() , $item);
  		
  		if($material_cntrl->damageDate($id,$item)){
  			echo "true";
  		}else{
  			echo "false";
  		}

  	}

  	elseif ($token == "return") {
  		
  		$id = $_POST["id"];
  		$item = $_POST["item"];
  		$id = mysqli_real_escape_string($material_cntrl->db->connect() , $id);
  		$item = mysqli_real_escape_string($material_cntrl->db->connect() , $item);
  		
  		if($material_cntrl->returnDate($id,$item)){
  			echo "true";
  		}else{
  			echo "false";
  		}

  	}

  	elseif ($token == "confirm") {
  		
  		$id = $_POST["id"];
  		$item = $_POST["item"];
  		$id = mysqli_real_escape_string($material_cntrl->db->connect() , $id);
  		$item = mysqli_real_escape_string($material_cntrl->db->connect() , $item);
  		
  		if($material_cntrl->confirmDate($id,$item)){
  			echo "true";
  		}else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {

  		$limit = 35;
	    if (isset($_REQUEST["page"])) { $page  = $_REQUEST["page"]; } else { $page=1; };  
	    	$start_from = ($page-1) * $limit;  

  		$user = $_REQUEST["user"];

  		$user = mysqli_real_escape_string($material_cntrl->db->connect() , $user);

  		$materialData = $material_cntrl->viewData($user, $start_from, $limit);
  		$table = "";
  		$c = 0;



  		if($materialData != false){
  			if(mysqli_num_rows($materialData)>0)
			 {
				while($fetchData = mysqli_fetch_array($materialData,MYSQLI_ASSOC)){
					$c++;
					if($fetchData['confirm'] == 1){
						$table .= "<tr style='text-align: center; background-color: #BCF9B5'>";
					}else{
						if($fetchData['warranty'] == 1 || $fetchData['repair'] == 1 || $fetchData['damage'] == 1)
							$table .= "<tr style='text-align: center; background-color: #FFFACA'>";
						else
							$table .= "<tr style='text-align: center;'>";
							
					}	
					$table .= "<td width='1%'>";
					$table .= $c;
					$table .= "</td>";
					$table .= "<td  style='font-size: 13px'>";
					$table .= "<b>S</b>: ".$fetchData['s_name']." (".$fetchData['sender'].")<br>
								<b>R</b>: ".$fetchData['r_name']." (".$fetchData['reciever'].")<br> <b>Sent at: </b>".$fetchData['sentdate'];
					$table .= "</td>";
					$table .= "<td  style='font-size: 14px'><b>";
					$table .= $fetchData['item'];
					$table .= "</b></td>";
					$table .= "<td style='font-size: 14px'>";
					$table .= $fetchData['remarks'];
					$table .= "</td>";
					$table .= "<td style='font-size: 13px'>";

					if($fetchData['reiceve'] == 1){
						$table .= "<input type='checkbox' disabled checked='checked' name='recieve' id='recieve".$fetchData['id']."' class='recieve' /> <br>".date("Y-m-d", strtotime($fetchData['reicevedDate']));
					}else{
						$table .= "<input type='checkbox' name='recieve' id='recieve#".$fetchData['id']."' class='recieve' /> ";
					}
					$table .= "</td>";

					$table .= "<td style='font-size: 13px'>";

					if($fetchData['reiceve'] == 0){
						$table .= "<input type='checkbox' disabled name='warranty' id='warranty#".$fetchData['id']."' class='warranty' /> 
									 ";
					}
					else{
						if($fetchData['warranty'] == 1){
							$table .= "<input type='checkbox' checked='checked' disabled name='warranty' id='warranty#".$fetchData['id']."' class='warranty' />  <br>".date("Y-m-d", strtotime($fetchData['warrantyDate']));
						}
						else{
							$table .= "<input type='checkbox' name='warranty' id='warranty#".$fetchData['id']."' class='warranty' /> ";
						}
					}
					
						
					
					$table .= "</td>";


					$table .= "<td style='font-size: 13px'>";


					if($fetchData['reiceve'] == 0){
						$table .= "<input type='checkbox' disabled name='repair' id='repair#".$fetchData['id']."' class='repair' /> ";
					}
					else{
						if($fetchData['repair'] == 1){
							$table .= "<input type='checkbox' disabled checked='checked' name='repair' id='repair#".$fetchData['id']."' class='repair' />  <br>".date("Y-m-d", strtotime($fetchData['repairDate']));
						}
						else{
							$table .= "<input type='checkbox' name='repair' id='repair#".$fetchData['id']."' class='repair' /> ";
						}
					}

					$table .= "</td>";

					$table .= "<td style='font-size: 13px'>";


					if($fetchData['reiceve'] == 0){
						$table .= "<input type='checkbox' disabled name='damage' id='damage#".$fetchData['id']."' class='damage' /> ";
					}
					else{
						if($fetchData['damage'] == 1){
							$table .= "<input type='checkbox' disabled checked='checked' name='damage' id='damage#".$fetchData['id']."' class='damage' /> <br>".date("Y-m-d", strtotime($fetchData['damageDate']));
						}
						else{
							$table .= "<input type='checkbox' name='damage' id='damage#".$fetchData['id']."' class='damage' /> ";
						}
					}

					
					$table .= "</td>";

					$table .= "<td style='font-size: 13px'>";

					if($fetchData['warranty'] == 1 || $fetchData['damage'] == 1 || $fetchData['repair'] == 1){

						if($fetchData['return'] == 1){
							$table .= "<input type='checkbox' disabled checked='checked' name='return' id='return#".$fetchData['id']."' class='return".$fetchData['id']."' /> <br>".date("Y-m-d", strtotime($fetchData['returnDate']));
						}
						else{
							$table .= "<input type='checkbox' name='return' id='return#".$fetchData['id']."' class='return' /> ";
						}
						
					}
					else{
						$table .= "<input type='checkbox' disabled name='return' id='return#".$fetchData['id']."' class='return' /> ";
					}
					
					$table .= "</td>";

					$table .= "<td style='font-size: 13px'>";

					if($fetchData['warranty'] == 1 || $fetchData['damage'] == 1 || $fetchData['repair'] == 1 ){
						if($fetchData['confirm'] == 1){
							$table .= "<input type='checkbox' disabled checked='checked' name='confirm' id='confirm#".$fetchData['id']."' class='confirm' /> <br>".date("Y-m-d", strtotime($fetchData['confirmDate']));
						}
						else{
							$table .= "<input type='checkbox' name='confirm' id='confirm#".$fetchData['id']."' class='confirm' /> ";
						}
						
					}
					else{
						$table .= "<input type='checkbox' disabled name='confirm' id='confirm#".$fetchData['id']."' class='confirm' /> ";
					}
					
					$table .= "</td>";
					$table .= "<td style='font-size: 13px'>";
					$table .= $fetchData['updatedat'];
					$table .= "</td>";
					$table .= "</tr>";

				}
			 }
  		}
  		echo $table;

  	}

  	elseif ($token == "srcview") {

  		$limit = 35;

  		$user = $_REQUEST["user"];
  		$srcTxt = $_REQUEST["srcvalue"];

  		$user = mysqli_real_escape_string($material_cntrl->db->connect() , $user);
  		$srcTxt = mysqli_real_escape_string($material_cntrl->db->connect() , $srcTxt);

  		$materialData = $material_cntrl->srcData($user, $srcTxt);
  		$table = "";
  		$c = 0;

  		if($materialData != false){
  			if(mysqli_num_rows($materialData)>0)
			 {
				while($fetchData = mysqli_fetch_array($materialData,MYSQLI_ASSOC)){
					$c++;
					$table .= "<tr style='text-align: center;'>";
					$table .= "<td>";
					$table .= $c;
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetchData['sender']."<br><b>Sent at: </b>".$fetchData['sentdate'];
					$table .= "</td>";
					$table .= "<td><b>";
					$table .= $fetchData['item'];
					$table .= "</b></td>";
					$table .= "<td>";
					$table .= $fetchData['remarks'];
					$table .= "</td>";
					$table .= "<td>";

					if($fetchData['reiceve'] == 1){
						$table .= "<input type='checkbox' checked='checked' name='recieve' id='recieve".$fetchData['id']."' class='recieve".$fetchData['id']."' /> ";
					}else{
						$table .= "<input type='checkbox' name='recieve' id='recieve".$fetchData['id']."' class='recieve".$fetchData['id']."' /> ";
					}
					$table .= "</td>";

					$table .= "<td>";
					if($fetchData['warranty'] == 1){
						$table .= "<input type='checkbox' checked='checked' name='warranty' id='warranty".$fetchData['id']."' class='warranty".$fetchData['id']."' /> ";
					}
					else{
						$table .= "<input type='checkbox' name='warranty' id='warranty".$fetchData['id']."' class='warranty".$fetchData['id']."' /> ";
					}
					
					$table .= "</td>";


					$table .= "<td>";
					if($fetchData['repair'] == 1){
						$table .= "<input type='checkbox' checked='checked' name='repair' id='repair".$fetchData['id']."' class='repair' /> ";
					}
					else{
						$table .= "<input type='checkbox' name='repair' id='repair".$fetchData['id']."' class='repair' /> ";
					}
					$table .= "</td>";

					$table .= "<td>";
					if($fetchData['damage'] == 1){
						$table .= "<input type='checkbox' checked='checked' name='damage' id='damage".$fetchData['id']."' class='damage".$fetchData['id']."' /> ";
					}
					else{
						$table .= "<input type='checkbox' name='damage' id='damage".$fetchData['id']."' class='damage".$fetchData['id']."' /> ";
					}
					$table .= "</td>";

					$table .= "<td>";
					if($fetchData['return'] == 1){
						$table .= "<input type='checkbox' checked='checked' name='return' id='return".$fetchData['id']."' class='return".$fetchData['id']."' /> ";
					}
					else{
						$table .= "<input type='checkbox' name='return' id='return".$fetchData['id']."' class='return".$fetchData['id']."' /> ";
					}
					
					$table .= "</td>";

					$table .= "<td>";
					if($fetchData['confirm'] == 1){
						$table .= "<input type='checkbox' checked='checked' name='confirm' id='confirm".$fetchData['id']."' class='confirm".$fetchData['id']."' /> ";
					}
					else{
						$table .= "<input type='checkbox' name='confirm' id='confirm".$fetchData['id']."' class='confirm".$fetchData['id']."' /> ";
					}
					
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetchData['updatedat'];
					$table .= "</td>";
					$table .= "</tr>";

				}
			 }
  		}
  		echo $table;

  	}
  	elseif($token == "showstfid"){
      $data = $_POST["data"];
      $user = $_POST["user"];

      $data = mysqli_real_escape_string($material_cntrl->db->connect() , $data);
      $data = mysqli_real_escape_string($material_cntrl->db->connect() , $data);

      $stff_ids = $material_cntrl->allStaff($data,$user);
     
      $ids = array();
      $a = "";
      if($stff_ids != false){
        if(mysqli_num_rows($stff_ids)>0)
        {
          while($fetch_id = mysqli_fetch_array($stff_ids,MYSQLI_ASSOC)){

          	$username=$fetch_id['fullname'];
			$ids=$fetch_id['id'];

			$b_username='<strong>'.$data.'</strong>';
			$b_id='<strong>'.$data.'</strong>';

			$final_username = str_ireplace($data, $b_username, $username);
			$final_id = str_ireplace($data, $b_id, $ids);

			$a .= '<div class="show" align="left" style="border: 1px dotted #ccc; padding-left: 5px;">
					<span class="name">'.$final_id.'</span>&nbsp;
					<br/>'.$final_username.'<br/>
					</div>';

          }
        }
      }

      echo $a;
    }
    
    elseif($token == "indstaff"){
      $id = $_POST["id"];

      $id = mysqli_real_escape_string($material_cntrl->db->connect() , $id);

      $staffinfo = $material_cntrl->indstaff($id);
     
      $nameloc = "";
      if($staffinfo != false){
        if(mysqli_num_rows($staffinfo)>0)
        {
          if($fetch_staffinfo = mysqli_fetch_array($staffinfo,MYSQLI_ASSOC)){
            $nameloc = $fetch_staffinfo['fullname'].";".$fetch_staffinfo['contact1'].";".$fetch_staffinfo['contact2'].";".$fetch_staffinfo['email'].";";

          }
        }
      }
       echo $nameloc;
    }

  	else{
  		return false;
  	}
?>

