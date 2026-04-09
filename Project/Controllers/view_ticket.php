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
				

					
		<div class="badge" style="background: #4CB655; padding: 7px; font-size: 12px"><span id="showpriority"> <?php echo strtoupper($fetch_ticketdata['priority']) ?> </span> PRIORITY</div>	
<!-- 
		<a href="./home.php?token=<?php echo $tokenCreateTicket; ?>" class="pull-right" style="height: 40px; padding: 10px; background-color: purple; font-size: 14px; color: white">
            <i class="fa fa-ticket" aria-hidden="true"></i>

            <p class="hidden-lg hidden-md" style=" background-color: purple; font-size: 14px; color: white"><b>Create Ticket</b></p>
            <b><span id="ticket"> Accept Ticket</span></b>

        </a> -->	
	</div>
</div>

	
<div class="content" style=" border-top: 1px solid #949494; ">

<!-- <button type="submit" id="submit-reply"  class="btn btn-primary pull-right" style="margin-left:5px; height: 30px; padding: 10px; background-color: green;">
    <font size='2'><b><i class="fa fa-reply" aria-hidden="true"></i> Show Timeline</b>
    </font>
</button> -->
	<div class="row" >
		<div class="col-md-11">
			<center>
			<div style="display:inline-block; width:auto;  overflow-y:auto;">
				
				<ul class="timeline timeline-horizontal">
					<?php
						$tktCode = $fetch_ticketdata["ticketcode"];
						$getTktTimeline = mysqli_query($db->connect(), "SELECT t1.*, t2.`fullname` FROM `tkt_timeline` t1 
							INNER JOIN `inv_staff_info` t2 ON t2.`id` = t1.`actionby`
							WHERE t1.`ticket_id` = '$tktCode' 
							ORDER BY  id ASC ");

						if($getTktTimeline != false){
				  			if(mysqli_num_rows($getTktTimeline)>0)
				  			{
				  				while($fetch_timeline = mysqli_fetch_array($getTktTimeline,MYSQLI_ASSOC)){
					?>
					<li class="timeline-item" style=" width: auto; text-align: left;">
						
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
								<h4 class="timeline-title"><?php echo "<b>".$fetch_timeline['action']."</b> by ".$fetch_timeline['fullname'].
								" - <i>".$fetch_timeline['actionby']."</i>" ?></h4>
								<p><small class="text-muted"><i class="glyphicon glyphicon-time"></i> 
									<?php print_r(getTimeDiff($fetch_timeline['actionDate'] )) ?> ago
									&nbsp;&nbsp; <?php echo $fetch_timeline['actionDate']; ?></small></p>
							</div>
							<div class="timeline-body">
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
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Ticket Info</strong></h4>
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
								<td >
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


						</table>
					</div>
				</div>
			</div>
			

			<div class="col-md-7">
				<div class="card">
					<div class="col col-md-12">
							<div class="card-header" data-background-color="green">
									  <h4 class="title"><strong>Ticket Replies</strong></h4>
									  <!-- <p class="category">Add Group Quitely</p> -->
							  </div>
		
					</div>
					<?php 

						if($fetch_ticketdata['status'] == 'C'){
					?>
						<center >
							<br><br><hr>
							<h4 style="color: red"><i>Reply , Forward &amp; Close</i> Option Is Now <b>Disabled</b>. Because Of The Ticket Is <b>Solved</b>. </h4>
							<hr>
						</center>
					<?php
						}

						else{

					?>	
					<div class="col-md-12">
						<div class="cont clearfix">
							<p class="bg-danger" style="display:none"></p>							

								
								<div class="row" style="margin-top:15px;  margin-left: 1%; margin-bottom:15px;" id="replydiv">

									<div class="col-md-10" id="prbdescdivView">
										<div class="form-group label-floating is-empty" >
	                                        <label class="control-label" style="text-align: left;  font-size: 15px; font-weight: bold; color: #757575"> &nbsp;Put Your Reply Here ...</label>
	                                        <?php

												if($fetch_ticketdata['status'] != "C"){

											?>
										 		<textarea autofocus="autofocus"  class="form-control"  style="margin-top: -3%; box-shadow: 1px 1px 2px 1px #C2D7FA; color: #000" name="replyMsgtxt" id="replyMsgtxt"  rows="3" data-gramm="true"></textarea>

										 	<?php
										 		}else{
										 	?>
										 		<textarea autofocus="autofocus" disabled="disabled"  class="form-control"  style="margin-top: -3%; box-shadow: 1px 1px 2px 1px #C2D7FA; color: #000" name="replyMsgtxt" id="replyMsgtxt"  rows="3" data-gramm="true"></textarea>
										 	<?php
										 		}
										 	?>
										</div>
									</div>
									<div class="col col-sm-10" style="margin-top: -2%;" id="frwCloseDiv">
										<div class="form-group">

									<?php 

										
									?>

											
											<input type="radio" name="frwClose" id="forward"> <b style="font-size: 16px;">Forward</b> &nbsp;&nbsp;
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

						                                // if($issupport == '1'){


						            ?>
					            					<input type="radio" name="frwClose" id="close"> <b style="font-size: 16px;">Close</b>
						            <?php                    
						                              // }
						                //               if($check)
						                //               	break;
						                //             }
						                //             if($check)
						                //               break;
						                //           }
						                //       }
						                // }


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
												  	<select name="pdtStatus" id="pdtStatus" class="form-control" style="box-shadow: 0px 1px 3px #82C4F5; font-size: 16px">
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
												  	<select name="locationViewTkt" id="locationViewTkt" class="form-control" style="box-shadow: 0px 1px 3px #82C4F5; font-size: 16px">
												  		<!-- <option value="null">Select Location</option> -->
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
												  	<select name="locationViewTkt" id="teamViewTkt" class="form-control" style="box-shadow: 0px 1px 3px #82C4F5; font-size: 16px">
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
												  	<select name="teamMemberTkt" id="teamMemberTkt" class="form-control" style="box-shadow: 0px 1px 3px #82C4F5; font-size: 16px">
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
										
										<button type="submit" id="submit-reply"  class="btn btn-primary pull-right" style="margin-left:5px; background-color: green;">
		                                    <font size='2'><b><i class="fa fa-reply" aria-hidden="true"></i> Submit reply</b>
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

		echo $tktCodeeee = $fetch_ticketdata['ticketcode'];

		$getAllTicketHandler = "SELECT t7.`actionby`
						FROM `tkt_timeline` t7
						WHERE t7.`ticket_id` = '$tktCodeeee' AND t7.`action` = 'Accept'";

		$executegetAllTicketHandler = mysqli_query($db->connect(),$getAllTicketHandler);

		if($executegetAllTicketHandler){
			if(mysqli_num_rows($executegetAllTicketHandler) > 0){
				while($fetch_check = mysqli_fetch_array($executegetAllTicketHandler, MYSQLI_ASSOC)){
					// echo $fetch_check['actionby'];
					array_push($alluser,$fetch_check['actionby']);
				}
			}
		}


		print_r($alluser) 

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
						|| in_array($admin_id, $alluser, TRUE)) ||  $admin_id == '209567'){

					// echo "FOUND 1";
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

	$(document).ready(function () {
		$("#forwardDiv").hide();
    	$('#forward').click(function () {
	        if ($(this).is(':checked')) {
	            $("#forwardDiv").show();
	            // $("#locationViewTkt").addClass("col-md-12");
	        }
    	});

    $('#close').click(function () {
        if ($(this).is(':checked')) {
            $("#forwardDiv").hide();
        }
    });
    $('#submit-reply').click(function () {
        if ($("#forward").is(':checked')) {

        	var tktcode = $("#viewtktcode").text().trim();
        	var frw_by = $("#showAssignPerson").text().trim();
        	var location = $("#locationViewTkt option:selected").val().trim();
        	var locationName = $("#locationViewTkt option:selected").text().trim();
        	var team = $("#teamViewTkt option:selected").val().trim();
        	var teamName = $("#teamViewTkt option:selected").text().trim();
        	var replyMsg = $("#replyMsgtxt").val().trim();
        	var assignto = $("#teamMemberTkt option:selected").val().trim();
        	var assigntoName = $("#teamMemberTkt option:selected").text().trim();

            frwTicket(tktcode,frw_by,location,locationName,team,teamName,replyMsg,assignto);

        }
        if ($("#close").is(':checked')) {
        	var assign=$("#loginid").val().trim();
        	var msg=$("#replyMsgtxt").val().trim();

			var queryString = 'token=close&assign='+assign+'&admin='+assign+'&msg='+msg+'&tktcode='+$("#viewtktcode").text().trim(); 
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

						window.location.href ="home.php?token=Q3JlYXRlVGlja2V0";

	               	}else{
	               		demo.showNotification('top','center','<i>Couldnot Close Ticket. Please Try Again.</i>','4');
	               	}

	            },
	            error:function (xhr, ajaxOptions, thrownError){

	            }
	         });
        	

           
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
		// $("#locationViewTkt").select2({
				 
		// });
		// $("#pdtStatus").select2({
				  
		// });

		// $("#teamViewTkt").select2({
				
		// });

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
            		if(assignto == "null"){
            			demo.showNotification('top','center',"This Ticket (<b>"+tktcode+"</b>) is Successfully Transfer to ("+teamName+" - "+locationName+")",'2');
            		}else{
            			demo.showNotification('top','center',"This Ticket (<b>"+tktcode+"</b>) is Successfully Transfer to ("+assignto+")",'2');
            		}
            		setTimeout(function(){  window.location.reload(true); }, 1500);
	            	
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


</script>


<script type="text/javascript">
	// $(document).ready(function(){

 //    	$("#bootstrap-table").on('click','.edit',function(){
 //    		 demo.showNotification('top','center','<b>You have no permission to update data.</b>','3');
 //    	});
	// });	
</script>

</body>
</html>

</html>

<?php
	}
?>