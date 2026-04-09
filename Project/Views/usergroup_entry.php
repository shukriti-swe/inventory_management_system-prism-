<?php
if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );
	require_once '../Controllers/Database/db_connect.php';
	require_once( '../Controllers/usergroup_controller.php' );

	$usrgrp_cntrl = new userGroup_controller();
		// connecting to database
	$db = new DB_Connect();

	$admin_id = $_SESSION['login_user'];

	$user_cntrl = new useraction_controller();
	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

	$constants = new constants();
	$constants->setTitle( "Group Head Entry" );

	$is_create = false;
	$is_read = false;
	$is_update = false;
	$is_delete = false;
	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "usergroup_entry.php"){
			// echo $key.'<br/>';
			// echo $value['title'];
			// echo $value['is_create'].'<br/>';
			// echo $value['is_read'].'<br/>';
			// echo $value['is_update'].'<br/>';
			// echo $value['is_delete'].'<br/>';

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

	    // echo $value['picture'].'<br/><br/>';
	}


	$limit = 15;

	$totalRow = $usrgrp_cntrl->groupCount($admin_id);
	// echo $totalRow."<br>";
	$totalPages = ceil($totalRow / $limit);
	// echo $totalPages;


	if (isset($_GET["page"])) { 
		$page  = $_GET["page"]; 
	} 
	else { 
		$page=1; 
	}
	$start_from = ($page-1) * $limit;  

	$group_data = $usrgrp_cntrl->groupInfo($admin_id,$start_from,$limit);

/// Sub Group Count
	$totalSRow = $usrgrp_cntrl->SubgroupCount($admin_id, 'GRP-0001');
	// echo $totalSRow."<br>";
	$totalSPages = ceil($totalSRow / $limit);
	// echo $totalPages;


	if (isset($_GET["spage"])) { 
		$spage  = $_GET["spage"]; 
	} 
	else { 
		$spage=1; 
	}
	$sstart_from = ($spage-1) * $limit;  

	$sgroup_data = $usrgrp_cntrl->SubgroupInfo($admin_id,$sstart_from,$limit, 'GRP-0001');

	?>

<!--	<!doctype html>-->
<!--	<html lang="en">-->
<!--	<head>-->
<!--		<title>Group Head Entry</title>-->
<!--		<meta name="viewport" content="width=device-width, initial-scale=1">-->
<!--		<link href="../assets/css/vendor/bootstrap.min.css" type="text/css" rel="stylesheet">-->
<!--		<link href="../assets/css/vendor/font-awesome.min.css" type="text/css" rel="stylesheet">-->
		<!-- <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'> -->
<!--		<link href="../assets/css/jquery.bdt.css" type="text/css" rel="stylesheet">-->
<!--		<link href="../assets/css/style.css" type="text/css" rel="stylesheet">-->
		
<!--		<link href="../assets/css/bootstrap.min.css" rel="stylesheet"/>-->
		<!--  Material Dashboard CSS    -->
<!--		<link href="../assets/css/material-dashboard.css?v=1.2.0" rel="stylesheet"/>-->
		<!--  CSS for Demo Purpose, don't include it in your project     -->
<!--		<link href="../assets/css/demo.css" rel="stylesheet"/>-->
		<!--     Fonts and icons     -->
	<!-- <link href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
		<link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300|Material+Icons' rel='stylesheet' type='text/css'> -->
<!--		<link href="../assets/newcss/googleapis.css" rel="stylesheet" />-->
<!--		<link href="../assets/newcss/font-awesome.min.css" rel="stylesheet" />-->
<!--		<link href="../assets/newcss/material-icon-css.css" rel="stylesheet" />-->
		<style type="text/css">
/*body {
    height: 40vh;
    padding: 0;
    margin: 0;
    overflow: hidden;
    }*/
    svg path,
    svg rect{
    	fill: #FF6700;
    }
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
    	/* background-color: rgb(0,0,0); /* Fallback color */
    	/*background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
    }

    /* Modal Content */
    .modal-content2 {
    	/*background-color: #fefefe;*/
    	background-color: none;
    	margin: auto;
    	padding: 20px;
    	/*border: 1px solid #888;*/
    	width: 85%;
    }
    .modal-content1 {
    	/*background-color: #fefefe;*/
    	background-color: none;
    	margin: auto;
    	padding: 20px;
    	/*border: 1px solid #888;*/
    	width: 50%;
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
</style>
<!--</head>-->

<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user'] ?>">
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
		
<!-- 		<div class="col-md-1">
</div> -->
<?php
if($is_read){
	?>
	<div class="col-md-12">
		<div class="card">
			<div class="card-header" data-background-color="green" >
				<button type="submit" id="opnGrpModal" class="btn btn-primary pull-right" style="margin-left:5px; background-color: white; color: #000; height: 40px; padding:10px">
					<font size='2'><b><i class="fa fa-plus-circle" aria-hidden="true"></i> Add Group</b>
					</font>
				</button>
				<h4 class="title"><strong>All Group Data</strong>

				</h4>
				<p class="category"><span id="rowcount"><?php echo $totalRow; ?></span> Groups Found</p>

			</div>
			
			<div class="card-content table-responsive">

				<div class="box clearfix" >
						<!-- <button type="submit" id="opnGrpModal" class="btn btn-primary pull-left" style="margin-left:5px; background-color: purple; height: 40px; padding:10px">
							<font size='2'><b><i class="fa fa-plus-circle" aria-hidden="true"></i> Add Group</b>
							</font>
						</button>
						<nav> -->
							
							<div class="col-md-8">	<span id="srchinggg" ></span>
								<ul class="pagination" style="background-color: #f4f4f4; ">
									<?php 
									if(!empty($totalPages)):for($i=1; $i<=$totalPages; $i++):  
										if($i == 1):?>
										<li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/usergroup_model.php?token=view&adm_id=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li> 
									<?php else:?>
										<li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/usergroup_model.php?token=view&adm_id=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li>
									<?php endif;?>          
								<?php endfor;endif;?>
							</ul>
							

						</div>
						

						<div class="col-md-3 ">
							<div class="form-group label-floating is-empty">
								<label class="control-label" id="editid">Search Data</label>
								<input type="text" id="txtsearch" name="txtsearch" onkeyup="loadsrcData(this)" required="" class="form-control" >
								<span class="material-input"></span>
								
							</div>
						</div>
						<div class="col-md-1" style="margin-top: 1%; margin-left: -5%">
							<span id="srching" ></span>
						</div>
					</nav>

					<table class="table table-striped table-hover table-bordered" id="bootstrap-table">
						<thead class="text-primary">
							<tr style='text-align: center;'>
								<th style="text-align: center;"><b>#ID</b></th>
								<th style="text-align: center;"><b>Group Name</b></th>
								<th style="text-align: center;"><b>Group Head</b></th>
								<th style="text-align: center;"><b>Company</b></th>
								<th style="text-align: center;"><b>Department</b></th>
								<th style="text-align: center;"><b>Location</b></th>
								<th style="text-align: center;"><b>Sub-Group</b></th>
								<th style="text-align: center;"><b>Status</b></th>
								<th style="text-align: center;"><b>Updated Date</b></th>
								<th style="text-align: center;"><b>Action</b></th>
							</tr>
						</thead>
						<tbody id="target-content">
							<?php  
								// while ($fetch_data = mysqli_fetch_assoc($group_data)) {
							?>  

									<!-- <tr style='text-align: center;'>
										<td><?php echo $fetch_data['id'] ?></td>
										<td><?php echo $fetch_data['groupname']; ?></td>
							            <td><?php echo "<b>".$fetch_data['headname']."</b><br>#".$fetch_data['headid']."<br>#".$fetch_data['admintype']; ?></td>
							           
							            <td><?php echo $fetch_data['comp']."<b><br>#".$fetch_data['company']; ?></td>
							            <td><?php echo $fetch_data['dept']."<b><br>#".$fetch_data['department']; ?></td>
					      				<td><?php echo $fetch_data['loc']."<b><br>#".$fetch_data['location']; ?></td>
					      				<td style="text-align: left;" ><?php 
					      					$json_val = json_decode($fetch_data['members'], true);
					      					foreach ($json_val as $person_name => $person_a) {
											    echo "<b>".$person_a['n']."</b>(".$person_a['i'].")<br>";
											}
					      				?>
					      					
					      				</td>
					      				<td><?php echo $fetch_data['status']; ?></td>
					      				<td><?php echo ($fetch_data['updated_at'] == "" ? $fetch_data['created_at'] : $fetch_data['updated_at']); ?></td> -->
					      				<!-- <td><b><?php echo $fetch_data['added_by_id']; ?></b></td> -->
						              	<!-- <td  style='text-align: right;'>
					      					<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'>mode_edit</i>
					      					</button>
			      						    <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i>
			      						    </button>
			      						</td> -->
			      						<!-- </tr> -->

			      						
			      						<?php  
								// }
			      						?>
			      					</tbody>
			      				</table>
			      				<nav>

			      					<div class="col-md-8">	<span id="srchinggg" ></span>
			      						<ul class="pagination" style="background-color: #f4f4f4; ">
			      							<?php 
			      							if(!empty($totalPages)):for($i=1; $i<=$totalPages; $i++):  
			      								if($i == 1):?>
			      								<li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/usergroup_model.php?token=view&adm_id=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li> 
			      							<?php else:?>
			      								<li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/usergroup_model.php?token=view&adm_id=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li>
			      							<?php endif;?>          
			      						<?php endfor;endif;?>
			      					</ul>
			      					

			      				</div>
			      				

			      				
			      			</nav>

			      		</div>
			      	</div>
			      </div>
			  </div>
			  <?php
			}
			?>

			<!--- Main Group Add Modal -->			
			<div class="modal" id="addGroup" style="overflow: auto;">
				
				<div class="row" > 
					<div class="modal-content1">
						
						<div class="col-md-12" style="margin-top: 1.5%">
							<div class="card">
								<div class="card-header" data-background-color="green">
									<h4 class="title"><strong>User Group Information </strong>
										<span class="close pull-right" id="closeGrpModal" style="color: #fff; font-size: 22px"><i class="fa fa-close" style="font-size: 30px; font-weight: bold; margin-top: -50%"></i></span></h4>
										<!-- <p class="category">Add Building Quitely</p> -->
									</div>
									<div class="card-content">
										<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
											<span id="hidnGidname" style="display: none;"><i>Current Group ID is: </i> <span id="hidnGid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
											<div class="row">
												<div class="col-md-4">
													<div class="form-group label-floating is-empty">
														<label id="editgroupname"  class="control-label">Enter Group Name</label>
														<input type="text" id="groupname" name="groupname" class="form-control" >
														
														<span class="material-input"></span>
													</div>
												</div>
												<div class="col-md-4">
													<div class="form-group label-floating is-empty">
														<input type="hidden"  name="adminsID" id="adminsID">
														<label id="editgrpheadid"  class="control-label">Head of Group (Staff ID)</label>
														<input type="text" id="headgroup" autocomplete="off" name="headgroup"  class="form-control" >
														<div id="dropdown" style="margin-top: -10px; ">
															<select name="admin_id_list" id="admin_id_list" style="width:100%;background: #f4f4f4; display: none; border: 0px"></select> 
														</div>

														<span class="material-input"></span>
													</div>
													<span class="material-input" id="typetext" style="display: none;"><font color='red' >Admin Type: <span class="material-input" id="typeee" style="font-weight: 600; font-size: 16px"></span> </font></span>
												</div>
												<div class="col-md-4">
													<div class="form-group label-floating is-empty">
														<label id="editgroupname"  class="control-label">Name of Head</label>
														<input type="text" id="headname" disabled="disabled" name="headname" class="form-control" >
														
														<span class="material-input"></span>
													</div>
												</div>
												
											</div>
											<div class="row">
												<div class="col-md-4">
													<div class="form-group label-floating is-empty">
														<label id="editgroupname"  class="control-label">Company</label>
														<input type="text" id="company" name="company" placeholder="" disabled="disabled" class="form-control" >
														<span class="material-input"></span>
													</div>
												</div>
												<div class="col-md-4">
													<div class="form-group label-floating is-empty">
														<label id="editgroupname"  class="control-label">Department</label>
														<input type="text" id="dept" name="dept" placeholder="" disabled="disabled" class="form-control" >
														<span class="material-input"></span>
													</div>
												</div>
												<div class="col-md-4">
													<div class="form-group label-floating is-empty">
														<label id="editgroupname"  class="control-label">Locaiton</label>
														<input type="text" id="location" name="location" placeholder="" disabled="disabled" class="form-control" >
														<span class="material-input"></span>
													</div>
												</div>
								<!-- <div class="col-md-3">
									<div class="form-group label-floating is-empty">
										<input type="text" id="building" name="building" placeholder="Building" disabled="disabled" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div> -->
							</div>
							<div class="row">
								<div class="col-md-12">
									
									<input type="checkbox" id="is_active" name="is_active" style="zoom: 2;  padding: 5px;" value="is_active" checked> <span style="font-size: 18px; color: #ff3000"> &nbsp;Is Active this Group? </span><br>
									<span class="material-input"></span>
									
								</div>
							</div>

							<div class="row">

								<div class="col-md-12 pull-right" >
									<span id="message" class="form-group pull-left"></span>
									<?php

									if($is_create){
										?>
										<button type="submit" id="addGrp" name="addGrp" class="btn btn-primary pull-right" style="margin-left:5px; background-color: green; height: 35px; padding:10px">
											<font size='2'><b><i class="fa fa-plus"></i> ADD</b>
											</font>
										</button>
										<?php
									}
									if($is_update){
										?>
										<button type="submit" id="upGroup" name="upGroup"  class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple; height: 35px; padding:10px">
											<font size='2'><b><i class="fa fa-edit"></i> UPDATE</b>
											</font>
										</button>
										<?php
									}
									if($is_delete){
										?>
										<button type="submit" id="dltGroup" name="dltGroup"   class="btn btn-primary pull-right" style="margin-left:5px; background-color: red; height: 35px; padding:10px">
											<font size='2'><b><i class="fa fa-trash"></i> DELETE</b>
											</font>
										</button>
										<?php
									}
									?>
									
								</div>
							</div>
							
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!---  Add Subgroup Modal  -->

<div class="modal" id="addSubGroup" style="overflow: auto;">
	<div class="row ">

		<div class="modal-content2" style="margin-top: -5%"> 
			<span class="close" id="closeSGrpModal" style="color: #fff;font-size: 22px"><i class="fa fa-close" style="font-size: 30px; font-weight: bold; margin-top: -50%"></i></span>

			<div class="col-md-5" style="margin-top: 1.5%">
				<div class="card">
					<div class="card-header" data-background-color="green">
						<h4 class="title"><strong>Sub Group Information</strong></h4>
						<!-- <p class="category">Add Building Quitely</p> -->
					</div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<span id="hidnSGidname" style="display: none;">Current Sub Group ID is: <span id="hidnSGid" style="font-weight: bold; color: #ff2000; font-size: 14px;"></span> </span>
							<span id="hidnMainGidname" style="display: none;">Main Group ID is: <span id="hidnMainGid" style="font-weight: 500; color: #ff2000; font-size: 14px;"></span><br>Head ID is:
							<span id="hidnMHeadId" style="font-weight: 500; color: #ff2000; font-size: 14px;"></span>-
							<span id="hidnMHeadName" style="font-weight: 500; color: #ff2000; font-size: 14px;"></span> </span>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label id="editsgroupname"  class="control-label">Enter Sub Group Name</label>
										<input type="text" id="sgroupname" name="sgroupname" class="form-control" >
										
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<input type="hidden"  name="adminsID" id="adminsID">
										<label id="editsgrpheadid"  class="control-label">Head of Sub Group (Staff ID)</label>
										<input type="text" id="headsgroup" autocomplete="off" name="headsgroup"  class="form-control" >
										<div id="dropdown2" style="margin-top: -10px; ">
											<select name="sadmin_id_list" id="sadmin_id_list" style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
										</div>

										<span class="material-input"></span>
									</div>
									<span class="material-input" id="stypetext" style="display: none;"><font color='red' >Admin Type: <span class="material-input" id="stypeee" style="font-weight: 600; font-size: 16px"></span> </font></span>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label id="editsgroupname"  class="control-label">Name of Head</label>
										<input type="text" id="sheadname" disabled="disabled" name="sheadname" class="form-control" >
										
										<span class="material-input"></span>
									</div>
								</div>
								
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label id="editscompany"  class="control-label">Company</label>
										<input type="text" id="scompany" name="scompany" placeholder="" disabled="disabled" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label id="editsdepartment"  class="control-label">Department</label>
										<input type="text" id="sdept" name="sdept" placeholder="" disabled="disabled" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label id="editslocation"  class="control-label">Locaiton</label>
										<input type="text" id="slocation" name="slocation" placeholder="" disabled="disabled" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<!-- <div class="col-md-3">
									<div class="form-group label-floating is-empty">
										<input type="text" id="building" name="building" placeholder="Building" disabled="disabled" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div> -->
							</div>
							<div class="row">
								<div class="col-md-12">
									
									<input type="checkbox" id="is_active1" name="is_active1" style="zoom: 2;  padding: 5px;" value="is_active1" checked> <span style="font-size: 18px; color: #ff3000"> &nbsp;Is Active? 
									</span><br>
									<span class="material-input"></span>
									
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									
									<input type="checkbox" id="is_support" name="is_support" style="zoom: 2;  padding: 5px;" value="is_active1" checked> <span style="font-size: 18px; color: #ff3000"> &nbsp;Can Recieve Ticket? 
									</span><br>
									<span class="material-input"></span>
									
								</div>
							</div>
							<div class="row">
								<div class="col-md-12 pull-right" >
									
									<!-- <?php

										if($is_create){
									?>
									<button type="submit" id="addhead" name="addhead" class="btn btn-primary pull-right" style="margin-left:5px; background-color: green; height: 35px; padding:10px">
										<font size='2'><b><i class="fa fa-plus"></i> ADD</b>
										</font>
									</button>
									<?php
										}
										?> -->
									</div>
								</div>
								
							</form>
						</div>
					</div>
				</div>
				<div class="col-md-7">
					<div class="card">
						<div class="card-header" data-background-color="green" >
							<h4 class="title"><strong>Member Add </strong></h4>
						</div>

					<!-- <div style="margin-left: 1%" class="row form-group">
						<div class="col-md-4">
							<span id="GroupName"><b>Group Name: </b></span>
							<span id="getGrpName"></span>
						</div>
						<div class="col-md-3">
							<span id="GroupID"><b>Group ID: </b></span>
							<span id="getGrpID"></span>
						</div>
						<div class="col-md-5">
							<span id="GroupHead"><b>Group Head: </b></span>
							<span id="getGrpHead"></span>
						</div>
						
					</div> -->

					<div id="addmember" class="row" style="margin-left: 1%">
						<div class="col-md-12">
							<h5><b><font color="#0C903C"> Add Member In This Group </font></b></h5>
							
						</div>
						<div class="col-md-3" style="margin-top: -3%">
							<div class="form-group label-floating is-empty">
								<!-- <input type="hidden"  name="adminsID1" id="adminsID1"> -->
								<label id="editmemberId"  class="control-label">Enter Staff ID</label>
								<input type="text" id="staffid" name="staffid" autocomplete="off" class="form-control" >
								<div id="dropdown1" style="margin-top: -10px; ">
									<select name="staff_id_list" id="staff_id_list" style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
								</div>
								<span id="message1" class="form-group pull-left"></span>
								<span class="material-input"></span>
							</div>
						</div>
						<div class="col-md-5" style="margin-top: -3%">
							<div class="form-group label-floating is-empty">
								<!-- <label id="editgroupname"  class="control-label">Head name</label> -->
								<input type="text" id="staffname" disabled="disabled" name="staffname" placeholder="Staff Name" class="form-control" >
								
								<span class="material-input"></span>
							</div>
						</div>
						<div class="col-md-3" style="margin-top: -3%">
							<div class="form-group label-floating is-empty">
								<!-- <label id="editgroupname"  class="control-label">Head name</label> -->
								<input type="text" id="stafftype" disabled="disabled" name="stafftype" placeholder="Admin Type" class="form-control" >
								
								<span class="material-input"></span>
							</div>
						</div>
						<!-- <div class="col-md-1 pull-right" style="margin-top: -1%">
							<?php

								if($is_create){
							?>
							<button type="submit" id="addmember" style="margin-right: 20%; height: 35px; padding:10px" class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
								<font size='2'><b><i class="fa fa-plus"></i> ADD</b>
								</font>
							</button>
							<?php
								}
							?>
						</div> -->
						
					</div>
					
					<div class="card-content table-responsive">

						<div class="box clearfix" style="margin-top: 15px;">
							

							<table class="table table-striped table-hover table-bordered" id="bootstrap-table-addmember">
								<thead class="text-primary">
									<tr style='text-align: center;'>
										<th style="text-align: center;"><b>#Staff ID</b></th>
										<th style="text-align: center;"><b>Name</b></th>
										<th style="text-align: center;"><b>Type</b></th>
										<th style="text-align: center;"><b>Action</b></th>
									</tr>
								</thead>
								<tbody>
								</tbody>
							</table>

						</div>
						<?php

						if($is_update){
							?>
							<button type="submit" id="update" disabled="true" class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple; height: 40px; padding:10px">
								<font size='2'><b><i class="fa fa-edit"></i> UPDATE</b>
								</font>
							</button>
							<?php
						}
						?>
						<?php

						if($is_create){
							?>
							<button type="submit" id="submit" class="btn btn-primary pull-right" style="margin-left:5px; background-color: green; height: 40px; padding:10px">
								<font size='2'><b><i class="fa fa-save"></i> Confirm</b>
								</font>
							</button>
							<?php
						}
						?>
						<div class="clearfix"></div>
						<div class="row">
							<div class="bubbles-wrapper" style="display: none">
								<div class="bubbles" id="b1"></div>
								<div class="bubbles" id="b2"></div>
								<div class="bubbles" id="b3"></div>
								<div class="bubbles" id="b4"></div>
								<div class="bubbles" id="b5"></div>
							</div>
							<span style="padding-left: 15px" class="outputMessage" id="outputMessage"></span>
						</div>
					</div>

					
				</div>
			</div>


			<?php
			if($is_read){
				?>
				<div class="col-md-12" style="height: 10%; overflow: auto;">
					<div class="card">
						<div class="card-header" data-background-color="green" >
							<h4 class="title"><strong>Sub Group Data</strong>

							</h4>
							<p class="category"><span id="rowcount1"> </span> Groups Found</p>

						</div>
						
						<div class="card-content table-responsive">

							<div class="box clearfix" >

					   <!--	<nav>
						
					   	<div class="col-md-8">	<span id="srchinggg" ></span>
					   		<ul class="pagination" style="background-color: #f4f4f4; ">
						    <?php 
						    if(!empty($totalSPages)):for($i=1; $i<=$totalSPages; $i++):  
						                if($i == 1):?>
						                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/usergroup_model.php?token=view&adm_id=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li> 
						                <?php else:?>
						                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/usergroup_model.php?token=view&adm_id=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li>
						            <?php endif;?>          
						    <?php endfor;endif;?>
						    </ul>
						    	

						</div>
				

							 <div class="col-md-3 ">
							   	<div class="form-group label-floating is-empty">
									<label class="control-label" id="editid">Search Data</label>
									<input type="text" id="txtsearch" name="txtsearch" onkeyup="loadsrcData(this)" required="" class="form-control" >
									<span class="material-input"></span>
									
								</div>
							</div> -->
							<!-- <div class="col-md-1" style="margin-top: 1%; margin-left: -5%">
								<span id="srching" ></span>
							</div>
						</nav> -->

						<table class="table table-striped table-hover table-bordered" id="bootstrap-table1">
							<thead class="text-primary">
								<tr style='text-align: center;'>
									<th style="text-align: center;"><b>#ID</b></th>
									<th style="text-align: center;"><b>Group Name</b></th>
									<th style="text-align: center;"><b>Group Head</b></th>
									<th style="text-align: center;"><b>Members</b></th>
									<th style="text-align: center;"><b>Status</b></th>
									<th style="text-align: center;"><b>Updated Date</b></th>
									<th style="text-align: center;"><b>Action</b></th>
								</tr>
							</thead>
							<tbody id="target-content">
								<!-- <?php  
								if($sgroup_data){
									while ($fetch_sdata= mysqli_fetch_assoc($sgroup_data)) {
								?>  

									<tr style='text-align: center;'>
										<td><b><?php echo $fetch_sdata['teamid'] ?></b></td>
										<td><?php echo $fetch_sdata['teamname']; ?></td>
										<td><?php echo "<b>".$fetch_sdata['headname']."</b><br>#".$fetch_sdata['headid']?></td> -->
										
							           <!--  <td><?php echo $fetch_data['comp']."<b><br>#".$fetch_data['company']; ?></td>
							            <td><?php echo $fetch_data['dept']."<b><br>#".$fetch_data['department']; ?></td>
							            	<td><?php echo $fetch_data['loc']."<b><br>#".$fetch_data['location']; ?></td> -->
					      		<!-- 		<td style="text-align: left;" ><?php 
					      					if($fetch_sdata['participants'] != ""){
						      					$json_val = json_decode($fetch_sdata['participants'], true);
						      					foreach ($json_val as $person_name => $person_a) {
												    echo "<b>".$person_a['n']."</b>(".$person_a['i'].")<br>";
												}
											}
					      				?>
					      					
					      				</td>
					      				<td><?php echo $fetch_sdata['status']; ?></td>
					      				<td><?php echo ($fetch_sdata['updated_at'] == "" ? $fetch_sdata['created_at'] : $fetch_sdata['updated_at']); ?></td>
					      				<td><b><?php echo $fetch_data['added_by_id']; ?></b></td> -->
						              	<!-- <td  style='text-align: right;'>
					      					<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i>
					      					</button>
			      						    <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i>
			      						    </button>
			      						</td>
		      						</tr>

										          
								<?php  
								}}
								?> -->
							</tbody>
						</table>
						<!-- <nav>

					   	<div class="col-md-8">	<span id="srchinggg" ></span>
					   		<ul class="pagination" style="background-color: #f4f4f4; ">
						    <?php 
						    if(!empty($totalSPages)):for($i=1; $i<=$totalSPages; $i++):  
						                if($i == 1):?>
						                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/usergroup_model.php?token=view&adm_id=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li> 
						                <?php else:?>
						                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/usergroup_model.php?token=view&adm_id=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li>
						            <?php endif;?>          
						    <?php endfor;endif;?>
						    </ul>
						    	

						</div>
				

							
					</nav> -->

				</div>
			</div>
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
<!--
<script src="http://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script src="../assets/js/vendor/bootstrap.min.js" type="text/javascript"></script>
-->
<script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>
<script>
	$(document).ready( function () {
   //      $('#bootstrap-table').bdt({
   	
   //          showEntriesPerPageField: 1,
			// showSearchForm: 1
			
   //      });
   $("form").submit(function(){
			//alert('Form is submitting....');
			// Or Do Something...
			return false;
		});
   $( "form" ).keypress(function() {
   	return event.keyCode != 13;
   });
});
</script>

<!-- <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script> -->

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
	loadData();
	$("#hidnidname").css("display", "none");
});
// show Country on select option
function sGrpCount(mastergrp){
	var token="mastergrp";
	var adminid=$("#loginid").val().trim();
		// var mastergrp=$("#hidnMainGid").text().trim();

		var queryString = 'token='+token+'&adm_id='+adminid+'&mastergrp='+mastergrp;
			// alert(queryString);
			jQuery.ajax({
				url: "../Models/usergroup_model.php",
				data:queryString,
				type: "POST",
				success:function(response){
					
                // $("#datatable").html(response);
                $('#rowcount1').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });
		}
/// Fetch  Data;
function loadsrcData(srctext){
	var adminid=$("#loginid").val().trim();

	var token="srchview";
	var queryString = 'token='+token+'&adm_id='+adminid+'&src_id='+srctext.value.trim();
		// console.lo
		("../Models/usergroup_model.php?"+queryString);
		$("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
		$("#bootstrap-table #target-content").load("../Models/usergroup_model.php?"+queryString );

		$("#srching").html('');
	}
	function loadData(){
		var adminid=$("#loginid").val().trim();
		$('.pagination').pagination({
			items: <?php echo $totalRow;?>,
			itemsOnPage: <?php echo $limit;?>,
			cssStyle: 'light-theme',
			currentPage : 1,
			onPageClick : function(pageNumber) {
            	// if(pageNumber <=0 )
            	// 	pageNumber = 0;
            	$("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
            	$("#bootstrap-table #target-content").load("../Models/usergroup_model.php?token=view&adm_id="+adminid+"&page=" + pageNumber);
            	$("#srchinggg").html('');

            },
            onInit :function() {
            	$("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
            	$("#bootstrap-table #target-content").load("../Models/usergroup_model.php?token=view&adm_id="+adminid+"&page=" + 1);
            	$("#srchinggg").html('');
            }
        });

	}
	function loadSubData(mastergrp){


		var adminid=$("#loginid").val().trim();
		// var mastergrp=$("#hidnMainGid").text().trim
		$('.pagination').pagination({
			items: <?php echo $totalRow;?>,
			itemsOnPage: <?php echo $limit;?>,
			cssStyle: 'light-theme',
			currentPage : 1,
			onPageClick : function(pageNumber) {
            	// if(pageNumber <=0 )
            	// 	pageNumber = 0;
            	$("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
            	$("#bootstrap-table1 #target-content").load("../Models/usergroup_model.php?token=sview&mastergrp="+mastergrp+"&adm_id="+adminid+"&page=" + pageNumber);
            	$("#srchinggg").html('');

            },
            onInit :function() {
            	$("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
            	$("#bootstrap-table1 #target-content").load("../Models/usergroup_model.php?token=sview&mastergrp="+mastergrp+"&adm_id="+adminid+"&page=" + 1);
            	$("#srchinggg").html('');
            }
        });

	}
</script>
<?php
if($is_update){
	?>
	<script type="text/javascript">
/// Data EDIT Delete

$(document).ready(function(){

	$("#bootstrap-table").on('click','.edit',function(){

		$("#bootstrap-table-addmember > tbody").html("");

		$("#bootstrap-table tr:even").css("background-color", "#fff");
		$("#bootstrap-table tr:odd").css("background-color", "#f4f4f4");
		var currentRow=$(this).closest("tr"); 
		
		var groupid=currentRow.find("td:eq(0)").text();
		var groupname=currentRow.find("td:eq(1)").text();
		var head=currentRow.find("td:eq(2)").text();
		var company=currentRow.find("td:eq(3)").text().trim();
		var dept=currentRow.find("td:eq(4)").text().trim();
		var location=currentRow.find("td:eq(5)").text().trim();
		var members=currentRow.find("td:eq(6)").text().trim();
		var status=currentRow.find("td:eq(7)").text().trim();
		
		var head = head.split("#");
		var admintype = head[2];
		var headid = head[1];
		var headname = head[0];
		var company = company.split("#");
		var companyid = company[1];
		var companyname = company[0];
		var dept = dept.split("#");
		var deptid = dept[1];
		var deptname = dept[0];
		var location = location.split("#");
		var locationid = location[1];
		var locationname = location[0];


		$("#typetext").css("display","inline");
		$("#typeee").text(admintype); 
		$("#groupname").val(groupname);
		$("#getGrpName").text(groupname);
		$("#getGrpID").text(groupid);
		$("#headgroup").val(headid);
		$("#getGrpHead").text(headid);
		$("#headname").val(headname);
		$("#company").val(companyname);
		$("#dept").val(deptname);
		$("#dept").val(deptname);
		$("#location").val(locationname);
		$('#company').attr('name', companyid);
		$('#dept').attr('name', deptid);
		$('#location').attr('name', locationid);

		$("#headgroup1").focus().select();


		if(parseInt(status) == 0){
			$('#is_active').prop('checked', false);
		}
		else{
			$('#is_active').prop('checked', true);
		}

		var members = members.split("(");

		for ( var i = 0; i < members.length; i++ ) {
			   // console.log( members[i] );
			   var againbreak = members[i].split(")");
			   // console.log( againbreak );
			   for ( var j = 1; j < againbreak.length; j++ ) {
			   		// if(j%2==0)
			   		console.log( againbreak[0] );
			   		var token="indadminU";
			   		var queryString = 'id='+againbreak[0]+'&token='+token;
							// console.log(queryString);
							jQuery.ajax({
								url: "../Models/usergroup_model.php",
								data:queryString,
								type: "POST",
								success:function(response){
				            	// alert(response);
				            	console.log(response);
				            	
				            	$("#bootstrap-table-addmember tbody").append(response);

				            	
				            },
				            error:function (xhr, ajaxOptions, thrownError){
				            	alert(thrownError);
				            }
				        });
						}
						
					}


					$("#addhead").attr("disabled","disabled");
					$("#addhead").css("display","none");
					$(".label-floating").removeClass("is-empty");
	        // $("#submit").prop('disabled', true);
	        // $("#update").prop('disabled', false);
	        

	        
	        
	        

	    });

	$("#bootstrap-table").on('click','.details',function(){

		$("#bootstrap-table-addmember > tbody").html("");

		$("#bootstrap-table tr:even").css("background-color", "#fff");
		$("#bootstrap-table tr:odd").css("background-color", "#f4f4f4");
		var currentRow=$(this).closest("tr"); 
		
		var groupid=currentRow.find("td:eq(0)").text();
		var groupname=currentRow.find("td:eq(1)").text();
		var head=currentRow.find("td:eq(2)").text();
		var company=currentRow.find("td:eq(3)").text().trim();
		var dept=currentRow.find("td:eq(4)").text().trim();
		var location=currentRow.find("td:eq(5)").text().trim();
		var members=currentRow.find("td:eq(6)").text().trim();
		var status=currentRow.find("td:eq(7)").text().trim();
		
		var head = head.split("#");
		var admintype = head[2];
		var headid = head[1];
		var headname = head[0];
		var company = company.split("#");
		var companyid = company[1];
		var companyname = company[0];
		var dept = dept.split("#");
		var deptid = dept[1];
		var deptname = dept[0];
		var location = location.split("#");
		var locationid = location[1];
		var locationname = location[0];

		

		$("#hidnGid").text(groupid);
		$("#typetext").css("display","inline");
		$("#typeee").text(admintype); 
		$("#groupname").val(groupname);
		$("#getGrpName").text(groupname);
		$("#getGrpID").text(groupid);
		$("#headgroup").val(headid);
		$("#getGrpHead").text(headid);
		$("#headname").val(headname);
		$("#company").val(companyname);
		$("#dept").val(deptname);
		$("#dept").val(deptname);
		$("#location").val(locationname);
		$('#company').attr('name', companyid);
		$('#dept').attr('name', deptid);
		$('#location').attr('name', locationid);

		$("#headgroup1").focus().select();


		if(parseInt(status) == 0){
			$('#is_active').prop('checked', false);
		}
		else{
			$('#is_active').prop('checked', true);
		}


		$(".label-floating").removeClass("is-empty");
		$("#addGrp").css("display","none");
		$("#upGroup").css("display","inline");
		$("#dltGroup").css("display","inline");



		var grpModalU = document.getElementById('addGroup');
		var addBtn = document.getElementById('addGrp');
		
		addBtn.style.display = "none";

		var opnGbtnU = document.getElementById("opnGrpModal");

		
		var closeGU = document.getElementById("closeGrpModal");
		grpModalU.style.display = "block";

		closeGU.onclick = function() {
			grpModal.style.display = "none";
		}



	});

	$("#bootstrap-table").on('click','.addS',function(){

		$("#bootstrap-table-addmember > tbody").html("");

		$("#bootstrap-table tr:even").css("background-color", "#fff");
		$("#bootstrap-table tr:odd").css("background-color", "#f4f4f4");
		var currentRow=$(this).closest("tr"); 
		
		var groupid=currentRow.find("td:eq(0)").text();
		var groupname=currentRow.find("td:eq(1)").text();
		var head=currentRow.find("td:eq(2)").text();
		var company=currentRow.find("td:eq(3)").text().trim();
		var dept=currentRow.find("td:eq(4)").text().trim();
		var location=currentRow.find("td:eq(5)").text().trim();
		var members=currentRow.find("td:eq(6)").text().trim();
		var status=currentRow.find("td:eq(7)").text().trim();
		
		var head = head.split("#");
		var admintype = head[2];
		var headid = head[1];
		var headname = head[0];
		var company = company.split("#");
		var companyid = company[1];
		var companyname = company[0];
		var dept = dept.split("#");
		var deptid = dept[1];
		var deptname = dept[0];
		var location = location.split("#");
		var locationid = location[1];
		var locationname = location[0];

		sGrpCount(groupid);
		loadSubData(groupid);

		$("#hidnMainGidname").css("display","inline");
		$("#hidnMainGid").text(groupid); 
		$("#hidnMHeadId").text(headid); 
		$("#hidnMHeadName").text(headname); 
		$("#typetext").css("display","inline");
		$("#typeee").text(admintype); 
		$("#sgroupname").val("");
		$("#getGrpName").text("");
		$("#getGrpID").text("");
		$("#headsgroup").val("");
		$("#getGrpHead").text("");
		$("#sheadname").val("");
		$("#scompany").val(companyname);
		$("#sdept").val(deptname);
		$("#slocation").val(locationname);
		$('#scompany').attr('name', companyid);
		$('#sdept').attr('name', deptid);
		$('#slocation').attr('name', locationid);

		$("#headgroup1").focus().select();


		if(parseInt(status) == 0){
			$('#is_active').prop('checked', false);
		}
		else{
			$('#is_active').prop('checked', true);
		}


		$(".label-floating").removeClass("is-empty");
		$("#addGrp").css("display","none");
		$("#upGroup").css("display","inline");
		$("#dltGroup").css("display","inline");



		var subgrpModal = document.getElementById('addSubGroup');

		var opnSGbtn = document.getElementById("opnSGrpModal");

		subgrpModal.style.display = "block";


	});
	var subgrpModal = document.getElementById('addSubGroup');
	var closeSG = document.getElementById("closeSGrpModal");
	closeSG.onclick = function() {
		subgrpModal.style.display = "none";
	}
});
</script>
<?php
}
else{
	?>
	<script type="text/javascript">
		$(document).ready(function(){

			$("#bootstrap-table").on('click','.edit',function(){
				demo.showNotification('top','center','<b>You have no permission to update data.</b>','3');
			});
		});	
	</script>
	<?php
}
if($is_delete){
	?>
	<script type="text/javascript">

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
	    		url: "../Models/usergroup_model.php",
	    		data:queryString,
	    		type: "POST",
	    		success:function(response){
	                // alert(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Deleted Successfully</font>");
						demo.showNotification('top','center','Data Deleted Successfully','3');
						var grpModal = document.getElementById('addGroup');
						grpModal.style.display = "none";
						loadData();
						
					}else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Deleted Unsccessfully</font>");
	                	demo.showNotification('top','center','Data Deleted Unsuccessfully','4');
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

	    	var grpModal = document.getElementById('addGroup');
	    	grpModal.style.display = "block";

	    	document.getElementById('dialog-box').style.display = "none";
	    	document.getElementById('dialog-overlay').style.display = "none";
	    }
	    // return check_dlt;
	}

	var delConfirm = new DeleteConfirm();

	$(document).ready(function(){
		$("#bootstrap-table").on('click','.delete',function(){
			var currentRow=$(this).closest("tr"); 
			
			var id=currentRow.find("td:eq(0)").text();
			var groupname=currentRow.find("td:eq(1)").text();
			
			deleteData(id,groupname,"SubGroup");

		});

	});
	function deleteData(id,groupname,tkn){

		var token="delete";
		var queryString = 'grpid='+id+'&tkn='+tkn+'&token='+ token;
		delConfirm.show23("Are you sure want to remove this group "+groupname+"<<b>"+id+"</b>> ?" ,queryString);

	}
</script>
<?php
}
else{

	?>
	<script type="text/javascript">
		$(document).ready(function(){

			$("#bootstrap-table").on('click','.delete',function(){
				demo.showNotification('top','center','<b>You have no permission to delete data.</b>','3');
			});
		});	
	</script>
	<?php
}
?>

<script type="text/javascript">

	$(document).ready(function(){

		$("#submit").click(function(){
			saveSubGroup();
		});
		$("#addGrp").click(function(){
			addGroup();
		});
		$("#upGroup").click(function(){
			updateGroup();
		});
		$("#dltGroup").click(function(){
			var grpModal = document.getElementById('addGroup');
			grpModal.style.display = "none";

			var grpId = $("#hidnGid").text().trim();
			var groupname = $("#groupname").val().trim();

			deleteData(grpId,groupname,"Group");
		});
        // $("#submit").click(function(){
        // 	savedata();
        // });

        $("#update").click(function(){
        	updatedata();
        });
    });
// ADD Main Group
function addGroup(){
	$(".bubbles-wrapper").css("display", "inline");

	var groupname = $("#groupname").val().trim();
	var headid = $("#headgroup").val().trim();
	var headname = $("#headname").val().trim();
	var admintype = $("#typeee").text().trim();
		// var company = $("#company").val().trim();
		var company = $("#company").attr("name");
		// var lcoation = $("#lcoation").val().trim();
		var lcoation = $("#location").attr("name");
	// var dept = $("#dept").val().trim();
	var dept = $("#dept").attr("name");
	if($("#is_active").is(':checked')){
		status = '1';
	} else {
		status = '0';
	}

	var userid=$("#loginid").val().trim();
	var token="insert";

	var queryString = 'groupname='+groupname+'&headid='+headid+'&headname='+ headname+'&admintype='+ admintype+'&company='+ company+'&lcoation='+ lcoation+'&dept='+ dept+'&status='+ status+'&userid='+ userid+'&token='+ token;
	$("#hidnidname").css("display", "none");
			// alert(queryString);
			if(groupname.length == 0 || groupname==""){
        	// demo.showNotification('top','center','Please Enter Group Name','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#groupname").focus().select();
        	$("#message").html("<font color='red' size='3'><b>Message:</b> Please Enter Group Name. </font>");
        }
        else if(headid.length == 0 || headid==""){
        	// demo.showNotification('top','center','Please Enter Group Head','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#headgroup").focus().select();
        	$("#message").html("<font color='red' size='3'><b>Message:</b> Please Enter Group Head. </font>");
        }
        else if(headname.length == 0 || headname==""){
        	// demo.showNotification('top','center','Please Enter Group Head','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#headgroup").focus().select();
        	$("#message").html("<font color='red' size='3'><b>Message:</b> Please Enter Group Head. </font>");
        	
        }
        else{
        	jQuery.ajax({
        		url: "../Models/usergroup_model.php",
        		data:queryString,
        		type: "POST",
        		success:function(response){
        			console.log(response);
        			if (response.trim() != "false") {
        				
  						// var data = response.trim().split("#");
  						var grpModal = document.getElementById('addGroup');
  						grpModal.style.display = "none";
  						demo.showNotification('top','center','Group Add Successfully. Please Add Sub-Group to This Group.','2');
  						loadData();
	                	// $("#getGrpName").html(data[1]);
	                	// $("#getGrpHead").html(data[0]);
	                	// $("#getGrpID").html(data[2]);
	                	// console.log(data[0]+"#"+company+"#"+lcoation+"#"+dept);
						//   getMembers(data[0],company,dept, lcoation);
						
						
					}else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
						// demo.showNotification('top','center','Couldnot Add Group Head.','4');
						$("#message").html("<font color='red' size='3'><b>Message:</b> Couldnot Add Group. </font>");
						$("#headid").focus().select();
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
        }
    }
    function updateGroup(){
    	$(".bubbles-wrapper").css("display", "inline");
    	var grpId = $("#hidnGid").text().trim();
    	var groupname = $("#groupname").val().trim();
    	var groupname = $("#groupname").val().trim();
    	var headid = $("#headgroup").val().trim();
    	var headname = $("#headname").val().trim();
    	var admintype = $("#typeee").text().trim();
		// var company = $("#company").val().trim();
		var company = $("#company").attr("name");
		// var lcoation = $("#lcoation").val().trim();
		var lcoation = $("#location").attr("name");
	// var dept = $("#dept").val().trim();
	var dept = $("#dept").attr("name");
	var status = '0';
	if($("#is_active").is(':checked')){
		status = '1';
	} else {
		status = '0';
	}

	var userid=$("#loginid").val().trim();
	var token="update";

	var queryString = 'groupid='+grpId+'&groupname='+groupname+'&headid='+headid+'&headname='+ headname+'&admintype='+ admintype+'&company='+ company+'&lcoation='+ lcoation+'&dept='+ dept+'&status='+ status+'&userid='+ userid+'&token='+ token;
	$("#hidnidname").css("display", "none");
			// alert(queryString);
			if(groupname.length == 0 || groupname==""){
        	// demo.showNotification('top','center','Please Enter Group Name','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#groupname").focus().select();
        	$("#message").html("<font color='red' size='3'><b>Message:</b> Please Enter Group Name. </font>");
        }
        else if(headid.length == 0 || headid==""){
        	// demo.showNotification('top','center','Please Enter Group Head','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#headgroup").focus().select();
        	$("#message").html("<font color='red' size='3'><b>Message:</b> Please Enter Group Head. </font>");
        }
        else if(headname.length == 0 || headname==""){
        	// demo.showNotification('top','center','Please Enter Group Head','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#headgroup").focus().select();
        	$("#message").html("<font color='red' size='3'><b>Message:</b> Please Enter Group Head. </font>");
        	
        }
        else{
        	jQuery.ajax({
        		url: "../Models/usergroup_model.php",
        		data:queryString,
        		type: "POST",
        		success:function(response){
        			console.log(response);
        			if (response.trim() != "false") {
        				
  						// var data = response.trim().split("#");
  						var grpModal = document.getElementById('addGroup');
  						grpModal.style.display = "none";
  						demo.showNotification('top','center','Group Updated Successfully. Please Add Sub-Group to This Group.','2');
  						loadData();
	                	// $("#getGrpName").html(data[1]);
	                	// $("#getGrpHead").html(data[0]);
	                	// $("#getGrpID").html(data[2]);
	                	// console.log(data[0]+"#"+company+"#"+lcoation+"#"+dept);
						//   getMembers(data[0],company,dept, lcoation);
						
						
					}else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
						// demo.showNotification('top','center','Couldnot Add Group Head.','4');
						$("#message").html("<font color='red' size='3'><b>Message:</b> Couldnot Update Group Info. </font>");
						$("#headid").focus().select();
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
        }
    }
   /// Save Method
   function saveSubGroup(){

   	var res = [];
   	var res1 = [];
   	var status = '0';
   	var issuport = '0';
		// function now expects an id string passed
		$('#bootstrap-table-addmember  tbody tr').each(function() {
			var $this = $(this);

			res.push({
				'i' : $this.find('#id').text(),
				'n' : $this.find('#namee').text()
				
			});
		});
		if(JSON.stringify(res)=="[]"){
			res.push({
				'i' : "",
				'n' : ""
				
			});
		}
		var members = JSON.stringify(res);
		console.log(members);


		$(".bubbles-wrapper").css("display", "inline");

		var mainGroupID = $("#hidnMainGid").text().trim();
		var groupname = $("#sgroupname").val().trim();
		var headid = $("#headsgroup").val().trim();
		var headname = $("#sheadname").val().trim();
		// var admintype = $("#stypeee").text().trim();
		// var company = $("#company").val().trim();
		// var company = $("#scompany").attr("name");
		// var lcoation = $("#lcoation").val().trim();
		// var lcoation = $("#slocation").attr("name");
	// var dept = $("#dept").val().trim();
		// var dept = $("#sdept").attr("name");

		if($("#is_active1").is(':checked')){
			status = '1';
		} else {
			status = '0';
		}
		if($("#is_support").is(':checked')){
			issuport = '1';
		} else {
			issuport = '0';
		}

		var userid=$("#loginid").val().trim();
		var token="insertS";
// $mainGroupID=$_POST["mainGroupID"];
//       $groupname=$_POST["groupname"];
//       $headid=$_POST["headid"];
//       $headname=$_POST["headname"];
//       $members=$_POST["members"];
//       $status=$_POST["status"];
//       $userid=$_POST["userid"];
var queryString = 'mainGroupID='+mainGroupID+'&groupname='+groupname+'&headid='+headid+'&headname='+ headname+'&members='+ members+'&status='+ status+'&userid='+ userid+'&issuport='+ issuport+'&token='+ token;
        // alert(queryString);
        $("#hidnSGidname").css("display", "none");
        console.log(queryString);
        if(groupname.length == 0 || groupname==""){
        	demo.showNotification('top','center','Please Enter Group Name','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#sgroupname").focus().select();
        }
        else if(headid.length == 0 || headid==""){
        	demo.showNotification('top','center','Please Enter Group Head','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#headsgroup").focus().select();
        }else if(members == "[]"){
        	demo.showNotification('top','center','Please Add Atleast One Member','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#staffid").focus().select();
        }
        else{
        	jQuery.ajax({
        		url: "../Models/usergroup_model.php",
        		data:queryString,
        		type: "POST",
        		success:function(response){
        			console.log(response);
        			if (response.trim() == "true") {
        				
        				alert("Sub Group Added Successfully");
  						// var data = response.trim().split("#");
	                	// console.log(data[0]+"#"+company+"#"+lcoation+"#"+dept);
	                	var mainGroupID = $("#hidnMainGid").text().trim();
	                	sGrpCount(mainGroupID);
	                	loadSubData(mainGroupID);
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
	                	demo.showNotification('top','center','Couldnot Add Group Head.','4');
	                	$("#headsgroup").focus().select();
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
        }
    }
/// Save Method
function savedata(){


	var res = [];
	var res1 = [];
		// function now expects an id string passed
		$('#bootstrap-table-addmember  tbody tr').each(function() {
			var $this = $(this);

			res.push({
				'i' : $this.find('#id').text(),
				'n' : $this.find('#namee').text()
				
			});
		});
		if(JSON.stringify(res)=="[]"){
			res.push({
				'i' : "",
				'n' : ""
				
			});
		}
		var members = JSON.stringify(res);
		console.log(members);
		
		$(".bubbles-wrapper").css("display", "inline");

		var mainGroupID = $("#getGrpID").text().trim();
		var groupname = $("#getGrpName").text().trim();
		var headid = $("#getGrpHead").text().trim();
		var headname = $("#headname").val().trim();

		if($("#is_active1").is(':checked')){
			status = '1';
		} else {
			status = '0';
		}

		var userid=$("#loginid").val().trim();
		var token="insertS";


		var queryString = 'mainGroupID='+mainGroupID+'&groupname='+groupname+'&headid='+headid+'&headname='+ headname+'&admintype='+ admintype+'&company='+ company+'&lcoation='+ lcoation+'&dept='+ dept+'&members='+ members+'&status='+ status+'&userid='+ userid+'&token='+ token;
		$("#hidnidname").css("display", "none");
			// alert(queryString);
			if(groupname.length == 0 || groupname==""){
				demo.showNotification('top','center','Please Enter Group Name','4');
				$(".bubbles-wrapper").css("display", "none");
				$("#groupname").focus().select();
			}
			else if(headid.length == 0 || headid==""){
				demo.showNotification('top','center','Please Enter Group Head','4');
				$(".bubbles-wrapper").css("display", "none");
				$("#headgroup").focus().select();
			}
			else if(headname.length == 0 || headname==""){
				demo.showNotification('top','center','Please Enter Group Head','4');
				$(".bubbles-wrapper").css("display", "none");
				$("#headgroup").focus().select();
			}
			else{
				jQuery.ajax({
					url: "../Models/usergroup_model.php",
					data:queryString,
					type: "POST",
					success:function(response){
						console.log(response);
						if (response.trim() != "false") {
							Alert.show('Group Add Successfully Created');
	                	// demo.showNotification('top','center','Group Add Successfully','2');
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
	                	demo.showNotification('top','center','Couldnot Add this Group.','4');
	                	$("#headid").focus().select();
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
			}

		}
/// Update Method
function updatedata(){
	$(".bubbles-wrapper").css("display", "inline");

	var build_id=$("#hidnid").text().trim();
	var building=$("#building").val();
	var address=$("#address").val();
	var loc_id = $("#location option").filter(":selected").val().trim();
	var loc_name = $("#location option").filter(":selected").text().trim();
	var status=0;

	var user="Default";
	var token="update";

	
	if($("#is_active").is(':checked')){
		status = '1';
	} else {
		status = '0';
	}
	
	var queryString = 'build_id='+build_id+'&location='+loc_id+'&building='+building+'&address='+ address+'&status='+ status+'&user='+ user+'&token='+ token;
	        // alert(queryString);
	        if(building.length == 0 || building==""){
	        	demo.showNotification('top','center','Please Enter Building Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#location").focus().select();
	        }
	        else{
	        	jQuery.ajax({
	        		url: "../Models/building_model.php",
	        		data:queryString,
	        		type: "POST",
	        		success:function(response){
	                // alert(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
						demo.showNotification('top','center','Building Updated Successfully','2');
						loadData();
						$("#building").val("");
						$("#address").val("");
						$('#location option').eq(0).prop('selected', true);
						$('#is_active').prop('checked', true);
						$("#hidnidname").css("display", "none");

						$("#editbuild").text("Enter Building Name");
						$("#editbuildadd").text("Type Building Address Here...");
						
						$("#submit").prop('disabled', false);
						$("#update").prop('disabled', true);

						$(".label-floating").addClass("is-empty");
						
					}else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
	                	demo.showNotification('top','center','Building Updated Unsccessfully','4');
	                	$("#building").focus().select();
	                	$("#submit").prop('disabled', true);
	                	$("#update").prop('disabled', false);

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
	        }
	        
	    }
   /// Data EDIT Delete

</script>

<script type="text/javascript">
	$("#sgroupname").keyup(function (event) {
		
		$("#message1").text("");
	});

	var stafffID = document.getElementById('staffid');
	var staffidList = document.getElementById('staff_id_list');
	$("#staffid").keyup(function (event) {
		
		if(event.keyCode == 13){
			// alert(1);
			// loadstaff($("#staff_id").val().trim());
			showStaffSugg();
		}


	});
	staffidList.onclick = function () {

		setVal1(this);
	};

	function showStaffSugg() {

		var headid = $("#headsgroup").val().trim();
		var company = $("#scompany").attr("name");
		var locaiton = $("#slocation").attr("name");
		var dept = $("#sdept").attr("name");
		var srcdata = $("#staffid").val().trim();
		var mhead = $("#hidnMHeadId").text().trim();

		// $("#adminsID").css("display","inline");
		var token="getmemberSugg";
		if(headid.length <= 0 || headid == ""){
			$("#message1").html("<font color='red'><b>Please Add Head of this Group</b></font>");
		}else if($("#sgroupname").val().trim() == ""){
			$("#message1").html("<font color='red'><b>Please Add Group Name</b></font>");
		}else{
			var queryString = 'headid='+headid+'&mhead='+mhead+'&company='+company+'&locaiton='+locaiton+'&dept='+dept+'&data='+srcdata+'&token='+token;
			// alert(queryString);
			jQuery.ajax({
				url: "../Models/usergroup_model.php",
				data:queryString,
				type: "POST",
				success:function(response){
					console.log(response);
					$('#admin_id_list').val(response);
					var arr = JSON.parse(response);
					// alert(arr);
					var dropdown1 = document.getElementById('dropdown1');
					dropdown1.style.display = 'none';

					staffidList.options.length = 0;
					if(arr.length>0){
						$("#staff_id_list").css("display","inline");
						dropdown1.style.display = 'block';
						staffidList.size = 5;
						
						var check = true;
						for (var i = 0; i < arr.length; i++) {


				            // var testableRegExp = new RegExp(RegExp.escape(textCountry), "i");
				            if (arr[i].includes(stafffID.value)) {

				            	$("#bootstrap-table-addmember tr").each(function(){


				            		$(this).children('td:first').each(function(i){
				            			var base = this;
				            			if (i == 0){}
									 // alert(base.innerHTML.trim().replace(/(<([^>]+)>)/ig,""));
									if(arr[i] == base.innerHTML.trim().replace(/(<([^>]+)>)/ig,"")){

										check = false;
										// serialValue.addClass('form-group label-floating has-error is-empty');
										// serialValue.css("color", "red");
										// jQuery(".material-input-error").html("<font color='RED'><b>This Serial no already inputed.</b> </font>");
										$('#staffid').focus().select();

										
										// alert('');
									}
									
									
								});


				            	});
				            	if(check){
				            		addValue1(arr[i], arr[i]);
				            	}
				            	
				            	
				            }
				        }
				    }
				    var size = dropdown1.children[0].children;

				    if (size.length > 0)
				    {
				    	var defaultSize = 16;
				    	if (size.length < 10)
				    	{
				    		defaultSize *= size.length;
				    	}
				    	else
				    	{
				    		defaultSize *= 10;
				    	}
				    	dropdown1.children[0].style.height = defaultSize + "px";
				    }
				    else{
				    	$("#staff_id_list").css("display","none");
				    }
				},
				error:function (xhr, ajaxOptions, thrownError){

				}
			});
		}
		
		
		
		

	}

	function addValue1(text, val) {
		var createOptions = document.createElement('option');
		staffidList.appendChild(createOptions);
		createOptions.text = text;
		createOptions.value = val;

	}

	//Settin the value in the box by firing the click event
	function setVal1(selectedVal) {
		stafffID.value = selectedVal.value;
		document.getElementById('dropdown1').style.display = 'none';
		staffinfo(stafffID.value, "member");
		$(".label-floating").removeClass("is-empty");
	}


	var input = document.getElementById('headgroup');
	var optionsVal = document.getElementById('admin_id_list');
	var headd = "";
	$("#headgroup").keyup(function (event) {
		if($("#headgroup").val().trim() != headd){
			$("#headname").val("");
			$("#company").val("");
			$("#dept").val("");
			$("#location").val("");
			$("#typetext").css("display","none");
			$("#typeee").html("");
			$('#company').attr('name', "");
			$('#dept').attr('name', "");
			$('#location').attr('name', "");
		}
		if(event.keyCode == 13){
			headd = $("#headgroup").val().trim();
			// alert(1);
			// loadstaff($("#staff_id").val().trim());
			var adminid = $("#headgroup").val().trim();

			showStaff();
			// staffinfo(adminid, "head");
		}


	});
	optionsVal.onclick = function () {

		setVal(this);
	};
	//shows the list
	function showStaff() {
		// $("#adminsID").css("display","inline");
		var adminid = $("#headgroup").val().trim();
		var token="getadmins";
		var queryString = 'adminid='+adminid+'&token='+token;
			// alert(queryString);
			jQuery.ajax({
				url: "../Models/usergroup_model.php",
				data:queryString,
				type: "POST",
				success:function(response){
					console.log(response);
					$('#admin_id_list').val(response);
					var arr = JSON.parse(response);
				// alert(arr);
				var dropdown = document.getElementById('dropdown');
				dropdown.style.display = 'none';

				optionsVal.options.length = 0;
				if(arr.length>0){
					$("#admin_id_list").css("display","inline");
					dropdown.style.display = 'block';
					optionsVal.size = 5;
					var textCountry = input.value;

					for (var i = 0; i < arr.length; i++) {
			            // var testableRegExp = new RegExp(RegExp.escape(textCountry), "i");
			            if (arr[i].includes(input.value)) {
			            	addValue(arr[i], arr[i]);admin_id_list
			            	
			            }
			        }
			    }

			    var size = dropdown.children[0].children;

			    if (size.length > 0)
			    {
			    	var defaultSize = 16;
			    	if (size.length < 10)
			    	{
			    		defaultSize *= size.length;
			    	}
			    	else
			    	{
			    		defaultSize *= 10;
			    	}
			    	dropdown.children[0].style.height = defaultSize + "px";
			    }
			    else{
			    	$("#admin_id_list").css("display","none");
			    }
			    // if ($("#staff_id").val().trim()) {
			    	
			    	
			    // }
			},
			error:function (xhr, ajaxOptions, thrownError){

			}
		});
			
			
			

		}

		function addValue(text, val) {
			var createOptions = document.createElement('option');
			optionsVal.appendChild(createOptions);
			createOptions.text = text;
			createOptions.value = val;

		}

	//Settin the value in the box by firing the click event
	function setVal(selectedVal) {
		input.value = selectedVal.value;
		document.getElementById('dropdown').style.display = 'none';
		staffinfo(input.value, "head");
		$("#addGroup .label-floating").removeClass("is-empty");
	}


	var inputS = document.getElementById('headsgroup');
	var optionsValS = document.getElementById('sadmin_id_list');
	var subheadd = "";
	$("#headsgroup").keyup(function (event) {
		
		console.log(subheadd);
		if($("#headsgroup").val().trim() != subheadd){
			$("#sheadname").val("");
	        // $("#company").val("");
	        // $("#dept").val("");
	        // $("#location").val("");
	        $("#stypetext").css("display","none");
	        $("#stypeee").html("");
	        // $('#company').attr('name', "");
	        // $('#dept').attr('name', "");
	        // $('#location').attr('name', "");
	    }
	    
	    if(event.keyCode == 13){
	    	subheadd = $("#headsgroup").val().trim();
			// alert(a);
			showSubStaff();
		}


	});
	optionsValS.onclick = function () {

		setValS(this);
	};
	//shows the list
	function showSubStaff() {
		// $("#adminsID").css("display","inline");
		var company = $("#scompany").attr("name");
		// var lcoation = $("#lcoation").val().trim();
		var locaiton = $("#slocation").attr("name");
	// var dept = $("#dept").val().trim();
	var dept = $("#sdept").attr("name");

	var adminid = $("#headsgroup").val().trim();
	var token="getadmin";
	var queryString = 'adminid='+adminid+'&location='+locaiton+'&company='+company+'&dept='+dept+'&token='+token;
			// alert(queryString);
			jQuery.ajax({
				url: "../Models/usergroup_model.php",
				data:queryString,
				type: "POST",
				success:function(response){
					console.log(response);
					$('#sadmin_id_list').val(response);
					var arr = JSON.parse(response);
				// alert(arr);
				var dropdown = document.getElementById('dropdown2');
				dropdown.style.display = 'none';

				optionsValS.options.length = 0;
				if(arr.length>0){
					$("#sadmin_id_list").css("display","inline");
					dropdown.style.display = 'block';
					optionsValS.size = 5;

					for (var i = 0; i < arr.length; i++) {
			            // var testableRegExp = new RegExp(RegExp.escape(textCountry), "i");
			            if (arr[i].includes(inputS.value)) {
			            	addValueS(arr[i], arr[i]);
			            	
			            }
			        }
			    }

			    var size = dropdown.children[0].children;

			    if (size.length > 0)
			    {
			    	var defaultSize = 16;
			    	if (size.length < 10)
			    	{
			    		defaultSize *= size.length;
			    	}
			    	else
			    	{
			    		defaultSize *= 10;
			    	}
			    	dropdown.children[0].style.height = defaultSize + "px";
			    }
			    else{
			    	$("#sadmin_id_list").css("display","none");
			    }
			    // if ($("#staff_id").val().trim()) {
			    	
			    	
			    // }
			},
			error:function (xhr, ajaxOptions, thrownError){

			}
		});
			
			
			

		}

		function addValueS(text, val) {
			var createOptions = document.createElement('option');
			optionsValS.appendChild(createOptions);
			createOptions.text = text;
			createOptions.value = val;

		}

	//Settin the value in the box by firing the click event
	function setValS(selectedVal) {
		inputS.value = selectedVal.value;
		document.getElementById('dropdown2').style.display = 'none';
		staffinfo(inputS.value, "Shead");
		$(".label-floating").removeClass("is-empty");
	}

	/// fetch staff Info

	function staffinfo(admid, tkn){
		// alert(token);
		var id = admid;
		var token="indadmin";
		var queryString = 'id='+id+'&token='+token;
			// alert(queryString);
			jQuery.ajax({
				url: "../Models/usergroup_model.php",
				data:queryString,
				type: "POST",
				success:function(response){
					console.log(response);
					var nameloc = response.split(";");
            	// alert(nameloc);
            	if(tkn == "head"){
            		
            		$("#headname").val(nameloc[1]);
            		$("#company").val(nameloc[3]);
            		$("#dept").val(nameloc[4]);
            		$("#location").val(nameloc[5]);
            		$("#typetext").css("display","inline");
            		$("#typeee").html("<b>"+nameloc[2]+"</b>");
            		$('#company').attr('name', nameloc[6]);
            		$('#dept').attr('name', nameloc[8]);
            		$('#location').attr('name', nameloc[7]);

            	}else if(tkn == "Shead"){
            		getMembers(admid,nameloc[6],nameloc[8], nameloc[7]);
            		$("#sheadname").val(nameloc[1]);
            		$("#scompany").val(nameloc[3]);
            		$("#sdept").val(nameloc[4]);
            		$("#slocation").val(nameloc[5]);
            		$("#stypetext").css("display","inline");
            		$("#stypeee").html("<b>"+nameloc[2]+"</b>");
            		$('#scompany').attr('name', nameloc[6]);
            		$('#sdept').attr('name', nameloc[8]);
            		$('#slocation').attr('name', nameloc[7]);

            	}else{

            		

            		var rowCount = 0;
            		// $('#bootstrap-table-addmember tbody tr:last').find('td:first').addClass('result');

            		$("#staffname").val(nameloc[1]);
            		$("#stafftype").val(nameloc[2]);

            		var table = "";
            		table += "<tr style='text-align: center;' id='rowCount"+nameloc[0]+"'>";
            		table += "<td id='id'><b>";
            		table += nameloc[0];
            		table += "</b></td>";
            		table += "<td id='namee'>";
            		table += nameloc[1];
            		table += "</td>";
            		table += "<td id='type'>";
            		table += nameloc[2];
            		table += "</td>";
		            // table += "<td id='company'><b>";
		            // table += nameloc[3]+"<b><br>#"+nameloc[6];
		            // table += "</td>";
		            // table += "<td id='dept'><b>";
		            // table += nameloc[4]+"<b><br>#"+nameloc[8];
		            // table += "</td>";
		            // table += "<td id='location'><b>";
		            // table += nameloc[5]+"<b><br>#"+nameloc[7];
		            // table += "</td>";
		            table += "<td id='button' style='text-align: center;'>";
		            table += '<a href="javascript:void(0);" onclick="removeRow('+nameloc[0]+');"><i class="fa fa-trash" style="22px"></i></a></td></tr>';

		            $("#bootstrap-table-addmember tbody").append(table);
		            
		        }
		        

		    },
		    error:function (xhr, ajaxOptions, thrownError){
		    	$("#typetext").css("display","none");
		    	$("#typeee").html("<b></b>");
		    	alert(thrownError);
		    }
		});
			
		}   


		function getMembers(headid,company,dept,locaiton){
			
			var mhead = $("#hidnMHeadId").text().trim();
		// alert(mhead);
		var token="getmembers";
		var queryString = 'headid='+headid+'&mhead='+mhead+'&company='+company+'&dept='+dept+'&locaiton='+locaiton+'&token='+token;
			// console.log(queryString);
			jQuery.ajax({
				url: "../Models/usergroup_model.php",
				data:queryString,
				type: "POST",
				success:function(response){
            	// alert(response);
            	console.log(response);
            	$("#bootstrap-table-addmember > tbody").html("");
            	$("#bootstrap-table-addmember tbody").html(response);
           //  	if ($('tbody', this).length > 0) {
		         //     $('tbody', this).append(tds);
		         // } else {
		         //     $(this).append(tds);

		         // }
           //  	var nameloc = response.split(";");
           //  	// alert(nameloc);
           //      $("#headname").val(nameloc[1]);
           //      $("#company").val(nameloc[3]);
           //      $("#dept").val(nameloc[4]);
           //      $("#location").val(nameloc[5]);
           //      $("#typeee").html("<font color='red' >Admin Type: <b>"+nameloc[2]+"</b></font>");

           
       },
       error:function (xhr, ajaxOptions, thrownError){
       	alert(thrownError);
       }
   });
		}



		function removeDuplicate(){
			var seen = {};
			$('#bootstrap-table tbody tr').each(function() {
				var txt = $(this).text();
				if (seen[txt])
					$(this).remove();
				else
					seen[txt] = true;
			});
		}
		function getrows(){
			var count = $('#bootstrap-table tr').length-1;
			$("#rows").text(count);
			removeDuplicate();
		}

		function removeRow(removeNum) {
		// alert(2);
		var x = confirm("Are you sure you want to delete ?");
		if(x){
			jQuery('#rowCount'+removeNum).remove();
		}
		getrows();
	}   

</script>
</script>

<script type="text/javascript">
    // Get the modal
    var grpModal = document.getElementById('addGroup');
    var updateBtn = document.getElementById('upGroup');
    var deleteBtn = document.getElementById('dltGroup');
    updateBtn.style.display = "none";
    deleteBtn.style.display = "none";
    // Get the button that opens the modal
    // var btn = document.getElementById("myBtn");
    var opnGbtn = document.getElementById("opnGrpModal");

    // Get the <span> element that closes the modal
    var closeG = document.getElementById("closeGrpModal");

    // When the user clicks the button, open the modal 
    opnGbtn.onclick = function() {
    	$("#message").html("");
    	$("#addGroup .label-floating").addClass("is-empty");
    	grpModal.style.display = "block";
    	$("#typetext").css("display","none");
    	$("#typeee").text(""); 
    	$("#groupname").val("");
    	$("#getGrpName").text("");
    	$("#getGrpID").text("");
    	$("#headgroup").val("");
    	$("#getGrpHead").text("");
    	$("#headname").val("");
    	$("#company").val("");
    	$("#dept").val("");
    	$("#dept").val("");
    	$("#location").val("");
    	$('#company').attr('name', "");
    	$('#dept').attr('name', "");
    	$('#location').attr('name', "");

    }

    // When the user clicks on <span> (x), close the modal
    closeG.onclick = function() {
    	grpModal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    // window.onclick = function(event) {
    //     if (event.target == subgrpModal) {
    //         subgrpModal.style.display = "none";
    //     }
    // }
</script>
<!--</body>-->
<!--</html>-->
<!---->
<!--</html>-->
<?php
}
?>