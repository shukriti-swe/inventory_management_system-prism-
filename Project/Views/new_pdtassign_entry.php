<?php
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
	$admin_id = mysqli_real_escape_string($assign_cntrl->db->connect() ,$admin_id);

      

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
	    // echo $va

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
}
$start_from = ($page-1) * $limit;  
  
// $sql = "SELECT t1.`id`, t1.`fullname`,t1.`email`,t1.`contact1`,t1.`contact2`,t1.`desg`,t1.`dept` as dept_id, t4.`dept`, t1.`company` AS com_id,t3.`company`,t1.`building` AS buil_id,t2.`building`, t1.`location` AS loc_id,t5.`location`,t1.`status`,t1.`created_at`,t1.`updated_at`, t1.`added_by_id` FROM `inv_staff_info`t1 
// 														JOIN `inv_ls_building` t2 ON t1.`building` = t2.`id`
// 														JOIN `inv_os_company` t3 ON t1.`company` = t3.`id`
// 														JOIN `inv_os_dept` t4 ON t1.`dept` = t4.`id`
//                                                         JOIN `inv_ls_location` t5 ON t1.`location` = t5.`id`ORDER BY t1.`created_at` DESC
//                                                         LIMIT $start_from, $limit";  
// $rs_result = mysqli_query($db->connect(), $sql); 
$assign_data = $assign_cntrl->assignInfo($admin_id, $start_from, $limit);
 
?>
<!doctype html>
<html lang="en">
<head>
    <title>Product Assign Entry</title>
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
	<!--     Fonts and icons     --><!-- 
	<link href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300|Material+Icons' rel='stylesheet' type='text/css'> -->
	<link href="../assets/newcss/googleapis.css" rel="stylesheet" />
    <link href="../assets/newcss/font-awesome.min.css" rel="stylesheet" />
    <link href="../assets/newcss/material-icon-css.css" rel="stylesheet" />

</head>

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
	<div class="modal" id="assignEntry" style="overflow: auto; ">
		<div class="row">
			<div class="modal-content2" style="margin-top: -4%"> 
				<span class="close" id="closeAssignEntry" style="color: #fff;font-size: 22px"><i class="fa fa-close" style="font-size: 30px; font-weight: bold; margin-top: -50%"></i></span>

				
			<div class="col-md-5">
				<div class="card">
					
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Product Assign Entry Form</strong></h4>
					  <p class="category">Product Assign Carefully</p>
				  </div>

					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<input type="hidden" id="allstaffid" name="allstaffid" />
							<input type="hidden" id="allpdtcode" name="allpdtcode" />
							<span id="hidnidname" style="display: none;"><i>Current Assign ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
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
										<span class="material-input" id="selectdept" style="display: none"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
									  	<select name="company" id="company" class="form-control" disabled="disabled">
									  		<option value="null">Select company</option>
									  	</select>
										<span class="material-input" id="selectcom" style="display: none"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
									  	<select name="location" id="location" class="form-control" disabled="disabled">
									  		<option value="null">Select Location</option>
									  	</select>
										<span class="material-input" id="selectloc" style="display: none"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
									  	<select name="building" id="building" class="form-control" >
									  		<option value="null" >Select Building</option>
									  	</select>
										<span class="material-input" id="selectbuild" style="display: none"></span>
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
							
							

						</div><div>
								<span id="messageshow"></span>
							</div>
							
						</form>
					</div>
				</div>


			</div>
			<div class="col-md-7">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Add Product to List </strong></h4>
				 	</div>
					<div class="card-content">
						<div class="row">
							<div class="col-md-7">
								<div class="form-group label-floating ">
									<input type="radio" id="reg_pdt" style="zoom: 2;  padding: 5px;" name="pdttype" value="regular" checked><span style="font-size: 15px; "> Regular Product</span>&nbsp;
										<input type="radio" id="ext_pdt" style="zoom: 2;  padding: 5px;" name="pdttype" value="external"><span style="font-size: 15px; "> External Product</span>
								  	
									<span class="material-input"></span>
								</div>
							</div>
						</div>
						<div class="row" id="regpdtinfo">
							<div class="col-md-4">
								<input type="hidden"  name="alltimeid" id="alltimeid">
								<input id="pdtidserial" name="pdtidserial" type="text" autocomplete="off" class="form-control" placeholder="Enter Product ID or Serial" />
								
								<div id="dropdown1" style="margin-top: -10px; ">
								    <select name="pdt_id_list" id="pdt_id_list" style="width:100%; padding-top: -2px; background: #f4f4f4; display: none; border: 0px"></select>
								    <span id="msgwarning" style="display: none;"><font color="red">No Product Found</font></span>
								</div>
								<!-- <div class="form-group label-floating is-empty">
									<label class="control-label" id="editcontact1">Enter Product ID or Serial No</label>
									<input type="text" id="pdtidserial" name="pdtidserial" required="" class="form-control" >
									<span class="material-input"></span>
								</div> -->
							</div>
							<div class="col-md-4">
								<div class="form-group label-floating"	>
									<label class="control-label" id="editcontact2">Assign Quantity</label>
									<input type="number" min="1" disabled="disabled"  id="qty" name="qty" class="form-control" >
									<span class="material-input" id="qtywarning"></span>
								</div>
							</div>
							<button type="submit" id="addtolist" class="btn btn-primary pull-left" style="margin-top: 15px; margin-left:5px; background-color: green; width: 10%; padding: 0; height: 35px">
								<font size='2'><b><i class="fa fa-plus" "></i> ADD</b>
								</font>
							</button>
								
						</div>
						<div class="row" id="extpdtinfo">
							<div class="col-md-3">
								<div class="form-group label-floating is-empty">
								  	<select name="extpdt" id="extpdt" class="form-control" >
								  		<option value="null">Select Category </option>
								  	</select>
									<span class="material-input"></span>
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group label-floating is-empty">
								  	<select name="extpdtbrand" id="extpdtbrand" class="form-control" >
								  		<option value="null">Select Brand</option>
								  	</select>
									<span class="material-input"></span>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group label-floating is-empty">
									<label class="control-label" id="lblmodel">Enter Model No </label>
									<input type="text" class="form-control" name="txtmodel" id="txtmodel">
									
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group label-floating is-empty">
									<label class="control-label" id="lblmodel">Specification </label>
									<input type="text" class="form-control" name="txtspec" id="txtspec">
									
								</div>
							</div>
							<div class="col-md-3">
								<div class="form-group label-floating"	>
									<label class="control-label" id="editcontact2">Assign Quantity</label>
									<input type="number" min="1"   id="extqty" name="extqty" class="form-control" >
									<!-- <span class="material-input" id="qtywarning"></span> -->
								</div>
							</div>

							<button type="submit" id="extaddtolist" class="btn btn-primary pull-left" style="margin-top: 15px; margin-left:5px; background-color: green; width: 10%; padding: 0; height: 35px">
								<font size='2'><b><i class="fa fa-plus"></i> ADD</b>
								</font>
							</button>
								
						</div>
						
						
					<div class="card-content table-responsive">

					   <div class="box clearfix" >
					   
						<table class="table table-striped table-hover table-bordered" id="shortlistPDT"  data-page-length='5'>
							<!-- <b><span id="rows"></span></b> rows added. -->
							<thead class="text-primary">
								<tr>
									<th width="15%"><b>ID <br>SL No</b></th>
									<th width="10%"><b>Category<br>#Brand</b></th>
									<th width="10%"><b>Model No</b></th>
									<th width="10%"><b>Warranty</b></th>
									<th width="20%"><b>Spec</b></th>
									<th width="10%"><b>Quantity</b></th>
									<th width="5%"><b>Remove</b></th>
									<!-- <th>Description</th>
									<th>Created Date</th> -->
								</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
						<span id="jsonshow"></span>
					</div>
					<div id="saveDataMsgDiv">
							<span id="saveDataMsg"></span>
						
					</div>
							<?php
							if($is_create){

							?>
								<button type="submit" id="submit" class="btn btn-primary pull-right" style="margin-left:5px; background-color: green;">
									<font size='2'><b><i class="fa fa-save"></i> Confirm</b>
									</font>
								</button>
							<?php
								}
							?>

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
						<button type="submit" id="opnAssignModal" class="btn btn-primary pull-right" style="  background-color: white; height: 40px; padding:10px; color: #000">
							<font size='2'><b><i class="fa fa-plus-circle" aria-hidden="true"></i> New Assign </b>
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
									<input type="text" id="txtsearch" name="txtsearch"  required="" class="form-control" >
									<span class="material-input"></span>
									
								</div>
							</div>
							<div class="col-md-1" style="margin-top: 1%; margin-left: -5%">
								<span id="srching" ></span>
							</div>
						</nav>

						<table class="table table-striped table-hover table-bordered" id="bootstrap-table">
							<!-- <col width="5%">
  							<col width="5%">
  							<col width="18%">
  							<col width="5%">
  							<col width="5%">
  							<col width="13%">
  							<col width="13%">
  							<col width="5%">
  							<col width="10%">
  							<col width="5%">
  							<col width="10%"> -->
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

									<!-- <th style="text-align: center;"><b>Action</b></th> -->
								</tr>
							</thead>

							<tbody id="target-content">
								<?php  
								// while ($fetch_assign_data = mysqli_fetch_assoc($assign_data)) {
								?>  

									<!-- <tr style='text-align: center;'> -->
						  				<!-- <td><?php echo $fetch_assign_data['id'];?></td>
						  				<td><b><?php echo $fetch_assign_data['staff_id']; ?></b></td>
						  				<td><?php echo $fetch_assign_data['fullname']; ?></td>
						  				<td><?php echo $fetch_assign_data['location']."<br>#<b>".$fetch_assign_data['locid']."</b>"; ?></td>
						  				<td><?php echo $fetch_assign_data['building']."<br>#<b>".$fetch_assign_data['buildid']."</b>"; ?></td>
						  				<td><b><?php echo $fetch_assign_data['pdt_code']; ?></b></td>
						        		<td><b><?php echo $fetch_assign_data['serialno']; ?></td>
						  				<td><b><?php echo $fetch_assign_data['qty']; ?></td>
						          		<td><b><?php echo $fetch_assign_data['alloation_date']; ?></td>
						          		<td><b><?php echo $fetch_assign_data['remarks']; ?></td> 
						          		<td><b><?php echo "<b>".$fetch_assign_data['allocated_by_id']."</b><br>".$fetch_assign_data['allocated_by']; ?></td>  -->
										<!-- <th style="text-align: center;"><b>Assign By</b></th> -->
						  				<!-- <td  style='text-align: right;'>
						  					<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
						  					<button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button>
						  				</td> -->
						  			<!-- </tr> -->

						          
								<?php  
								// }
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
<!-- </div><button onclick="Alert.show('This is just a test...')">Custom Alert</button> -->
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
// $('#bootstrap-table > tbody:last-child').html(response);
		
    	var allocto = "to_staff";
    	var pdttype = "regular";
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
		$("#extpdtbrand").select2({
				  // data: country
		});

		$("#extpdt").select2({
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
		$("#extpdt").next(".select2").find(".select2-selection").focus(function() {
		    $("#extpdt").select2("open");
		});
		$("#extpdtbrand").next(".select2").find(".select2-selection").focus(function() {
		    $("#extpdtbrand").select2("open");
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

		$('#company').select2({
		    disabled: true
		});
        $('#location').select2({
		    disabled: true
		});
        $('#dept1').select2({
		    disabled: true
		});	

		$('input:radio[name="type"]').change(function(){
			// alert($(this).val());
		    if($(this).val() == 'to_staff'){
		       allocto = "to_staff";
		       $("#staffinfodiv").show();
		       $("#dept1").prop('disabled', true);
		       $("#company").prop('disabled', true);
		       $("#building").prop('disabled', false);
		       $("#location").prop('disabled', true);
		       // $('#company').select2('disable');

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
		$('input:radio[name="pdttype"]').change(function(){
			// alert($(this).val());
		    if($(this).val() == 'external'){
		       pdttype = "external";
		       $("#extpdtinfo").show();
		       $("#regpdtinfo").hide();
		       laodcategory();
		       loadBrand();
		       // $("#dept1").prop('disabled', true);
		       // $("#company").prop('disabled', true);
		       // $("#building").prop('disabled', true);

		    }
		    else{
		    	pdttype = "regular";
		    	$("#extpdtinfo").hide();
		    	$("#regpdtinfo").show();
		    	// $("#dept1").prop('disabled', false);
		    	// $("#company").prop('disabled', false);
		    	// $("#building").prop('disabled', false);
		    	// $("#location").prop('disabled', false);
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
        // location.reload();
		location.href = "./home.php?token=QXNzaWduVQ==";

    }
    this.hide = function () {
        document.getElementById('dialog-box').style.display = "none";
        document.getElementById('dialog-overlay').style.display = "none";
    }
}

var Alert = new CustomAlert();


</script>
    
<script src="../assets/newjs/jquery-2.1.1.min" type="text/javascript"></script>
<script type="text/javascript">
/// On page start
	$(window).load(function() {
        // loadData();
        $("#staff_id").focus().select();
        laodlocation();
        // loadbuilding();
        loadcompany();
        loaddept();
         // loadpdtcode();
        // loadstaff();
        $("#hidnidname").css("display", "none");
        $("#extpdtinfo").hide();
	});

	$("#txtsearch").keyup(function (event) {
 			
		if(event.keyCode == 13){
			loadsrcData($("#txtsearch").val().trim());
	  	}
	});

	function loadsrcData(srctext){
		var adminid=$("#loginid").val().trim();

		var token="srcview";
        var queryString = 'token='+token+'&from=entry&adminid='+adminid+'&srcvalue='+srctext;
		// console.log("../Models/product_assign_model.php?"+queryString);
		$("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
        // $("#bootstrap-table #target-content").load();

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
	// alert(value);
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
			$("#selectbuild").text(value);
            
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
             $('#building').html(response);
             //$("#location").select2().val(response.trim()).trigger("change");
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
	// show category on select option
	function laodcategory(){
		var token="showECategory";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/extpdt_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
            	// alert(response);
                // $("#datatable").html(response);
                $('#extpdt').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
	// show category on select option
	function loadBrand(){
		var token="showBrand";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/extpdt_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
                // $("#datatable").html(response);
                $('#extpdtbrand').html(response);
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

 //                $('#bootstrap-table > tbody:last-child').html(response);
 //                // $('#bootstrap-table > tbody td').eq(8).hide();
 //                $('#bootstrap-table > tbody td:nth-child(10)').hide();
 //                // $('bootstrap-table> tbody td:nth-child(8),th:nth-child(8)').hide();
 //                var count = $('#bootstrap-table tr').length-1;
 //                $("#rowcount").text(count);

 //            },
 //            error:function (xhr, ajaxOptions, thrownError){

 //            }
 //          });
	// }





/// Data EDIT Delete



   $(document).ready(function(){
        $("#submit").click(function(){
        	savedata();
        });
        $("#addtolist").click(function(){
        	addToList($("#pdtidserial").val().trim(),false);
        });
        $("#extaddtolist").click(function(){
        	var extCatId = $("#extpdt option").filter(":selected").val().trim();
			var extCatName = $("#extpdt option").filter(":selected").text().trim();
			var extbrandId = $("#extpdtbrand option").filter(":selected").val().trim();
			var extbrandName = $("#extpdtbrand option").filter(":selected").text().trim();
			var extmodel=$("#txtmodel").val().trim();
	        var extspec=$("#txtspec").val().trim();
	        var ext_qty=$("#extqty").val().trim();
	

        	extAddTolist(extCatId,extCatName,extbrandId,extbrandName,extmodel,extspec,ext_qty);
        });
        $("#getstaff").click(function(){
        	getstafff($("#staff_id").val().trim());
        });
        $("#update").click(function(){
        	updatedata();
        });
  //  		$("#staff_id").focusout(function(){
  //  			// alert(2);
		//     staffinfo($(this).val().trim());
		// });
		// $("#pdtidserial").focusout(function(){
		//     pdtinfo($(this).val().trim());
		// });
   });
  
 
/// Save Method
 function savedata(){

 		var listedPDT = [];
		// function now expects an id string passed
		$('#shortlistPDT tbody tr').each(function() {
			var $this = $(this);
			var idslno = $this.find('#idslno').text();
			var idslno_break = idslno.split("#");
			var cateBrand = $this.find('#cateBrand').text();
			var model = $this.find('#model').text();
			var warrenty = $this.find('#warrenty').text();
			var spec = $this.find('#spec').text();
			var quantity = parseInt($this.find('#quantity').text());
			// alert("asd"+idslno_break[0]);
			listedPDT.push({
			  'pdtcode' : idslno_break[0],
			  'qty' : quantity
			  
			});
		});
		var listedPDTJson = JSON.stringify(listedPDT);
		// console.log(JSON.stringify(listedPDT));


		$(".bubbles-wrapper").css("display", "inline");
		var check = $("input[name='type']:checked").val();
		// alert(check);		
		if(check == "to_staff"){
			var staffid=$("#staff_id").val().trim();
	        var staffname=$("#name").val().trim();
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

	        dept_id = $("#selectdept").text().trim();
	        company_id = $("#selectcom").text().trim();
	        building_id = $("#selectbuild").text().trim();
	        loc_id = $("#selectloc").text().trim();


	        if(staffid.length == 0 || staffid=="" || staffname.length == 0 || staffname==""){
	        	// demo.showNotification('top','center','Please Enter Staff ID','4');
	        	$("#saveDataMsg").html("<br><font size='4' color='red'><b>Please Enter Staff ID</b></font>");

	        	$("#saveDataMsgDiv").effect( "shake", 
          						{times:2}, 500 );

	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#staff_id").focus().select();
	        } 
	        else if(JSON.stringify(listedPDT)=="[]"){
        		// demo.showNotification('top','center','','4');

        		$("#saveDataMsg").append("<br><font size='4' color='red'><b>Please Listed at Least One Product</b></font>");

	        	$("#saveDataMsgDiv").effect( "shake", 
          						{times:2}, 500 );
        		$(".bubbles-wrapper").css("display", "none");
        	}
        	// else if(building_id=="null"){
        	// 	demo.showNotification('top','center','Please Select Valid Builing','4');
        	// 	$("#building").focus().select();
        	// 	$(".bubbles-wrapper").css("display", "none");
        	// }
	        else{

	        	// console.log(listedPDTJson);
      			var queryString = 'alloc_to='+check+'&staffid='+staffid+'&deptid='+ dept_id+'&dept='+ departmentt+'&companyid='+ company_id+'&company='+ company+'&buildingid='+ building_id+'&building='+ building+'&locationid='+ loc_id+'&location='+ loc_name+'&pdt_code_qty='+ listedPDTJson+'&remarks='+ remarks+'&allocated_by='+ allocated_by+'&allocated_by_id='+ allocated_by_id+'&token='+ token;
		        // alert(queryString);
		        $("#hidnidname").css("display", "none");
				jQuery.ajax({
					url: "../Models/product_assign_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		    //             alert(response);
						console.log(response);
		                if (response.trim() == "true") {
							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
							// demo.showNotification('top','center','Product Successfully Assigned to '+staffname+' <'+staffid+'>','2');
							// loadData();
							// alert('Product Successfully Assigned to '+staffname+' <'+staffid+'>');
							$("#assignEntry").hide();
							Alert.show('Product Successfully Assigned to <b>'+staffname+' <'+staffid+'></b>');
							// location.reload();
							// $("#name").val("");
							// $("#contactno").val("");
							// $("#staff_id").val("");
							// $("#qty").val("");
							// $("#pdtidserial").val("");
							// $("#remarks").val("");
							// // $('#location option[value=null]').attr('selected', true);
							// $("#location").select2().val("null").trigger("change");
							// $("#dept1").select2().val("null").trigger("change");
							// $("#company").select2().val("null").trigger("change");
							// $("#building").select2().val("null").trigger("change");

							// $("#availableqty").text("");
			    //             $("#showpdtid").text("");
			    //             $("#showpdtsl").text("");
			    //             $("#showpdtcat").text("");
			    //             $("#showpdtbrand").text("");
			    //             $("#showpdtmodel").text("");
			    //             $("#showpdtwarreanty").text("");
			    //             $("#showpdtremarks").text("");

					  //       $("#shortlistPDT > tbody").empty();


		                }else{
		                	
							demo.showNotification('top','center','This Product Could not Assign!! Please Try Again. <br> Please Check is this Product Assign Already or Not.','4');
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
		}	
		else if(check == "to_department"){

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

	        if(dept_id == "null"){
	        	demo.showNotification('top','center','Please Enter Valid Department','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#dept1").focus().select();
	        } 
	        else if(company_id == "null"){
	        	demo.showNotification('top','center','Please Enter Valid Comapny','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#company").focus().select();
	        } 
	        else if(loc_id == "null"){
	        	demo.showNotification('top','center','Please Enter Valid Location','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#location").focus().select();
	        } 
	        // else if(building_id == "null"){
	        // 	demo.showNotification('top','center','Please Enter Valid Building','4');
	        // 	$(".bubbles-wrapper").css("display", "none");
	        // 	$("#building").focus().select();
	        // } 
	        else if(JSON.stringify(listedPDT)=="[]"){
        		demo.showNotification('top','center','Please Listed at Least One Product','4');
        		$(".bubbles-wrapper").css("display", "none");
        	}
	        
	        else{
	        	
	        	insterFunc(check,staffid,dept_id,departmentt,company_id,company,building_id,building,loc_id,loc_name,listedPDTJson,remarks,allocated_by,allocated_by_id,token);
	        }
		}

		        
   }
   function insterFunc(check,staffid,dept_id,departmentt,company_id,company,building_id,building,loc_id,loc_name,listedPDTJson,remarks,allocated_by,allocated_by_id,token){
   		// var queryString = 'alloc_to='+check+'&staffid='+staffid+'&deptid='+ dept_id+'&dept='+ departmentt+'&companyid='+ company_id+'&company='+ company+'&buildingid='+ building_id+'&building='+ building+'&locationid='+ loc_id+'&location='+ loc_name+'&pdt_code_qty='+ listedPDTJson+'&remarks='+ remarks+'&allocated_by='+ allocated_by+'&allocated_by_id='+ allocated_by_id+'&token='+ token;

		var queryString = 'alloc_to='+check+'&staffid='+staffid+'&deptid='+ dept_id+'&dept='+ departmentt+'&companyid='+ company_id+'&company='+ company+'&buildingid='+ building_id+'&building='+ building+'&locationid='+ loc_id+'&location='+ loc_name+'&pdt_code_qty='+ listedPDTJson+'&qty='+ qty+'&remarks='+ remarks+'&allocated_by='+ allocated_by+'&allocated_by_id='+ allocated_by_id+'&token='+ token;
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
					demo.showNotification('top','center','Product Successfully Assigned to '+departmentt+' <'+company+'>','2');
					// alert(response);
					
					loadData();
					var obj = $.parseJSON(listedPDTJson);

					$.each(obj, function() {

				       console.log(this['pdtcode']);
				       getassigninfo(this['pdtcode'],check);	
				  	});

					

					$("#messagediv").css("display", "inline");
					$("#messageshow").html("<font> </font>");

					// $("#name").val("");
					// $("#contactno").val("");
					// $("#staff_id").val("");
					// $("#qty").val("");
					// $("#pdtidserial").val("");
					// $("#remarks").val("");
					// // $('#location option[value=null]').attr('selected', true);
					// $("#location").select2().val("null").trigger("change");
					// $("#dept1").select2().val("null").trigger("change");
					// $("#company").select2().val("null").trigger("change");
					// $("#building").select2().val("null").trigger("change");

					// $("#availableqty").text("");
	    //             $("#showpdtid").text("");
	    //             $("#showpdtsl").text("");
	    //             $("#showpdtcat").text("");
	    //             $("#showpdtbrand").text("");
	    //             $("#showpdtmodel").text("");
	    //             $("#showpdtwarreanty").text("");
	    //             $("#showpdtremarks").text("");

	    //             $("#shortlistPDT > tbody").empty();
			        // $("#bootstrap-table1 > tbody").empty();

                }else{
                	
					demo.showNotification('top','center','This Product Could not Assign!! Please Try Again. <br> Please Check is this Product Assign Already or Not.','4');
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
            	Alert.show("<font size='4' color='red'> Your Accessable Common Staff User ID is: <b>"+response.trim()+"</b> <br>and Password is: <b><i>12345</i></b> </font><br><br> *Please share this credantial with responsible person.")
				// location.reload();
				// $("#messageshow").html("<font size='4' color='red'> Your Accessable Common Staff User ID is: <b>"+response.trim()+"</b> <br>and Password is: <b><i>12345</i></b> </font><br><br> *Please share this credantial with responsible person.");

               	$(".bubbles-wrapper").css("display", "none");

            },
            error:function (xhr, ajaxOptions, thrownError){

                demo.showNotification('top','center','<i>There is an error !! Please Try Again</i>','4');
                $(".bubbles-wrapper").css("display", "none");
            }
  		});

   }

//// Add Product to List
	rowCount = 0;
	function addToList(pdtid,ext){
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
            	console.log(response);
            	if(!ext){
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
            	
            	$("#shortlistPDT").each(function () {
            		rowCount ++;
            		var quantity = 0;
            		// console.log(pdtinfo[1]);
            		var specObj = JSON.parse(pdtinfo[7]);
            		
					var specvalue = "";
			        for (var i = 0; i < specObj.length; i++) {
			            specvalue+= "<b>"+specObj[i]['item']+" :</b> "+specObj[i]['value']+"<br>";
			            
			        }
			        if(ext) 
			        	quantity = $("#extqty").val();
			        else
			        	quantity = $("#qty").val();

	            	 var tds = '<tr id="rowCount'+rowCount+	'">';
			         tds+= '<td id="idslno"><b>';
			         tds+= pdtinfo[0]+'</b>#<br>'+pdtinfo[1];
			         tds+= '</td>';
			         tds+= '<td id="cateBrand">';
			         tds+= pdtinfo[2]+"<br>#"+pdtinfo[3];
			         tds+= '</td>';
			         tds+= '<td id="model">';
			         tds+= pdtinfo[4];
			         tds+= '</td>';
			         tds+= '<td id="warrenty">';
			         tds+= pdtinfo[5];
			         tds+= '</td>';
			         tds+= '<td id="spec">';
			         tds+= specvalue;
			         tds+= '</td>';
			         tds+= '<td id="quantity" align="center" style="color:red"><b>';
			         tds+= quantity;
			         tds+= '</b></td>';
			         tds+= '<td><a href="javascript:void(0);" id="remove" onclick="removeRow('+rowCount+');"><i class="fa fa-trash" style="font-size:22px;"></i></a></td>';

			  //   $("#alltimeid").val(pdtinfo[0]);
	    //             $("#availableqty").text(pdtinfo[8]);
	    //             $("#showpdtid").text(pdtinfo[0]);
	    //             $("#showpdtsl").text(pdtinfo[1]);
	    //             $("#showpdtcat").text(pdtinfo[2]);
	    //             $("#showpdtbrand").text(pdtinfo[3]);
	    //             $("#showpdtmodel").text(pdtinfo[4]);
	    //             $("#showpdtwarreanty").text(pdtinfo[5]);
	    //             $("#showpdtremarks").text(pdtinfo[6]);
	                
			         tds += '</tr>';
			         
		          
		        	if ($('tbody', this).length > 0) {
				             $('tbody', this).append(tds);
				         } else {
				             $(this).append(tds);

				         }
					$("#pdtidserial").val("");
					$("#qty").val("");

					$("#extpdt").select2().val("null").trigger("change");
					$("#extpdtbrand").select2().val("null").trigger("change");
					var extmodel=$("#txtmodel").val("");
			        var extspec=$("#txtspec").val("");
			        var ext_qty=$("#extqty").val("");

					getrows();
					// $('div').text().replace(/By:/g, '');
					var strNewString = $('#saveDataMsg').html().replace(/\Please Listed at Least One Product/g,'');

					$("#saveDataMsg").html(strNewString);
		        });
            },
            error:function (xhr, ajaxOptions, thrownError){
            	alert(thrownError);
            }
        });

	} 


	function extAddTolist(extCatId,extCatName,extbrandId,extbrandName,extmodel,extspec,ext_qty){
		// var id = pdtid;
		var token="insert";
		var userid=$("#loginid").val().trim();

        // var queryString = 'id='+id+'&token='+token;
        var queryString = 'category='+extCatId+'&brand='+ extbrandId+'&modelno='+ extmodel+'&spec='+extspec+'&qty='+ext_qty+'&user=Default&userid='+ userid+'&token='+ token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/extpdt_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
            	if(response.trim() != "false"){
            		addToList(response.trim(),true);
            		

            	}else{

            	}
            	
            	
            },
            error:function (xhr, ajaxOptions, thrownError){
            	alert(thrownError);
            }
        });
	}


	function removeDuplicate(){
	var seen = {};
	$('#shortlistPDT tbody tr').each(function() {
	    var txt = $(this).text();
	    if (seen[txt])
	        $(this).remove();
	    else
	        seen[txt] = true;
	});
}
 function getrows(){
 	var count = $('#shortlistPDT tr').length-1;
 	$("#rows").text(count);
 	removeDuplicate();
 	$("#pdtidserial").focus().select();
 }

function removeRow(removeNum) {
	// alert(2);
	 var x = confirm("Are you sure you want to delete ?");
	 if(x){
	 	jQuery('#rowCount'+removeNum).remove();
	 }
	getrows();
}
// /// Update Method
//   function updatedata(){
//    		$(".bubbles-wrapper").css("display", "inline");

// 		var staffid=$("#staff_id").val().trim();
//         var staffname=$("#name").val().trim();
//         var designation=$("#designation").val().trim();
//         var contact1=$("#contact1").val().trim();
//         var contact2=$("#contact2").val().trim();
//         var email=$("#email").val().trim();
//         var company=$("#company").val().trim();	

//         var status=0;

//         var loc_id = $("#location option").filter(":selected").val().trim();
// 		var loc_name = $("#location option").filter(":selected").text().trim();
// 		var dept_id = $("#dept option").filter(":selected").val().trim();
// 		var dept_name = $("#dept option").filter(":selected").text().trim();

//         var user="Default";
//         var userid="0";
//         var token="update";

//         if($("#is_active").is(':checked')){
// 		     status = '1';
// 		} else {
// 		     status = '0';
// 		}


// 		if(loc_id == "null"){
// 			demo.showNotification('top','center','Please Select Valid Location','4');
//         	$(".bubbles-wrapper").css("display", "none");
//         	$("#location").focus();
// 		}
// 		else if(dept_id == "null"){
// 			demo.showNotification('top','center','Please Select Valid Department','4');
//         	$(".bubbles-wrapper").css("display", "none");
//         	$("#dept").focus().select();
// 		}
// 		else{

			
				
// 			if(staffid.length == 0 || staffid==""){
// 	        	demo.showNotification('top','center','Please Enter Staff ID','4');
// 	        	$(".bubbles-wrapper").css("display", "none");
// 	        	$("#name").focus().select();
// 	        } 
// 	        else if(staffname.length == 0 || staffname==""){
// 	        	demo.showNotification('top','center','Please Enter Staff Name','4');
// 	        	$(".bubbles-wrapper").css("display", "none");
// 	        	$("#uname").focus().select();
// 	        }
// 	        else if(contact1.length == 0 || contact1==""){
// 	        	demo.showNotification('top','center','Please Enter Contact No #1','4');
// 	        	$(".bubbles-wrapper").css("display", "none");
// 	        	$("#contact1").focus().select();
// 	        }
//         	else{
        	
//         		var queryString = 'id='+staffid+'&fullname='+ staffname+'&contact1='+ contact1+'&contact2='+ contact2+'&email='+ email+'&desg='+ designation+'&company='+ company+'&location='+ loc_id+'&dept='+ dept_id+'&status='+ status+'&user='+ user+'&userid='+ userid+'&token='+ token;
// 		        // alert(queryString);
// 		        $("#hidnidname").css("display", "none");
// 				jQuery.ajax({
// 					url: "../Models/staff_model.php",
// 					data:queryString,
// 					type: "POST",
// 		            success:function(response){
// 		            	// alert(response)
// 		                if (response.trim() == "true") {
// 							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
// 							demo.showNotification('top','center','Staff Updated Successfully','2');
// 							loadData();
// 				            $("#editfname").text("Full Name");
// 				            $("#editdesg").text("Designation");
// 				            $("#editcontact1").text("Contact No #1");
// 				            $("#editcontact2").text("Contact No #2");
// 				            $("#editemail").text("Email");
// 				            $("#editcom").text("Company");


// 	         				$("#staff_id").prop('disabled', false);
// 							$("#staff_id").val("");
// 							$("#designation").val("");
// 							$("#company").val("");
// 							$("#name").val("");
// 							$("#contact1").val("");
// 							$("#email").val("");
// 							$("#contact2").val("");
// 							$('#is_active').prop('checked', true);
// 							// $('#location option[value=null]').attr('selected', true);
// 							$("#location").select2().val("null").trigger("change");
// 							// $('#dept option[value=null]').attr('selected', true);

// 							$("#dept").select2().val("null").trigger("change");

// 	         				$(".label-floating").addClass("is-empty");
		                	
// 		                }else{
// 		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
// 							demo.showNotification('top','center','Staff Updated Unsccessfully','4');
// 							$("#name").focus().select();
// 		                }

// 		               	$(".bubbles-wrapper").css("display", "none");

// 		            },
// 		            error:function (xhr, ajaxOptions, thrownError){
// 		                // $("#FormSubmit").show(); //show submit button
// 		                // $("#LoadingImage").hide(); //hide loading image
// 		                // alert(thrownError);
// 		                // $("#outputMessage").html("<font color='red' size='2'><i>There is an error !! Please Try Again</i></font>");
// 		                demo.showNotification('top','center','<i>There is an error !! Please Try Again</i>','4');
// 		                $(".bubbles-wrapper").css("display", "none");
// 		            }
// 	      		});
// 			}
// 		}
			
//    }
   /// Data EDIT Delete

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

$("#pdtidserial").keydown(function (event) {
 			
	if( event.keyCode == 9 ) {

        // $("#pdt_id_list").focus();
  		$("#qty").prop('disabled', true);
  		showProduct();
  		// return false;
        // $("#pdt_id_list").focus().select();
        
    }

});

 $("#pdtidserial").keyup(function (event) {
 			
	if(event.keyCode == 13){
		showProduct();
  	}

});
// input1.addEventListener('keyup', show1);

$("#pdt_id_list").keyup(function (event) {
 			
	if(event.keyCode == 13){
		setVal1($("#pdt_id_list").val().trim());
  	}

});
$("#pdt_id_list").click(function (event) {
 			
	// if(event.keyCode == 13){
		setVal1($("#pdt_id_list").val().trim());
  	// }
});
// optionsVal1.onclick = function () {

//     setVal1(this);
// };


//shows the list
function showProduct() {
	$("#pdt_id_list").css("display","inline");
	var data = $("#pdtidserial").val().trim();
	if(data == ""){

	}else{
		var token="showpdtcode";
	    var queryString = 'data='+data+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
	        success:function(response){
	            // $("#datatable").html(response);

	            $("#msgwarning").css("display","none");
	            // $('#allpdtcode').val(response);
	    		var arr1 = JSON.parse(response);
				// alert(arr[1]);
			    var dropdown1 = document.getElementById('dropdown1');
			    dropdown1.style.display = 'none';

			    optionsVal1.options.length = 0;

			    if (arr1.length > 0) {
			    	// $("#msgwarning").css("display","none");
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
			           $("#pdt_id_list option:first").attr('selected','selected');
			        }
			        
			    }
			    else{
	            	$("#pdt_id_list").css("display","none");
	            	$("#msgwarning").css("display","inline");
	            	
	            }
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
      });
	}
	
	
}

function addValue1(text, val) {
    var createOptions1 = document.createElement('option');
    optionsVal1.appendChild(createOptions1);
    createOptions1.text = text;
    createOptions1.value = val;
}

//Settin the value in the box by firing the click event
function setVal1(selectedVal) {
    input1.value = selectedVal;
    document.getElementById('dropdown1').style.display = 'none';
    pdtinfo(input1.value);
    $(".label-floating").removeClass("is-empty");
    $("#pdt_id_list").css("display","none");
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



$("#staff_id").keydown(function (event) {
 			
	if( event.keyCode == 9 ) {

  		showStaff();
        
    }

});

// input1.addEventListener('keyup', show1);

$("#staff_id_list").keyup(function (event) {
 			
	if(event.keyCode == 13){
		setVal($("#staff_id_list").val().trim());
  	}

});
$("#staff_id_list").click(function (event) {
 			
	// if(event.keyCode == 13){
		setVal($("#staff_id_list").val().trim());
  	// }
});

// optionsVal.onclick = function () {

//     setVal(this);
// };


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
		                addValue(arr[i], arr[i]);
		            	$("#getstaff").css("display","none");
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
		       $("#staff_id_list option:first").attr('selected','selected');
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
    input.value = selectedVal;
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
            	// console.log(response);
            		// alert(name loc);
            		if(response.trim() == "nouser"){
	            		// alert(1);
	            		demo.showNotification('top','center','<i>No User Found</i>','4');
	            	}else{

	            		loaddept();
				        loadcompany();
				        loadbuilding();
	            		laodlocation();
	            		var nameloc = response.trim().split(";");
	            		// alert(nameloc);
	            		staffinfo(id);
		                // $("#name").val(nameloc[0]);
		                // $("#contactno").val(nameloc[1]);
		                // $("#dept1").select2().val(nameloc[3]).trigger("change");
		                // $("#company").select2().val(nameloc[2]).trigger("change");
		                // $("#building").select2().val(nameloc[4]).trigger("change");
		                // $("#location").select2().val(nameloc[5]).trigger("change");
	                	// $("#location").val(nameloc[1]).attr("selected","selected");
	            	}
            	
                // $("#location").val(nameloc[1]).attr("selected","selected");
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
            	// alert(nameloc);tamjit
                $("#name").val(nameloc[0]);
                $("#contactno").val(nameloc[1]);

                $("#selectloc").text(nameloc[5]);
                $("#selectdept").text(nameloc[3]);
                $("#selectcom").text(nameloc[2]);

                $("#dept1").select2().val(nameloc[3]).trigger("change");
                $("#company").select2().val(nameloc[2]).trigger("change");
                $("#location").select2().val(nameloc[5]).trigger("change");
               // $("#building").select2().val(nameloc[4]).trigger("change");
                loadBuildbuLoc(nameloc[4].trim());
                $("#getstaff").css("display","none");
                // alert(nameloc[4]);
                // $("#building").select2().val(nameloc[4]).trigger("change");
                // $("#location").val(nameloc[1]).attr("selected","selected");
                // $("#saveDataMsgDiv").fadeOut(300);
				var strNewString = $('#saveDataMsg').html().replace(/\Please Enter Staff ID/g,'');

	        	$("#saveDataMsg").html(strNewString);
	        	
            },
            error:function (xhr, ajaxOptions, thrownError){
            	alert(thrownError);
            }
          });
	}   
 
/// fetch Product Info
	
	function pdtinfo(pdtid){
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
            	console.log(response);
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
            	
            },
            error:function (xhr, ajaxOptions, thrownError){
            	alert(thrownError);
            }
        });

	} 
</script>

<script type="text/javascript">

    // Get the modal
    var assignModal = document.getElementById('assignEntry');
    $("#assignEntry").fadeIn(300);
	assignModal.style.display = "block";

    var openAssignModal = document.getElementById("opnAssignModal");

    // Get the <span> element that closes the modal
    var closeAssignModal = document.getElementById("closeAssignEntry");

    // When the user clicks the button, open the modal 
    openAssignModal.onclick = function() {
    	$("#assignEntry").fadeIn(300);

        assignModal.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    closeAssignModal.onclick = function() {
		location.href = "./home.php?token=QXNzaWduVQ==";
        assignModal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == assignModal) {
            assignModal.style.display = "none";
        }
    }
</script>


</body>
</html>

</html>
<?php
}
?>