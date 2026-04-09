<?php
if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );
	$user_cntrl = new useraction_controller();
	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);


	$constants = new constants();
	$constants->setTitle( "Product Assign Entry" );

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


</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-autocomplete/1.0.7/jquery.auto-complete.css" />
<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user'] ?>">

<div class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-6">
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
								<div class="col-md-4">
									<input type="hidden"  name="alltimeid" id="alltimeid">
									<input id="pdtidserial" name="pdtidserial" type="text" autocomplete="off" class="form-control" placeholder="Enter Product ID or Serial" />
									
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
										<label class="control-label" id="editcontact2">Assign Quantity</label>
										<input type="number" min="1" disabled="disabled"  id="qty" name="qty" class="form-control" >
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
									  	<select name="building" id="building" class="form-control" disabled="disabled">
									  		<option value="null">Select Building</option>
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
								if($is_create){

							?>
								<button type="submit" id="submit" class="btn btn-primary pull-right" style="margin-left:5px; background-color: green;">
									<font size='2'><b><i class="fa fa-plus"></i> ADD</b>
									</font>
								</button>
							<?php
								}
							?>
							<!-- <button type="submit" id="update" disabled="true" class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
									<font size='2'><b><i class="fa fa-edit"></i> UPDATE</b>
									</font>
								</button> -->
							

							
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
										<span id="showpdtid" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
								<div class="col-md-7">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Product Serial: </label>&nbsp;
										<span id="showpdtsl" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
									
							</div>
							<div class="row">
								<div class="col-md-5">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Category: </label>&nbsp;
										<span id="showpdtcat" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
								<div class="col-md-7">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Brand: </label>&nbsp;
										<span id="showpdtbrand" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
									
							</div>
							<div class="row">
								<div class="col-md-5">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Model: </label>&nbsp;
										<span id="showpdtmodel" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
								<div class="col-md-7">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Warranty: </label>&nbsp;
										<span id="showpdtwarreanty" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
								</div>
									
							</div>
							<div class="row">
								<div class="col-md-7">
										<label class="control-label" style="font-size: 14px; color: #1d1d1d">Remarks: </label>&nbsp;
										<span id="showpdtremarks" style="font-weight: bold; color: #402EF8; font-size: 14px;"></span>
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
			</div></div>
			<div class="row">
			<div class="col-md-2">
			</div>

			<?php
				if($is_read){

			?>
			<div class="col-md-12">
				<div class="card">
					<div class="card-header" data-background-color="red">
					  <h4 class="title"><strong>Product Assign Data</strong></h4>
					  <p class="category"><span id="rowcount"></span> Assigned Product Found</p>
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
					   <div class="box clearfix" style="margin-top: 2%">
					   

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
									<th style="text-align: center;"><b>Quantity</th>
									<th style="text-align: center;"><b>Date</b></th>
									<th style="text-align: center;"><b>Remarks</b></th>
									<th style="text-align: center;"><b>Assign By</b></th>
									<!-- <th style="text-align: center;"><b>Action</b></th> -->
								</tr>
							</thead>
							<tbody>
								
							</tbody>
						</table>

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
<script>
	
    $(document).ready( function () {
// $('#bootstrap-table > tbody:last-child').html(response);

    	var allocto = "to_staff";
        $('#bootstrap-table').bdt({
            
            showEntriesPerPageField: 1,
			showSearchForm: 1
			
        });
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

		$("#building").on("select2:select", function (e) { 
			loadlocbybuilding();
		});

		$('input:radio[name="type"]').change(function(){
			// alert($(this).val());
		    if($(this).val() == 'to_staff'){
		       allocto = "to_staff";
		       $("#staffinfodiv").show();
		       $("#dept1").prop('disabled', true);
		       $("#company").prop('disabled', true);
		       $("#building").prop('disabled', true);

		    }
		    else{
		    	allocto = "to_department";
		    	$("#staffinfodiv").hide();
		    	$("#dept1").prop('disabled', false);
		    	$("#company").prop('disabled', false);
		    	$("#building").prop('disabled', false);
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

    
<script src="../assets/newjs/jquery-2.1.1.min" type="text/javascript"></script>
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

	function loadData(){
		var adminid = $("#loginid").val().trim();
		// alert(adminid);
		var token="view";
        var queryString = 'token='+token+'&adminid='+adminid;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);

                $('#bootstrap-table > tbody:last-child').html(response);
                // $('#bootstrap-table > tbody td').eq(8).hide();
                $('#bootstrap-table > tbody td:nth-child(10)').hide();
                // $('bootstrap-table> tbody td:nth-child(8),th:nth-child(8)').hide();
                var count = $('#bootstrap-table tr').length-1;
                $("#rowcount").text(count);

            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}





/// Data EDIT Delete



   $(document).ready(function(){
        $("#submit").click(function(){
        	savedata();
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
		$(".bubbles-wrapper").css("display", "inline");
		var check = $("input[name='type']:checked").val();
		// alert(check);		
		if(check == "to_staff"){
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
	        //var allocated_by_id="0";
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

      			var queryString = 'alloc_to='+check+'&staffid='+staffid+'&deptid='+ dept_id+'&dept='+ departmentt+'&companyid='+ company_id+'&company='+ company+'&buildingid='+ building_id+'&building='+ building+'&locationid='+ loc_id+'&location='+ loc_name+'&pdt_code='+ pdt_code+'&qty='+ qty+'&remarks='+ remarks+'&allocated_by='+ allocated_by+'&allocated_by_id='+ allocated_by_id+'&token='+ token;
		        // alert(queryString);
		        $("#hidnidname").css("display", "none");
				jQuery.ajax({
					url: "../Models/product_assign_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                // alert(response);
						
		                if (response.trim() == "true") {
							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
							demo.showNotification('top','center','This Product <'+pdt_code+'> Successfully Assigned to '+staffname+' <'+staffid+'>','2');
							loadData();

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
			                $("#showpdtid").text("");
			                $("#showpdtsl").text("");
			                $("#showpdtcat").text("");
			                $("#showpdtbrand").text("");
			                $("#showpdtmodel").text("");
			                $("#showpdtwarreanty").text("");
			                $("#showpdtremarks").text("");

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
//	        var allocated_by_id="0";
			var allocated_by_id=$("#loginid").val().trim();
	        var token="insert";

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
	        	
	        	insterFunc(check,staffid,dept_id,departmentt,company_id,company,building_id,building,loc_id,loc_name,pdt_code,qty,remarks,allocated_by,allocated_by_id,token);
	        }
		}

		        
   }
   function insterFunc(check,staffid,dept_id,departmentt,company_id,company,building_id,building,loc_id,loc_name,pdt_code,qty,remarks,allocated_by,allocated_by_id,token){

		var queryString = 'alloc_to='+check+'&staffid='+staffid+'&deptid='+ dept_id+'&dept='+ departmentt+'&companyid='+ company_id+'&company='+ company+'&buildingid='+ building_id+'&building='+ building+'&locationid='+ loc_id+'&location='+ loc_name+'&pdt_code='+ pdt_code+'&qty='+ qty+'&remarks='+ remarks+'&allocated_by='+ allocated_by+'&allocated_by_id='+ allocated_by_id+'&token='+ token;
        // alert(queryString);
        $("#hidnidname").css("display", "none");
		jQuery.ajax({
			url: "../Models/product_assign_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
               
				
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
	                $("#showpdtid").text("");
	                $("#showpdtsl").text("");
	                $("#showpdtcat").text("");
	                $("#showpdtbrand").text("");
	                $("#showpdtmodel").text("");
	                $("#showpdtwarreanty").text("");
	                $("#showpdtremarks").text("");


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

				$("#messageshow").html("<font size='4' color='red'> Your Accessable Common Staff User ID is:<b>"+response.trim()+" </b><br>and Password is: <b><i>12345</i></b> </font><br><br> *Please dont share your password with anyone.");

               	$(".bubbles-wrapper").css("display", "none");

            },
            error:function (xhr, ajaxOptions, thrownError){

                demo.showNotification('top','center','<i>There is an error !! Please Try Again</i>','4');
                $(".bubbles-wrapper").css("display", "none");
            }
  		});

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

input1.addEventListener('keyup', show1);
optionsVal1.onclick = function () {

    setVal1(this);
};


//shows the list
function show1() {
	$("#pdt_id_list").css("display","inline");
	loadpdtcode(input1.value);
	var value1 = $("#allpdtcode").val();
	var arr1 = JSON.parse(value1);
	// alert(arr[1]);
    var dropdown1 = document.getElementById('dropdown1');
    dropdown1.style.display = 'none';

    optionsVal1.options.length = 0;

    if (input1.value) {
        dropdown1.style.display = 'block';
        optionsVal1.size = 5;
        var pdtid = input1.value;

        for (var i = 0; i < arr1.length; i++) {
            if (arr1[i].includes(pdtid)) {
                addValue1(arr1[i], arr1[i]);

            }else{
            	$("#staff_id_list").css("display","none");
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
        }
        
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
    input1.value = selectedVal.value;
    document.getElementById('dropdown1').style.display = 'none';
    pdtinfo(input1.value);
    $(".label-floating").removeClass("is-empty");
}
</script>

<!---   Staff ID AutoComplete -->
<script type="text/javascript">

	
var input = document.getElementById('staff_id');
var optionsVal = document.getElementById('staff_id_list');


input.addEventListener('keyup', show);
optionsVal.onclick = function () {

    setVal(this);
};


//shows the list
function show() {
	$("#staff_id_list").css("display","inline");
	loadstaff(input.value);
	var value = $("#allstaffid").val();
	var arr = new Array();
	arr = JSON.parse(value);
	// alert(arr);
    var dropdown = document.getElementById('dropdown');
    dropdown.style.display = 'none';

    optionsVal.options.length = 0;

    if (input.value) {
        dropdown.style.display = 'block';
        optionsVal.size = 5;
        var textCountry = input.value;

        for (var i = 0; i < arr.length; i++) {
        	console.log(arr[i]);
        	console.log(input.value);
            // var testableRegExp = new RegExp(RegExp.escape(textCountry), "i");
            if (arr[i].includes(input.value)) {
                addValue(arr[i], arr[i]);
            	$("#getstaff").css("display","none");
                // alert(arr[i]);
            }else{
            	$("#staff_id_list").css("display","none");
            	$("#getstaff").css("display","inline");
            	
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
        
    }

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
//            		 alert(response);
            		if(response.trim() == "nouser"){
//	            		 alert(1);
	            		demo.showNotification('top','center','<i>No User Found</i>','4');
	            	}else{
						laodlocation();
				        loadbuilding();
				        loadcompany();
				        loaddept();
	            		var nameloc = response.trim().split(";");
//	            		 alert(nameloc);
		                $("#name").val(nameloc[0]);
		                $("#contactno").val(nameloc[1]);
		                $("#dept1").select2().val(nameloc[3]).trigger("change");
		                $("#company").select2().val(nameloc[2]).trigger("change");
		                $("#building").select2().val(nameloc[4]).trigger("change");
		                $("#location").select2().val(nameloc[5]).trigger("change");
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
            	// alert(nameloc);
                $("#name").val(nameloc[0]);
                $("#contactno").val(nameloc[1]);
                $("#dept1").select2().val(nameloc[3]).trigger("change");
                $("#company").select2().val(nameloc[2]).trigger("change");
                $("#building").select2().val(nameloc[4]).trigger("change");
                $("#location").select2().val(nameloc[5]).trigger("change");
                // $("#location").val(nameloc[1]).attr("selected","selected");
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
            	// alert(response);
            	$("#alltimeid").val(pdtinfo[0]);
                $("#availableqty").text(pdtinfo[8]);
                $("#showpdtid").text(pdtinfo[0]);
                $("#showpdtsl").text(pdtinfo[1]);
                $("#showpdtcat").text(pdtinfo[2]);
                $("#showpdtbrand").text(pdtinfo[3]);
                $("#showpdtmodel").text(pdtinfo[4]);
                $("#showpdtwarreanty").text(pdtinfo[5]);
                $("#showpdtremarks").text(pdtinfo[6]);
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




</body>
</html>

</html>
<?php
}
?>