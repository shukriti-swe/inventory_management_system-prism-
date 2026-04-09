<?php

// if(!debug_backtrace())
// {
// 	require_once('../../404.php');
// 	aaa('../');
// 	include_once('../../404.php');
// }
if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	
	function getTimeDiff($openDate) {
      date_default_timezone_set("Asia/Dhaka");
        // $then = new DateTime(date('Y-m-d H:i:s', $inputSeconds));
        $then = new DateTime($openDate);
        $now = new DateTime(date('Y-m-d H:i:s', time()));
          // print_r($then);


        $diff = $then->diff($now);
        $date = "";

        $fullDate = array(
          $diff->y, 
          $diff->m, 
          $diff->d, 
          $diff->h,
          $diff->i,
          $diff->s
        );

        // print_r($fullDate); 
        if($fullDate[0] > 0){
          $date = $fullDate[0]. " Years";
        }
        else if($fullDate[1] > 0){
          $date = $fullDate[1]. " Months";
        }
        else if($fullDate[2] > 0){
          $date = $fullDate[2]. " Days";
        }
        else if($fullDate[3] > 0){
          $date = $fullDate[3]. " Hours";
        }
        else if($fullDate[4] > 0){
          $date = $fullDate[4]. " Minutes";
        }
        else if($fullDate[5] > 0){
          $date = $fullDate[5]. " Seconds";
        }

        return $date;
       
    }

// echo "data here" ;
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );	
	require_once( '../Controllers/ticket_controller.php' );

	$db = new DB_Connect();

	$ticketID = "";
	$ticketCode = $_REQUEST["tid"];
	if(isset($_REQUEST["id"])){
		$ticketID = $_REQUEST["id"];
/// Notification Status Change
		$setSeen = mysqli_query($db->connect(), "UPDATE `inv_notification` 
													SET `status` = 'Seen' WHERE `id` = '$ticketID'");
	}
	$username = "";
	$type = "";

	$first_assign_user = "";
	$firstUserLoc = "";
	$firstUserLocName = "";
	$firstUserTeamid = "";
	$firstUserTeamName = "";

	
  // $token=$_POST["token"];
    // $tkt_cntrl = new ticekt_controller();
	$user_cntrl = new useraction_controller();
	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

	$admin_id = $_SESSION['login_user'];
	$admin_id = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$admin_id);

	$constants = new constants();
	$constants->setTitle( "Create Ticket" );

	$getUser = mysqli_query($db->connect(), "SELECT `name` as fullname, `type`  FROM `inv_r_admin` WHERE `staff_id` = '$admin_id' ");
	// echo "SELECT `fullname` FROM `inv_staff_info` WHERE `id` = '$adminid' ";
	if($getUser){
		
		if($fetch = mysqli_fetch_assoc($getUser)){
			// echo "1";
			$username = $fetch['fullname'];
			$type = $fetch['type'];

		}
		
	}


	$query_get_first_assign = mysqli_query($db->connect(), "SELECT * FROM `tkt_timeline`  WHERE `ticket_id` = '$ticketCode' AND `action` = 'Accept' ORDER BY `actionDate` ASC LIMIT 1" );

	// echo "SELECT * FROM `tkt_timeline`  WHERE `ticket_id` = '$ticketCode' AND `action` = 'Accept' ORDER BY `actionDate` ASC LIMIT 1";

	if($query_get_first_assign){
		
		if($fetch_assign_user = mysqli_fetch_assoc($query_get_first_assign)){
			// echo "1";
			$first_assign_user = $fetch_assign_user['assign_to'];

		}
		
	}


	$getFirstUserTktInfo = mysqli_query($db->connect(), "SELECT t2.`id`, t2.`location`, t3.`teamid`, t3.`teamname`
							FROM `inv_staff_info` t1
							INNER JOIN `inv_ls_location` t2 ON t2.`id` = t1.`location`
							JOIN `tsk_team` t3 
							WHERE t1.`id` = '$first_assign_user' 
							AND (t3.`participants` LIKE '%$first_assign_user%' OR t3.`headid` = '$first_assign_user' ) ");
	if($getFirstUserTktInfo){
		if($fetch_first_user_tkt_info = mysqli_fetch_assoc($getFirstUserTktInfo)){

			$firstUserLoc = $fetch_first_user_tkt_info['id'];
			$firstUserLocName = $fetch_first_user_tkt_info['location'];
			$firstUserTeamid = $fetch_first_user_tkt_info['teamid'];
			$firstUserTeamName = $fetch_first_user_tkt_info['teamname'];
		}
		
	}



	// $issupport = "";
	// $checkUserGrpInfo = $user_cntrl->getUserGroupInfo($_SESSION['login_user']);
	// $json_val = json_decode($checkUserGrpInfo, true);

	// // print_r($json_val);
	// foreach ($json_val as $person_name => $values) {
	// 	$issupport = $values['issupport'];
	// 		echo $values['issupport'];
	// }
	// echo $issupport;


	// $is_create = false;
	// $is_read = false;
	// $is_update = false;
	// $is_delete = false;
	// foreach ($menuarray as $key=>$value)
	// {
	// 	if($value['url'] == "group_entry.php"){
	// 		// echo $key.'<br/>';
	// 		// echo $value['title'];
	// 		// echo $value['is_create'].'<br/>';
	// 		// echo $value['is_read'].'<br/>';
	// 		// echo $value['is_update'].'<br/>';
	// 		// echo $value['is_delete'].'<br/>';

	// 		if($value['is_create'] == "true"){
	// 			$is_create = true;
	// 		}
	// 		if($value['is_read'] == "true"){
	// 			$is_read = true;
	// 		}
	// 		if($value['is_update'] == "true"){
	// 			$is_update = true;
	// 		}
	// 		if($value['is_delete'] == "true"){
	// 			$is_delete = true;
	// 		}


	// 		break;
	// 	}

	//     // echo $value['picture'].'<br/><br/>';
	// }

// Get Ticket Info

	// if($type == "Developer" || $type == "Admin" ){

	// 	$getticketInfo = mysqli_query($db->connect(), "SELECT t1.*,t2.`fullname`,t3.`location` as locname, t4.`dept` as deptname, 
	// 													t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, 
	// 													t8.`porblem` as problem, t6.`id` as prbtopic FROM `tkt_create` t1 
	// 													JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
	// 													JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
	// 													JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
	// 													JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
	// 													JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
	// 													JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
	// 													JOIN `tkt_prb_topic` t6 ON t6.`id` = t8.`prb_topic`
	// 													WHERE t1.`ticketcode` = '$ticketCode' AND t1.`id` = 'ticketID' ");
	// }
	// elseif($type == "User" || $type == "Common"){

	// }
	// elseif($type == "Sub-Admin"){

	// }


	$getticketInfo = mysqli_query($db->connect(), "SELECT t1.*,t2.`fullname`,t2.`email`, t2.`contact1`,t3.`location` as locname, t4.`dept` as deptname, 
														t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, 
														t8.`porblem` as problem, t6.`id` as prbtopic FROM `tkt_create` t1 
														LEFT JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
														LEFT JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
														LEFT JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
														LEFT JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
														LEFT JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
														LEFT JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
														LEFT JOIN `tkt_prb_topic` t6 ON t6.`id` = t8.`prb_topic`
														WHERE t1.`ticketcode` = '$ticketCode' OR t1.`id` = '$ticketID' 
													");
	// echo "SELECT t1.*,t2.`fullname`,t2.`email`, t2.`contact1`,t3.`location` as locname, t4.`dept` as deptname, 
	// 													t5.`company` as companyname, t6.`topic`, t7.`dept` as prbType, 
	// 													t8.`porblem` as problem, t6.`id` as prbtopic FROM `tkt_create` t1 
	// 													JOIN `inv_staff_info` t2 ON t2.`id` = t1.`staffid`
	// 													JOIN `inv_ls_location` t3 ON t3.`id` = t1.`location`
	// 													JOIN `inv_os_dept` t4 ON t4.`id` = t1.`dept`
	// 													JOIN `inv_os_company` t5 ON t5.`id` = t1.`company`
	// 													JOIN `inv_os_dept` t7 ON t7.`id` = t1.`prblmtype`
	// 													JOIN `tkt_prb_cost` t8 ON t8.`id` = t1.`prblm`
	// 													JOIN `tkt_prb_topic` t6 ON t6.`id` = t8.`prb_topic`
	// 													WHERE t1.`ticketcode` = '$ticketCode' AND t1.`id` = '$ticketID'";
	if($getticketInfo != false){
        if(mysqli_num_rows($getticketInfo)>0)
        {
          $fetch_ticketdata= mysqli_fetch_array($getticketInfo,MYSQLI_ASSOC);
   	   }
  	}



?>

<!doctype html>
<html lang="en">
<head>
    <title>View Ticket</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../assets/css/vendor/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="../assets/css/vendor/font-awesome.min.css" type="text/css" rel="stylesheet">
    <!-- <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'> -->
    <link href="../assets/css/jquery.bdt.css" type="text/css" rel="stylesheet">
    <link href="../assets/css/style.css" type="text/css" rel="stylesheet">
    
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet"/>
	<!--  Material Dashboard CSS    -->
	<link href="../assets/css/material-dashboard.css?v=1.2.0" rel="stylesheet"/>
	<!--  CSS for Demo Purpose, don't include it in your project     -->
	<link href="../assets/css/demo.css" rel="stylesheet"/>
	<!--     Fonts and icons     -->
	<link href="../assets/newcss/googleapis.css" rel="stylesheet" />
	<link href="../assets/newcss/font-awesome.min.css" rel="stylesheet" />
    <link href="../assets/newcss/material-icon-css.css" rel="stylesheet" />
	<!-- link href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300|Material+Icons' rel='stylesheet' type='text/css'> -->

<style type="text/css">
/*body {
    height: 40vh;
    padding: 0;
    margin: 0;
    overflow: hidden;
}*/

.bubbles-wrapper {
    position: relative;
    top: 50%;
    width: 50%;
    padding-left: 2%;
    text-align: left;
    -webkit-transform: translateY(-50%);
            transform: translateY(-50%);
    z-index: 1;
}
.bubbles {
    position: relative;
    display: inline-block;
    width: 10px;
    height: 10px;
    margin: auto;
    border-radius: 100%;
    -webkit-animation-name: up-down;
            animation-name: up-down;
    -webkit-animation-duration: 1.7s;
            animation-duration: 1.7s;
    -webkit-animation-timing-function: cubic-bezier(.42, 0, .58, 1);
            animation-timing-function: cubic-bezier(.42, 0, .58, 1);
    -webkit-animation-iteration-count: infinite;
            animation-iteration-count: infinite;
    -webkit-animation-fill-mode: both;
            animation-fill-mode: both;
}
#b1 {
    background-color: #8861A4;
}
#b2 {
    background-color: #2495C1;
    -webkit-animation-delay: 100ms;
            animation-delay: 100ms;
}
#b3 {
    background-color: #48BB6D;
    -webkit-animation-delay: 200ms;
            animation-delay: 200ms;
}
#b4 {
    background-color: #F1C500;
    -webkit-animation-delay: 300ms;
            animation-delay: 300ms;
}
#b5 {
    background-color: #F35957;
    -webkit-animation-delay: 400ms;
            animation-delay: 400ms;
}
@-webkit-keyframes up-down {
    0% {-webkit-transform: translateY(-50%) scale(0.2);transform: translateY(-50%) scale(0.2);}
    50% {-webkit-transform: translateY(50%) scale(1.2);transform: translateY(50%) scale(1.2);}
    100% {-webkit-transform: translateY(-50%) scale(0.2);transform: translateY(-50%) scale(0.2);}
}
@keyframes up-down {
    0% {-webkit-transform: translateY(-50%) scale(0.2);transform: translateY(-50%) scale(0.2);}
    50% {-webkit-transform: translateY(50%) scale(1.2);transform: translateY(50%) scale(1.2);}
    100% {-webkit-transform: translateY(-50%) scale(0.2);transform: translateY(-50%) scale(0.2);}
}

.display-none {
  display: none;
}

.selected {
    background-color: brown;
    color: #FFF;
}


.style-3::-webkit-scrollbar-track
{
	-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
	box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
	background-color: #f4f4f4;
}

.style-3::-webkit-scrollbar
{
	width: 4px;
	height: 4px;
	background-color: #f4f4f4;
}

.style-3::-webkit-scrollbar-thumb
{
	background-color: #909090;
}
.style-3 {
	 overflow: hidden;
}
.style-3:hover {
	 overflow: scroll;
}

#messagedddd a{
	color: #E1E3E7;
	text-decoration: underline;

}

</style>
<link rel="stylesheet" href="../assets/css/time.css" />
</head>
<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user']; ?> ">
<input type="hidden" id="usertype2" name="usertype2" value="<?php echo $type; ?> ">

<div  id="ticketInformation">

<div class="page-title-cont clearfix" style=" margin-bottom: 10px; margin-top: 10px ; ">

	<div class="title" style="margin-top: -1%;">

		<span style="font-size: 22px; font-weight: bolder"> Ticket ID: </span> 
		<span id="viewtktcode" style="font-size: 22px; font-weight: 300;"><?php echo $fetch_ticketdata['ticketcode'] ?></span>
		
			<?php 

				if($fetch_ticketdata['status'] == 'O'){
					echo '<div class="badge" style="background: red; padding: 7px; font-size: 12px;">OPEN</div>';
				}
				elseif($fetch_ticketdata['status'] == 'C'){
					echo '<div class="badge" style="background: green; padding: 7px; font-size: 12px">SOLVED</div>';
				}
				elseif($fetch_ticketdata['status'] == 'P'){
					echo '<div class="badge" style="background: orange; padding: 7px; font-size: 12px">PENDING</div>';
				}
				elseif($fetch_ticketdata['status'] == 'F'){
					echo '<div class="badge" style="background: purple; padding: 7px; font-size: 12px">FORWARD</div>';
				}
				elseif($fetch_ticketdata['status'] == 'W'){
					echo '<div class="badge" style="background: purple; padding: 7px; font-size: 12px">WARRANTY</div>';
				}
				elseif($fetch_ticketdata['status'] == 'D'){
					echo '<div class="badge" style="background: purple; padding: 7px; font-size: 12px">DAMAGED</div>';
					
				}

			?>
				


					
		<div class="badge" style="background: #4CB655; padding: 7px; font-size: 12px"><span id="showpriority"> <?php echo strtoupper($fetch_ticketdata['priority']) ?> </span> PRIORITY

		</div>	
		<div class="badge pull-right" style="background: purple; cursor: pointer; padding: 10px; font-size: 12px">
			<span id="showtimeline" class="showtimeline"> Hide Timeline</span>
		</div>	
		<!-- <div class="pull-right" style="padding: 7px; font-size: 12px">
			<input typ e="button" class="btn btn-primary" value="Show Timeline" /> 
			 <button type="submit" id="submit-reply"  class="btn btn-primary pull-right" style="margin-left:5px; height: 30px; padding: 10px; background-color: green;">
			    <font size='2'><b><i class="fa fa-reply" aria-hidden="true"></i> Show Timeline</b>
			    </font>
			</button> =
		 </div> -->
<!-- 
		<a href="./home.php?token=<?php echo $tokenCreateTicket; ?>" class="pull-right" style="height: 40px; padding: 10px; background-color: purple; font-size: 14px; color: white">
            <i class="fa fa-ticket" aria-hidden="true"></i>

            <p class="hidden-lg hidden-md" style=" background-color: purple; font-size: 14px; color: white"><b>Create Ticket</b></p>
            <b><span id="ticket"> Accept Ticket</span></b>

        </a> -->

	
	
	</div>
</div>

	
<div class="content" style=" border-top: 1px solid #949494; ">
	<div class="row" >
		<div class="col-md-12" id="ticketTimeline" style="display: inline; padding-top: 1% ">
			<label id="showtimeline" class="showtimeline" style="width: 100%; background: linear-gradient(60deg, #43a047, #66bb6a); font-size: 1.3em; padding:5px; color: #fff; cursor: pointer;"> 
		    	<i class="fa fa-list-ul"></i> &nbsp;Timeline of This Ticket
		    </label>
		<center>
		<div class="style-3" style="display: inline-block;   overflow:auto; width: 100%;">
				
			<ul class="timeline timeline-horizontal" style=" max-height: 2000px; margin-top: 3em">
				<?php
					$tktCode = $fetch_ticketdata["ticketcode"];
					$getTktTimeline = mysqli_query($db->connect(), "SELECT t1.*, t2.`fullname` FROM `tkt_timeline` t1 
						INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`actionby`
						WHERE t1.`ticket_id` = '$tktCode' 
						ORDER BY  t1.`id` ASC ");

					if($getTktTimeline != false){
			  			if(mysqli_num_rows($getTktTimeline)>0)
			  			{
			  				while($fetch_timeline = mysqli_fetch_array($getTktTimeline,MYSQLI_ASSOC)){
				?>
				<li class="timeline-item" style=" width: auto; max-height: 2000px; text-align: left;">
					
					<?php
						if($fetch_timeline['action'] == "Create")
						{
							echo '<div class="timeline-badge primary"><i class="fa fa-pencil" aria-hidden="true"></i>';
						}
						else if($fetch_timeline['action'] == "Accept")
						{
							echo '<div class="timeline-badge warning"><i class="fa fa-check-square-o" aria-hidden="true"></i>';
						}
						else if($fetch_timeline['action'] == "Close")
						{
							echo '<div class="timeline-badge success"><i class="fa fa-check-circle-o" aria-hidden="true"></i>';
						}
						else if($fetch_timeline['action'] == "Forward")
						{
							echo '<div class="timeline-badge info"><i class="fa fa-share" aria-hidden="true"></i>';
						}
						else{
							echo '<div class="timeline-badge danger"><i class="fa fa-cogs" aria-hidden="true"></i>';
						}

					?>
					</div>
					<div class="timeline-panel" style="background-color: #FDFBFB; width: auto; color: #000">
						<div class="timeline-heading">
							<h4 class="timeline-title" style="font-size: 16px"><?php echo "<b>".$fetch_timeline['action']."</b> by ".$fetch_timeline['fullname'].
							" - <i>".$fetch_timeline['actionby']."</i>" ?></h4>
							<p><small class="text-muted"><i class="glyphicon glyphicon-time"></i> 
								<?php print_r(getTimeDiff($fetch_timeline['actionDate'] )) ?> ago
								&nbsp;&nbsp; <?php echo $fetch_timeline['actionDate']; ?></small></p>
						</div>
						<div class="timeline-body"  style="font-size: 14px; overflow: auto;">
							<p><?php echo "<b>Problem:</b> ". $fetch_timeline['prblmdesc']; ?></p>
						</div>
					</div>
				</li>
				<?php
							}
						}
					}
				?>

			</ul>
			
		</div>
	</center>
</div>
	</div>

	<div class="container-fluid" style="">
		<div class="row">
			<div class="col-md-4">
				<div class="card">
					<div class="card-header"  style="height: 3em;" data-background-color="green">
					  <h4 class="title"  style="margin-top: -8px;"><strong>Ticket Info</strong></h4>
					  <!-- <p class="category">Add Group Quitely</p> -->
				  </div>
					<div class="card-content">
						<table style="height: 350px">
							<tr>
								<td width="45%" style="font-weight: bold; font-size: 14px; color: #4B4B4B">
									Ticket User
								</td>
								<td width="2%">:</td>
								<td>
									<span id="showContactno" style="font-weight: 500; color: #040D4A; font-size: 14px;">
										<?php echo $fetch_ticketdata['fullname'] ?> - 
									</span> 
									<span id="showName" style="font-weight: 500; color: #040D4A; font-size: 14px;">
										<?php echo $fetch_ticketdata['staffid'] ?></span>
								</td>
							</tr>
							<!-- <tr>
								<td width="45%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
									Staff Name
								</td>
								<td width="2%">:</td>
								<td>
									<span id="showContactno" style="font-weight: 500; color: #040D4A; font-size: 14px;">
										<?php echo $fetch_ticketdata['fullname'] ?>
									</span>
								</td>
							</tr> -->
							<tr>
								<td width="45%" style="font-weight: bold; font-size: 14px; color: #4B4B4B">
									Email
								</td>
								<td width="2%">:</td>
								<td>
									<span id="showEmail" style="font-weight: 500; color: #040D4A; font-size: 14px; color: #AD3A3A">
										<?php echo $fetch_ticketdata['email'] ?>
									</span>
								</td>

							</tr>
							<tr>
								<td width="45%" style="font-weight: bold; font-size: 14px; color: #4B4B4B">
									Contact No
								</td>
								<td width="2%">:</td>
								<td>
									<span id="showEmail" style="font-weight: 500; color: #040D4A; font-size: 14px; color: #AD3A3A">
										<?php echo $fetch_ticketdata['contact1'] ?>
									</span>
								</td>

							</tr>
							<tr>
								<td width="45%" style="font-weight: bold; font-size: 14px; color: #4B4B4B">
									Company
								</td>
								<td width="2%">:</td>
								<td>
									<span id="showCompany" style="font-weight: 500; color: #040D4A; font-size: 14px;">
										<?php echo $fetch_ticketdata['companyname'] ?>
									</span>
								</td>

							</tr>
							
							<tr>
								<td width="45%" style="font-weight: bold; font-size: 14px; color: #4B4B4B">
									Location
								</td>
								<td width="2%">:</td>
								<td>
									<span id="showLoc" style="font-weight: 500; width: 500px; color: #040D4A; font-size: 14px;">
										<?php echo $fetch_ticketdata['locname'] ?>
									</span>
									<input type="hidden" name="showCompany1" id="showCompany1">
								</td>
							</tr>

							<tr style="border-top: 1px solid #ccc">
								<td width="45%" style="font-weight: bold; font-size: 14px; color: #4B4B4B">
									Assigned To
								</td>
								<td width="2%">:</td>
								<td>
									<span id="showLoc" style="font-weight: 500; width: 500px; color: #AD3A3A; font-size: 14px;">
										<?php 

										$getName = mysqli_query($db->connect(), "SELECT `name` as fullname FROM `inv_r_admin` WHERE `staff_id` = '".$fetch_ticketdata['assignto']."' ");
										// echo "SELECT `fullname` FROM `inv_staff_info` WHERE `id` = '$adminid' ";
										if($getName){
											
											if($fetch1 = mysqli_fetch_assoc($getName)){
												// echo "1";
												echo $fetch1['fullname'];
											

											}
											
										}
										
										?> -
									</span>
									<span id="showAssignPerson" style="font-weight: 500; width: 500px; color: #AD3A3A; font-size: 14px;">
										<?php echo $fetch_ticketdata['assignto'] ?>
									</span>
									
								</td>
							</tr>
							<?php 
								if($fetch_ticketdata['pdtcode'] != ""){
							?>
								<tr>
									<td width="45%" style="font-weight: bold; font-size: 14px; color: #4B4B4B">
										Product Code
									</td>
									<td width="2%">:</td>
									<td >
										<span id="showBuild" style="font-weight: 500; width: 500px; color: #AD3A3A; font-size: 14px;">
											<?php echo $fetch_ticketdata['pdtcode'] ?>
										</span>
									</td>
								</tr>
							<?php
								}

							?>

							<tr>
								<td width="45%" style="font-weight: bold; font-size: 14px; color: #4B4B4B">
									Problem
								</td>
								<td width="2%">:</td>
								<td style="overflow: auto;">
									<span id="showBuild" style="font-weight: 500; width: 500px; color: #040D4A; font-size: 14px;">
										<?php echo $fetch_ticketdata['prblmdesc'] ?>
									</span>
								</td>
							</tr>

							<tr>
								<td width="45%" style="font-weight: bold; font-size: 14px; color: #4B4B4B">
									Created At
								</td>
								<td width="2%">:</td>
								<td >
									<span id="showBuild" style="font-weight: 500; width: 500px; color: #040D4A; font-size: 14px;">
										<?php echo $fetch_ticketdata['createdat'] ?>
									</span>
								</td>
							</tr>
							<tr>
								<td width="45%" style="font-weight: bold; font-size: 14px; color: #4B4B4B">
									Last Updated At
								</td>
								<td width="2%">:</td>
								<td >
									<span id="showBuild" style="font-weight: 500; width: 500px; color: blue; font-size: 14px;">
										<?php echo $fetch_ticketdata['updatedat'] ?>
									</span>
								</td>
							</tr>
							<tr>
								<b>Problems:</b>
								<table class="table table-bordered table-hover" style="box-shadow: #000 1px 2px 3px">
									<tr style="background-color: #ccc">
										
										<td width="2%"><b>ID</b></td>
										<td ><b>Problem</b></td>
										<td><b>Status</b></td>
									</tr>
									<tr>
							<?php
									$getprblList = mysqli_query($db->connect(), "SELECT t1.*, t2.`porblem` FROM `tkt_prblm_set` t1
																			INNER JOIN `tkt_prb_cost` t2 ON t2.`id` = t1.`prblmid`
																			WHERE t1.`ticket` = '".$fetch_ticketdata['ticketcode'] ."' 
																			ORDER BY t1.`status` ASC ");
									// echo  "SELECT t1.*, t2.`porblem` FROM `tkt_prblm_set` t1
									// 										INNER JOIN `tkt_prb_cost` t2 ON t2.`id` = t1.`prblmid`
									// 										WHERE t1.`ticket` = '".$fetch_ticketdata['ticketcode'] ."' 
									// 										ORDER BY t1.`status` ASC ";
									if($getprblList){
										
										while($fetch_list = mysqli_fetch_assoc($getprblList)){
							?>


										<td width="2%"><?php echo $fetch_list['prblmid'] ?></td>
										<td>
											
											<?php echo $fetch_list['porblem'] ?>
											<!-- "<br><span class='pull-right'>"
												.$fetch_list['responsible']."</span>" -->
										</td>
										<?php 

											if($fetch_list['status'] == "Done"){
										?>
											<td style="background-color: #0C8B2D; color: #fff"><?php echo $fetch_list['status'] ?></td>

										<?php
											}else{

										?>
											<td style="background-color: #D3423D; color: #fff"><?php echo $fetch_list['status'] ?></td>
										<?php
											}
										?>
							</tr>

							<?php
										}
										
									}
							?>


						</table>
					</div>
				</div>
			</div>
			

			<div class="col-md-8">
				<div class="card">
					<div class="col col-md-12" >
							<div class="card-header" style="height: 3em;" data-background-color="green">
									  <h4 class="title" style="margin-top: -8px;"><strong>Ticket Replies</strong></h4>
									  <!-- <p class="category">Add Group Quitely</p> -->
							  </div>
		
					</div>
					<div class="col-md-12" style=" margin-left: 4.3%;" >
					<div class="row">
						<div class="col-md-11 style-3" id="ticketReplyView" style="max-height: 550px; overflow-x: hidden; margin-top: 5px; background: #fff; box-shadow: 1px 3px 3px #ccc; border: 1px #ccc solid">

							<?php
								$getTktComment = mysqli_query($db->connect(), "SELECT t1.*, t2.`fullname` FROM `tkt_comment` t1 
									INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`commentby`
									WHERE t1.`ticketcode` = '$tktCode' 
									ORDER BY  t1.`commentat` ASC ");

								if($getTktComment != false){
						  			if(mysqli_num_rows($getTktComment)>0)
						  			{
						  				while($fetch_comment = mysqli_fetch_array($getTktComment,MYSQLI_ASSOC)){

						  					if($fetch_comment['commentby'] != $_SESSION['login_user']){

						  	?>

						  				<div class="row" style="margin-left: 5px">
						  					<span id="msgHolder" class="pull-left" style="font-size: 10px; margin-top: 5px; color: #1d1d1d">~<?php echo $fetch_comment['fullname']."-".$fetch_comment['commentby'] ?></span>
						  				</div>

						  				<div class="row" style="margin-left: 5px;  max-width: 90%">
						  					<div class="form-group pull-left"
						  					 style="background: #C9C9C9; border-radius: 0px 15px 15px 15px; 
						  					 		padding: 5px 10px 5px 10px; margin-top: .3%;
						  					 		max-width: 90%; overflow-wrap: break-word;">
												<!-- <span id="msgHolder"  style="font-size: 12px"><b><?php echo $fetch_comment['fullname']."-".$fetch_comment['commentby'] ?></b></span> -->
												<p id="message" style="font-size: 13px; ">
													<?php echo $fetch_comment['comment']; ?>
													
												</p>
												<span id="msgTime" class="pull-right" style="font-size: 10px;  color: #9A9898" ><?php echo $fetch_comment['commentat']; ?></span>
												
											</div>
										</div>

											<!-- <br><br><br><br> -->
						  					

						  	<?php 
						  					}
						  					else{

						  	?>
						  				<div class="row pull-right" style="margin-right: 5px; margin-top: 2px; max-width: 90%">
							  			
							  				<div class="form-group pull-right" id="messagedddd" 
							  						style="background: #2F78B2; color: #fff;  border-radius: 15px 15px 0px 15px; 
							  								padding: 5px 10px 5px 10px; margin-top: .3%; max-width: 90%; ">
												<!-- <span id="msgHolder" ><b>Sanower Tamjit</b></span> -->
												<p id="message" style="font-size: 13px; overflow-wrap: break-word; ">
													<?php echo $fetch_comment['comment']; ?>
												<span id="msgTime" class="pull-right" style="font-size: 10px;  color: #D1D0D0" >
													<?php echo $fetch_comment['commentat']; ?></span>
											</div>
										</div>
										<div class="row">  
											
										</div>

											

						  	<?php
						  					}
							?>	

								

							<?php
									}
								}
								else{

							?>
								<center >
									<hr>
									<h4 style="color: red">No Reply Found</h4>
									<hr>
								</center>

							<?php
								}
							}

							?>
							
								<br>

						<div > 

						<div class="col-md-1">
						</div>

						</div>
						<!-- <div class="row" style="margin-bottom: -2.5em; display: none">  
							<div class="col-md-12" id="prbdescdivView">
								<div class="form-group label-floating is-empty" > -->
                                    <!-- <label class="control-label" style="text-align: left;  font-size: 15px; font-weight: bold; color: #757575"> &nbsp;Put Your Reply Here ...</label> -->
                                    <?php

										// if($fetch_ticketdata['status'] != "C"){

									?>
								 		<!-- <textarea autofocus="autofocus" placeholder="Put Your Reply Here ..."  class="form-control"  
								 		style="box-shadow: 1px 1px 2px 1px #CCC; color: #000; border: 0px #ccc solid; width: 100%; padding-left: 5px" name="replyMsgtxt" id="replyMsgtxt"  rows="2" data-gramm="true"></textarea> -->

								 	<?php
								 		// }else{
								 	?>
								 		<!-- <textarea autofocus="autofocus" disabled="disabled" placeholder="Put Your Reply Here ..." class="form-control"  style="box-shadow: 1px 1px 2px 1px #CCC; color: #000; border: 0px #ccc solid; width: 100%; padding-left: 5px" name="replyMsgtxt" id="replyMsgtxt"  rows="2" data-gramm="true"></textarea> -->
								 	<?php
								 		// }
								 	?>
							<!-- 	</div>
							</div> -->
						<!-- </div> -->
					</div>
					</div>
					</div>

					
					<?php 

						if($fetch_ticketdata['status'] == 'C'){
					?>
						<center >
							<br><br><hr>
							<h4 style="color: red"><i>Reply , Forward &amp; Close</i> Option <b>Disable</b>.Due To The Ticket Has <b>Solved</b>. </h4>
							<hr>
						</center>
					<?php
						}

						else{

					?>
					
					<div class="col-md-11" style=" margin-left: 1.23em;">
						<div class="cont clearfix">
							<p class="bg-danger" style="display:none"></p>							

								
								<div class="row" style="margin-top:0px;  margin-bottom:15px;" id="replydiv">

									<div class="col-md-12" id="prbdescdivView">
										<div class="form-group label-floating is-empty" >
	                                        <!-- <label class="control-label" style="text-align: left;  font-size: 15px; font-weight: bold; color: #757575"> &nbsp;Put Your Reply Here ...</label> -->
	                                        <?php

												if($fetch_ticketdata['status'] != "C"){

											?>
										 		<textarea autofocus="autofocus" placeholder="Put Your Reply Here ..."  class="form-control mceEditor"  style="margin-top: -1.5em; box-shadow: 1px 1px 2px 1px #C2D7FA; color: #000; border: 1px #ccc solid; width: 100%; padding-left: 5px" name="replyMsgtxt" id="replyMsgtxt"  rows="2" data-gramm="true"></textarea>

										 	<?php
										 		}else{
										 	?>

										 		<textarea autofocus="autofocus" disabled="disabled" placeholder="Put Your Reply Here ..." class="form-control mceEditor"  style="margin-top: -1.5em; box-shadow: 1px 1px 2px 1px #C2D7FA; color: #000; border: 1px #ccc solid; width: 100%; padding-left: 5px" name="replyMsgtxt" id="replyMsgtxt"  rows="2" data-gramm="true"></textarea>
										 	<?php
										 		}
										 	?>
										</div>
									</div>
									<div class="col col-sm-10" style="margin-top: -2%;" id="frwCloseDiv">
										<div class="form-group">

									<?php 

										
									?>

										<input type="radio" checked name="frwClose" id="nullradio" value="null"> 
					            		<b style="font-size: 16px;">Message Mode</b>&nbsp;&nbsp;

										<input type="radio" name="frwClose" id="forward" value="forward"> 
										<b style="font-size: 16px;">Forward</b> 
										&nbsp;&nbsp;

								<?php

						              	// $checkSupport = mysqli_query($db->connect(), "SELECT `headid`,`participants` FROM `tsk_team` 
						               //  	WHERE `issupport` = '1' ");

						               //  if($checkSupport){
						               //    if(mysqli_num_rows($checkSupport)>0)
						               //        {
						               //          $a = array();
						               //          $check = false;
						               //          while($checkData= mysqli_fetch_array($checkSupport,MYSQLI_ASSOC)){
						               //              $a[] = $checkData['headid'];
						               //              $prtipantsJson = json_decode($checkData['participants'], true); 
						               //              foreach ($prtipantsJson as $objs) {
						               //                // print_r($objs['i']);
						               //                // if($admin_id != $objs['i'])
						               //                $a[] = $objs['i'];
						               //                if (in_array($admin_id, $a) || $admin_id == '209567' || $admin_id == '16490' || $admin_id == '13856')
						               //                {

						               //                  $check = true;

						                if($first_assign_user == $_SESSION['login_user']){


						            ?>
					            		<input type="radio" name="frwClose" id="close" value="close"> 
					            		<b style="font-size: 16px;">Close</b>&nbsp;&nbsp;
						            <?php                    
						                }
						                //               if($check)
						                //               	break;
						                //             }
						                //             if($check)
						                //               break;
						                //           }
						                //       }
						                // }

						            	if($first_assign_user != $_SESSION['login_user']){
										
									?>
										<input type="radio" name="frwClose" id="directforward" value="directforward"> 
					            		<b style="font-size: 16px;">Direct Forward to <?php echo $first_assign_user ?> (First Agent)</b>&nbsp;&nbsp;
					            	<?php
					            		}
					            	?>
										</div>
									</div>

									<div class="col col-sm-12">
										<div class="cont no-padding no-border">
											<div class="form-group"  id="forwardDiv" >
												<!-- <label for="transferToDept">Transfer to Department:</label> -->

										<?php 
											if($fetch_ticketdata['pdtcode'] != ""){
										?>		
											<div class="col-md-3">
												<div class="form-group label-floating is-empty">
												  	<select name="pdtStatus" id="pdtStatus" class="form-control" style="box-shadow: 0px 1px 3px #82C4F5; font-size: 16px;  width: 100%;">
												  		<option value="null">Select Product Status</option>
												  		<option value="Damage">Damage</option>
												  		<option value="Warranty">Warranty</option>
												  		
												  	</select>
													<span class="material-input"></span>
												</div>
											</div>
										<?php
											}
										?>
											<div class="col-md-3">
												<div class="form-group label-floating is-empty">
												  	<select name="locationViewTkt" id="locationViewTkt" class="form-control" style="box-shadow: 0px 1px 3px #82C4F5; font-size: 16px; width: 100%;">
												  		<option value="null">Select Location</option>
												  	</select>
													<span class="material-input"></span>
												</div>
											</div>
											<!-- <div class="col-md-3">
												<div class="form-group label-floating is-empty">
												  	<select name="prbltopic12" id="prbltopic12" class="form-control">
												  		<option value="null">Select Department</option>
												  		<option value="MIS">MIS</option>
												  		
												  	</select>
													<span class="material-input"></span>
												</div>
											</div> -->
											<div class="col-md-3">
												<div class="form-group label-floating is-empty">
												  	<select name="locationViewTkt" id="teamViewTkt" class="form-control" style="box-shadow: 0px 1px 3px #82C4F5; font-size: 16px; width: 100%;">
												  		<option value="null">Select Team</option>
												  		<!-- <option value="Test">Test</option>
												  		<option value="AAAAA">AAAAA</option>
												  		<option value="Support">Support</option>
												  		<option value="213">213</option> -->
												  	</select>
													<span class="material-input"></span>
												</div>
											</div>

											<div class="col-md-3">
												<div class="form-group label-floating is-empty">
												  	<select name="teamMemberTkt" id="teamMemberTkt" class="form-control" style="box-shadow: 0px 1px 3px #82C4F5; font-size: 16px; width: 100%">
												  		<option value="null">Assign to</option>
												  		<!-- <option value="Test">Test</option>
												  		<option value="AAAAA">AAAAA</option>
												  		<option value="Support">Support</option>
												  		<option value="213">213</option> -->
												  	</select>
													<span class="material-input"></span>
												</div>
											</div>
											
											<!-- <div class="col-md-5" id="prbDiv">
												<div class="form-group label-floating is-empty">
												  	<select name="problem" id="problem" class="form-control" >
												  		<option value="null">Select Problem</option>
												  	</select>
													<span class="material-input" id="showprblmtopic"></span>
												</div>
											</div> -->
	
											
								
								<!-- <div class="col-md-4" id="prioritydiv">
									<div class="form-group label-floating is-empty">
									  	<select name="priority" id="priority" class="form-control" >
									  		<option value="null">Set Priority</option>
									  		<option value="high">High</option>
									  		<option value="medium">Medium</option>
									  		<option value="low">Low</option>
									  	</select>
										<span class="material-input"></span>
									</div>
								</div> -->
								

								<!-- <div class="col-md-7" id="prbdescdivView">
								
									<div class="form-group label-floating is-empty">
										<label class="control-label" style="text-align: left;  font-weight: 500; color: #626263"> Write Problem Description Here...</label>
										<textarea class="form-control" name="replyMsgtxt" id="replyMsgtxt"  rows="3" data-gramm="true"></textarea>
										<span class="material-input"></span>
									</div>
								</div> -->

							
							</div>
										</div>

										<!-- <div class="row">
											<div class="col-md-12">
												
												  	<input type="checkbox" id="is_active" name="is_active" style="zoom: 2;  padding: 5px;" value="is_active" checked> <span style="font-size: 18px; color: #ff3000"> &nbsp;Mark As Closed? </span><br>
													<span class="material-input"></span>
												
											</div>
										</div> -->
										<?php

											if($fetch_ticketdata['status'] != "C"){

										?>
										<input type="hidden" id="list_prblmSolveId" name="list_prblmSolveId" />
										<button type="submit" id="submit-reply"  class="btn btn-primary pull-left" style=" background-color: green; padding: 10px">
		                                    <font size='2'><b><i class="fa fa-reply" aria-hidden="true"></i> &nbsp;Reply</b>
		                                    </font>
		                                </button>
										
										<!-- <input type="submit" name="submit-reply" id="submit-reply" style="background-color: green; font-weight: bolder" class="btn btn-strong-blue pull-right" value="Submit reply"> -->
										<?php 
											}
										?>
									</div>

								</div>
							</form>
						</div>
					</div>
					<?php
						}
					?>
				</div>
			</div>

		</div>
	</div>
</div>
</div>

<input type="hidden" id="solvedPrblmids" disabled="disabled">



<div class="row modal" id="solveprblmDialog" style=" overflow: auto;">
    <div class="col-md-3"></div>
    <div class="col-md-6 modal-contenttkt" style="margin-top: -8em;"">
        <span class="close" id="closeSolvePrblmDialog" style="color: #FF0000; font-size: 26px"><i class="fa fa-close"></i></span>
        <h4><b>Check Those Problem Which You Are Solved Against This Ticket</b></h4>
        <div class="form-group label-floating is-empty">
        	<div id="selectedProblemView" style="max-height: 350px; overflow: auto; box-shadow: 0px 1px 3px #ccc">
	            <table class="table table-bordered" id="showselectedPrb">
		            <thead>
		                <th width="5%"><b><input type="checkbox" name="checkSeletedPrb" id="checkSeletedPrb"></b></th>
		                <th width="75%"><b>Problem</b></th>
		                <th width="15%"><b>Status</b></th>
		                <th width="5%"><b>Point</b></th>
		            </thead>

		            <tbody >
		            </tbody>
		                

		        </table>
		    </div>
		    <!-- <br> -->
		    <label id="CategoryProblem" style="width: 100%; display: none; background-color: #6887B4; padding:5px; color: #fff; cursor: pointer;"> 
		    	<i class="fa fa-list-ul"></i> &nbsp;Problem Against It's Category 
		    	<span class="pull-right"><i id="changeCatPrbArrow" class="fa fa-arrow-down"></i></span>
			</label>
	        <div id="categoryProblemView" style="max-height: 350px; display: none; overflow: auto; box-shadow: 0px 1px 3px #ccc; display: none">
	        	<div class="form-group label-floating is-empty"  style="margin-top: -1%; border: 1px #1d1d1d; margin-left: 10px; margin-right: 10px">
					<!-- <label class="control-label" id="editsrcCategorizedPrblmView">Search</label> -->
					<input type="text" id="srcCategorizedPrblmView"  placeholder="Search Problem"  name="srcCategorizedPrblmView" class="form-control" >
					
				</div>
		        <table class="table table-bordered" id="showcategorizedPrb" style="">
		            <thead style="background-color: #2EB41F; color: #fff">
		                <th width="5%"><b>Select</b></th>
		                <th width="80%"><b>Problem</b></th>
		                <th width="5%"><b>Point</b></th>
		            </thead>

		            <tbody>
		            	
		            </tbody>
		                

		        </table>
		    </div>
		    <br>
		    <label id="OtherProblem" style="width: 100%; background-color: #6887B4; padding:5px; color: #fff; cursor: pointer;"> 
		    	<!-- <i class="fa fa-list-ul"></i> &nbsp;Problem Against Other's Category -->
		    	<i class="fa fa-list-ul"></i> &nbsp;Other Problems
		    	<span class="pull-right"><i id="changeotherPrbArrow" class="fa fa-arrow-down"></i></span>
		    </label>
		    <div id="srcDiv" class="form-group label-floating is-empty" style="display: none; margin-top: -1%; border: 1px #1d1d1d; margin-left: 10px; margin-right: 10px">
				<!-- <label class="control-label" id="editsrcOtherPrblmView">Search</label> -->
				<input type="text" id="srcOtherPrblmView"  placeholder="Search Problem" name="srcOtherPrblmView" class="form-control" >
				
			</div>
	        <div id="otherProblemView" style="max-height: 350px; overflow: auto; box-shadow: 0px 1px 3px #ccc; display: none">

				
		        <table class="table table-bordered" id="showOtherPrb">
		            <thead style="background-color: #20A611; color: #fff">
		                <th width="5%"><b>Select</b></th>
		                <th width="12%"><b>Category</b></th>
		                <th width="70%"><b>Problem</b></th>
		                <th width="3%"><b>Point</b></th>
		            </thead>

		            <tbody>
		            	
		            </tbody>
		                

	        	</table>
	        </div>
	            
        </div>

        <button type="submit" id="cancelSolvePrblm"  class="btn btn-primary" style=" background-color: #DF3A3A; box-shadow: 1px 1px 5px #5c5c5c;  color: #fff;  padding: 7px">
            <font size='2'><b><i class="fa fa-close"></i> Cancel </b>
            </font>
        </button>
        <button type="submit" id="submitSolvePrblm"  class="btn btn-primary" style=" background-color: green; box-shadow: 1px 1px 5px #5c5c5c;  color: #fff;  padding: 7px">
            <font size='2'><b><i class="fa fa-save"></i> Submit </b>
            </font>
        </button>
        
    </div>
</div>

<?php

	if($fetch_ticketdata['ticketcode'] == ""){
?>
<!-- 	<script type="text/javascript">
		$("#ticketInformation").html("<center><h2 style='color:red'><b>You have no permission to access this ticket.</b></h2></center>")
		$("#frwCloseDiv").hide();
		$("#prbdescdivView").html("<center><h4 style='color:red'><b>You have no permission to access this ticket.</b></h4></center>");
		$("#submit-reply").hide();
	</script> -->
<?php
	}
	else{

		$alluser = array();

		$tktCodeeee = $fetch_ticketdata['ticketcode'];

		$getAllTicketHandler = "SELECT t7.`actionby`
						FROM `tkt_timeline` t7
						WHERE t7.`ticket_id` = '$tktCodeeee' AND t7.`action` = 'Accept'";

		$executegetAllTicketHandler = mysqli_query($db->connect(),$getAllTicketHandler);

		if($executegetAllTicketHandler){
			if(mysqli_num_rows($executegetAllTicketHandler) > 0){
				while($fetch_check = mysqli_fetch_array($executegetAllTicketHandler, MYSQLI_ASSOC)){
					array_push($alluser,$fetch_check['actionby']);
				}
			}
		}

		// print_r($alluser);
		in_array($admin_id, $alluser, TRUE);


		$chkQuery = "SELECT t1.`ticketcode`,t1.`staffid`,t1.`assignto`,
					(SELECT t2.`headid`
						FROM `tsk_team` t2
						INNER JOIN `tkt_user_group` t3 ON t3.`id` = t2.`mgrpid`
						WHERE t2.`participants` LIKE CONCAT('%', t1.`assignto` ,'%') LIMIT 1) as headid,
					(SELECT t3.`headid`
						FROM `tsk_team` t2
						INNER JOIN `tkt_user_group` t3 ON t3.`id` = t2.`mgrpid`
						WHERE t2.`participants` LIKE CONCAT('%', t1.`assignto` ,'%') LIMIT 1) as mheadid
					FROM `tkt_create` t1 WHERE t1.`ticketcode` = '$tktCodeeee' ";

		// echo $chkQuery;



		$check = mysqli_query($db->connect(),$chkQuery);
		if($check){
			if(mysqli_num_rows($check) > 0){
				if($fetch_check = mysqli_fetch_array($check, MYSQLI_ASSOC)){
					if(($admin_id == $fetch_check['staffid'] || $admin_id == $fetch_check['assignto'] 
						|| $admin_id == $fetch_check['headid'] || $admin_id == $fetch_check['mheadid'] 
						|| in_array($admin_id, $alluser, TRUE)) || $type == "Developer" || $type == "Admin" ){

?>
	<script type="text/javascript">
		$("#frwCloseDiv").show();
		$("#prbdescdivView").show();
	</script>
<?php
					if($admin_id == $fetch_ticketdata['assignto']){
						// echo "FOUND 2";
						
?>
	<script type="text/javascript">
		$("#frwCloseDiv").show();
	</script>
<?php			
					}
					else{
						// echo "NOT FOUND 2";
?>
	<script type="text/javascript">
		$("#frwCloseDiv").hide();
	</script>
<?php		
					}

				}
				else{
					// echo "NOT FOUND 1";
?>
	<script type="text/javascript">
		$("#ticketInformation").html("<center><h2 style='color:red'><b>You have no permission to access this ticket.</b></h2></center>")
		$("#frwCloseDiv").hide();
		$("#prbdescdivView").html("<center><h4 style='color:red'><b>You have no permission to access this ticket.</b></h4></center>");
		$("#submit-reply").hide();
	</script>
<?php
				}
			}
		}
	}
}
	// if($fetch_ticketdata['staffid'] == $admin_id ){

	// 	if($admin_id != $fetch_ticketdata['createdby']){

?>
	

<?php
	// 	}
	// } 

?>

<!--
<script src="http://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script src="../assets/js/vendor/bootstrap.min.js" type="text/javascript"></script>
-->
<script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>

<script>
    tinymce.init({
      selector: 'textarea#replyMsgtxt',
      height: 50,
      menubar: false,
      toolbar: 'insert | undo redo |  formatselect | bold italic backcolor  | alignleft aligncenter alignjustify ',

      plugins: [
        'advlist autolink lists link image charmap print preview anchor textcolor',
        'searchreplace visualblocks code fullscreen',
        'insertdatetime media table contextmenu paste code help wordcount'
      ],
      // toolbar: 'insert | undo redo |  formatselect | bold italic backcolor  | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
      // content_css: [
      //   '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
      //   '//www.tinymce.com/css/codepen.min.css']
    });

</script>
<script>

	$(document).ready(function () {

		// $('#showselectedPrb').bdt({
            
  //           showEntriesPerPageField: 0,
		// 	showSearchForm: 1
			
  //       });
   //      $('#showcategorizedPrb').bdt({
            
   //          showEntriesPerPageField: 0,
			// showSearchForm: 0
			
   //      });
   //      $('#showOtherPrb').bdt({
            
   //          showEntriesPerPageField: 0,
			// showSearchForm: 0
			
   //      });
		var tktcode1 = $("#viewtktcode").text().trim();

		loadSelectedProduct(tktcode1);
		// loadCategorizedProduct(tktcode1);
		loadOtherProduct(tktcode1);

		$("#forwardDiv").hide();
    	$('#forward').click(function (event) {
	        if ($(this).is(':checked')) {
	            $("#forwardDiv").show();
	            // $("#locationViewTkt").addClass("col-md-12");
	        }
    	});
    	

    	
    	$('#ticketReplyView').animate({
  						scrollTop: $('#ticketReplyView').get(0).scrollHeight}, 1);

    	var clickCount = 0;
    	$('.showtimeline').click(function (event) {
    		clickCount++;
    		if(clickCount%2 == 0){
				$("#ticketTimeline").slideDown();
    			$('#showtimeline').text("Hide Timeline");
    		}else{
    			$("#ticketTimeline").slideUp();
    			$('#showtimeline').text("Show Timeline");
    			// $("#ticketTimeline").fadeIn(500);
    		}
    		
	    });



    $("#checkSeletedPrb").click(function(event){

    	if($(this).prop("checked") == true){
    		$('#showselectedPrb tbody').find('tr').each(function (i, el) {
		        var $tds = $(this).find('td'),
	            SStatus = $tds.eq(2).text();
	            if(SStatus != "Done")
	        		$($(this).find('td:eq(0) input[type=checkbox]') ).prop("checked", true);
		    });
    	}
    	else if($(this).prop("checked") == false){
    		$('#showselectedPrb tbody').find('tr').each(function (i, el) {
		        var $tds = $(this).find('td'),
	            SStatus = $tds.eq(2).text();
	            if(SStatus != "Done")
	        		$($(this).find('td:eq(0) input[type=checkbox]') ).prop("checked", false);
		    });
    	}

	    
	   
	});
		
    var categoryProblemClick = 0;
	$('#CategoryProblem').click(function (event) {
		categoryProblemClick++;
		if(categoryProblemClick%2 == 0){
			$("#categoryProblemView").slideUp();
			$("#changeCatPrbArrow").removeClass();
			$("#changeCatPrbArrow").addClass("fa fa-arrow-down");
		}else{
			$("#categoryProblemView").slideDown();
			$("#changeCatPrbArrow").removeClass();
			$("#changeCatPrbArrow").addClass("fa fa-arrow-up");
		
		}
		
    });

	var otherProblemClick = 0;
	$('#OtherProblem').click(function (event) {
		otherProblemClick++;
		if(otherProblemClick%2 == 0){
			$("#srcDiv").css("display","none");
			$("#otherProblemView").slideUp();
			$("#changeotherPrbArrow").removeClass();
			$("#changeotherPrbArrow").addClass("fa fa-arrow-down");
		}else{
			$("#srcDiv").css("display","block");
			$("#otherProblemView").slideDown();
			$("#changeotherPrbArrow").removeClass();
			$("#changeotherPrbArrow").addClass("fa fa-arrow-up");
			// $("#ticketTimeline").fadeIn(500);
		}
		
    });

	$("#submitSolvePrblm").click(function (event) {
		var arr = [];
		var $this = $(this);

	    
		$("#showselectedPrb tbody input:checkbox").each(function(){
		    var $this = $(this);

		    if($this.is(":checked")){
		    	var str = $this.attr("name").split("[");
		        arr.push(parseInt(str[1]));
		    }else{
		    }
		});

		$("#showcategorizedPrb tbody input:checkbox").each(function(){
		    var $this = $(this);

		    if($this.is(":checked")){
		    	var str = $this.attr("name").split("[");
		        arr.push(parseInt(str[1]));
		    }else{
		    }
		});

		$("#showOtherPrb tbody input:checkbox").each(function(){
		    var $this = $(this);

		    if($this.is(":checked")){
		    	var str = $this.attr("name").split("[");
		        arr.push(parseInt(str[1]));
		    }else{
		    }
		});
		
		arr = removeDuplicates(arr);
		$("#list_prblmSolveId").val(arr);

		$('#solveprblmDialog').css("display","none");

		// alert(arr);
		
	});

	function removeDuplicates(arr){
	    let unique_array = []
	    for(let i = 0;i < arr.length; i++){
	        if(unique_array.indexOf(arr[i]) == -1){
	            unique_array.push(arr[i])
	        }
	    }
	    return unique_array
	}



    $('#close').click(function (event) {
        if ($(this).is(':checked')) {
            $("#forwardDiv").hide();
        }
    });

    $('#directforward').click(function (event) {
        if ($(this).is(':checked')) {
            $("#forwardDiv").hide();
        }
    });

    $('#nullradio').click(function (event) {
        if ($(this).is(':checked')) {
            $("#forwardDiv").hide();
        }
    });
    $('#submit-reply').click(function (event) {
    	tinyMCE.triggerSave();
        if ($("#forward").is(':checked')) {

        	var tktcode = $("#viewtktcode").text().trim();
        	var frw_by = $("#showAssignPerson").text().trim();
        	var location = $("#locationViewTkt option:selected").val().trim();
        	var locationName = $("#locationViewTkt option:selected").text().trim();
        	var team = $("#teamViewTkt option:selected").val().trim();
        	var teamName = $("#teamViewTkt option:selected").text().trim();
        	// var replyMsg = $("#replyMsgtxt").val().trim();
        	var replyMsg=$("#replyMsgtxt").serialize();
        	replyMsg = replyMsg.replace("replyMsgtxt=", "");
        	var assignto = $("#teamMemberTkt option:selected").val().trim();
        	var assigntoName = $("#teamMemberTkt option:selected").text().trim();

        	if(replyMsg.length > 0){
            	frwTicket(tktcode,frw_by,location,locationName,team,teamName,replyMsg,assignto);
        	}else{
        		demo.showNotification('top','center','Please Put Your Reply','4');
        	}
            

        }
        else if ($("#close").is(':checked')) {
        	
        	// var replyMsg=$("#replyMsgtxt").val().trim();
        	var replyMsg=$("#replyMsgtxt").serialize();
    		replyMsg = replyMsg.replace("replyMsgtxt=", "");
        	if(replyMsg.length > 0){

	        	var assign=$("#loginid").val().trim();
	        	// var msg=$("#replyMsgtxt").val().trim();
	        	var msg=$("#replyMsgtxt").serialize();
        		msg = msg.replace("replyMsgtxt=", "");
	        	var arr_prblmids=$("#list_prblmSolveId").val().trim();
	        	var tktcode = $("#viewtktcode").text().trim()

				var queryString = 'token=close&assign='+assign+'&admin='+assign+'&msg='+msg+'&tktcode='+tktcode; 
				// alert(queryString); 
	        	jQuery.ajax({
					url: "../Models/ticket_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		            	console.log(response);
		                // $("#datatable").html(response);
		               	if(response.trim() == "true"){

		               		demo.showNotification('top','center','<i>Ticket Close Successfully</i>','2');
		               		addPointSolvePrb(tktcode, arr_prblmids, assign);
		               		setTimeout(function(){  
		            			window.location.href ="home.php?token=Q3JlYXRlVGlja2V0&tag=solved";
		            		}, 1500);
							

		               	}else{
		               		demo.showNotification('top','center','<i>Couldnot Close Ticket. Please Try Again.</i>','4');
		               	}

		            },
		            error:function (xhr, ajaxOptions, thrownError){

		            }
		         });
	        }else{
        		demo.showNotification('top','center','Please Put Your Reply','4');
        	}
        	 
        }
        else if($("#directforward").is(':checked')) {

        	var tktcode = $("#viewtktcode").text().trim();
        	var frw_by = $("#showAssignPerson").text().trim();
        	var location = "<?php echo $firstUserLoc; ?>";
        	var locationName = "<?php echo $firstUserLocName; ?>";
        	var team = "<?php echo $firstUserTeamid; ?>";
        	var teamName = "<?php echo $firstUserTeamName; ?>";
        	// var replyMsg = $("#replyMsgtxt").val().trim();
        	var replyMsg=$("#replyMsgtxt").serialize();
        	replyMsg = replyMsg.replace("replyMsgtxt=", "");
        	var assignto = "<?php echo $first_assign_user; ?>";

        	// alert(location+"#"+locationName+"#"+team+"#"+teamName+"#"+replyMsg+"#"+assignto);

        	if(replyMsg.length > 0){
            	frwTicket(tktcode,frw_by,location,locationName,team,teamName,replyMsg,assignto);
        	}else{
        		demo.showNotification('top','center','Please Put Your Reply','4');
        	}
            
        }
        else {
       		
	        // var replyMsg=$("#replyMsgtxt").val().trim();
	        var replyMsg=$("#replyMsgtxt").serialize();
	        replyMsg = replyMsg.replace("replyMsgtxt=", "");
        	if(replyMsg.length > 0){

	    		var commentby=$("#loginid").val().trim();
	        	// var msg=$("#replyMsgtxt").val().trim();

		        var msg=$("#replyMsgtxt").serialize();
	        	msg = msg.replace("replyMsgtxt=", "");

				var queryString = 'token=comment&commentby='+commentby+'&msg='+msg+'&tktcode='+$("#viewtktcode").text().trim(); 
				// alert(queryString); 
	        	jQuery.ajax({
					url: "../Models/ticket_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		            	console.log(response);
		                // $("#datatable").html(response);
		               	if(response.trim() == "true"){

		               		document.location.reload(true)

		               	}else{
		               		demo.showNotification('top','center','<i>Couldnot Post Comment In This Ticket. Please Try Again.</i>','4');
		               	}

		            },
		            error:function (xhr, ajaxOptions, thrownError){

		            }
		        });
        	}else{
        		demo.showNotification('top','center','Please Put Your Reply','4');
        	}
        	
        	
        }
    });
});
    $(document).ready( function () {
    


		$("form").submit(function(){
			//alert('Form is submitting....');
			// Or Do Something...
			return false;
		});
		$( "form" ).keypress(function() {
		  return event.keyCode != 13;
		});
		$("#locationViewTkt").select2({
				 
		});
		$("#pdtStatus").select2({
				  
		});

		$("#teamViewTkt").select2({
				
		});
		$("#teamMemberTkt").select2({
				
		});

		$("#locationViewTkt").on("change",function() {
		    var location = this.value;
		    loadTeam(location.trim());
		}); 
		$("#teamViewTkt").on("change",function() {
		    var team = this.value;
		    loadTeamMember(team.trim(),$("#loginid").val().trim());
		}); 


    });
</script><!-- 
<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script> -->

 <script src="../assets/newjs/jquery-2.1.1.min" type="text/javascript"></script>
<script type="text/javascript">
/// On page start
	$(window).load(function() {
        loadData();
        loadLcoaiton();
        $("#hidnidname").css("display", "none");
        $("#loading").css("display", "none");
	});

	// $(document).ready(function() {
	//     $('#frwClose').change(function() {
	//         if (this.value == 'Forward') {
	//         	alert(12);
	//             $("#forwardDiv").css("display","inline");
	//         }
	//         else if (this.value == 'Close') {
	//             $("#forwardDiv").css("display","none");
	           
	//         }
	//     });
	// });


	function loadLcoaiton(){
		 var token="getLocation";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	console.log(response);
                $("#locationViewTkt").html(response.trim());

            },
            error:function (xhr, ajaxOptions, thrownError){
	            demo.showNotification('top','center','There is an server error. Please Try Again After Some Time','4');

            }
         });
	}



	function loadTeam(locaiton){
		var token="getTeam";
        var queryString = 'token='+token+'&locaiton='+locaiton;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
                $("#teamViewTkt").html(response.trim());

            },
            error:function (xhr, ajaxOptions, thrownError){
	            demo.showNotification('top','center','There is an server error. Please Try Again After Some Time','4');

            	// alert()
            }
        });
	}

	function loadTeamMember(team,userid){
		var token="getTeamMember";

        var queryString = 'token='+token+'&team='+team+'&userid='+userid;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
                $("#teamMemberTkt").html(response.trim());

            },
            error:function (xhr, ajaxOptions, thrownError){
	            demo.showNotification('top','center','There is an server error. Please Try Again After Some Time','4');

            }
         });
	}


	function frwTicket(tktcode,frw_by,location,locationName,team,teamName,replyMsg,assignto){

		var arr_prblmids=$("#list_prblmSolveId").val().trim();
		var userid=$("#loginid").val().trim();
		var token="frwTkt";
        var queryString = 'token='+token+'&tktcode='+tktcode+'&frw_by='+frw_by+'&location='+location+'&team='+team+'&replyMsg='+replyMsg+'&assignto='+assignto;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
            	if(response.trim() == 'true'){

            		addPointSolvePrb(tktcode, arr_prblmids, userid);
            		if(assignto == "null"){
            			demo.showNotification('top','center',"This Ticket (<b>"+tktcode+"</b>) is Successfully Transfer to ("+teamName+" - "+locationName+")",'2');
            		}else{
            			demo.showNotification('top','center',"This Ticket (<b>"+tktcode+"</b>) is Successfully Transfer to ("+assignto+")",'2');
            		}

            		
		        	setTimeout(function(){  
            			window.location.href ="home.php?token=Q3JlYXRlVGlja2V0&tag=pending";
            		}, 1500);
            		// setTimeout(function(){  
            		// 	window.location.reload(true); 
            		// }, 1500);
	            	
            	}
	            else{
	            	demo.showNotification('top','center','Couldnot Transfer Ticket. Please Try Again','4');

	            }

            },
            error:function (xhr, ajaxOptions, thrownError){
	            demo.showNotification('top','center','There is an server error. Please Try Again After Some Time','4');

            	// alert()
            }
        });
	}

	function loadSelectedProduct(ticketID){
		var token="getSelectedPrblm";

        var queryString = 'token='+token+'&tktcode='+ticketID;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
            	var result = response.trim();
            	var result = result.split("#T#");
            	$("#solvedPrblmids").val(result[1]);
            	// alert($("#solvedPrblmids").val());
                $("#showselectedPrb tbody").html(result[0]);


            },
            error:function (xhr, ajaxOptions, thrownError){
	            demo.showNotification('top','center','There is an server error. Please Try Again After Some Time','4');

            }
         });
	}

	function loadCategorizedProduct(ticketID){
		var token="getCategorizedPrblm";

        var queryString = 'token='+token+'&tktcode='+ticketID;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
                $("#showcategorizedPrb tbody").html(response.trim());

            },
            error:function (xhr, ajaxOptions, thrownError){
	            demo.showNotification('top','center','There is an server error. Please Try Again After Some Time','4');

            }
         });
	}

	function loadOtherProduct(ticketID){
		var token="getOtherPrblm";

        var queryString = 'token='+token+'&tktcode='+ticketID;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	console.log("Other Prblm"+response);
                $("#showOtherPrb tbody").html(response.trim());

            },
            error:function (xhr, ajaxOptions, thrownError){
	            demo.showNotification('top','center','There is an server error. Please Try Again After Some Time','4');

            }
         });
	}



	function addPointSolvePrb(tktcode, prblmids, userid){

		var solvedPrblmids = $("#solvedPrblmids").val().trim();
		// alert(prblmids+"///"+solvedPrblmids);

		var checkPrblmid = prblmids.split(',');

		if(solvedPrblmids != "" || solvedPrblmids.length > 0)
		 	solvedPrblmids = solvedPrblmids.split(';');

		// alert(checkPrblmid);
		// alert(solvedPrblmids);



		checkPrblmid = checkPrblmid.filter(val => !solvedPrblmids.includes(val));
		$("#list_prblmSolveId").val(checkPrblmid);
		checkPrblmid = $("#list_prblmSolveId").val();
		// alert(checkPrblmid);

		var queryString = 'token=prblmsolve_point&tktcode='+tktcode+'&prblmids='+checkPrblmid+'&responsible='+userid; 

    	jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	console.log(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
         });

	}

	$.extend($.expr[":"], {
		"containsIN": function(elem, i, match, array) {
		return (elem.textContent || elem.innerText || "").toLowerCase().indexOf((match[3] || "").toLowerCase()) >= 0;
		}
	});


	$("#srcOtherPrblmView").keyup(function () {
	    //split the current value of searchInput
	    var data = this.value.split(" ");
	    //create a jquery object of the rows
	    var jo = $("#showOtherPrb tbody").find("tr");
	    if (this.value == "") {
	        jo.show();
	        return;
	    }
	    //hide all the rows
	    jo.hide();

	    //Recusively filter the jquery object to get results.
	    jo.filter(function (i, v) {
	        var $t = $(this);
	        for (var d = 0; d < data.length; ++d) {
	            if ($($t).text().toLowerCase().indexOf(data[d].toLowerCase()) > -1) {
	                return true;
	            }
	        }
	        return false;
	    })
	    //show the rows that match.
	    .show();
		}).focus(function () {
		    this.value = "";
		    $(this).css({
		        "color": "black"
		    });
		    $(this).unbind('focus');
		}).css({
		    "color": "#C0C0C0"
	});


	$("#srcCategorizedPrblmView").keyup(function () {
	    //split the current value of searchInput
	    var data = this.value.split(" ");
	    //create a jquery object of the rows
	    var jo = $("#showcategorizedPrb tbody").find("tr");
	    if (this.value == "") {
	        jo.show();
	        return;
	    }
	    //hide all the rows
	    jo.hide();

	    //Recusively filter the jquery object to get results.
	    jo.filter(function (i, v) {
	        var $t = $(this);
	        for (var d = 0; d < data.length; ++d) {
	            if ($t.is(":contains('" + data[d] + "')")) {
	                return true;
	            }
	        }
	        return false;
	    })
	    //show the rows that match.
	    .show();
		}).focus(function () {
		    this.value = "";
		    $(this).css({
		        "color": "black"
		    });
		    $(this).unbind('focus');
		}).css({
		    "color": "#C0C0C0"
	});


	



</script>



<script type="text/javascript">


	$('input:radio[name="frwClose"]').change(function() {

	  if ($(this).val() == 'forward') {
		$('#solveprblmDialog').css("display","block");
	  } 
	  else if ($(this).val() == 'close') {
		$('#solveprblmDialog').css("display","block");
	  } 
	  else if ($(this).val() == 'directforward') {
		$('#solveprblmDialog').css("display","block");
	  } 
	  else{

	  }
	});


    $( "#closeSolvePrblmDialog" ).click(function(event) {
	  	$('#solveprblmDialog').css("display","none");
	});

    $( "#cancelSolvePrblm" ).click(function(event) {
    	$("#list_prblmSolveId").val("");
	  	$('#solveprblmDialog').css("display","none");
	});

</script>

</body>
</html>

</html>

<?php

	}
?>