<?php

	require_once( '../Controllers/notificaiton_controller.php' );
	// $token=$_POST["token"];
  	$notify_cntrl = new notificaiton_controller();
  	if(isset($_REQUEST["token"]))
  		$token = mysqli_real_escape_string($notify_cntrl->db->connect() , $_REQUEST["token"]);
  	// echo $token;


  	if($token == "count"){
  		$c = 0;
  		$userid=$_POST["userid"];

		  $userid = mysqli_real_escape_string($notify_cntrl->db->connect() , $userid);
	  	$unseendata = $notify_cntrl->countUnseen($userid); 

	  	if($unseendata != false){
  			if(mysqli_num_rows($unseendata)>0)
  			{
  				if($fetch_data = mysqli_fetch_array($unseendata,MYSQLI_ASSOC)){
  					// echo 's';
  					$c = $fetch_data['cnt'];
  				}
  			}
  		}

  		echo $c;
  	}
  	elseif($token == "notview"){
  		$c = 0;
      $userid=$_REQUEST["userid"];
  		$lastid=$_REQUEST["lastid"];

      $userid = mysqli_real_escape_string($notify_cntrl->db->connect() , $userid);
		  $lastid = mysqli_real_escape_string($notify_cntrl->db->connect() , $lastid);
	  

	  	$data = $notify_cntrl->getNotification($userid,$lastid); 

	  	$showdata = '<div style="background-color: rgb(18, 114, 184);  padding-top: 5px; padding-bottom: 5px; box-shadow: 1px 1px 2px #ccc; margin-bottom: 5px;" id="123">  
                                 <a href="#" >
                                    <center>
                                         <span id="title" style="font-size: 14px; color: #fff"><b> See All Notifcation </b></span>  
                                    </center>
                                </a> 
                            </div>';
  		if($data != false){
  			if(mysqli_num_rows($data)>0)
  			{
  				while($fetch_data = mysqli_fetch_array($data,MYSQLI_ASSOC)){

  					if($fetch_data['status'] == "Unseen"){
  						$showdata .= '<li style="background: #f4f4f4; border-bottom:1px solid #B59999; margin-top:10px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.2);" >';
  					}else{
  						$showdata .= '<li style="background: #fff;  margin-top:10px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.2);">';
  					}


	  				$showdata .= '<a href="../Views/home.php?token=Vmlld1RpY2tldA==&tid='.$fetch_data['token'].'&id='.$fetch_data['id'].'">';

	  				if($fetch_data['refeence'] == "Ticket"){
	  					$showdata .= '<i class="fa fa-ticket" style="float: left; font-size: 25px; margin-right: 5%;" aria-hidden="true"></i>';
	  				}else{
	  					$showdata .= '<i class="fa fa-bell" style="float: left; font-size: 25px; margin-right: 5%;" aria-hidden="true"></i>';
	  				}	

            // $ticketCode = 

            // $getTktId = mysqli_query($this->db->connect(), "SELECT `id` FROM `tkt_create` 
            //                 WHERE `ticketcode` = '$userid' ORDER BY `createdat` DESC,
            //                     CASE `status`
            //                     WHEN 'Unseen' THEN 1
            //                     END");
	  				$showdata .= '<p style="margin-top: 1%;" id="'.$fetch_data['id'].'"> ';
	  				$showdata .= '<span id="title" style="font-size: 14px;"><b>'.$fetch_data['title'].'</b></span><br>';  				
	  				$showdata .= '<span id="title" style="font-size: 13px;">'.$fetch_data['subtitle'].'.</span><br>';  				
	  				$showdata .= '<span id="showdate"  class="pull-right">'.$fetch_data['createdat'].'</span>';  				
	  				$showdata .= '</p>';  				
	  				$showdata .= '</a>';  				
	  				$showdata .= '</li>';  				
  				}
  			}
        else{
          $showdata .= "<center><b><font color=red size=4>You have no notification</font><b></center>";
        }
  		}
		  else{
          $showdata .= "<center><b><font color=red size=4>You have no notification</font><b></center>";
        }

  		echo $showdata;
  	}
  	else{
  		return false;
  	}
?>

