<?php
if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );
	require_once( '../Controllers/ticket_controller.php' );
	require_once '../Controllers/Database/db_connect.php';
		// connecting to database
	$db = new DB_Connect();

	$username = "";
	$type = "";

  // $token=$_POST["token"];
    // $tkt_cntrl = new ticekt_controller();
	$user_cntrl = new useraction_controller();
	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

	$admin_id = $_SESSION['login_user'];
	$admin_id = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$admin_id);

	$constants = new constants();
	$constants->setTitle( "Ticket Information" );

	$is_create = false;
	$is_read = false;
	$is_update = false;
	$is_delete = false;


	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "create_ticket.php"){

			if($value['is_create'] == "true"){
				$is_create = true;
			}
			if($value['is_read'] == "true"){
				$is_read = true;
			}
			if($value['is_update'] == "true"){
				$is_update = true;
			}
			if($value['is_delete'] == "true"){
				$is_delete = true;
			}


			break;
		}

	}

	$getUser = mysqli_query($db->connect(), "SELECT `name` as fullname, `type`  FROM `inv_r_admin` WHERE `staff_id` = '$admin_id' ");
	// echo "SELECT `fullname` FROM `inv_staff_info` WHERE `id` = '$adminid' ";
	if($getUser){
		
		if($fetch = mysqli_fetch_assoc($getUser)){
			// echo "1";
			$username = $fetch['fullname'];
			$type = $fetch['type'];

		}
		
	}

	// if($type == "User" || $type == "Common"){
	// 	echo("<script>location.href = '?token=Q3JlYXRlVGlja2V0';</script>");
 
	// 	// header("location: home.php");
	// }

$limittkt = 10;

$rowtkt = $tkt_cntrl->countOpenTicket($admin_id);

$totalRowtkt = $rowtkt;
// $totalRowtkt."<br>";
$totalPagestkt = ceil($totalRowtkt / $limittkt);
// echo $totalPagestkt;


if (isset($_GET["pagetkt"])) { 
	$pagetkt  = $_GET["pagetkt"]; 
} 
else { 
	$pagetkt=1; 
};  
$start_fromtkt = ($pagetkt-1) * $limittkt;  



$rowtktP = $tkt_cntrl->countPendingTicket($admin_id);

$totalRowtktP = $rowtktP;
// echo $totalRow."<br>";
$totalPagestktP = ceil($totalRowtktP / $limittkt);
// echo $totalPages;


if (isset($_GET["pagetktP"])) { 
	$pagetktP  = $_GET["pagetktP"]; 
} 
else { 
	$pagetktP=1; 
};  
$start_fromtktP = ($pagetktP-1) * $limittkt;  



$rowtktF = $tkt_cntrl->countForwardTicket($admin_id);

$totalRowtktF = $rowtktF;
// echo $totalRow."<br>";
$totalPagestktF = ceil($totalRowtktF / $limittkt);
// echo $totalPages;


if (isset($_GET["pagetktF"])) { 
	$pagetktF  = $_GET["pagetktF"]; 
} 
else { 
	$pagetktF=1; 
};  
$start_fromtktF = ($pagetktF-1) * $limittkt;  




$rowtktS = $tkt_cntrl->countSolvingTicket($admin_id);

$totalRowtktS = $rowtktS;
// echo $totalRow."<br>";
$totalPagestktS = ceil($totalRowtktS / $limittkt);
// echo $totalPages;


if (isset($_GET["pagetktS"])) { 
	$pagetktS  = $_GET["pagetktS"]; 
} 
else { 
	$pagetktS=1; 
};  
$start_fromtktS = ($pagetktS-1) * $limittkt;  



// $ticketData = $tkt_cntrl->openTicketInfo($admin_id, $start_fromtkt, $limittkt);

?>
<!--<!doctype html>-->
<!--<html lang="en">-->
<!--<head>-->
<!--    <title>Create Ticket</title>-->
<!--    <meta name="viewport" content="width=device-width, initial-scale=1">-->
<!--    <link href="../assets/css/vendor/bootstrap.min.css" type="text/css" rel="stylesheet">-->
<!--    <link href="../assets/css/vendor/font-awesome.min.css" type="text/css" rel="stylesheet">-->
    <!-- <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'> -->
<!--    <link href="../assets/css/jquery.bdt.css" type="text/css" rel="stylesheet">-->
<!--    <link href="../assets/css/style.css" type="text/css" rel="stylesheet">-->
    
<!--    <link href="../assets/css/bootstrap.min.css" rel="stylesheet"/>-->
	<!--  Material Dashboard CSS    -->
<!--	<link href="../assets/css/material-dashboard.css?v=1.2.0" rel="stylesheet"/>-->
	<!--  CSS for Demo Purpose, don't include it in your project     -->
<!--	<link href="../assets/css/demo.css" rel="stylesheet"/>-->
	<!--     Fonts and icons     --><!-- 
	<link href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300|Material+Icons' rel='stylesheet' type='text/css'> -->
<!--	<link href="../assets/newcss/googleapis.css" rel="stylesheet" />-->
<!--    <link href="../assets/newcss/font-awesome.min.css" rel="stylesheet" />-->
<!--    <link href="../assets/newcss/material-icon-css.css" rel="stylesheet" />-->
<!---->
<!--</head>-->

<style type="text/css">
svg path,
svg rect{
  fill: #FF6700;
}
.bs-example {
	font-family: sans-serif;
	position: relative;
	margin: 100px;
}
.typeahead, .tt-query, .tt-hint {
	border: 2px solid #CCCCCC;
	border-radius: 8px;
	font-size: 22px; /* Set input font size */
	height: 30px;
	line-height: 30px;
	outline: medium none;
	padding: 8px 12px;
	width: 396px;
}
.typeahead {
	background-color: #FFFFFF;
}
.typeahead:focus {
	border: 2px solid #0097CF;
}
.tt-query {
	box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset;
}
.tt-hint {
	color: #999999;
}
.tt-menu {
	background-color: #FFFFFF;
	border: 1px solid rgba(0, 0, 0, 0.2);
	border-radius: 8px;
	box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
	margin-top: 12px;
	padding: 8px 0;
	width: 422px;
}
.tt-suggestion {
	font-size: 22px;  /* Set suggestion dropdown font size */
	padding: 3px 20px;
}
.tt-suggestion:hover {
	cursor: pointer;
	background-color: #0097CF;
	color: #FFFFFF;
}
.tt-suggestion p {
	margin: 0;
}
</style>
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

#dialog-overlay {
    display: none;
    opacity: 0.25;
    position: fixed;
    top: 0px;
    left: 0px;
    background: #000;
    width: 100%;
    z-index: 100;
}
#dialog-box {
    display: none;
    position: fixed;
    background: #FFF;
    width: 550px;
    z-index: 101;
    -webkit-border-radius: 12px;
    -moz-border-radius: 12px;
    border-radius: 12px;
    -webkit-box-shadow: 4px 4px 3px 3px rgba(0, 0, 0, 0.35);
    -moz-box-shadow: 4px 4px 3px 3px rgba(0, 0, 0, 0.35);
    box-shadow: 4px 4px 3px 3px rgba(0, 0, 0, 0.35);
}
#dialog-box > div {
    background:#FFF;
    margin:8px;
}
#dialog-box > div > #dialog-box-head {
    background: #FFF;
    font-size: 19px;
    padding: 10px;
    color: #000;
}
#dialog-box > div > #dialog-box-body {
    background: #FFF;
    padding: 20px;
    color: #000;
}
#dialog-box > div > #dialog-box-foot {
    background: #FFF;
    padding: 10px;
    text-align: right;
}

/* The Modal (background) */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    padding-top: 100px; /* Location of the box */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 45%;
    /*overflow: auto;*/
}

/* The Close Button */
.close {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}
.prbcontainer {
    width:100%;
    border:1px solid #d3d3d3;
}
.prbcontainer div {
    width:100%;
}
.prbcontainer .prbheader {
    background-color:#d3d3d3;
    padding: 2px;
    cursor: pointer;
    font-weight: bold;
}
.prbcontainer .prbcontent {
    display: none;
    padding : 5px;
}
</style>



<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-autocomplete/1.0.7/jquery.auto-complete.css" /> -->
<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user']; ?> ">
<input type="hidden" id="usertype2" name="usertype2" value="<?php echo $type; ?> ">
<div id="dialog-overlay"></div>
<div id="dialog-box">
    <div>
        <div id="dialog-box-head"></div>
        <div id="dialog-box-body"></div>
        <div id="dialog-box-foot"></div>
    </div>
</div>
<div class="content">
	<div class="container-fluid">
<!--- NEW Design -->


	<div class="row">
		<div class="col-md-12">
			<div class="card card-nav-tabs">

				<div class="card-header"  style="background-color: #518EAF">
					<div>
						<!-- <button type="submit"  id="tktMIS"  class="btn btn-primary pull-right" style="height: 40px; padding: 10px; background-color: #fff; font-size: 14px; color: black">
							<font size='2'><b><i class="material-icons">add_circle_outline</i> <b>ADD New Ticket</b></b>
							</font>
						</button> -->
					</div>
					<!-- <h4 class="title" style="color:#fff; font-size: 16px; "><b>Ticket Info</b></h4> -->
						

							<!-- <p class="category">Last Updated at <span id="updateTime">2:00:00 PM</span></p> -->
			
					<div class="nav-tabs-navigation">
						
						<div class="nav-tabs-wrapper">
							
							<ul class="nav nav-tabs" data-tabs="tabs" >

								<li class="active" id="openTicketLi">
									<a href="#openTicket" id="openTicketView" data-toggle="tab" style="font-size: 12px;  color:#f4f4f4; ">
                                        <i class="fa fa-ticket" aria-hidden="true"></i> Open
                                        <div class="ripple-container"></div>

                                    </a>
                                    
								</li>
<!-- 								<li class="active">
									<a href="#allTicket" data-toggle="tab" style="font-size: 12px; color:#f4f4f4; ">
                                        <i class="fa fa-list" aria-hidden="true"></i> All
                                        <div class="ripple-container"></div>
                                    </a>
								</li> -->
								<li>
									<a href="#frwTicket" id="frwTicketView" data-toggle="tab" style="font-size: 12px;  color:#f4f4f4; ">
                                        <i class="fa fa-ticket" aria-hidden="true"></i> Forward
                                        <div class="ripple-container"></div>
                                    </a>
								</li>
								<li>
									<a href="#frwbyTicket" id="frwbyTicketView" data-toggle="tab" style="font-size: 12px;  color:#f4f4f4; ">
                                        <i class="fa fa-ticket" aria-hidden="true"></i> Forward By You
                                        <div class="ripple-container"></div>
                                    </a>
								</li>
								<li class="">
									<a href="#pendignTicket" id="pendingTicketView" data-toggle="tab" style="font-size: 12px;  color:#f4f4f4; ">
	                                    <i class="fa fa-clock-o" aria-hidden="true"></i> Pending
	                                    <div class="ripple-container"></div>
	                                </a>
								</li>
								<li class="">
									<a href="#solvedTicket" id="solveTicketView" data-toggle="tab" style="font-size: 12px;  color:#f4f4f4;  ">
	                                    <i class="fa fa-check" aria-hidden="true"></i> Solved
	                                    <div class="ripple-container"></div>
	                                </a>
								</li>

							</ul>
				
					
						</div>
					</div>

				</div>
				

				
				

				<div class="card-content">
					
					<div class="tab-content">

						<div class="tab-pane active" id="openTicket">
							<span style="color: #1d1d1d; font-size: 12px;"><b style="font-size: 13px"><?php echo $totalRowtkt; ?> Ticket Found</b></span>
							<nav style="margin-bottom: -1.7%; margin-top: -.9%">
							
						   	<div class="col-md-8">	<span id="srchingggOpen" ></span>
						   		<!-- <center> -->
						   			
						   		<!-- </center> -->
						   		<ul class="pagination" style="background-color: #f4f4f4; ">
							    <?php 
							    if(!empty($totalPagestkt)):for($i=1; $i<=$totalPagestkt; $i++):  
							                if($i == 1):?>
							                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/ticket_model.php?token=view&adminid=<?php echo $admin_id; ?>&pagetkt=<?php echo $i; ?>'><?php echo $i;?></a></li> 
							                <?php else:?>
							                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/ticket_model.php?token=view&adminid=<?php echo $admin_id; ?>&pagetkt=<?php echo $i; ?>'><?php echo $i;?></a></li>
							            <?php endif;?>          
							    <?php endfor;endif;?>
							    </ul>
							    	

							</div>
					

								<div class="col-md-3 ">
								
								   	<div class="form-group label-floating is-empty">
										<label class="control-label" ">Search Open Ticket </label>
										<input type="text" id="txtsearchOpen" name="txtsearchOpen" required="" class="form-control" >
										<span class="material-input"></span>
										
									</div>
								</div>
								<div class="col-md-1" style="margin-top: 1%; margin-left: -5%">
									<span id="srchingOpen" ></span>
								</div>
							</nav>
							<div class="row tabledataOpn" id="openTicketDiv">


							</div>
								 
						</div>
						
						<div class="tab-pane" id="frwTicket">
							<span style="color: #1d1d1d; font-size: 12px;"><b style="font-size: 13px"><?php echo $totalRowtktF; ?> Ticket Found</b></span>
							<nav style="margin-bottom: -1.7%; margin-top: -.9%">
					
							   	<div class="col-md-8">	<span id="srchingggForward" ></span>
							   		<ul class="pagination" style="background-color: #f4f4f4; ">
								    <?php 
								    if(!empty($totalPagestktF)):for($i=1; $i<=$totalPagestktF; $i++):  
								                if($i == 1):?>
								                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/icket_model.php?token=view&adminid=<?php echo $admin_id; ?>&pagetkt=<?php echo $i; ?>'><?php echo $i;?></a></li> 
								                <?php else:?>
								                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/icket_model.php?token=view&adminid=<?php echo $admin_id; ?>&pagetkt=<?php echo $i; ?>'><?php echo $i;?></a></li>
								            <?php endif;?>          
								    <?php endfor;endif;?>
								    </ul>
								    	

								</div>
						

								<div class="col-md-3 ">
								   	<div class="form-group label-floating is-empty">
										<label class="control-label" ">Search Forward Ticket</label>
										<input type="text" id="txtsearchFrw" name="txtsearchFrw" onkeyup="loadsrcData(this)" required="" class="form-control" >
										<span class="material-input"></span>
										
									</div>
								</div>
								<div class="col-md-1" style="margin-top: 1%; margin-left: -5%">
									<span id="srchingForward" ></span>
								</div>
							</nav>
							<div class="row tabledatafrw" id="forwardTicketDiv"">


							</div>
						</div>

						<div class="tab-pane" id="frwbyTicket">
							<span style="color: #1d1d1d; font-size: 12px;"><b style="font-size: 13px"><span id="countfrwbyuTkt"></span>Ticket Found</b></span>
							
							<div class="row tabledatafrw" id="forwardbyTicketDiv"">
								<table class="table table-striped table-hover table-bordered"  border="1" cellpadding="0" cellspacing="0" id="frwbyyoutable">
										
										<thead class="text-primary" style="background: #ACC7EE; color: black; border-color: #000; ">
											<tr style='text-align: center; '>
												<th style="text-align: center; width: 10%" ><b>Ticket Code</b></th>
												<th style="text-align: center; width: 15%" ><b>User</b></th>
												<th style="text-align: center; width: 5%"><b>Status</b></th>
												<th style="text-align: center; width: 29%"><b>Problem</b></th>
												<th style="text-align: center; width: 10%"><b>Last Action</b></th>
												<th style="text-align: center; width: 15%"><b>Assign To</b></th>
												<th style="text-align: center; width: 10%"><b>Delay Time</b><br></th>
												<th style="text-align: center; width: 10%"><b>Reply</b><br></th>
											</tr>
										</thead>
										<tbody id="frwbyTicketdatashow">
										</tbody>
									</table>

							</div>
						</div>


						<div class="tab-pane" id="pendignTicket">
							<span style="color: #1d1d1d; font-size: 12px;"><b style="font-size: 13px"><?php echo $totalRowtktP; ?> Ticket is Pending</b></span>
						 	<nav style="margin-bottom: -1.7%; margin-top: -.9%">
					
							   	<div class="col-md-8">	<span id="srchingggPending" ></span>
							   		<ul class="pagination" style="background-color: #f4f4f4; ">
								    <?php 
								    if(!empty($totalPagestktP)):for($i=1; $i<=$totalPagestktP; $i++):  
								                if($i == 1):?>
								                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/ticket_model.php?token=view&adminid=<?php echo $admin_id; ?>&pagetkt=<?php echo $i; ?>'><?php echo $i;?></a></li> 
								                <?php else:?>
								                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/ticket_model.php?token=view&adminid=<?php echo $admin_id; ?>&pagetkt=<?php echo $i; ?>'><?php echo $i;?></a></li>
								            <?php endif;?>          
								    <?php endfor;endif;?>
								    </ul>
								    	

								</div>
						

								<div class="col-md-3 ">
								   	<div class="form-group label-floating is-empty">
										<label class="control-label" ">Search Pending Ticket</label>
										<input type="text" id="txtsearchPend" name="txtsearchPend" onkeyup="loadsrcData(this)" required="" class="form-control" >
										<span class="material-input"></span>
										
									</div>
								</div>
								<div class="col-md-1" style="margin-top: 1%; margin-left: -5%">
									<span id="srchingPending" ></span>
								</div>
							</nav>
							<div class="row tabledata" id="pendignTicketDiv">

								

							</div>

						</div>


						<div class="tab-pane" id="solvedTicket">
							<span style="color: #1d1d1d; font-size: 12px;"><b style="font-size: 13px"><?php echo $totalRowtktS; ?> Ticket Solved</b></span>
							<nav style="margin-bottom: -1.7%; margin-top: -.9%">
						
							   	<div class="col-md-8">	<span id="srchingggSolving" ></span>
							   		<ul class="pagination" style="background-color: #f4f4f4; ">
								    <?php 
								    if(!empty($totalPagestktS)):for($i=1; $i<=$totalPagestktS; $i++):  
								                if($i == 1):?>
								                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/ticket_model.php?token=view&adminid=<?php echo $admin_id; ?>&pagetkt=<?php echo $i; ?>'><?php echo $i;?></a></li> 
								                <?php else:?>
								                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/ticket_model.php?token=view&adminid=<?php echo $admin_id; ?>&pagetkt=<?php echo $i; ?>'><?php echo $i;?></a></li>
								            <?php endif;?>          
								    <?php endfor;endif;?>
								    </ul>
								    	

								</div>
						

								<div class="col-md-3 ">
								   	<div class="form-group label-floating is-empty">
										<label class="control-label" ">Search Solve Ticket</label>
										<input type="text" id="txtsearchSolve" name="txtsearchSolve" onkeyup="loadsrcData(this)" required="" class="form-control" >
										<span class="material-input"></span>
										
									</div>
								</div>
								<div class="col-md-1" style="margin-top: 1%; margin-left: -5%">
									<span id="srchingSolving" ></span>
								</div>
							</nav>
							<div class="row tabledataSolve" id="solvedTicketDiv">

								

							</div>	
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>






<!--- NEW Design -->





		

<!--  Update Assign Person Modal -->
<div class="row modal" id="assignPersonDiv" >
	<div class="col-md-4"></div><input type="hidden" id="tikctecode1" >
	<div class="col-md-4 updatediv modal-content" >
		<span class="close" id="closeUpAssignPer" style="color: #000; font-size: 22px"><i class="fa fa-close"></i></span>
		<select id="setAssignPerson" name="setAssignPerson" class="form-control" style="width: 80%;">
			<option value="null">Select Staff</option>
		</select>
		<!-- <input type="text" name="setAssignPerson" placeholder="Enter Staff ID" class="form-control" style="width: 80%" > -->
		
		<button type="submit" id="update"  class="btn btn-primary" style=" box-shadow: 1px 1px 5px #5c5c5c;  color: #fff;  padding: 7px">
			<font size='2'><b><i class="fa fa-save"></i> SUBMIT </b>
			</font>
		</button>
	</div>
</div>

<!--  Update Priority Modal -->
<div class="row modal" id="updatePriorityDiv">
	<div class="col-md-4"></div><input type="hidden" id="tikctecode2" >
	<div class="col-md-4 updatediv modal-content">
		<span class="close" id="closeUpPriority" style="color: #000; font-size: 22px"><i class="fa fa-close"></i></span>
		<div class="form-group label-floating is-empty">
		  	<select name="updatePrio" id="updatePrio" class="form-control" style="width: 80%;">
		  		<option value="null">Set Priority</option>
		  		<option value="high">High</option>
		  		<option value="medium">Medium</option>
		  		<option value="low">Low</option>
		  	</select>
			<button type="submit" id="update"  class="btn btn-primary" style=" box-shadow: 1px 1px 5px #5c5c5c;  color: #fff;  padding: 7px">
				<font size='2'><b><i class="fa fa-save"></i> SUBMIT </b>
				</font>
			</button>
		</div>

	</div>
</div>

<!--  Update Problem  Category -->

<div class="row modal" id="updatePrbCat">
	<div class="col-md-4"></div><input type="hidden" id="tikctecode3" >
	<div class="col-md-4 updatediv modal-content">
		<span class="close" id="closeUpPrbCat" style="color: #000; font-size: 22px"><i class="fa fa-close"></i></span>
		<div class="form-group label-floating is-empty">
		  	<select name="prbltopicUP" id="prbltopicUP" class="form-control" style="width: 80%;">
		  		<option value="null">Select Problem Category</option>
		  	</select>
			<button type="submit" id="update"  class="btn btn-primary" style=" box-shadow: 1px 1px 5px #5c5c5c;  color: #fff;  padding: 7px">
				<font size='2'><b><i class="fa fa-save"></i> SUBMIT </b>
				</font>
			</button>
		</div>
	</div>
</div>

<!--  Update Problem  Category -->

<div class="row modal" id="updatePrblm" >
	<div class="col-md-4"></div><input type="hidden" id="tikctecode4" >
	<div class="col-md-4 updatediv modal-content">
		<span class="close" id="closeUpPrblm" style="color: #000; font-size: 22px"><i class="fa fa-close"></i></span>
		<div class="form-group label-floating is-empty">
		  	<select name="prblmUP" id="prblmUP" class="form-control" style="width: 80%;">
		  		<option value="null">Select Problem</option>
		  	</select>
			<button type="submit" id="update"  class="btn btn-primary" style=" box-shadow: 1px 1px 5px #5c5c5c;  color: #fff;  padding: 7px">
				<font size='2'><b><i class="fa fa-plus"></i> ADD </b>
				</font>
			</button>
		</div>
		<table class="table table-bordered" >
			<thead>
				<th>Problem</th>
				<th>Action</th>
			</thead>

			<tbody id="showUpPrbByCatTkt">
				<tr>
					<td></td>
					<td></td>
				</tr>
			</tbody>
				

		</table>
		<button type="submit" id="update"  class="btn btn-primary" style=" background-color: green; box-shadow: 1px 1px 5px #5c5c5c;  color: #fff;  padding: 7px">
			<font size='2'><b><i class="fa fa-save"></i> Submit </b>
			</font>
		</button>
	</div>
</div>


<script type="text/javascript">
	
	function getTag() {
		
	    var tag = "<?php if(isset($_GET['tag'])) { echo $_GET['tag']; } else { echo ""; }  ?>";

	    // alert(tag);
	    if(tag == "open"){
	    	$('#openTicketLi').trigger('click');
	    	var userid = $("#loginid").val().trim();
    		var srctxtOpen = $("#txtsearchOpen").val().trim();
    		if(srctxtOpen == "")
    			srctxtOpen = "null";
			loadAllOpenTkt(userid,srctxtOpen);
	    }else if(tag == "pending"){

	    	$('#pendingTicketView').trigger('click');
	    	var userid = $("#loginid").val().trim();
	    	var srctxtPend = $("#txtsearchPend").val().trim();
    		if(srctxtPend == "")
    			srctxtPend = "null";
			loadAllPendingTkt(userid,srctxtPend);
    		// loadAllPendingTkt(userid);
	    	// $("#pendingTicketView").addClass("active");
	    	// $("#pendignTicket").addClass("active");

	    }else if(tag == "solved"){
	    	$('#solveTicketView').trigger('click');
	    	var userid = $("#loginid").val().trim();
    		var srctxtSolve = $("#txtsearchSolve").val().trim();
    		if(srctxtSolve == "")
    			srctxtSolve = "null";
			loadAllSolveTkt(userid,srctxtSolve);
	    }else{
	    	$('#openTicketLi').trigger('click');
	    	var userid = $("#loginid").val().trim();
	    	var srctxtOpen = $("#txtsearchOpen").val().trim();
    		if(srctxtOpen == "")
    			srctxtOpen = "null";
			loadAllOpenTkt(userid,srctxtOpen);
	    }

	}

</script>
	
<?php

	

?>


<?php
									
	if($type == "User" || $type == "Common"){

?>
		<script type="text/javascript">
			$("#prioritydiv").hide();
			$("#pdtdiv").hide();
			$("#problemdiv").hide();
			$("#prblminfoDiv").hide();
			$("#prbDiv").hide();
			$("#stfinfdiv").hide();
			$("#staffheading").hide();
			$("#problemdiv").css("margin-left","1%");
			$("#prbdescdiv").css("margin-left","2%");
			$("#cntctemaildiv").css("margin-left","1%");

			$("#remarks").focus().select();

		</script>
<?php
}
?><script type="text/javascript">
    // Get the modal
   
</script>

<!--
<script src="http://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script src="../assets/js/vendor/bootstrap.min.js" type="text/javascript"></script>
-->
<script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>
<!-- test Script-->

<script type="text/javascript">
	$(document).ready( function () {

		getTag();

		function opnTkthandler(ev) {
		    var target = $(ev.target);
		    var elId = target.attr('id');
		    // alert('The mouse was over '+ elId );
		    if(elId != ""){
		   


		       if(elId.startsWith("chageAssignePer")){
		       		if($("#usertype2").val().trim() != "User" && $("#usertype2").val().trim() != "Common" ){
		   				var modal = document.getElementById('assignPersonDiv');
			       		var closeAction = document.getElementById("closeUpAssignPer");
			       		// var presentRow=$("#"+elId).parents("table");
			       		var getTableId = elId.split("chageAssignePer");
			       		// alert(elId);
			       		// var presentRow=$("#"+getTableId[0]).parents("table");
			       		var getTktCode = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
			       		
			       		$("#tikctecode1").val(getTktCode.trim());
			       			modal.style.display = "block";

			       		closeAction.onclick = function() {
					        modal.style.display = "none";
					    }

		   			}
		       		
		       }
		       else if(elId.startsWith("reply")){
		       		
		       		var getTableId = elId.split("reply");
		       	
		       		var getTktCode1 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
		       		window.open("home.php?token=Vmlld1RpY2tldA==&tid="+getTktCode1.trim()+"","_blank");
		      

		       } 
		       else if(elId.startsWith("accept")){
		       		
		       		var getTableId = elId.split("accept");
		       	
		       		var getTktCode1 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();

		       		var token="accept";
		       		var assign=$("#loginid").val().trim();
			        var queryString = 'token='+token+'&assign='+assign+'&admin='+assign+'&tktcode='+getTktCode1.trim();  
					jQuery.ajax({
						url: "../Models/ticket_model.php",
						data:queryString,
						type: "POST",
			            success:function(response){
			            	console.log(response);
			            	// var getstring = response.split("#");
			                // $('#showprblmtopic').html("<b> Category 1: </b>"+getstring[0]+"<br><b>Category 2: </b>"+getstring[1]);
			                // alert("Successfully accept this ticket");
    		 				demo.showNotification('top','center','<b>Successfully accept this ticket.</b>','2');
    		 // 				var srctxtPend = $("#txtsearchPend").val().trim();
				   //  		if(srctxtPend == "")
				   //  			srctxtPend = "null";
							// loadAllPendingTkt(userid,srctxtPend);
			                // loadAllPendingTkt();
			                $('#pendingTicketView').trigger('click');

			            },
			            error:function (xhr, ajaxOptions, thrownError){

			            }
			         });
		       		// window.open("home.php?token=Vmlld1RpY2tldA==&tid="+getTktCode1.trim()+"","_self");
		      

		       } 
		       else if(elId.startsWith("chagePriority")){
		       		if($("#usertype2").val().trim() != "Admin" || $("#usertype2").val().trim() != "Sub-Admin" || 
		       			$("#usertype2").val().trim() != "Developer" ){
			       		var modal = document.getElementById('updatePriorityDiv');
			       		var closeAction = document.getElementById("closeUpPriority");
			       		// var presentRow=$("#"+elId).parents("table");
			       		var getTableId = elId.split("chagePriority");
			       		// alert(elId);
			       		// var presentRow=$("#"+getTableId[0]).parents("table");
			       		var getTktCode1 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
			       		$("#tikctecode2").val(getTktCode1.trim());
			       		modal.style.display = "block";

			       		closeAction.onclick = function() {
					        modal.style.display = "none";
					    }
					}

		       } 

		    }
		}
		$(".tabledataOpn").click(opnTkthandler);


		function frwTkthandler(ev) {
		    var target = $(ev.target);
		    var elId = target.attr('id');
		    // alert('The mouse was over '+ elId );
		    if(elId != ""){
		   


		       if(elId.startsWith("chageAssignePer")){
		       		if($("#usertype2").val().trim() != "User" && $("#usertype2").val().trim() != "Common" ){
		   				var modal = document.getElementById('assignPersonDiv');
			       		var closeAction = document.getElementById("closeUpAssignPer");
			       		// var presentRow=$("#"+elId).parents("table");
			       		var getTableId = elId.split("chageAssignePer");
			       		// alert(elId);
			       		// var presentRow=$("#"+getTableId[0]).parents("table");
			       		var getTktCode = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
			       		
			       		$("#tikctecode1").val(getTktCode.trim());
			       			modal.style.display = "block";

			       		closeAction.onclick = function() {
					        modal.style.display = "none";
					    }

		   			}
		       		
		       }
		       else if(elId.startsWith("reply")){
		       		
		       		var getTableId = elId.split("reply");
		       	
		       		var getTktCode1 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
		       		window.open("home.php?token=Vmlld1RpY2tldA==&tid="+getTktCode1.trim()+"","_blank");
		      

		       } 
		       else if(elId.startsWith("accept")){
		       		
		       		var getTableId = elId.split("accept");
		       	
		       		var getTktCode1 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();

		       		var token="accept";
		       		var assign=$("#loginid").val().trim();
			        var queryString = 'token='+token+'&assign='+assign+'&admin='+assign+'&tktcode='+getTktCode1.trim();  
					jQuery.ajax({
						url: "../Models/ticket_model.php",
						data:queryString,
						type: "POST",
			            success:function(response){
			            	console.log(response);
			            	// var getstring = response.split("#");
			                // $('#showprblmtopic').html("<b> Category 1: </b>"+getstring[0]+"<br><b>Category 2: </b>"+getstring[1]);
			                // alert("Successfully accept this ticket");
    		 				demo.showNotification('top','center','<b>Successfully accept this ticket.</b>','2');
    		 // 				var srctxtPend = $("#txtsearchPend").val().trim();
				   //  		if(srctxtPend == "")
				   //  			srctxtPend = "null";
							// loadAllPendingTkt(userid,srctxtPend);
			    //             loadAllPendingTkt();
			                $('#pendingTicketView').trigger('click');

			            },
			            error:function (xhr, ajaxOptions, thrownError){

			            }
			         });
		       		// window.open("home.php?token=Vmlld1RpY2tldA==&tid="+getTktCode1.trim()+"","_self");
		      

		       } 
		       else if(elId.startsWith("chagePriority")){
		       		if($("#usertype2").val().trim() != "Admin" || $("#usertype2").val().trim() != "Sub-Admin" || 
		       			$("#usertype2").val().trim() != "Developer" ){
			       		var modal = document.getElementById('updatePriorityDiv');
			       		var closeAction = document.getElementById("closeUpPriority");
			       		// var presentRow=$("#"+elId).parents("table");
			       		var getTableId = elId.split("chagePriority");
			       		// alert(elId);
			       		// var presentRow=$("#"+getTableId[0]).parents("table");
			       		var getTktCode1 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
			       		$("#tikctecode2").val(getTktCode1.trim());
			       		modal.style.display = "block";

			       		closeAction.onclick = function() {
					        modal.style.display = "none";
					    }
					}

		       } 

		    }
		}
		$(".tabledatafrw").click(frwTkthandler);


		function handler(ev) {
		    var target = $(ev.target);
		    var elId = target.attr('id');
		    // alert('The mouse was over '+ elId );
		    if(elId != ""){
		    // if( target.is(".tabledata") ) { str.startsWith("Hello")


		       if(elId.startsWith("chageAssignePer")){
		       		if($("#usertype2").val().trim() != "User" && $("#usertype2").val().trim() != "Common" ){
		   				var modal = document.getElementById('assignPersonDiv');
			       		var closeAction = document.getElementById("closeUpAssignPer");
			       		// var presentRow=$("#"+elId).parents("table");
			       		var getTableId = elId.split("chageAssignePer");
			       		// alert(elId);
			       		// var presentRow=$("#"+getTableId[0]).parents("table");
			       		var getTktCode = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
			       		
			       		$("#tikctecode1").val(getTktCode.trim());
			       			modal.style.display = "block";

			       		closeAction.onclick = function() {
					        modal.style.display = "none";
					    }

		   			}
		       		
		       } 
		       else if(elId.startsWith("chagePriority")){
		       		if($("#usertype2").val().trim() != "Admin" || $("#usertype2").val().trim() != "Sub-Admin" || 
		       			$("#usertype2").val().trim() != "Developer" ){
			       		var modal = document.getElementById('updatePriorityDiv');
			       		var closeAction = document.getElementById("closeUpPriority");
			       		// var presentRow=$("#"+elId).parents("table");
			       		var getTableId = elId.split("chagePriority");
			       		// alert(elId);
			       		// var presentRow=$("#"+getTableId[0]).parents("table");
			       		var getTktCode1 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
			       		$("#tikctecode2").val(getTktCode1.trim());
			       		modal.style.display = "block";

			       		closeAction.onclick = function() {
					        modal.style.display = "none";
					    }
					}

		       }
		       else if(elId.startsWith("chagePrblmCat")){
		       		if($("#usertype2").val().trim() != "User" && $("#usertype2").val().trim() != "Common" ){
			       		var modal = document.getElementById('updatePrbCat');
			       		var closeAction = document.getElementById("closeUpPrbCat");
			       		// var presentRow=$("#"+elId).parents("table");
			       		var getTableId = elId.split("chagePrblmCat");
			       		// alert(elId);
			       		// var presentRow=$("#"+getTableId[0]).parents("table");
			       		var getTktCode2 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
			       		$("#tikctecode3").val(getTktCode2.trim());
			       		modal.style.display = "block";

			       		var prbCat = $("#"+getTableId[1]).find("tr:eq(1) td:eq(4) #showPrblmCatUp").text().trim();

			       		loadPrblmCat(prbCat);

			       		closeAction.onclick = function() {
					        modal.style.display = "none";
					    }
					}

		       }
		       else if(elId.startsWith("chagePrblm")){
		       		if($("#usertype2").val().trim() != "User" && $("#usertype2").val().trim() != "Common" ){

			       		var modal = document.getElementById('updatePrblm');
			       		var closeAction = document.getElementById("closeUpPrblm");
			       		// var presentRow=$("#"+elId).parents("table");
			       		var getTableId = elId.split("chagePrblm");
			       		// alert(elId);
			       		// var presentRow=$("#"+getTableId[0]).parents("table");
			       		var getTktCode3 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
			       		$("#tikctecode4").val(getTktCode3.trim());
			       		modal.style.display = "block";


			       		var topic_id = $("#prbltopicUP option").filter(":selected").val().trim();
			            var topic = $("#prbltopicUP option").filter(":selected").text().trim();
			            

			            if(topic_id != "null"){
			                loadPrblmbyTopic(topic_id);
			            }

			       		closeAction.onclick = function() {
					        modal.style.display = "none";
					    }
					}

		       }
		       else if(elId.startsWith("reply")){
		       		
		       		var getTableId = elId.split("reply");
		       	
		       		var getTktCode1 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
		       		window.open("home.php?token=Vmlld1RpY2tldA==&tid="+getTktCode1.trim()+"","_blank");
		      

		       } 
		       else if(elId.startsWith("accept")){
		       		
		       		var getTableId = elId.split("accept");
		       	
		       		var getTktCode1 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
		       		window.open("home.php?token=Vmlld1RpY2tldA==&tid="+getTktCode1.trim()+"","_blank");
		      

		       } 	
		   }
		     
		}
		$(".tabledata").click(handler);



		function solveHandler(ev) {
		    var target = $(ev.target);
		    var elId = target.attr('id');
		    // alert('The mouse was over '+ elId );
		    if(elId != ""){
		    // if( target.is(".tabledata") ) { str.startsWith("Hello")


		       if(elId.startsWith("reply")){
		       		
		       		var getTableId = elId.split("reply");
		       	
		       		var getTktCode1 = $("#"+getTableId[1]).find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
		       		window.open("home.php?token=Vmlld1RpY2tldA==&tid="+getTktCode1.trim()+"","_blank");
		      

		       } 
		       
		   }
		     
		}
		$(".tabledataSolve").click(handler);

		// var c = 0;
		// $("#testdiv1").on('click',function(){
		// 	// c ++;
		// 	// var presentRow=$(this).find("table");
		// 	// var getTable = presentRow.attr('id'); 
			
		// 	// // var presentRow=$("#"+getTable).find("tr:eq(2)");
		// 	// var chngAssignPer = presentRow.find("tr:eq(1) td:eq(2)  input").attr('id');

		// 	// var getTktCode = presentRow.find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
		// 	// var getTktStatus = presentRow.find("tr:eq(0) td:eq(0) span:eq(1)").text().trim();
		// 	// var getTktPrblmDesc = presentRow.find("tr:eq(0) td:eq(1)").text().trim();
		// 	// var getTktUser = presentRow.find("tr:eq(0) td:eq(0) span:eq(0)").text().trim();
		// 	// alert(c);
		// 	// if(c==1) 	
		// 	// 	getTableID(getTable,getTktCode);
		// 	// var getTable = getTable.attr('id'); 
		// 	// $("#"+chngAssignPer).on('click',function(){
		// 		// alert(getTktPrblmDesc);

		// 	// });
		// 	// var prbtype=presentRow.find("td:eq(2)").text();
		// 	// $("#selectedTable").val(getTable);
		// 	// var selectedTab = $("#selectedTable").val().trim();
		// 	// if(selectedTab != ""){
		// 	// 	$("#"+selectedTab).on('click','#chagePriority',function(){
		// 	// 		alert(1123);
		// 	// 		// break;
		// 	// 	});

		// 	// }
			
		// 	// var table=presentRow.find("td:eq(1)").text(); 
	 //  //       var userType = $("#usertype2").val().trim();

	 //  //   		var userID = $("#loginid").val().trim();
	 //  //   		$("#remarks").focus();
	 //  //   		var ticketcode=presentRow.find("td:eq(1)").text();
		// 	// 	$("#hidnticketID").text(ticketcode);
		// });


		// function getTableID(table, ticketcode){
		// 	// alert(table);
		// 	$("#"+table + " td").on('click',function(){
		// 		var column_num = parseInt( $(this).index() ) + 1;
	 //            var row_num = parseInt( $(this).parent().index() )+1;    
	 // 			alert(column_num);
	 //            // $("#result").html( "Row_num =" + row_num + "  ,  Rolumn_num ="+ column_num );
		// 	});

			
		// }	
		

	});

</script>
<script>

	function openPdtUpdate(){
		window.open("home.php?token=UHJvZHVjdFU=&pdtcode="+$("#showpdtid").text().trim(),"_blank");
		// http://172.17.107.145/PRISM/Project/Views/home.php?token=UHJvZHVjdFU=
	}
	function removeProblem(id) {

        // var prb = problems.split("#");
        // alert(problems);
         var x = confirm("Are you sure you want to delete ?");
         if(x){
            jQuery('#prbCount'+id).remove();
            $("#problem").append(id);
            // $("#problem option[value=" + prb_id + "]").show();
            // $("#problem").select2('data', {id: prb[0], text: prb[1]});  
         }
    }

 //    $(document).ready(function(){
	//     $('#bootstrap-table').css('height', $(window).height()/1.7);
	//     $('#bootstrap-table').css('overflow','auto');
	// });
	// $(window).resize(function(){
	//     $('#bootstrap-table').css('height', $(window).height()/1.7);
	//     $('#bootstrap-table').css('overflow','auto');
	// });

    $(document).ready( function () {



    	$("#txtsearchOpen").keyup(function (event) {
    		var userid = $("#loginid").val().trim();
	    	var srctxtOpen = $("#txtsearchOpen").val().trim();

    		if(srctxtOpen == "")
	    			srctxtOpen = "null";
	    	loadAllOpenTkt(userid,srctxtOpen);
		});

		$("#txtsearchFrw").keyup(function (event) {
    		var userid = $("#loginid").val().trim();
            var srctxtFrw = $("#txtsearchFrw").val().trim();

    		if(srctxtFrw == "")
	    			srctxtFrw = "null";
	    	loadAllForwardTkt(userid,srctxtFrw);
		});

		$("#txtsearchPend").keyup(function (event) {
    		var userid = $("#loginid").val().trim();
    		var srctxtPend = $("#txtsearchPend").val().trim();
    		if(srctxtPend == "")
    			srctxtPend = "null";
			loadAllPendingTkt(userid,srctxtPend);
		});

		$("#txtsearchSolve").keyup(function (event) {
    		var userid = $("#loginid").val().trim();
    		var srctxtSolve = $("#txtsearchSolve").val().trim();
    		if(srctxtSolve == "")
    			srctxtSolve = "null";
			loadAllSolveTkt(userid,srctxtSolve);
		});

    	$("#openTicketView").on('click', function(e){
    		var userid = $("#loginid").val().trim();
    		var srctxtOpen = $("#txtsearchOpen").val().trim();
    		if(srctxtOpen == "")
    			srctxtOpen = "null";
			loadAllOpenTkt(userid,srctxtOpen);
    	});
    	$("#frwTicketView").on('click', function(e){
    		var userid = $("#loginid").val().trim();
    		var srctxtFrw = $("#txtsearchOpen").val().trim();
    		if(srctxtFrw == "")
    			srctxtFrw = "null";
			loadAllForwardTkt(userid,srctxtFrw);
    		// loadAllForwardTkt(userid)
    	});
    	$("#frwbyTicketView").on('click', function(e){
    		var userid = $("#loginid").val().trim();
			loadAllForwardByUTkt(userid);
    		// loadAllForwardTkt(userid)
    	});
    	$("#solveTicketView").on('click', function(e){
    		var userid = $("#loginid").val().trim();
    		var srctxtSolve = $("#txtsearchSolve").val().trim();
    		if(srctxtSolve == "")
    			srctxtSolve = "null";
			loadAllSolveTkt(userid,srctxtSolve);
    	});
    	$("#pendingTicketView").on('click', function(e){
    		var userid = $("#loginid").val().trim();
    		var srctxtPend = $("#txtsearchPend").val().trim();
    		if(srctxtPend == "")
    			srctxtPend = "null";
			loadAllPendingTkt(userid,srctxtPend);
    	});


		$("form").submit(function(){
			//alert('Form is submitting....');
			// Or Do Something...
			return false;
		});
		$( "form" ).keypress(function() {
		  return event.keyCode != 13;
		});


		// $("#prblmtype").select2({
		// 		  // data: country
		// });
		// // $("#problem").select2({
		// // 		  // data: country
		// // });

		// $("#priority").select2({
		// 		  // data: country
		// });
		// $("#prbltopic").select2({
		// 		  // data: country
		// });
		// $("#classify").select2({
		// 		  // data: country
		// });
		$("#setAssignPerson").select2({
				  // data: country
		});
		$("#prblmUP").select2({
				  // data: country
		});
		$("#prbltopicUP").select2({
				  // data: country
		});
		$("#updatePrio").select2({
				  // data: country
		});
		$("#prblmUP").on("select2:select", function (e) { 
            // $("#problem"/\).prop('disabled', true);
            var prb_id = $("#prblmUP option").filter(":selected").val().trim();
            var prb = $("#prblmUP option").filter(":selected").text().trim();
            // loadPrbTopicTkt(prb_id);
            // $("#problem").prop('disabled', false);
            // <tbody id="showUpPrbByCat">                <tr>
            //         <td></td>
            //         <td></td>
            //         <td></td>
            //     </tr>
            // </tbody>
            check = true;

            $("#showUpPrbByCatTkt tbody tr").each(function(){


                $(this).children('td:eq(0)').each(function(i){
                    var base = this;

                    if(prb_id == base.innerHTML.trim()){
                        // base.innerHTML.fadeIn(600);
                        // var getId = base.attr('id');
                        alert("Sorry!! Already Added On List");
                        $("#prblmUP").select2().val("null").trigger("change");
                        check = false;
                    }
                
                
                });


            });
            if(prb_id == "null"){
                check = false;
            }


            if(check){
                var tds = '<tr id="prbCount'+prb_id+ '">';
                tds+= '<td id="id">';
                tds+= prb_id;
                tds+= '</td>';
                tds+= '<td id="prb">';
                tds+= prb;
                tds+= '</td>';
                var problems = prb_id+'#'+prb;
                tds+= "<td><a href='javascript:void(0);' onclick='removeProblem("+prb_id+");''><i class='fa fa-trash' style='font-size:22px;'></i></a></td>";

                tds += '</tr>';
                if ($('#showUpPrbByCatTkt tbody', this).length > 0) {
                    $('#showUpPrbByCatTkt tbody', this).append(tds);
                } else {
                    $('#showUpPrbByCatTkt tbody').append(tds);

                }
                // $("#problem option[value=" + prb_id + "]").detach();
                $("#prblmUP").select2().val("null").trigger("change");
            }
            


        });

		// $("#prblmtype").next(".select2").find(".select2-selection").focus(function() {
		//     $("#prblmtype").select2("open");
		// });
		// $("#prbltopic").next(".select2").find(".select2-selection").focus(function() {
		//     $("#prbltopic").select2("open");
		// });
		// $("#classify").next(".select2").find(".select2-selection").focus(function() {
		//     $("#classify").select2("open");
		// });
		// $("#priority").next(".select2").find(".select2-selection").focus(function() {
		//     $("#priority").select2("open");
		// });
		// // $("#problem").next(".select2").find(".select2-selection").focus(function() {
		// //     $("#problem").select2("open");
		// // });
	
	
		// $("#prblmtype").on("select2:select", function (e) { 
		// 	$("#problem").prop('disabled', true);
		// 	var type_id = $("#prblmtype option").filter(":selected").val().trim();
		// 	var type = $("#prblmtype option").filter(":selected").text().trim();
		// 	// loadPrbTopic(type_id);
		// 	// loadPrblm(type_id);
		// 	loadPrbTopic(type_id);
		// 	$("#problem").prop('disabled', false);

		// });
		// $("#prbltopic").on("select2:select", function (e) { 
		// 	// $("#problem").prop('disabled', true);
		// 	var topic_id = $("#prbltopic option").filter(":selected").val().trim();
		// 	var topic = $("#prbltopic option").filter(":selected").text().trim();
		// 	loadPrblm(topic_id);
		// 	// $("#problem").prop('disabled', false);

		// });
		// // $("#problem").on("select2:select", function (e) { 
		// // 	// $("#problem"/\).prop('disabled', true);
		// // 	var prb_id = $("#problem option").filter(":selected").val().trim();
		// // 	var prb = $("#problem option").filter(":selected").text().trim();
		// // 	// loadPrbTopic(prb_id);
		// // 	// $("#problem").prop('disabled', false);

		// // });
		// $("#classify").on("select2:select", function (e) { 
		// 	var cllasi = $("#classify option").filter(":selected").val().trim();
		// 	// alert(cllasi);
		// 	if(cllasi == "Hardware")
		// 		$("#pdt_code").focus().select();

		// 	// $("#problem").prop('disabled', true);
		// 	// var topic_id = $("#prbltopic option").filter(":selected").val().trim();
		// 	// var topic = $("#prbltopic option").filter(":selected").text().trim();
		// 	// loadPrblm(topic_id);
		// 	// $("#problem").prop('disabled', false);

		// });

		// $("#location").on("select2:select", function (e) { 
		// 	loadBuildbuLoc("null");
		// });



		
    });
   
	        
    function loadAllOpenTkt(user,srctxt){
        $('.pagination').pagination({
            items: <?php echo $totalRowtkt;?>,
            itemsOnPage: <?php echo $limittkt;?>,
            cssStyle: 'light-theme',
            currentPage : 1,
            onPageClick : function(pageNumber) {
            	// if(pageNumber <=0 )
            	// 	pageNumber = 0;
                var queryString = 'token=view&adminid='+user+"&pagetkt="+pageNumber+"&srctxt="+srctxt;
				// console.log("../Models/ticket_model.php?"+queryString);
				$("#srchingOpen").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
		        $("#openTicketDiv").load("../Models/ticket_model.php?"+queryString );

		        $("#srchingOpen").html('');

            },
            onInit :function() {
                var queryString = 'token=view&adminid='+user+"&pagetkt=1&srctxt="+srctxt;
				// console.log("../Models/ticket_model.php?"+queryString);
				$("#srchingOpen").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
		        $("#openTicketDiv").load("../Models/ticket_model.php?"+queryString);
                $("#srchingOpen").html('');
            }
        });
	}

	function loadAllPendingTkt(user,srctxt){

        $('.pagination').pagination({
            items: <?php echo $totalRowtktP;?>,
            itemsOnPage: <?php echo $limittkt;?>,
            cssStyle: 'light-theme',
            currentPage : 1,
            onPageClick : function(pageNumber) {
            	// if(pageNumber <=0 )
            	// 	pageNumber = 0;
                var queryString = 'token=viewP&adminid='+user+"&pagetktP="+pageNumber+"&srctxt="+srctxt;
				// console.log("../Models/ticket_model.php?"+queryString);
				$("#srchingPending").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
		        $("#pendignTicketDiv").load("../Models/ticket_model.php?"+queryString );

		        $("#srchingPending").html('');

            },
            onInit :function() {
                var queryString = 'token=viewP&adminid='+user+"&pagetktP=1&srctxt="+srctxt;
				// console.log("../Models/ticket_model.php?"+queryString);
				$("#srchingPending").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
		        $("#pendignTicketDiv").load("../Models/ticket_model.php?"+queryString);
                $("#srchingPending").html('');
            }
        });
	}
	function loadAllForwardTkt(user,srctxtFrw){

        $('.pagination').pagination({
            items: <?php echo $totalRowtktF;?>,
            itemsOnPage: <?php echo $limittkt;?>,
            cssStyle: 'light-theme',
            currentPage : 1,
            onPageClick : function(pageNumber) {
            	// if(pageNumber <=0 )
            	// 	pageNumber = 0;
                var queryString = 'token=viewF&adminid='+user+"&pagetktF="+pageNumber+"&srctxt="+srctxtFrw;
				// console.log("../Models/ticket_model.php?"+queryString);
				$("#srchingForward").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
		        $("#forwardTicketDiv").load("../Models/ticket_model.php?"+queryString );

		        $("#srchingPending").html('');

            },
            onInit :function() {

                var queryString = 'token=viewF&adminid='+user+"&pagetktF=1&srctxt="+srctxtFrw;
				// console.log("../Models/ticket_model.php?"+queryString);
				$("#srchingForward").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
		        $("#forwardTicketDiv").load("../Models/ticket_model.php?"+queryString);
                $("#srchingForward").html('');
            }
        });
	}
	function loadAllForwardByUTkt(user){

      	var queryString = '&token=countfrwbyu&user='+$("#loginid").val().trim();
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);

                $('#countfrwbyuTkt').html(response);

            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });


        var queryString = '&token=viewfrwbyu&adminid='+$("#loginid").val().trim();
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);

                $('#frwbyTicketdatashow').html(response);

            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });
	    // $("#frwbyTicketdatashow").load("../Models/ticket_model.php?"+queryString );

	    // $("#srchingPending").html('');
	}
	function loadAllSolveTkt(user,srctxt){

        $('.pagination').pagination({
            items: <?php echo $totalRowtktS;?>,
            itemsOnPage: <?php echo $limittkt;?>,
            cssStyle: 'light-theme',
            currentPage : 1,
            onPageClick : function(pageNumber) {
            	// if(pageNumber <=0 )
            	// 	pageNumber = 0;
                var queryString = 'token=viewS&adminid='+user+"&pagetktS="+pageNumber+"&srctxt="+srctxt;
				// console.log("../Models/ticket_model.php?"+queryString);
				$("#srchingSolving").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
		        $("#solvedTicketDiv").load("../Models/ticket_model.php?"+queryString );

		        $("#srchingSolving").html('');

            },
            onInit :function() {
                var queryString = 'token=viewS&adminid='+user+"&pagetktS=1&srctxt="+srctxt;
				// console.log("../Models/ticket_model.php?"+queryString);
				$("#srchingSolving").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
		        $("#solvedTicketDiv").load("../Models/ticket_model.php?"+queryString);
                $("#srchingSolving").html('');
            }
        });
	}

	function loadStaffUnderU(user){
		var queryString = '&token=getMember&user='+$("#loginid").val().trim();
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);

                $('#setAssignPerson').html(response);

            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });
	}



	function loadPrblmCat(value){
		var token="showPrbTopic";
        var queryString = 'token='+token+"&type=1";  // &type should be dynamically
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	console.log(response);
            	// var getstring = response.split("#");
                // $('#showprblmtopic').html("<b> Category 1: </b>"+getstring[0]+"<br><b>Category 2: </b>"+getstring[1]);
                $('#prbltopicUP').html(response);

            },
            error:function (xhr, ajaxOptions, thrownError){

            }
         });
		 // $("#prbltopicUP option:contains(" + value + ")").attr('selected', 'selected');
		// $("#prbltopicUP").select2().contains(value).trigger("change");
	}

	function loadPrblmbyTopic(value){
        var token="showPrblmbyT";
        var queryString = 'token='+token+"&topic="+value;
            // alert(queryString);
        jQuery.ajax({
            url: "../Models/ticket_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                console.log(response);
                var optionVal = response.trim().split("#");
                console.log(optionVal[0]);
                $('#prblmUP').html(optionVal[0]);

            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
    }

	function assignPerson(){
		var queryString = '&token=getMember&user='+$("#loginid").val().trim();
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);

                $('#setAssignPerson').html(response);

            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });
	}

</script>

<script type="text/javascript">
    $(document).ready(function(){
    	// loadData();
  //   	$("#getstaff").click(function(){
  //       	getstafff($("#staff_id").val().trim());
  //       });

  //       $("#staff_id_list").focusout(function(){
		//     $("#staff_id_list").css("display","none");
		// });



    });
     
    
	// function loadType(){

	// 	var userid = $("#loginid").val().trim();
		
	// 	var usert = $("#usertype2").val().trim();
	// 	if(usert == "User" || usert == "Common"){

	// 		var token="showType";
 //        	var queryString = '&token='+token;

	// 		jQuery.ajax({
	// 			url: "../Models/ticket_model.php",
	// 			data:queryString,
	// 			type: "POST",
	//             success:function(response){
	//             	// console.log(response);

	//                 $('#prblmtype').html(response);

	//             },
	//             error:function (xhr, ajaxOptions, thrownError){

	//             }
	//         });

	// 	}else{
	// 		var token="getinfo";
 //        	var queryString = 'userid='+userid+'&token='+token;

	// 		jQuery.ajax({
	// 			url: "../Models/useraction_model.php",
	// 			data:queryString,
	// 			type: "POST",
	//             success:function(response){
	//             	// console.log(response);
	//             	var obj = JSON.parse(response);

	//                 $('#prblmtype').append("<option selected value='"+obj.deptID+"'>"+obj.dept+"</option>");

	//                 // $('#prblmtype').html(response);
	//                 var type_id = $("#prblmtype option").filter(":selected").val().trim();
	// 				var type = $("#prblmtype option").filter(":selected").text().trim();
	// 				// alert(type);
	// 				loadPrbTopic(obj.deptID);
	// 				// loadPrblm(obj.deptID);
	//             },
	//             error:function (xhr, ajaxOptions, thrownError){

	//             }
	//         });
	// 	}
		

 //  //       var type_id = $("#prblmtype option").filter(":selected").val().trim();
	// 	// var type = $("#prblmtype option").filter(":selected").text().trim();
	// 	// alert(type);
	// 	// loadPrblm(type_id);
	// 	$("#problem").prop('disabled', false);

	// }
	// function loadPrbTopic(value){
	// 	var token="showPrbTopic";
 //        var queryString = 'token='+token+"&prblm="+value;
	// 		// alert(queryString);
	// 	jQuery.ajax({
	// 		url: "../Models/ticket_model.php",
	// 		data:queryString,
	// 		type: "POST",
 //            success:function(response){
 //            	console.log(response);
 //            	var getstring = response.split("#");
 //                // $('#showprblmtopic').html("<b> Category 1: </b>"+getstring[0]+"<br><b>Category 2: </b>"+getstring[1]);
 //            },
 //            error:function (xhr, ajaxOptions, thrownError){

 //            }
 //          });
	// }

/// After Changing . Old was Problem now by Problem Category

	// function loadPrbTopic(value){
	// 	var token="showPrbTopic";
 //        var queryString = 'token='+token+"&type="+value;
	// 		// alert(queryString);
	// 	jQuery.ajax({
	// 		url: "../Models/ticket_model.php",
	// 		data:queryString,
	// 		type: "POST",
 //            success:function(response){
 //            	console.log(response);
 //            	// var getstring = response.split("#");
 //                // $('#showprblmtopic').html("<b> Category 1: </b>"+getstring[0]+"<br><b>Category 2: </b>"+getstring[1]);
 //                $('#prbltopic').html(response);
 //            },
 //            error:function (xhr, ajaxOptions, thrownError){

 //            }
 //          });
	// }
	// function loadPrblm(value){
	// 	var token="showPrblm";
 //        var queryString = 'token='+token+"&type="+value;
	// 		// alert(queryString);
	// 	jQuery.ajax({
	// 		url: "../Models/ticket_model.php",
	// 		data:queryString,
	// 		type: "POST",
 //            success:function(response){
 //            	// console.log(response);
 //                $('#problem').html(response);
 //            },
 //            error:function (xhr, ajaxOptions, thrownError){

 //            }
 //          });
	// }




// load staff
	// function loadstaff($data){
	// 	var token="showstfid";
 //        var queryString = 'data='+$data+'&token='+token;
	// 		// alert(queryString);
	// 	jQuery.ajax({
	// 		url: "../Models/ticket_model.php",
	// 		data:queryString,
	// 		type: "POST",
 //            success:function(response){
 //                // $("#datatable").html(response);
               
	// 			$('#allstaffid').val(response);
	// 			// var obj = JSON.parse(response);
	// 			// var shareInfoLen = obj.length;
 //    //             alert(obj[]);
 //            },
 //            error:function (xhr, ajaxOptions, thrownError){

 //            }
 //          });
	// }
// load pdtcode
	// function loadpdtcode($pdtcode){
	// 	var token="allPdtCode";
	// 	var staffid = $("#staff_id").val().trim();
	// 	// if($("#showCompany1").val().trim().length == 0 || $("#showCompany1").val().trim() == ""){
	// 	// 	aler(1);
	// 	// 	staffid = "";
	// 	// }
 //        var queryString = 'pdtcode='+$pdtcode+'&staffid='+staffid+'&token='+token;
	// 		// alert(queryString);
	// 	jQuery.ajax({
	// 		url: "../Models/ticket_model.php",
	// 		data:queryString,
	// 		type: "POST",
 //            success:function(response){
 //                console.log(response);
 //                $('#allpdtcode').val(response);
 //    //             var obj = JSON.parse(response);
	// 			// var shareInfoLen = obj.length;
 //    //             alert(obj[]);
 //            },
 //            error:function (xhr, ajaxOptions, thrownError){

 //            }
 //         });
	// }

           
</script>
<!-- <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script> -->
<script type="text/javascript">


</script>
    <script type="text/javascript">

	/// Custom Alert
function CustomAlert() {
    this.show = function (dialog) {
        var winW = window.innerWidth;
        var winH = window.innerHeight;
        var dialogOverlay = document.getElementById('dialog-overlay');
        var dialogBox = document.getElementById('dialog-box');

        dialogOverlay.style.display = "block";
        dialogOverlay.style.height = winH + "px";
        dialogBox.style.left = ((winW / 2) - (550 / 2)) + "px";
        dialogBox.style.top = "100px";
        dialogBox.style.display = "block";

        document.getElementById('dialog-box-head').innerHTML = "<b><font color='#0DAF08'>Successfull Message.</font></b>";
        document.getElementById('dialog-box-body').innerHTML = dialog;
        document.getElementById('dialog-box-foot').innerHTML = '<button onclick="Alert.ok()">OK</button>';
    }
    this.ok = function () {
        this.hide();
        location.reload();
    }
    this.hide = function () {
        document.getElementById('dialog-box').style.display = "none";
        document.getElementById('dialog-overlay').style.display = "none";
    }
}

var Alert = new CustomAlert();


</script>
<script src="../assets/newjs/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">
/// On page start
	$(window).load(function() {
// 
		// loadType();
    	$("#txtcontact").focus().select();

		
    	var userID = $("#loginid").val().trim();
    	var userType = $("#usertype2").val().trim();
    	var srctxtOpen = $("#txtsearchOpen").val().trim();
		if(srctxtOpen == "")
			srctxtOpen = "null";
		loadAllOpenTkt(userID,srctxtOpen);
		loadStaffUnderU();
		    	// alert(userID);

    	// staffinfo(userID);
    	// $("#staff_id").val(userID);

    	// loadDataSel(userID,userType);

        // laodlocation();
        // loadbuilding();
        // loadcompany();
        
         // loadpdtcode();
        // loadstaff();
        $("#hidnidname").css("display", "none");
        $("#loading").css("display", "none");
	});

	// function loadDataSel(userID,userType){
	// 	if(userType == "User" || userType == "Common"){
 //    		staffinfo(userID);
 //    		$("#staff_id").val(userID);
	// 		$("#staff_id").prop('disabled', true);
	// 		loadUserData();
	// 	}
	// 	else{
 //    		loadData();
 //    	}
	// }
	
	// 	else{
	// 		var token="srcview";
	//         var queryString = 'token='+token+'&adminid='+adminid+'&srcvalue='+srctext.value.trim();
	// 		console.log("../Models/product_assign_model.php?"+queryString);
	// 		$("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
	//         $("#bootstrap-table #target-content").load("../Models/ticket_model.php?"+queryString );

	//         $("#srching").html('');
	// 	}
		
	// }
	
	// function loadUserData(){
	// 	var adminid=$("#loginid").val().trim();
 //        $('.pagination').pagination({
 //            items: <?php echo $totalRow;?>,
 //            itemsOnPage: <?php echo $limit;?>,
 //            cssStyle: 'light-theme',
 //            currentPage : 1,
 //            onPageClick : function(pageNumber) {
 //            	// if(pageNumber <=0 )
 //            	// 	pageNumber = 0;
 //                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
 //                $("#bootstrap-table #target-content").load("../Models/ticket_model.php?token=viewu&adminid="+adminid+"&page=" + pageNumber);
 //                $("#srchinggg").html('');
 //                $('#target-content > td:nth-child(10)').hide();

 //            },
 //            onInit :function() {
 //                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
 //                $("#bootstrap-table #target-content").load("../Models/ticket_model.php?token=viewu&adminid="+adminid+"&page=" + 1);
 //                $("#srchinggg").html('');
 //                $('#target-content > td:nth-child(10)').hide();
 //            }
 //        });
	// }





</script>



<!-- <script type="text/javascript">
	$(document).ready(function(){

    	$("#bootstrap-table").on('click','.edit',function(){
    		 demo.showNotification('top','center','<b>You have no permission to update data.</b>','3');
    	});
	});	
</script> -->
<?php
	// }
	// if($is_delete){
?>
   <script type="text/javascript">
   	// var check_dlt = false;
   	function DeleteConfirm() {
	    this.show23 = function (dialog, queryString) {
	        var winW = window.innerWidth;
	        var winH = window.innerHeight;
	        var dialogOverlay = document.getElementById('dialog-overlay');
	        var dialogBox = document.getElementById('dialog-box');

	        dialogOverlay.style.display = "block";
	        dialogOverlay.style.height = winH + "px";
	        dialogBox.style.left = ((winW / 2) - (550 / 2)) + "px";
	        dialogBox.style.top = "100px";
	        dialogBox.style.display = "block";

	        document.getElementById('dialog-box-head').innerHTML = "<b><font color='#E5250A'>Delete Warning !!!</font></b>	";
	        document.getElementById('dialog-box-body').innerHTML = dialog;
	        document.getElementById('dialog-box-foot').innerHTML =
	            '<button onclick="delConfirm.yes(\'' + queryString + '\');">Yes</button> <button onclick="delConfirm.no();">No</button>';

	    }
	    this.no = function () {
	    	// check_dlt = false;
	        this.hide();

	        // return false;
	    }
	    this.yes = function (queryString) {
	    	this.hide();
	       	jQuery.ajax({
				url: "../Models/ticket_model.php",
				data:queryString,
				type: "POST",
	            success:function(response){
	                console.log(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Deleted Successfully</font>");
						demo.showNotification('top','center','Ticket Successfully Removed.','3');
						loadData();
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Deleted Unsccessfully</font>");
	                	demo.showNotification('top','center','Couldnot Remove this Ticket! Please Try Again','4');
	                }
	               $(".bubbles-wrapper").css("display", "none");

	            },
	            error:function (xhr, ajaxOptions, thrownError){
	                // $("#FormSubmit").show(); //show submit button
	                // $("#LoadingImage").hide(); //hide loading image
	                // alert(thrownError);
	                // $("#outputMessage").html("<font color='red' size='2'><i>There is an error !! Please Try Again</i></font>");
	                demo.showNotification('top','center','<i>There is an error !! Please Try Again</i>','4');
	                $(".bubbles-wrapper").css("display", "none");
	            }
	         });
	        
	    	// check_dlt = true;
	    	// alert(check_dlt);
	        
	        // return true;
	     }
	    this.hide = function () {
	        document.getElementById('dialog-box').style.display = "none";
	        document.getElementById('dialog-overlay').style.display = "none";
	    }
	    // return check_dlt;
	}

	var delConfirm = new DeleteConfirm();

   	$(document).ready(function(){
    	$("#bootstrap-table").on('click','.delete',function(){

    		 
	         var presentRow=$(this).closest("tr"); 


	         var tktcode=presentRow.find("td:eq(1)").text();

	        
	         // var x = confirm("Are you sure want to restore this product <"+product_code+"> from this Staff : "+staff_name+" ?");
	         var token="delete";

	         var queryString = 'tkt='+tktcode+'&token='+ token;

	         // alert(queryString);
	         
	        	
			delConfirm.show23("Are you sure want to delete this <b>Ticket: "+tktcode+" </b>?",queryString);
			 	

    });
});
</script>
<?php
	// }
	// else{

?>
<!-- <script type="text/javascript">
	$(document).ready(function(){

    	$("#bootstrap-table").on('click','.delete',function(){
    		 demo.showNotification('top','center','<b>You have no permission to delete data.</b>','3');
    	});
	});	
</script> -->
<?php
	// }
?>

<script type="text/javascript">
   $(document).ready(function(){

	   
   });
  
 function UpdateConfirm() {
	    this.show23 = function (dialog, queryString, check) {
	        var winW = window.innerWidth;
	        var winH = window.innerHeight;
	        var dialogOverlay = document.getElementById('dialog-overlay');
	        var dialogBox = document.getElementById('dialog-box');

	        dialogOverlay.style.display = "block";
	        dialogOverlay.style.height = winH + "px";
	        dialogBox.style.left = ((winW / 2) - (550 / 2)) + "px";
	        dialogBox.style.top = "100px";
	        dialogBox.style.display = "block";

	        document.getElementById('dialog-box-head').innerHTML = "<b><font color='#E5250A'>Update Warning !!!</font></b>";
	        document.getElementById('dialog-box-body').innerHTML = dialog;
	        document.getElementById('dialog-box-foot').innerHTML =  
	            '<button onclick="upConfirm.yes(\'' + queryString + '\',\'' + check + '\');">Yes</button> <button onclick="upConfirm.no();">No</button>';

	    }
	    this.no = function () {
	    	$(".bubbles-wrapper").css("display", "none");
	        this.hide();

	        // return false;
	    }
	    this.yes = function (queryString, check) {
	    	// alert(queryString);
	    	this.hide();
	      	var checkdelete = "false";
		 	
	     }
	    this.hide = function () {
	        document.getElementById('dialog-box').style.display = "none";
	        document.getElementById('dialog-overlay').style.display = "none";
	    }
	    // return check_dlt;
	}

	var upConfirm = new UpdateConfirm();
/// Save Method
 // function savedata(){
//  		$(".bubbles-wrapper").css("display", "inline");

//  		var pdtcode=$("#pdt_code").val().trim();
//  		var pdtsl=$("#showpdtsl1").val().trim();
//  		var staffid=$("#staff_id").val().trim();
//  		var email=$("#txtemail").val().trim();
//  		var contact=$("#txtcontact").val().trim();
// 		var compnayName=$("#showCompany").text().trim();
// 		var company=$("#showCompany1").val().trim();
//  		var deptName=$("#showDept").text().trim();
//  		var dept=$("#showDept1").val().trim();
// 		var locationName=$("#showLoc").text().trim();
// 		var location=$("#showLoc1").val().trim();
// // alert(1);
//  		var Classification=$("#classify option").filter(":selected").val().trim();
//  		var prblmtypeText=$("#prblmtype option").filter(":selected").text().trim();
//  		var prblmtype=$("#prblmtype option").filter(":selected").val().trim();
// 		var prbtopicText=$("#prbltopic option").filter(":selected").text().trim();
// 		var prbtopic=$("#prbltopic option").filter(":selected").val().trim();
//  		var prblmText=$("#problem option").filter(":selected").text().trim();
//  		var prblm=$("#problem option").filter(":selected").val().trim();
// 		var prblmdesc=$("#remarks").val().trim();
//  		var priority=$("#priority option").filter(":selected").val().trim();
// 		var status='O';
// 		var createdby=$("#loginid").val().trim();

// 		// alert(1);
// 		var token="insert";

// 		if((staffid.length <= 0 || staffid == "") && (company.length <= 0 || company == "") && (dept.length <= 0 || dept == "")) {

// 			demo.showNotification('top','center','Please Take Valid Staff','3');
//         	$(".bubbles-wrapper").css("display", "none");
//         	$("#staff_id").focus().select();

// 		}else if(prblmtype == "") {

// 			demo.showNotification('top','center','Please Select Valid Problem Type','3');
//         	$(".bubbles-wrapper").css("display", "none");
//         	$("#prblmtype").focus().select();

// 		}else if(prblmdesc == "" || prblmdesc.length <= 0) {

// 			demo.showNotification('top','center','Please Type Problem Description','3');
//         	$(".bubbles-wrapper").css("display", "none");
//         	$("#remarks").focus().select();

// 		}else{



// 		    var queryString = 'pdtcode='+pdtcode+'&staffid='+ staffid+'&email='+ email+'&contact='+ contact+'&compnayName='+ compnayName+'&company='+ company+'&deptName='+ deptName+'&dept='+ dept+'&locationName='+ locationName+'&location='+ location+'&prblmtypeText='+ prblmtypeText+'&prblmtype='+ prblmtype+'&prbtopicText='+ prbtopicText+'&prbtopic='+ prbtopic+'&prblmText='+ prblmText+'&prblm='+ prblm+'&prblmdesc='+ prblmdesc+'&priority='+ priority+'&status='+ status+'&createdby='+ createdby+'&token='+ token;
// 		    // alert(queryString);
// 		    $("#hidnidname").css("display", "none");
// 			jQuery.ajax({
// 				url: "../Models/ticket_model.php",
// 				data:queryString,
// 				type: "POST",
// 	            success:function(response){
// 	               // console.log(response);
// 	               var responseStr = response.trim();
// 	               var getdata = responseStr.split(";");
// 	               console.log(getdata[0]);
// 	                if (getdata[0].trim() == "true") {

// 						demo.showNotification('top','center',"Ticket Successfully Generated. Your Ticket id is: <b>"+getdata[1]+"</b>",'2');
// 						 // alert(response);
// 						// loadData();
// 						$("#pdt_code").val("");

// 						$("#prblmtype").select2().val("null").trigger("change");
// 						$("#prbltopic").select2().val("null").trigger("change");
// 						$("#problem").select2().val("null").trigger("change");
// 						$("#priority").select2().val("null").trigger("change");

						
// 		                $("#showpdtid").text("");
// 		                $("#showpdtsl").text("");
// 		                $("#showpdtcat").text("");
// 		                $("#showpdtbrand").text("");
// 		                $("#showpdtmodel").text("");
// 		                $("#showpdtwarreanty").text("");
// 		                $("#showpdtremarks").text("");
// 		                $("#remarks").val("");


// 				        $("#bootstrap-table1 > tbody").empty();
// 				        var prstRow = parseInt($("#rowcount").text().trim());
// 				        prstRow ++;
// 				        $("#rowcount").text(prstRow);

// 				        var userID = $("#loginid").val().trim();
// 				    	var userType = $("#usertype2").val().trim();

// 				    	loadDataSel(userID,userType);
// 				    	$('#showprblmtopic').html("");
// 				        // loadData();

// 	                }else{
	                	
// 						demo.showNotification('top','center','Ticket Could not Generate!! Please Try Again.','4');
// 						$("#staff_id").focus().select();
// 	                }

// 	               	$(".bubbles-wrapper").css("display", "none");

// 	            },
// 	            error:function (xhr, ajaxOptions, thrownError){

// 	                demo.showNotification('top','center','<i>There is an error !! Please Try Again</i>','4');
// 	                $(".bubbles-wrapper").css("display", "none");
// 	            }
// 	  		});
// 		}
	// }
/// Update Method
 // function updatedata(){
//  		$(".bubbles-wrapper").css("display", "inline");

//  		var tktCode=$("#hidnticketID").text().trim();
//  		var pdtcode=$("#pdt_code").val().trim();
//  		var pdtsl=$("#showpdtsl1").val().trim();
//  		var staffid=$("#staff_id").val().trim();
//  		var email=$("#txtemail").val().trim();
//  		var contact=$("#txtcontact").val().trim();
// 		var compnayName=$("#showCompany").text().trim();
// 		var company=$("#showCompany1").val().trim();
//  		var deptName=$("#showDept").text().trim();
//  		var dept=$("#showDept1").val().trim();
// 		var locationName=$("#showLoc").text().trim();
// 		var location=$("#showLoc1").val().trim();
// // alert(1);
//  		var Classification=$("#classify option").filter(":selected").val().trim();
//  		var prblmtypeText=$("#prblmtype option").filter(":selected").text().trim();
//  		var prblmtype=$("#prblmtype option").filter(":selected").val().trim();
// 		var prbtopicText=$("#prbltopic option").filter(":selected").text().trim();
// 		var prbtopic=$("#prbltopic option").filter(":selected").val().trim();
//  		var prblmText=$("#problem option").filter(":selected").text().trim();
//  		var prblm=$("#problem option").filter(":selected").val().trim();
// 		var prblmdesc=$("#remarks").val().trim();
//  		var priority=$("#priority option").filter(":selected").val().trim();
// 		var status='O';
// 		var updatedby=$("#loginid").val().trim();

// 		// alert(1);
// 		var token="update";

// 		if((staffid.length <= 0 || staffid == "") && (company.length <= 0 || company == "") && (dept.length <= 0 || dept == "")) {

// 			demo.showNotification('top','center','Please Take Valid Staff','3');
//         	$(".bubbles-wrapper").css("display", "none");
//         	$("#staff_id").focus().select();

// 		}else if(prblmtype == "") {

// 			demo.showNotification('top','center','Please Select Valid Problem Type','3');
//         	$(".bubbles-wrapper").css("display", "none");
//         	$("#prblmtype").focus().select();

// 		}else if(prblmdesc == "" || prblmdesc.length <= 0) {

// 			demo.showNotification('top','center','Please Type Problem Description','3');
//         	$(".bubbles-wrapper").css("display", "none");
//         	$("#remarks").focus().select();

// 		}else{

// 		    var queryString = 'tktCode='+tktCode+'&pdtcode='+pdtcode+'&staffid='+ staffid+'&email='+ email+'&contact='+ contact+'&compnayName='+ compnayName+'&company='+ company+'&deptName='+ deptName+'&dept='+ dept+'&locationName='+ locationName+'&location='+ location+'&prblmtypeText='+ prblmtypeText+'&prblmtype='+ prblmtype+'&prbtopicText='+ prbtopicText+'&prbtopic='+ prbtopic+'&prblmText='+ prblmText+'&prblm='+ prblm+'&prblmdesc='+ prblmdesc+'&priority='+ priority+'&status='+ status+'&updatedby='+ updatedby+'&token='+ token;
// 		    // alert(queryString);

// 		    $("#hidnidname").css("display", "none");
// 			jQuery.ajax({
// 				url: "../Models/ticket_model.php",
// 				data:queryString,
// 				type: "POST",
// 	            success:function(response){
// 	               // console.log(response);
// 	               // var responseStr = response.trim();
// 	               console.log(response.trim());
// 	                if (response.trim() == "true") {

// 						demo.showNotification('top','center',"Ticket Successfully Updated. </b>",'2');
// 						 // alert(response);
// 						// loadData();
// 						$("#pdt_code").val("");

// 						$("#prblmtype").select2().val("null").trigger("change");
// 						$("#prbltopic").select2().val("null").trigger("change");
// 						$("#problem").select2().val("null").trigger("change");
// 						$("#priority").select2().val("null").trigger("change");

						
// 		                $("#showpdtid").text("");
// 		                $("#showpdtsl").text("");
// 		                $("#showpdtcat").text("");
// 		                $("#showpdtbrand").text("");
// 		                $("#showpdtmodel").text("");
// 		                $("#showpdtwarreanty").text("");
// 		                $("#showpdtremarks").text("");
// 		                $("#remarks").val("");


// 				        $("#bootstrap-table1 > tbody").empty();
// 				        var userID = $("#loginid").val().trim();
// 				    	var userType = $("#usertype2").val().trim();

// 				    	loadDataSel(userID,userType);

// 				    	$('#showprblmtopic').html("");

// 	                }else{
	                	
// 						demo.showNotification('top','center','Couldnot Update the Ticket! Please Try Again.','4');
// 						$("#staff_id").focus().select();
// 	                }

// 	               	$(".bubbles-wrapper").css("display", "none");

// 	            },
// 	            error:function (xhr, ajaxOptions, thrownError){

// 	                demo.showNotification('top','center','<i>There is an error !! Please Try Again</i>','4');
// 	                $(".bubbles-wrapper").css("display", "none");
// 	            }
// 	  		});
// 		}
	// }
// 
	



</script>

<!---   Product ID AutoComplete -->
<script type="text/javascript">
	// var stafffidCheck = document.getElementById('staff_id');
	// stafffidCheck.addEventListener('keyup', checkStaff);

	// function checkStaff(){
	// 	if($("#loginid").val().trim() == $("#staff_id").val().trim()){
	// 		if($("#usertype2").val().trim() == "User" ){
	// 	    	$("#priority").select2().val("null").trigger("change");
	// 			$("#prioritydiv").hide();
	// 		}
	// 		else{
	// 			$("#priority").select2().val("null").trigger("change");
	// 			$("#prioritydiv").show();
	// 		}
	// 	}else{
	// 		$("#priority").select2().val("null").trigger("change");
	// 		$("#prioritydiv").show();
	// 	}

	// }
	

</script>

<script type="text/javascript">
	// var qty12 = document.getElementById('qty');
	// qty12.addEventListener('keyup', checkqty);
	// function checkqty(){

	// 	if( parseInt($("#qty").val()) > parseInt($("#availableqty").text().trim()) ){
	// 		$("#qty").val(1);
	// 		$("#qtywarning").html("<font color='red'>Quantity will be: <b>"+ (parseInt($("#availableqty").text().trim())-parseInt($("#qty").val())) +"<b> </font>");
	// 	}
	// 	else{
	// 		$("#qtywarning").html("<font color='red'>Quantity will be: <b>"+ (parseInt($("#availableqty").text().trim())-parseInt($("#qty").val())) +"</b> </font>");
	// 	}
	// }
	
// var input1 = document.getElementById('pdt_code');
// var optionsVal1 = document.getElementById('pdt_id_list');

// input1.addEventListener('keyup', show1);

// // input1.addEventListener('change', show1);
// optionsVal1.onclick = function () {

//     setVal1(this);
// };


// //shows the list
// function show1() {
// 	if(input1.value !== ""){
// 		$("#productInfo").hide();
// 		$("#pdt_id_list").css("display","inline");
// 		loadpdtcode(input1.value);
// 		if(input1.value == ""){
// 			$("#pdt_code").val("");
// 	        $("#showpdtid").text("");
// 	        $("#showpdtsl").text("");
// 	        $("#showpdtsl1").val("");
// 	        $("#showpdtcat").text("");
// 	        $("#showpdtbrand").text("");
// 	        $("#showpdtmodel").text("");
// 	        $("#showpdtwarreanty").text("");
// 	        $("#showpdtremarks").text("");
// 	        $('#bootstrap-table1 tbody').empty();
// 		}
// 		var value1 = $("#allpdtcode").val();
// 		var arr1 = JSON.parse(value1);
// 		// alert(arr[1]);
// 	    var dropdown1 = document.getElementById('dropdown1');
// 	    dropdown1.style.display = 'none';
// 	    var assignStaff = null;
// 	    optionsVal1.options.length = 0;

// 	    if (input1.value) {
// 	        dropdown1.style.display = 'block';
// 	        optionsVal1.size = 5;
// 	        var pdtid = input1.value;

// 	        for (var i = 0; i < arr1.length; i++) {
// 	            if (arr1[i].includes(pdtid)) {

// 	            	$("#pdt_id_list").css("display","inline");
// 	            	assignStaff = arr1[i].split(",");
// 	                addValue1(arr1[i],arr1[i]);

// 	            }else{
// 	            	$("#pdt_id_list").css("display","none");
// 	            }
// 	        }
	        
// 	        var size1 = dropdown1.children[0].children;
// 	        if (size1.length > 0)
// 	        {
// 	           var defaultSize1 = 16;
// 	           if (size1.length < 10)
// 	           {
// 	              defaultSize1 *= size1.length;
// 	           }
// 	           else
// 	           {
// 	              defaultSize1 *= 10;
// 	           }
// 	           dropdown1.children[0].style.height = defaultSize1 + "px";
// 	        }
	        
// 	    }
// 	}
	
// }

// function addValue1(text, val) {
//     var createOptions1 = document.createElement('option');
//     optionsVal1.appendChild(createOptions1);
//     createOptions1.text = text;
//     createOptions1.value = val;
// }

// //Settin the value in the box by firing the click event
// function setVal1(selectedVal) {
//     input1.value = selectedVal.value
//     document.getElementById('dropdown1').style.display = 'none';
//     pdtinfo(input1.value);
//     $(".label-floating").removeClass("is-empty");
// }
</script>

<!---   Staff ID AutoComplete -->
<script type="text/javascript">

	
// var input = document.getElementById('staff_id');
// var optionsVal = document.getElementById('staff_id_list');


// input.addEventListener('keyup', show);


// $("#staff_id").keyup(function (event) {
 	
//  	$("#staff_id").css("color","black");
//  	$("#confirmstaff").fadeOut(1000);
// 	$("#confirmstaff").html("");

// 	if(event.keyCode == 13){
// 		// alert(1);
// 		// loadstaff($("#staff_id").val().trim());
// 		// showStaff();
// 		staffinfo($("#staff_id").val().trim());
//   	}
// });



// $("#staff_id").keydown(function (event) {
// 	if( event.keyCode == 9 ) {
// 		if($("#staff_id").val().trim() != ""){
//   			// showStaff();
//   			staffinfo($("#staff_id").val().trim());
// 		}
  		
        
//     }

// });

// $("#staff_id_list").keyup(function (event) {
 			
// 	if(event.keyCode == 13){
// 		staffinfo($("#staff_id_list option:selected").val().trim());
//   	}

// });
// $("#staff_id_list").click(function (event) {
 			
// 	// if(event.keyCode == 13){
// 		staffinfo($("#staff_id_list option:selected").val().trim());
//   	// }
// });

// optionsVal.onclick = function () {

//     setVal(this);
// };


// //shows the list
// function showStaff() {

// 	$("#staff_id_list").empty();

	

// 	if($("#staff_id").val().trim() == ""){
// 		$("#showName").text("");
//         $("#showContactno").text("");
//         $("#showEmail").text("");
//         $("#showCompany").text("");
//         $("#showCompany1").val("");
//         $("#showDept").text("");
//         $("#showDept1").val("");
//         $("#showBuild").text("");
//         $("#showBuild1").val("");
//         $("#showLoc").text("");
//         $("#showLoc1").val("");
// 	}else{
// 		$("#staff_id_list").css("display","inline");
//         // $("#pdt_id_list option").remove();
//         $("#pdt_id_list").css("display","none");
// 		$("#pdt_code").val("");
//         $("#showpdtid").text("");
//         $("#showpdtsl").text("");
//         $("#showpdtsl1").val("");
//         $("#showpdtcat").text("");
//         $("#showpdtbrand").text("");
//         $("#showpdtmodel").text("");
//         $("#showpdtwarreanty").text("");
//         $("#showpdtremarks").text("");
//         $('#bootstrap-table1 tbody').empty();


//         var data = $("#staff_id").val().trim();
// 		var token="showstfid";
//         var queryString = 'data='+data+'&token='+token;
// 			// alert(queryString);
// 		jQuery.ajax({
// 			url: "../Models/ticket_model.php",
// 			data:queryString,
// 			type: "POST",
// 	        success:function(response){
// 	            // $("#datatable").html(response);
	           
// 				$('#allstaffid').val(response);
// 				var arr = JSON.parse(response);
// 				// alert(arr);
// 			    var dropdown = document.getElementById('dropdown');
// 			    dropdown.style.display = 'none';

// 			    optionsVal.options.length = 0;
// 			    if(arr.length>0){
// 			    	dropdown.style.display = 'block';
// 			        optionsVal.size = 5;
// 			        var textCountry = input.value;

// 			        for (var i = 0; i < arr.length; i++) {
// 			            // var testableRegExp = new RegExp(RegExp.escape(textCountry), "i");
// 			            if (arr[i].includes(input.value)) {
// 			                addValue(arr[i], arr[i]);
// 			            	$("#getstaff").css("display","none");
// 			                // alert(arr[i]);
// 			            }
// 			        }
// 			    }else{
// 	            	$("#staff_id_list").css("display","none");

// 			        $("#getstaff").fadeIn(1000);
// 	            	$("#getstaff").css("display","inline");
	            	
// 	            }
// 	            var size = dropdown.children[0].children;

// 			    if (size.length > 0)
// 			    {
// 			       var defaultSize = 16;
// 			       if (size.length < 10)
// 			       {
// 			          defaultSize *= size.length;
// 			       }
// 			       else
// 			       {
// 			          defaultSize *= 10;
// 			       }
// 			       $("#staff_id_list option:first").attr('selected','selected');
// 			       dropdown.children[0].style.height = defaultSize + "px";
// 			    }
// 			    // if ($("#staff_id").val().trim()) {
			       
			        
// 			    // }
// 	        },
// 	        error:function (xhr, ajaxOptions, thrownError){

// 	        }
// 	     });


// 	}
	

// }

// function addValue(text, val) {
//     var createOptions = document.createElement('option');
//     optionsVal.appendChild(createOptions);
//     createOptions.text = text;
//     createOptions.value = val;

// }

// //Settin the value in the box by firing the click event
// function setVal(selectedVal) {
//     input.value = selectedVal.value;
//     document.getElementById('dropdown').style.display = 'none';

    
//     staffinfo(selectedVal);
//     $(".label-floating").removeClass("is-empty");
// }


// /// fetch staff name loca

// 	function staffinfo(staffid){
// 		var id = staffid;
// 		var token="indstaff";
//         var queryString = 'id='+id+'&token='+token;
// 			// alert(queryString);
// 		jQuery.ajax({
// 			url: "../Models/ticket_model.php",
// 			data:queryString,
// 			type: "POST",
//             success:function(response){
   
//             		if($("#loginid").val().trim() == id){

//             		if($("#usertype2").val().trim() == "User" ){
// 				    	$("#priority").select2().val("null").trigger("change");
// 						$("#prioritydiv").hide();
// 					}
// 					else{
// 						$("#priority").select2().val("null").trigger("change");
// 						$("#prioritydiv").show();
// 					}

//               //   	$("#priority").select2().val("null").trigger("change");
//             		// $("#prioritydiv").hide();
// 	            	}

// 	            	var nameloc = response.split(";");
// 	            	// console.log(nameloc);

// 	                // if(nameloc[2] == "")
// 	                // 	$("#emailshowdiv").show();
// 	                // else
// 	                // 	$("#emailshowdiv").hide();


// 	                // if(nameloc[1] == "")
// 	                // 	$("#contactshowdiv").show();
// 	                // else
// 	                // 	$("#contactshowdiv").hide();

// 	                console.log(id);
// 	                // $("#staff_id").val(id);
// 	                if(nameloc[0].trim() != ""){
// 	                	$("#staff_id").css("color","green");
// 	                	$("#confirmstaff").fadeIn(1000);
// 	                	$("#confirmstaff").html("<b><font color=green>Found</font></b>");
// 	                	$("#showName").html(nameloc[0]+" <i><font color='red'><"+id.trim()+"></font></i>");
// 		                $("#showContactno").text(nameloc[1]);
// 		                $("#txtcontact").val(nameloc[1]);
// 		                $("#showEmail").text(nameloc[2]);
// 		                $("#txtemail").val(nameloc[2]);
// 		                $("#showCompany").text(nameloc[3]);
// 		                $("#showCompany1").val(nameloc[4]);
// 		                $("#showDept").text(nameloc[5]);
// 		                $("#showDept1").val(nameloc[6]);
// 		                $("#showBuild").text(nameloc[7]);
// 		                $("#showBuild1").val(nameloc[8]);
// 		                $("#showLoc").text(nameloc[9]);
// 		                $("#showLoc1").val(nameloc[10]);
// 	                	$("#staff_id_list").css("display","none");
// 	                }
// 	                else{
// 	                	$("#staff_id").css("color","red");
// 	                	$("#confirmstaff").fadeIn(1000);
// 	                	$("#confirmstaff").html("<b><font color=red>Not Found</font></b>");
// 	            		$("#getstaff").fadeIn(1000);
// 		            	$("#getstaff").css("display","inline");
// 	            	}
            	
//             },
//             error:function (xhr, ajaxOptions, thrownError){
//             	alert(thrownError);

//             }
//           });
// 	}   
 
/// fetch Product Info

	// function pdtinfo(pdtid){

	// 	var id = pdtid;
	// 	var token="pdtinfo";
 //        var queryString = 'id='+id+'&token='+token;
	// 		// alert(queryString);
	// 	jQuery.ajax({
	// 		url: "../Models/ticket_model.php",
	// 		data:queryString,
	// 		type: "POST",
 //            success:function(response){

 //            	// console.log("123"+response);
 //            	var pdtinfo = response.split(";");
            	
            	
 //                $("#pdt_code").val(pdtinfo[0]);
 //            	$("#alltimeid").val(pdtinfo[0]);
 //                $("#availableqty").text(pdtinfo[8]);
 //                $("#showpdtid").text(pdtinfo[0]);
 //                $("#showpdtsl").text(pdtinfo[1]);
 //                $("#showpdtsl1").val(pdtinfo[1]);
 //                $("#showpdtcat").text(pdtinfo[2]);
 //                $("#showpdtbrand").text(pdtinfo[3]);
 //                $("#showpdtmodel").text(pdtinfo[4]);
 //                $("#showpdtwarreanty").text(pdtinfo[5]);
 //                $("#showpdtremarks").text(pdtinfo[6]);
 //                $("#showallocremarks").text(pdtinfo[9]);

 //                $("#staff_id").val(pdtinfo[8]);
 //                $("#showName").html(pdtinfo[10]+" <i><font color='red'><"+pdtinfo[8]+"></font></i>");
 //                // $("#showName").text(pdtinfo[10]);
 //                $("#showContactno").text(pdtinfo[11]);
 //                $("#showEmail").text(pdtinfo[12]);
 //                $("#showCompany").text(pdtinfo[13]);
 //                $("#showCompany1").val(pdtinfo[14]);
 //                $("#showDept").text(pdtinfo[15]);
 //                $("#showDept1").val(pdtinfo[16]);
 //                $("#showBuild").text(pdtinfo[17]);
 //                $("#showBuild1").val(pdtinfo[18]);
 //                $("#showLoc").text(pdtinfo[19]);
 //                $("#showLoc1").val(pdtinfo[20]);

 //                var specObj = JSON.parse(pdtinfo[7]);

	// 			$("#bootstrap-table1 > tbody").html("");
	// 			var tr = "<tr>";
	// 	        for (var i = 0; i < specObj.length; i++) {
	// 	            tr = $('<tr/>');
	// 	            tr.append("<td style='text-align:center'> <b>" + specObj[i]["item"] + "</b></td>");
	// 	            tr.append("<td style='text-align:center'>" + specObj[i]["value"] + "</td>");
	// 	            $('#bootstrap-table1 tbody').append(tr);
	// 	        }
	// 	        $("#productInfo").show();
 //                // $("#location").val(nameloc[1]).attr("selected","selected");
 //            },
 //            error:function (xhr, ajaxOptions, thrownError){
 //            	alert(thrownError);
 //            }
 //        });
	// } 


/// getstaff

	// function getstafff(staffid){
	// 	$("#getstaff").attr("disabled",true);
	// 	var id = staffid;
	// 	var token="staffhr";
 //        var queryString = 'id='+id+'&token='+token;
	// 		// alert(queryString);
	// 	jQuery.ajax({
	// 		url: "../Models/product_assign_model.php",
	// 		data:queryString,
	// 		type: "POST",
 //            success:function(response){
 //            	// console.log(response);
 //            		// alert(name loc);
 //            		if(response.trim() == "nouser"){
	//             		// alert(1);
	//             		demo.showNotification('top','center','<i>No User Found</i>','4');
	// 					$("#getstaff").attr("disabled",false);
	//             		$("#getstaff").fadeOut(500);
	//             		$("#getstaff").css("display","none");
	//             	}else{
	//             		// var nameloc = response.trim().split(";");
	//             		// alert(nameloc);
	//             		staffinfo(id);
	//             		$("#getstaff").fadeOut(500);
	//             		$("#getstaff").css("display","none");
	//             		$("#getstaff").attr("disabled",false);
	// 	                // $("#name").val(nameloc[0]);
	// 	                // $("#contactno").val(nameloc[1]);
	// 	                // $("#dept1").select2().val(nameloc[3]).trigger("change");
	// 	                // $("#company").select2().val(nameloc[2]).trigger("change");
	// 	                // $("#building").select2().val(nameloc[4]).trigger("change");
	// 	                // $("#location").select2().val(nameloc[5]).trigger("change");
	//                 	// $("#location").val(nameloc[1]).attr("selected","selected");
	//             	}
            	
 //                // $("#location").val(nameloc[1]).attr("selected","selected");
 //            },
 //            error:function (xhr, ajaxOptions, thrownError){
 //            	alert(thrownError);
 //            }
 //          });
	// } 
</script>

<!-- <script type="text/javascript">
    // Get the modal
    var modal2 = document.getElementById('stafffinffo');

    // Get the button that opens the modal
    // var btn = document.getElementById("myBtn");
    var btn2 = document.getElementById("sstaffinfo");

    // Get the <span> element that closes the modal
    var span2 = document.getElementById("closeStaffInfo");

    // When the user clicks the button, open the modal 
    btn2.onclick = function() {
    	if($("#staff_id").val().trim() == ""){

    		$("#staff_id").focus().select();
    		demo.showNotification('top','center','<i>Please Input Staff ID</i>','4');
			$("#showName").text("");
	        $("#showContactno").text("");
	        $("#showEmail").text("");
	        $("#showCompany").text("");
	        $("#showCompany1").val("");
	        $("#showDept").text("");
	        $("#showDept1").val("");
	        $("#showBuild").text("");
	        $("#showBuild1").val("");
	        $("#showLoc").text("");
	        $("#showLoc1").val("");
		}else{

        	modal2.style.display = "block";
		}
    }

    // When the user clicks on <span> (x), close the modal
    span2.onclick = function() {
        modal2.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modal2) {

            modal2.style.display = "none";
        }
    }
</script>
<script type="text/javascript">
    // Get the modal
    var modal1 = document.getElementById('pdtinfo');

    // Get the button that opens the modal
    // var btn = document.getElementById("myBtn");
    var btn1 = document.getElementById("productInfo");

    // Get the <span> element that closes the modal
    var span1 = document.getElementById("closePdtInfo");

    // When the user clicks the button, open the modal 
    btn1.onclick = function() {
    	// $("#pdtinfo").load("http://172.17.107.145/PRISM/Project/Views/home.php?token=UHJvZHVjdFU= #productUpdate");
        modal1.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    span1.onclick = function() {
        modal1.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modal1) {
            modal1.style.display = "none";
        }
    }
</script>
 -->

 <script type="text/javascript">
 		
 	$(".prbheader").click(function () {

	    $header = $(this);
	    //getting the next element
	    $content = $header.next();
	    //open up the content needed - toggle the slide- if visible, slide up, if not slidedown.
	    $content.slideToggle(500, function () {
	        //execute this after slideToggle is done
	        //change text of header based on visibility of content div
	        $header.text(function () {
	            //change text based on condition
	            return $content.is(":visible") ? "Hide Problems" : "Show Problems";
	        });
	    });

	});


 </script>
<!--</body>-->
<!--</html>-->
<!---->
<!--</html>-->
<?php
}
?>