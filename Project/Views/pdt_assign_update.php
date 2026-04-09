<?php

// $token = "";
// if(isset($_GET['action']))
// 	$token = $_GET['action'];

if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );
	require_once( '../Controllers/product_assign_controller.php' );
	require_once '../Controllers/Database/db_connect.php';
		// connecting to database
	$db = new DB_Connect();

  // $token=$_POST["token"];
    $assign_cntrl = new assign_controller();
	$user_cntrl = new useraction_controller();
	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

	$admin_id = $_SESSION['login_user'];
	$adminid = mysqli_real_escape_string($assign_cntrl->db->connect() ,$admin_id);

	$constants = new constants();
	$constants->setTitle( "Product Assign To User" );

	$is_create = false;
	$is_read = false;
	$is_update = false;
	$is_delete = false;


	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "pdt_assign_entry.php"){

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

$limit = 15;
$check = false;
$checkadmin = "SELECT * FROM `inv_r_admin` WHERE `staff_id` = '$admin_id' ";
// echo $checkadmin;
$admininfo = mysqli_query($db->connect(), $checkadmin);

if($admininfo != false){
	if(mysqli_num_rows($admininfo)>0)
	{	
		
		while($admin = mysqli_fetch_array($admininfo,MYSQLI_ASSOC)){
			$type = $admin['type'] ;
			if($type == "Admin" || $type == "Developer" || $type == "Store-Admin")
			{
				$check = true;
				
			}
		}
	}
}
// if($check)
	$countRow = mysqli_query($db->connect(),"SELECT COUNT(*) FROM `inv_p_pdt_alloc` ");
// else
// 	$countRow = mysqli_query($db->connect(),"SELECT COUNT(*) FROM `inv_p_pdt_alloc` WHERE `allocated_by_id` = $admin_id ");

$row = mysqli_fetch_row($countRow);	
$totalRow = $row[0];
// echo $totalRow."<br>";
$totalPages = ceil($totalRow / $limit);
// echo $totalPages;


if (isset($_GET["page"])) { 
	$page  = $_GET["page"]; 
} 
else { 
	$page=1; 
};  
$start_from = ($page-1) * $limit;  
  

$assign_data = $assign_cntrl->assignInfo($adminid, $start_from, $limit);

?>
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
    width: 95%;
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

</style>
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-autocomplete/1.0.7/jquery.auto-complete.css" /> -->
<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user'] ?>">
<!-- <input type="hidden" id="token" name="loginid" value="<?php  echo $token; ?>"> -->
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

<!---  Product Assign Form   -->


<div id="assignForm">


</div>

<!--   Assign Update Form  -->		
		<div class="modal" id="assignEntryU" style="overflow: auto; ">
		<div class="row">
			<div class="modal-content2" style="margin-top: -4%"> 
				<span class="close" id="closeAssignEntryU" style="color: #fff;font-size: 22px"><i class="fa fa-close" style="font-size: 30px; font-weight: bold; margin-top: -50%"></i></span>

			<div class="col-md-6">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Product Assign Reallocation Form</strong></h4>
					  <!-- <p class="category">Product Assign Carefully</p> -->
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<input type="hidden" id="assignid" name="assignid" />
							<input type="hidden" id="allstaffid" name="allstaffid" />
							<input type="hidden" id="allpdtcode" name="allpdtcode" />
							<span id="hidnidname" style="display: none;"><i>Current Assign ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
							
							<div class="row">
								<div class="col-md-4">
									<input type="hidden"  name="alltimeid" id="alltimeid" >
									<input id="pdtidserial" disabled="disabled" name="pdtidserial" type="text" autocomplete="off" class="form-control" placeholder="Enter Product ID or Serial" />
									
									<div id="dropdown1" style="margin-top: -10px; ">
									    <select name="pdt_id_list" id="pdt_id_list" style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
									</div>
									<!-- <div class="form-group label-floating is-empty">
										<label class="control-label" id="editcontact1">Enter Product ID or Serial No</label>
										<input type="text" id="pdtidserial" name="pdtidserial" required="" class="form-control" >
										<span class="material-input"></span>
									</div> -->
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating"	>
										<!-- <label class="control-label" id="editcontact2">Assign Quantity</label> -->
										<input type="number" min="1" disabled="disabled" placeholder="Assign Quantity" id="qty" name="qty" class="form-control" >
										<span class="material-input" id="qtywarning"></span>
									</div>
								</div>
									
							</div>
							<div class="row">
								<div class="col-md-7">
									<div class="form-group label-floating ">
										<input type="radio" id="staff" style="zoom: 2;  padding: 5px;" name="type" value="to_staff" checked><span style="font-size: 15px; "> Assign to Staff</span>&nbsp;
  										<input type="radio" id="dept" style="zoom: 2;  padding: 5px;" name="type" value="to_department"><span style="font-size: 15px; "> Assign to Department</span>
									  	
										<span class="material-input"></span>
									</div>
								</div>
							</div>
							<div class="row" id="staffinfodiv">
								<div class="col-md-3">
									<input id="staff_id"  name="staff_id" type="text" autocomplete="off" class="form-control" placeholder="Enter Staff ID" />
									<div id="dropdown" style="margin-top: -10px; ">
									    <select name="staff_id_list" id="staff_id_list" style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
									</div>
									<!-- <div class="form-group label-floating is-empty bs-example">
										<label class="control-label" id="editid">Staff ID</label>
										<input type="text" id="staff_id"  name="staff_id" required="" class="form-control" >
										<span class="material-input"></span>
									</div> -->
								</div>
								<div class="col-md-1">
									<div class="form-group label-floating is-empty">
										<input type="submit" value="GET" id="getstaff" style="display: none">
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<!-- <label class="control-label" id="editfname">Contact No</label> -->
										<input type="text" id="contactno" name="contactno" placeholder="Contact No" disabled="true" required="" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<!-- <label class="control-label" id="editfname">Staff Name</label> -->
										<input type="text" id="name" name="name" disabled="true" placeholder="Staff Name" required="" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
									  	<select name="dept1" id="dept1" class="form-control" disabled="disabled">
									  		<option value="null">Select Department</option>
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
									  	<select name="company" id="company" class="form-control" disabled="disabled">
									  		<option value="null">Select company</option>
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
									  	<select name="location" id="location" class="form-control" disabled="disabled">
									  		<option value="null">Select Location</option>
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
									  	<select name="building" id="building" class="form-control" >
									  		<option value="null">Select Building</option>
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								

							</div>
							<div class="row">
								
								<div class="col-md-6">
								
									<div class="form-group label-floating is-empty">
										<!-- <label class="control-label"> Write Notes Here...</label> -->
										<textarea class="form-control" name="remarks" id="remarks" placeholder="Write Notes Here..." rows="2" data-gramm="true"></textarea>
										<span class="material-input"></span>
									</div>
								</div>

							</div>
							
							<?php
								if($is_update){

							?>
								<button type="submit" id="update"  class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
									<font size='2'><b><i class="fa fa-edit"></i> UPDATE</b>
									</font>
								</button>
							<?php
								}
							?>
								
							

							
							<div class="row">
								<span id="messageshow"></span>
								<div class="bubbles-wrapper" style="display: none">
								  <div class="bubbles" id="b1"></div>
								  <div class="bubbles" id="b2"></div>
								  <div class="bubbles" id="b3"></div>
								  <div class="bubbles" id="b4"></div>
								  <div class="bubbles" id="b5"></div>
								</div>
								<span style="padding-left: 15px" class="outputMessage" id="outputMessage"></span>
							</div>
							<div class="clearfix"></div>
						</form>
					</div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Selected Product Information</strong></h4>
				  </div>
					<div class="card-content">
							
							<div class="row">
								<div class="col-md-5">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Available Quantity: </label>&nbsp;
										<span id="availableqty" style="font-weight: bold; color: #ff2000; font-size: 14px;"></span>
								</div>
								
							</div>
							<div class="row">
								<div class="col-md-5">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Product ID: </label>&nbsp;
										<span id="showpdtid1" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
								<div class="col-md-7">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Product Serial: </label>&nbsp;
										<span id="showpdtsl2" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
									
							</div>
							<div class="row">
								<div class="col-md-5">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Category: </label>&nbsp;
										<span id="showpdtcat1" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
								<div class="col-md-7">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Brand: </label>&nbsp;
										<span id="showpdtbrand1" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
									
							</div>
							<div class="row">
								<div class="col-md-5">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Model: </label>&nbsp;
										<span id="showpdtmodel1" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
								<div class="col-md-7">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Warranty: </label>&nbsp;
										<span id="showpdtwarreanty1" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
									
							</div>
							<div class="row">
								<div class="col-md-7">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Remarks: </label>&nbsp;
										<span id="showpdtremarks1" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>

							</div>
							<div class="row">
								<label class="control-label" style="font-size: 14px; color: #1d1d1d">Specification: </label>
								<table class="table table-striped table-hover table-bordered" id="bootstrap-table1"  data-page-length='5'>
									<thead class="text-primary">
										<tr>
											<th style="text-align: center;"><b>Item</b></th>
											<th style="text-align: center;"><b>Value</b></th>
										</tr>
									</thead>
									<tbody>
										<!-- <tr>
											<td>Item</td>
											<td>Item Value</td>
										</tr> -->
									</tbody>
								</table>
							</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
			<div class="row">
			<div class="col-md-1">
			</div>

			<?php
				if($is_read){

			?>
			<div class="col-md-12">
				<div class="card">
					<div class="card-header" data-background-color="green">
						<button type="submit" id="opnAssignModal1" class="btn btn-primary pull-right" style="  background-color: white; height: 40px; padding:10px; color: #000">
							<font size='2'><b><i class="fa fa-plus-circle" aria-hidden="true"></i> New Assign</b>
							</font>
						</button>
					  <h4 class="title"><strong>Product Assign Data</strong></h4>
					  <p class="category"><span id="rowcount"><?php if(isset($totalRow)) echo $totalRow; else echo 0; ?></span> Assigned Product Found</p>
					</div>
					
					<div class="card-content table-responsive">
<!--
					<div class="col-md-12"   >
						<form class="navbar-form navbar-right" role="search">
							<div class="form-group is-empty">
								<input type="text" class="form-control" placeholder="Search... ">
								<span class="material-input"></span>
								<span class="material-input"></span>
							</div>
							<button type="submit" class="btn btn-white btn-round btn-just-icon"><em class="fa fa-search"></em>
							<div class="ripple-container"></div>
                    		</button>
						
						</form>
					</div>
-->
					   <div class="box clearfix" style="margin-top: 0%">
					   
						<nav>

					   	<div class="col-md-8">	<span id="srchinggg" ></span>
					   		<ul class="pagination" style="background-color: #f4f4f4; ">
						    <?php 
						    if(!empty($totalPages)):for($i=1; $i<=$totalPages; $i++):  
						                if($i == 1):?>
						                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/product_assign_model.php?token=view&from=entry&adminid=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li> 
						                <?php else:?>
						                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/product_assign_model.php?token=view&from=entry&adminid=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li>
						            <?php endif;?>          
						    <?php endfor;endif;?>
						    </ul>
						    	

						</div>
				

							<div class="col-md-3 ">
							   	<div class="form-group label-floating is-empty">
									<label class="control-label" id="editid">Search Assign Data</label>
									<input type="text" id="txtsearch" name="txtsearch" required="" class="form-control" >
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

									<th style="text-align: center;"><b> Assign ID</b></th>
									<th style="text-align: center;"><b>Staff ID</b></th>
									<th style="text-align: center;"><b>Staff Name</b></th>
									<th style="text-align: center;"><b>Location</b></th>
									<th style="text-align: center;"><b>Building</b></th>
									<th style="text-align: center;"><b>Product Code</b></th>
									<th style="text-align: center;"><b>Product Serial</b></th>
									<th style="text-align: center;"><b>QTY</th>
									<th style="text-align: center;"><b>Date</b></th>
									<th style="text-align: center;"><b>Remarks</b></th>
									<th style="text-align: center;"><b>Assign By</b></th>
									<th style="text-align: center;"><b>Action</b></th>
								</tr>
							</thead>

							<tbody id="target-content">
								<?php  
								while ($fetch_assign_data = mysqli_fetch_assoc($assign_data)) {
								?>  

									<tr style='text-align: center;'>
						  				<td><?php echo $fetch_assign_data['id'];?></td>
						  				<td><b><?php echo $fetch_assign_data['staff_id']; ?></b></td>
						  				<td><?php echo $fetch_assign_data['fullname']; ?></td>
						  				<td><?php echo $fetch_assign_data['location']."<br>#<b>".$fetch_assign_data['locid']."</b>"; ?></td>
						  				<td><?php echo $fetch_assign_data['building']."<br>#<b>".$fetch_assign_data['buildid']."</b>"; ?></td>
						  				<td><?php echo $fetch_assign_data['pdt_code']; ?></td>
						        		<td><b><?php echo $fetch_assign_data['serialno']; ?></td>
						  				<td><b><?php echo $fetch_assign_data['qty']; ?></td>
						          		<td><b><?php echo $fetch_assign_data['alloation_date']; ?></td>
						          		<td><b><?php echo $fetch_assign_data['remarks']; ?></td> 
						          		<td><b><?php echo "<b>".$fetch_assign_data['allocated_by_id']."</b><br>".$fetch_assign_data['allocated_by']; ?></td> 
						  				<td  style='text-align: right;'>
						  					<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
						  					<button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button>
						  				</td>
						  			</tr>

						          
								<?php  
								}
								?>
							</tbody>
							
						</table>
						<nav>
						   		<ul class="pagination" style="background-color: #f4f4f4; ">
							    <?php 
							    if(!empty($totalPages)):for($i=1; $i<=$totalPages; $i++):  
							                if($i == 1):?>
							                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/product_assign_model.php?token=view&from=entry&adminid=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li> 
							                <?php else:?>
							                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/product_assign_model.php?token=view&from=entry&adminid=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li>
							            <?php endif;?>          
							    <?php endfor;endif;?>
							    </ul>
							</nav>

				</div>
					</div>
				</div>
			</div>
			<?php } ?>
		</div>
	</div>
</div>
<!--
<script src="http://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script src="../assets/js/vendor/bootstrap.min.js" type="text/javascript"></script>
-->
<script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function(){
    	loadData();
    });
           
</script>
<script>
    $(document).ready( function () {
    	var allocto = "to_staff";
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


		$("#company").select2({
				  // data: country
		});
		$("#dept1").select2({
				  // data: country
		});
		$("#building").select2({
				  // data: country
		});
		$("#location").select2({
				  // data: country
		});
	
		$("#location").next(".select2").find(".select2-selection").focus(function() {
		    $("#location").select2("open");
		});
		$("#building").next(".select2").find(".select2-selection").focus(function() {
		    $("#building").select2("open");
		});
		$("#dept1").next(".select2").find(".select2-selection").focus(function() {
		    $("#dept1").select2("open");
		});
		$("#company").next(".select2").find(".select2-selection").focus(function() {
		    $("#company").select2("open");
		});

		$('#company').select2({
		    disabled: true
		});
        $('#location').select2({
		    disabled: true
		});
        $('#dept1').select2({
		    disabled: true
		});	

		$("#building").on("select2:select", function (e) { 
			var building_id = $("#building option").filter(":selected").val().trim();
			var building = $("#building option").filter(":selected").text().trim();
			var staffid=$("#staff_id").val().trim();
	        var staffname=$("#name").val().trim();

	        var allocated_by_id=$("#loginid").val().trim();
			
			var token="updatebuild"; 
		    var queryString = 'token='+token+'&id='+staffid+'&building='+building_id+'&userid='+allocated_by_id;
			// alert(queryString);
			jQuery.ajax({
				url: "../Models/staff_model.php",
				data:queryString,
				type: "POST",
		        success:function(response){
		            // $("#datatable").html(response);
		            // alert(response);
		            // $('#building').html(response);
		            $("#building").select2().val(building_id).trigger("change");
		        },
		        error:function (xhr, ajaxOptions, thrownError){

		        }
      		});
	 // $("#building").select2().val("null").trigger("change");
		});
		$("#location").on("select2:select", function (e) { 
			loadBuildbuLoc("null");
		});

		$('input:radio[name="type"]').change(function(){
			// alert($(this).val());
		    if($(this).val() == 'to_staff'){
		       	allocto = "to_staff";
		       	$("#staffinfodiv").show();
		       	$("#dept1").prop('disabled', true);
		       	$("#company").prop('disabled', true);
		    	$("#location").prop('disabled', true);
		       // $("#building").prop('disabled', true);

		       	$('#company').select2({
		    		disabled: true
				});
		        $('#location').select2({
				    disabled: true
				});
		        $('#dept1').select2({
				    disabled: true
				});	


		    }
		    else{
		    	allocto = "to_department";
		    	$("#staffinfodiv").hide();
		    	$("#dept1").prop('disabled', false);
		    	$("#company").prop('disabled', false);
		    	$("#building").prop('disabled', false);
		    	$("#location").prop('disabled', false);
		    	// $("#staff_id").prop('disabled', false);
		    }
		});
    });

	$(document).ready(function() {
        	$.datetimepicker.setLocale('en');
       		$('#allocdate').datetimepicker({
				format: 'Y-m-d h:i:s',
				value: new Date()
				
			}).val()
      });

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
        loadData();
        laodlocation();
        loadbuilding();
        loadcompany();
        loaddept();
         // loadpdtcode();
        // loadstaff();
        $("#hidnidname").css("display", "none");
	});
	$("#txtsearch").keyup(function (event) {
 		if($("#txtsearch").val().trim() == "")
 			loadData();

		if(event.keyCode == 13){
			loadsrcData($("#txtsearch").val().trim());
	  	}
	});
	function loadsrcData(srctext){

		var adminid=$("#loginid").val().trim();

		var token="srcview";
        var queryString = 'token='+token+'&from=update&adminid='+adminid+'&srcvalue='+srctext;
		// console.log("../Models/product_assign_model.php?"+queryString);
		$("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');

		$("#bootstrap-table #target-content").load("../Models/product_assign_model.php?"+queryString, function(){
		     $("#srching").html('');

		});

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
                $("#bootstrap-table #target-content").load("../Models/product_assign_model.php?token=view&from=update&adminid="+adminid+"&page=" + pageNumber);
                $("#srchinggg").html('');
                $('#target-content > td:nth-child(10)').hide();

            },
            onInit :function() {
                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                $("#bootstrap-table #target-content").load("../Models/product_assign_model.php?token=view&from=update&adminid="+adminid+"&page=" + 1);
                $("#srchinggg").html('');
                $('#target-content > td:nth-child(10)').hide();
            }
        });
	}

function loadBuildbuLoc(value){
	var locationn_id = $("#location option").filter(":selected").val().trim();
	var locationn = $("#location option").filter(":selected").text().trim();
	
	var token="showbuildloc";
    var queryString = 'id='+locationn_id+'&token='+token;
	// alert(queryString);
	jQuery.ajax({
		url: "../Models/product_assign_model.php",
		data:queryString,
		type: "POST",
        success:function(response){
            // $("#datatable").html(response);
            // alert(response);
            $('#building').html(response);
            if ( $("#building option[value='"+value+"']").length == 0 ){
			  $("#building").select2().val("null").trigger("change");
			}else{
				$("#building").select2().val(value).trigger("change");
			}
        },
        error:function (xhr, ajaxOptions, thrownError){

        }
      });
	 
}

function loadlocbybuilding(){

	var building_id = $("#building option").filter(":selected").val().trim();
	var building = $("#building option").filter(":selected").text().trim();
	
	var token="showbuildloc";
    var queryString = 'id='+building_id+'&token='+token;
	// alert(queryString);
	jQuery.ajax({
		url: "../Models/product_assign_model.php",
		data:queryString,
		type: "POST",
        success:function(response){
            // $("#datatable").html(response);
            // alert(response);
              $("#location").select2().val(response.trim()).trigger("change");
        },
        error:function (xhr, ajaxOptions, thrownError){

        }
      });
}

// show location on select option
	function laodlocation(){
		var token="showloc";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#location').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
// show building on select option
	function loadbuilding(){
		var token="showbuild";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#building').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
// show company on select option
	function loadcompany(){
		var token="showcompany";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#company').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
// show dept on select option
	function loaddept(){
		var token="showdept";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#dept1').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}

// load staff
	function loadstaff($data){
		var token="showstfid";
        var queryString = 'data='+$data+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
               
				$('#allstaffid').val(response);
				// var obj = JSON.parse(response);
				// var shareInfoLen = obj.length;
    //             alert(obj[]);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
// load pdtcode
	function loadpdtcode($data){
		var token="showpdtcode";
        var queryString = 'data='+$data+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#allpdtcode').val(response);
    //             var obj = JSON.parse(response);
				// var shareInfoLen = obj.length;
    //             alert(obj[]);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
/// Fetch Admin Data;
	// function loadData(){
	// 	var adminid = $("#loginid").val().trim();
	// 	// alert(adminid);
	// 	var token="view";
 //        var queryString = 'token='+token+'&adminid='+adminid;
	// 		// alert(queryString);
	// 	jQuery.ajax({
	// 		url: "../Models/product_assign_model.php",
	// 		data:queryString,
	// 		type: "POST",
 //            success:function(response){
 //            	// console.log(response);
 //                // $("#datatable").html(response);

 //                 $('#bootstrap-table > tbody:last-child').html(response);

 //                var count = $('#bootstrap-table tr').length-1;
 //                $("#rowcount").text(count);

 //            },
 //            error:function (xhr, ajaxOptions, thrownError){

 //            }
 //          });
	// }
	// }
	// function loadData(){
	// 	var token="view";
 //        var queryString = 'token='+token;
	// 		// alert(queryString);
	// 	jQuery.ajax({
	// 		url: "../Models/product_assign_model.php",
	// 		data:queryString,
	// 		type: "POST",
 //            success:function(response){
 //                // $("#datatable").html(response);
 //                $('#bootstrap-table > tbody:last-child').html(response);

 //                var count = $('#bootstrap-table tr').length-1;
 //                $("#rowcount").text(count);

 //            },
 //            error:function (xhr, ajaxOptions, thrownError){

 //            }
 //          });
	// }



</script>


<?php
	if($is_update){
?>
<script type="text/javascript">
	/// Data EDIT Delete
	$(document).ready(function(){

	    $("#bootstrap-table").on('click','.edit',function(){



	    	$("#assignEntryU").fadeIn(300);
	    	// $("#assignEntryU").show("slow").siblings(300);
	    	$("#assignEntryU").css("display","block");

	         var currentRow=$(this).closest("tr"); 
	         // $("#bootstrap-table tr").css("background","#fff");
	         $("#bootstrap-table tr:even").css("background-color", "#fff");
  			 $("#bootstrap-table tr:odd").css("background-color", "#f4f4f4");
	         var id=currentRow.find("td:eq(0)").text();
	         var staff_id=currentRow.find("td:eq(1)").text();
	         var staff_name=currentRow.find("td:eq(2)").text();
	         var location=currentRow.find("td:eq(3)").text();
	         var building=currentRow.find("td:eq(4)").text();
	         var product_code=currentRow.find("td:eq(5)").text().trim();
	         var pdt_serial=currentRow.find("td:eq(6)").text();
	         var qty=currentRow.find("td:eq(7)").text();
	         var date=currentRow.find("td:eq(8)").text();
			 var remarks = currentRow.find("td:eq(9)").text();
			 var pdtcode_break = product_code.split("#");
			 var location_break = location.split("#");
			 var building_break = building.split("#");

			 var remarks_break = remarks.split("#");
			 remarks = remarks_break[0];
	         //   var com_desg_brack = com_desg.split(";");

	         currentRow.css("background","#D9FAA5");
	         $("#assignid").val(id);
	         $("#pdtidserial").val(pdtcode_break[0]);
	         $("#staff_id").val(staff_id);
	         $("#staff_id").focus().select();
	         $("#remarks").val(remarks);

	         var pdtidserial = document.getElementById('pdtidserial');
			 var optionsVal1 = document.getElementById('pdt_id_list');

			 pdtinfo(pdtcode_break[0],"U");
			 staffinfo(staff_id);

	         

    	});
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
				url: "../Models/product_assign_model.php",
				data:queryString,
				type: "POST",
	            success:function(response){
	                console.log(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Deleted Successfully</font>");
						demo.showNotification('top','center','Product Restored Successfully','3');
						loadData();

	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Deleted Unsccessfully</font>");
	                	demo.showNotification('top','center','Product Restored Unsuccessfully','4');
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

    		 
	         var currentRow=$(this).closest("tr"); 


	         var id=currentRow.find("td:eq(0)").text();
	         var staff_id=currentRow.find("td:eq(1)").text();
	         var staff_name=currentRow.find("td:eq(2)").text();
	         var location=currentRow.find("td:eq(3)").text();
	         var product_code=currentRow.find("td:eq(5)").text().trim();
	         var pdt_serial=currentRow.find("td:eq(6)").text();
	         var qty=currentRow.find("td:eq(7)").text();
	         var date=currentRow.find("td:eq(8)").text();
			 var remarks = currentRow.find("td:eq(9)").text();

			 var pdtcode_break1  = product_code.split("#");
	         // var x = confirm("Are you sure want to restore this product <"+product_code+"> from this Staff : "+staff_name+" ?");
	         var token="delete";

	         var queryString = 'id='+id+'&pdtid='+ pdtcode_break1[0]+'&token='+ token;

	         
	        	
			delConfirm.show23("Are you sure want to restore this product <"+product_code+"> from this Staff : <b>"+staff_name+"</b> ?"
			 	,queryString);



    	});
});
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

   		$("#getstaff").click(function(){
			alert('qsd');
        	getstafff($("#staff_id").val().trim());
        });
        $("#update").click(function(){
        	savedata();
        });
  //  		$("#staff_id").focusout(function(){
  //  			// alert(2);
		//     staffinfo($(this).val().trim());
		// });
		// $("#pdtidserial").focusout(function(){
		//     pdtinfo($(this).val().trim());
		// });
   });

   function reassignLog(staffid,pdtcode){
		var queryString = 'staffid='+staffid+'&pdtcode='+pdtcode+'&token=reassignLog';

		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
	        success:function(response){

			}
		});
   }

   function reStoreLog(staffid,pdtcode){
		var queryString = 'staffid='+staffid+'&pdtcode='+pdtcode+'&token=reStoreLog';

		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
	        success:function(response){

			}
		});
   }
  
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
		 	jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // alert(response);
                console.log(response);
                if (response.trim() == "true") {
					// $("#outputMessage").html("<font color='green' size='3'>Brand Deleted Successfully</font>");
					// demo.showNotification('top','center','Product Restored Successfully','3');
					checkdelete = "true";
					if(check == "to_staff" && checkdelete == "true"){
					// alert(check);	
						var staffid=$("#staff_id").val().trim();
				        var staffname=$("#name").val().trim();
				        var pdt_code=$("#alltimeid	").val().trim();
				        var qty=$("#qty").val().trim();
				        var remarks=$("#remarks").val().trim();
				        var status=1;

				        var dept_id = $("#dept1 option").filter(":selected").val().trim();
						var departmentt = $("#dept1 option").filter(":selected").text().trim();
						var company_id = $("#company option").filter(":selected").val().trim();
						var company = $("#company option").filter(":selected").text().trim();
						var building_id = $("#building option").filter(":selected").val().trim();
						var building = $("#building option").filter(":selected").text().trim();
						var loc_id = $("#location option").filter(":selected").val().trim();
						var loc_name = $("#location option").filter(":selected").text().trim();
						var allocated_by="Default";
				        var allocated_by_id=$("#loginid").val().trim();
				        var token="insert";

				        if(staffid.length == 0 || staffid=="" || staffname.length == 0 || staffname==""){
				        	demo.showNotification('top','center','Please Enter Staff ID','4');
				        	$(".bubbles-wrapper").css("display", "none");
				        	$("#staff_id").focus().select();
				        } 
				        else if(pdt_code.length == 0 || pdt_code==""){
				        	demo.showNotification('top','center','Please Enter Product Code or Serial','4');
				        	$(".bubbles-wrapper").css("display", "none");
				        	$("#pdtidserial").focus().select();
				        }
				        else if(qty <= 0 ){
				        	demo.showNotification('top','center','Please input at least single quantity','4');
				        	$(".bubbles-wrapper").css("display", "none");
				        	$("#qty").focus().select();
				        }
				        else{
				        	var listedPDT = [];
							listedPDT.push({
							  'pdtcode' : pdt_code,
							  'qty' : qty
							  
							});
							var listedPDTJson = JSON.stringify(listedPDT);

			      			var queryString = 'alloc_to='+check+'&staffid='+staffid+'&deptid='+ dept_id+'&dept='+ departmentt+'&companyid='+ company_id+'&company='+ company+'&buildingid='+ building_id+'&building='+ building+'&locationid='+ loc_id+'&location='+ loc_name+'&pdt_code_qty='+ listedPDTJson+'&remarks='+ remarks+'&allocated_by='+ allocated_by+'&allocated_by_id='+ allocated_by_id+'&token='+ token;
					        // alert(queryString);
					        $("#hidnidname").css("display", "none");
							jQuery.ajax({
								url: "../Models/product_assign_model.php",
								data:queryString,
								type: "POST",
					            success:function(response){
					                // alert(response);
									console.log(response);
					                if (response.trim() == "true") {
										// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
										demo.showNotification('top','center','This Product <'+pdt_code+'> Successfully Assigned to '+staffname+' <'+staffid+'>','2');
										loadData();
										reassignLog(staffid,pdt_code)

										$("#name").val("");
										$("#contactno").val("");
										$("#staff_id").val("");
										$("#qty").val("");
										$("#pdtidserial").val("");
										$("#remarks").val("");
										// $('#location option[value=null]').attr('selected', true);
										$("#location").select2().val("null").trigger("change");
										$("#dept1").select2().val("null").trigger("change");
										$("#company").select2().val("null").trigger("change");
										$("#building").select2().val("null").trigger("change");

										$("#availableqty").text("");
						                $("#showpdtid1").text("");
						                $("#showpdtsl2").text("");
						                $("#showpdtcat1").text("");
						                $("#showpdtbrand1").text("");
						                $("#showpdtmodel1").text("");
						                $("#showpdtwarreanty1").text("");
						                $("#showpdtremarks1").text("");

								        $("#bootstrap-table1 > tbody").empty();

					                }else{
					                	
										demo.showNotification('top','center','This Product Could not Assign!! Please Try Again.','4');
										$("#staff_id").focus().select();
										loadData();
					                }

						               $(".bubbles-wrapper").css("display", "none");

						            },
						            error:function (xhr, ajaxOptions, thrownError){

						                demo.showNotification('top','center','<i>There is an error !! Please Try Again</i>','4');
						                $(".bubbles-wrapper").css("display", "none");
						            }
					      		});


					        }

					}	
					else if(check == "to_department" && checkdelete == "true"){

						var staffid="";
				        var staffname="";
				        var pdt_code=$("#alltimeid").val().trim();
				        var qty=$("#qty").val().trim();
				        var remarks=$("#remarks").val().trim();
				        var status=1;

				        var dept_id = $("#dept1 option").filter(":selected").val().trim();
						var departmentt = $("#dept1 option").filter(":selected").text().trim();
						var company_id = $("#company option").filter(":selected").val().trim();
						var company = $("#company option").filter(":selected").text().trim();
						var building_id = $("#building option").filter(":selected").val().trim();
						var building = $("#building option").filter(":selected").text().trim();
						var loc_id = $("#location option").filter(":selected").val().trim();
						var loc_name = $("#location option").filter(":selected").text().trim();
						var allocated_by="Default";
				        var allocated_by_id=$("#loginid").val().trim();
				        var token="insert";
				        var listedPDT = [];
						listedPDT.push({
						  'pdtcode' : pdt_code,
						  'qty' : qty
						  
						});
						var listedPDTJson = JSON.stringify(listedPDT);
				        if(pdt_code.length == 0 || pdt_code==""){
				        	alert(1);
				        	demo.showNotification('top','center','Please Enter Product Code or Serial','4');
				        	$(".bubbles-wrapper").css("display", "none");
				        	$("#pdtidserial").focus().select();
				        }
				        else if(qty <= 0 ){
				        	alert(2);
				        	demo.showNotification('top','center','Please input at least single quantity','4');
				        	$(".bubbles-wrapper").css("display", "none");
				        	$("#qty").focus().select();
				        }
				        else{
				        	var listedPDT = [];
							listedPDT.push({
							  'pdtcode' : pdt_code,
							  'qty' : qty
							  
							});
							var listedPDTJson = JSON.stringify(listedPDT);
				        	
				        	insterFunc(check,staffid,dept_id,departmentt,company_id,company,building_id,building,loc_id,loc_name,listedPDTJson,remarks,allocated_by,allocated_by_id,token,pdt_code);
				        }
					}
					// loadData();
                	
                }else{
                	checkdelete = "false";
                	// $("#outputMessage").html("<font color='red' size='3'>Brand Deleted Unsccessfully</font>");
                	demo.showNotification('top','center','Product Restored Unsuccessfully','4');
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
	    this.hide = function () {
	        document.getElementById('dialog-box').style.display = "none";
	        document.getElementById('dialog-overlay').style.display = "none";
	    }
	    // return check_dlt;
	}

	var upConfirm = new UpdateConfirm();
/// Save Method
 function savedata(){

 		var id=$("#assignid").val().trim();
 		var pdt_code=$("#alltimeid").val().trim();
 		var staffid=$("#staff_id").val().trim();
		var staffname=$("#name").val().trim();
		var check = $("input[name='type']:checked").val();
		var token="delete";
	    var queryString = 'id='+id+'&pdtid='+ pdt_code+'&token='+ token;
		if(check == "to_department"){
			$(".bubbles-wrapper").css("display", "inline");
			var dept_id = $("#dept1 option").filter(":selected").val().trim();
			var departmentt = $("#dept1 option").filter(":selected").text().trim();
			var company_id = $("#company option").filter(":selected").val().trim();
			var company = $("#company option").filter(":selected").text().trim();
			var loc_id = $("#location option").filter(":selected").val().trim();
			var loc_name = $("#location option").filter(":selected").text().trim();
		        	
			upConfirm.show23("Are you sure want to re-alocation this product <b><"+pdt_code+"></b> to <b>"+departmentt+"-"+company+"-"+loc_name+"</b>",queryString,check);
		}
		else{
			if((pdt_code != "" || pdt_code.length >0) && (staffid != "" || staffid.length >0)){
			
		        upConfirm.show23("Are you sure want to re-alocation this product <b><"+pdt_code+"></b> to <b>"+staffname+"<"+staffid+"> </b>",queryString,check);
			}
		}
		$("#assignEntryU").css("display","none");
		

		        
   }
   function insterFunc(check,staffid,dept_id,departmentt,company_id,company,building_id,building,loc_id,loc_name,listedPDTJson,remarks,allocated_by,allocated_by_id,token,pdt_code){

		// var queryString = 'alloc_to='+check+'&staffid='+staffid+'&deptid='+ dept_id+'&dept='+ departmentt+'&companyid='+ company_id+'&company='+ company+'&buildingid='+ building_id+'&building='+ building+'&locationid='+ loc_id+'&location='+ loc_name+'&pdt_code='+ pdt_code+'&qty='+ qty+'&remarks='+ remarks+'&allocated_by='+ allocated_by+'&allocated_by_id='+ allocated_by_id+'&token='+ token;
		var queryString = 'alloc_to='+check+'&staffid='+staffid+'&deptid='+ dept_id+'&dept='+ departmentt+'&companyid='+ company_id+'&company='+ company+'&buildingid='+ building_id+'&building='+ building+'&locationid='+ loc_id+'&location='+ loc_name+'&pdt_code_qty='+ listedPDTJson+'&remarks='+ remarks+'&allocated_by='+ allocated_by+'&allocated_by_id='+ allocated_by_id+'&token='+ token;

        // alert(queryString);
        $("#hidnidname").css("display", "none");
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
               console.log(response);
				
                if (response.trim() == "true") {

					// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
					demo.showNotification('top','center','This Product <'+pdt_code+'> Successfully Assigned to '+departmentt+' <'+company+'>','2');
					 // alert(response);
					loadData();

					getassigninfo(pdt_code,check);

					$("#messagediv").css("display", "inline");
					$("#messageshow").html("<font> </font>");

					$("#name").val("");
					$("#contactno").val("");
					$("#staff_id").val("");
					$("#qty").val("");
					$("#pdtidserial").val("");
					$("#remarks").val("");
					// $('#location option[value=null]').attr('selected', true);
					$("#location").select2().val("null").trigger("change");
					$("#dept1").select2().val("null").trigger("change");
					$("#company").select2().val("null").trigger("change");
					$("#building").select2().val("null").trigger("change");

					$("#availableqty").text("");
	                $("#showpdtid1").text("");
	                $("#showpdtsl2").text("");
	                $("#showpdtcat1").text("");
	                $("#showpdtbrand1").text("");
	                $("#showpdtmodel1").text("");
	                $("#showpdtwarreanty1").text("");
	                $("#showpdtremarks1").text("");


			        $("#bootstrap-table1 > tbody").empty();

                }else{
                	
					demo.showNotification('top','center','This Product Could not Assign!! Please Try Again.','4');
					$("#staff_id").focus().select();
                }

               	$(".bubbles-wrapper").css("display", "none");

            },
            error:function (xhr, ajaxOptions, thrownError){

                demo.showNotification('top','center','<i>There is an error !! Please Try Again</i>','4');
                $(".bubbles-wrapper").css("display", "none");
            }
  		});

   }

   function getassigninfo(pdt_code,alloc_to){
   		var queryString = 'pdt_code='+pdt_code+'&token=getinfo';
        // alert(queryString);
        $("#hidnidname").css("display", "none");
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){

				// $("#messageshow").html("<font size='4' color='red'> Your Accessable Common Staff User ID is: <b>"+response+"</b><br>and Password is: <b><i>123456</i></b> </font><br><br> *Please share this credantial with responsible person.");
				Alert.show("<font size='4' color='red'> Your Accessable Common Staff User ID is: <b>"+response.trim()+"</b> <br>and Password is: <b><i>12345</i></b> </font><br><br> *Please share this credantial with responsible person.")

               	$(".bubbles-wrapper").css("display", "none");

               	reassignLog(response.trim(),pdt_code);


            },
            error:function (xhr, ajaxOptions, thrownError){

                demo.showNotification('top','center','<i>There is an error !! Please Try Again</i>','4');
                $(".bubbles-wrapper").css("display", "none");
            }
  		});

   }

</script>

<!---   Product ID AutoComplete -->
<script type="text/javascript">
	var qty12 = document.getElementById('qty');
	qty12.addEventListener('keyup', checkqty);
	function checkqty(){

		if( parseInt($("#qty").val()) > parseInt($("#availableqty").text().trim()) ){
			$("#qty").val(1);
			$("#qtywarning").html("<font color='red'>Quantity will be: <b>"+ (parseInt($("#availableqty").text().trim())-parseInt($("#qty").val())) +"<b> </font>");
		}
		else{
			$("#qtywarning").html("<font color='red'>Quantity will be: <b>"+ (parseInt($("#availableqty").text().trim())-parseInt($("#qty").val())) +"</b> </font>");
		}
	}
	
var input1 = document.getElementById('pdtidserial');
var optionsVal1 = document.getElementById('pdt_id_list');
var optionsVal1 = document.getElementById('pdt_id_list');
 $("#pdtidserial").keyup(function (event) {
 			
	if(event.keyCode == 13){
		showProduct();
  	}
});
// input1.addEventListener('keyup', show1);
// input1.addEventListener('change', show1);
optionsVal1.onclick = function () {

    setVal1(this);
};


//shows the list
function showProduct() {
	$("#pdt_id_list").css("display","inline");
	var data = $("#pdtidserial").val().trim();
	var token="showpdtcode";
    var queryString = 'data='+data+'&token='+token;
		// alert(queryString);
	jQuery.ajax({
		url: "../Models/product_assign_model.php",
		data:queryString,
		type: "POST",
        success:function(response){
            // $("#datatable").html(response);

            // $('#allpdtcode').val(response);
    		var arr1 = JSON.parse(response);
			// alert(arr[1]);
		    var dropdown1 = document.getElementById('dropdown1');
		    dropdown1.style.display = 'none';

		    optionsVal1.options.length = 0;

		    if (arr1.length > 0) {
		        dropdown1.style.display = 'block';
		        optionsVal1.size = 5;
		        var pdtid = input1.value;

		        for (var i = 0; i < arr1.length; i++) {
		            if (arr1[i].includes(pdtid)) {
		                addValue1(arr1[i], arr1[i]);

		            }
		        }
		        
		        var size1 = dropdown1.children[0].children;
		        if (size1.length > 0)
		        {
		           var defaultSize1 = 16;
		           if (size1.length < 10)
		           {
		              defaultSize1 *= size1.length;
		           }
		           else
		           {
		              defaultSize1 *= 10;
		           }
		           dropdown1.children[0].style.height = defaultSize1 + "px";
		        }else{
	            	$("#pdt_id_list").css("display","none");
	            	$("#msgwarning").css("display","inline");
	            	
	            }
		        
		    }
        },
        error:function (xhr, ajaxOptions, thrownError){

        }
      });
	
}

function addValue1(text, val) {
    var createOptions1 = document.createElement('option');
    optionsVal1.appendChild(createOptions1);
    createOptions1.text = text;
    createOptions1.value = val;
}

//Settin the value in the box by firing the click event
function setVal1(selectedVal) {
    input1.value = selectedVal.value;
    document.getElementById('dropdown1').style.display = 'none';
    pdtinfo(input1.value,"N");
    $(".label-floating").removeClass("is-empty");
}
</script>

<!---   Staff ID AutoComplete -->
<script type="text/javascript">

	
var input = document.getElementById('staff_id');
var optionsVal = document.getElementById('staff_id_list');
 $("#staff_id").keyup(function (event) {
 	
	if(event.keyCode == 13){
		// alert(1);
		// loadstaff($("#staff_id").val().trim());
		showStaff();
  	}
});

// input.addEventListener('keyup', show);
optionsVal.onclick = function () {

    setVal(this);
};


//shows the list
function showStaff() {
	$("#staff_id_list").css("display","inline");
	var data = $("#staff_id").val().trim();
	var token="showstfid";
    var queryString = 'data='+data+'&token='+token;
		// alert(queryString);
	jQuery.ajax({
		url: "../Models/product_assign_model.php",
		data:queryString,
		type: "POST",
        success:function(response){
            // $("#datatable").html(response);
           
			$('#allstaffid').val(response);
			var arr = JSON.parse(response);
			// alert(arr);
		    var dropdown = document.getElementById('dropdown');
		    dropdown.style.display = 'none';

		    optionsVal.options.length = 0;
		    if(arr.length>0){
		    	dropdown.style.display = 'block';
		        optionsVal.size = 5;
		        var textCountry = input.value;

		        for (var i = 0; i < arr.length; i++) {
		            // var testableRegExp = new RegExp(RegExp.escape(textCountry), "i");
		            if (arr[i].includes(input.value)) {
		                addValue(arr[i], arr[i]);
		            	$("#getstaff").css("display","none");
		                // alert(arr[i]);
		            }
		        }
		    }else{
            	$("#staff_id_list").css("display","none");
            	$("#getstaff").css("display","inline");
            	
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
    staffinfo(input.value);
    $(".label-floating").removeClass("is-empty");
}



/// getstaff

	function getstafff(staffid){
		var id = staffid;
		
		var token="staffhr";
        var queryString = 'id='+id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            		

            		console.log(response);
            		// alert(response);
            		if(response.trim() == "nouser"){
	            		// alert(1);
	            		demo.showNotification('top','center','<i>No User Found</i>','4');
	            	}else{

				        loaddept();
				        loadcompany();
				        loadbuilding();
	            		laodlocation();
	            		// loadlocbybuilding();
				        staffinfo(id);
	            		// var nameloc = response.trim().split(";");
	            		// alert(nameloc);
		                // $("#name").val(nameloc[0]);
		                // $("#contactno").val(nameloc[1]);
		                // $("#dept1").select2().val(nameloc[3]).trigger("change");
		                // $("#company").select2().val(nameloc[2]).trigger("change");
		                // $("#building").select2().val(nameloc[4]).trigger("change");
		                // $("#location").select2().val(nameloc[5]).trigger("change");
	                	// $("#location").val(nameloc[1]).attr("selected","selected");
	            	}
	            	
            	
            },
            error:function (xhr, ajaxOptions, thrownError){
            	alert(thrownError);
            }
          });
	} 
/// fetch staff name loca

	function staffinfo(staffid){
		var id = staffid;
		var token="indstaff";
        var queryString = 'id='+id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){


            	var nameloc = response.split(";");
            	// alert(nameloc);
                $("#name").val(nameloc[0]);
                $("#contactno").val(nameloc[1]);
                $("#dept1").select2().val(nameloc[3]).trigger("change");
                $("#company").select2().val(nameloc[2]).trigger("change");
                $("#location").select2().val(nameloc[5]).trigger("change");
                $("#building").select2().val(nameloc[4]).trigger("change");

                loadBuildbuLoc(nameloc[4].trim());
                $("#getstaff").css("display","none");

                // $("#location").val(nameloc[1]).attr("selected","selected");
            },
            error:function (xhr, ajaxOptions, thrownError){
            	alert(thrownError);
            }
          });
	}   
 
/// fetch Product Info

	function pdtinfo(pdtid,check){

		var id = pdtid;
		var token="pdtinfo";
        var queryString = 'id='+id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	var pdtinfo = response.split(";");
            	if(check == "U"){
            		$("#qty").prop('disabled', false);
            		$("#qty").val(1);
            		$("#qtywarning").html("<font color='red'></font>");
            	}else{
            		if(parseInt(pdtinfo[8]) >= 1){
            		$("#qty").prop('disabled', false);
            		$("#qty").val(1);
            		$("#qtywarning").html("<font color='red'></font>");
            	}
            	else{
            		$("#qty").prop('disabled', true);
            		$("#qty").val(0);
            		$("#qtywarning").html("<font color='red'>No Available Quantity</font>");
            		
            	}
            	}
            	
            	// alert(response);
            	$("#alltimeid").val(pdtinfo[0]);
                $("#availableqty").text(pdtinfo[8]);
                $("#showpdtid1").text(pdtinfo[0]);
                $("#showpdtsl2").text(pdtinfo[1]);
                $("#showpdtcat1").text(pdtinfo[2]);
                $("#showpdtbrand1").text(pdtinfo[3]);
                $("#showpdtmodel1").text(pdtinfo[4]);
                $("#showpdtwarreanty1").text(pdtinfo[5]);
                $("#showpdtremarks1").text(pdtinfo[6]);
                var specObj = JSON.parse(pdtinfo[7]);

				$("#bootstrap-table1 > tbody").html("");
				var tr = "<tr>";
		        for (var i = 0; i < specObj.length; i++) {
		            tr = $('<tr/>');
		            tr.append("<td style='text-align:center'>" + specObj[i]["item"] + "</td>");
		            tr.append("<td style='text-align:center'>" + specObj[i]["value"] + "</td>");
		            $('#bootstrap-table1 tbody').append(tr);
		        }
                // $("#location").val(nameloc[1]).attr("selected","selected");
            },
            error:function (xhr, ajaxOptions, thrownError){
            	alert(thrownError);
            }
        });
	} 
</script>

<script type="text/javascript">

    var closeAssignModalU = document.getElementById("closeAssignEntryU");


    closeAssignModalU.onclick = function() {
	    $("#assignEntryU").fadeOut(500);

    	$("#assignEntryU").css("display","none");
        // assignModalU.style.display = "none";

    }


</script>
<script type="text/javascript">
    // Get the modal
    var assignModal1 = document.getElementById('assignForm');

    var openAssignModal1 = document.getElementById("opnAssignModal1");

    // Get the <span> element that closes the modal
    // var closeAssignModal = document.getElementById("closeAssignEntry");

    // When the user clicks the button, open the modal 
    openAssignModal1.onclick = function() {
    	location.href = "./home.php?token=QXNzaWdu";
        assignModal1.style.display = "block";
    }

</script>


<?php
	if($is_update){
?>
<script type="text/javascript">

// $(document).ready(function(){
// 	if($("#token").val().trim() == "edit"){
// 		$("#assignEntryU").fadeIn(300);
// 		// $("#assignEntryU").show("slow").siblings(300);
// 		$("#assignEntryU").css("display","block");

// 	     var currentRow=$(this).closest("tr"); 
// 	     // $("#bootstrap-table tr").css("background","#fff");
// 	     $("#bootstrap-table tr:even").css("background-color", "#fff");
// 		 $("#bootstrap-table tr:odd").css("background-color", "#f4f4f4");
	     
// 	     var id=currentRow.find("td:eq(0)").text();
// 	     var staff_id=currentRow.find("td:eq(1)").text();
// 	     var staff_name=currentRow.find("td:eq(2)").text();
// 	     var location=currentRow.find("td:eq(3)").text();
// 	     var building=currentRow.find("td:eq(4)").text();
// 	     var product_code=currentRow.find("td:eq(5)").text().trim();
// 	     var pdt_serial=currentRow.find("td:eq(6)").text();
// 	     var qty=currentRow.find("td:eq(7)").text();
// 	     var date=currentRow.find("td:eq(8)").text();
// 		 var remarks = currentRow.find("td:eq(9)").text();
// 		 var pdtcode_break = product_code.split("#");
// 		 var location_break = location.split("#");
// 		 var building_break = building.split("#");
// 	//     	 var com_desg_brack = com_desg.split(";");

// 	     currentRow.css("background","#D9FAA5");
// 	     $("#assignid").val(id);
// 	     $("#pdtidserial").val(pdtcode_break[0]);
// 	     $("#staff_id").val(staff_id);
// 	     $("#staff_id").focus().select();
// 	     $("#remarks").val(remarks);

// 	     var pdtidserial = document.getElementById('pdtidserial');
// 		 var optionsVal1 = document.getElementById('pdt_id_list');

// 		 pdtinfo(pdtcode_break[0],"U");
// 		 staffinfo(staff_id);

// 	}

// 	else if($("#token").val().trim() == "delete"){
// 		 var currentRow=$(this).closest("tr"); 
//          var id=currentRow.find("td:eq(0)").text();
//          var staff_id=currentRow.find("td:eq(1)").text();
//          var staff_name=currentRow.find("td:eq(2)").text();
//          var location=currentRow.find("td:eq(3)").text();
//          var product_code=currentRow.find("td:eq(5)").text().trim();
//          var pdt_serial=currentRow.find("td:eq(6)").text();
//          var qty=currentRow.find("td:eq(7)").text();
//          var date=currentRow.find("td:eq(8)").text();
// 		 var remarks = currentRow.find("td:eq(9)").text();

// 		 var pdtcode_break1  = product_code.split("#");
//          // var x = confirm("Are you sure want to restore this product <"+product_code+"> from this Staff : "+staff_name+" ?");
//          var token="delete";

//          var queryString = 'id='+id+'&pdtid='+ pdtcode_break1[0]+'&token='+ token;

         
        	
// 		delConfirm.show23("Are you sure want to restore this product <"+product_code+"> from this Staff : <b>"+staff_name+"</b> ?"
// 		 	,queryString);
// 	}
// });

</script>

<?php
}
?>

<?php
}
?>