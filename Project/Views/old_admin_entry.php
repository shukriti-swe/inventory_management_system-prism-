<?php

require_once( '../Constants/constants.php' );


$constants = new constants();
$constants->setTitle( "Admin Entry" );

?>

<!doctype html>
<html lang="en">
<head>


    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png"/>
	<link rel="icon" type="image/png" href="../assets/img/favicon.png"/>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
	<title>Inventory Management</title>
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport'/>
	<meta name="viewport" content="width=device-width"/>
	<!-- Bootstrap core CSS     -->
	<link href="../assets/css/bootstrap.min.css" rel="stylesheet"/>
	<!--  Material Dashboard CSS    -->
	<link href="../assets/css/material-dashboard.css?v=1.2.0" rel="stylesheet"/>
	<!--  CSS for Demo Purpose, don't include it in your project     -->
	<link href="../assets/css/demo.css" rel="stylesheet"/>
	<!--     Fonts and icons     -->
	<link href="../assets/newcss/googleapis.css" rel="stylesheet" />
	<link href="../assets/newcss/font-awesome.min.css" rel="stylesheet" />
    <link href="../assets/newcss/material-icon-css.css" rel="stylesheet" />
	<!-- <link href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300|Material+Icons' rel='stylesheet' type='text/css'> -->
</head>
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

<div class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-2">
			</div>
			<div class="col-md-8">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Admin Entry Form</strong></h4>
					  <p class="category">Add Admin Quitely</p>
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<span id="hidnidname" style="display: none;"><i>Current Admin ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
							<div class="row">
								<div class="col-md-6">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="editfname">Full Name</label>
										<input type="text" id="name" name="name" required="" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="edituname">User Name</label>
										<input type="text" id="uname" style="text-transform:lowercase" name="uname" required="" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>

							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="editcontact1">Contact No #1</label>
										<input type="text" id="contact1" name="contact1" required="" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty"	>
										<label class="control-label" id="editcontact2">Contact No #2</label>
										<input type="text" id="contact2" name="contact2" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="editemail">Email</label>
										<input type="Email" id="email" name="email" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>

							</div>
							<div class="row">
								
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
									  	<select name="location" id="location" class="form-control">
									  		
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
									  	<select name="dept" id="dept" class="form-control">
									  		
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
									  	<select name="type" id="type" class="form-control">
									  		<option value="null">Select Admin Type</option>
									  		<option value="1">Super Admin</option>
									  		<option value="2">Admin</option>
									  		<option value="3">Sub Admin</option>
									  		<option value="4">Engineer</option>
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-6">
									<div class="form-group label-floating is-empty">
										<label class="control-label"  id="editpass">Password</label>
										<input type="password" name="pass" id="pass" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="editrepass">Re-Type Password</label>
										<input type="password" onkeyup="passmatch();" name="repass" id="repass" class="form-control" >
										<span id="matchMessage"></span>
										<span class="material-input"></span>
									</div>
								</div>
							
							</div>
							
							<div class="row">
								<div class="col-md-7">
									<div class="form-group label-floating">
										<!-- <label class="control-label">Have Serial No?</label> -->
									  <!-- <input type="text" class="form-control"> -->
									  	<input type="checkbox" id="is_active" name="is_active" style="zoom: 2;  padding: 5px;" value="is_active" checked> <span style="font-size: 16px;"> &nbsp;Active this admin by clicking this checkbox. </span><br>
										<span class="material-input"></span>
									</div>
								</div>
							</div>

							<button type="submit" id="update" disabled="true" class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
								<font size='2'><b><i class="fa fa-edit"></i> UPDATE</b>
								</font>
							</button>
							<button type="submit" id="submit" class="btn btn-primary pull-right" style="margin-left:5px; background-color: green;">
								<font size='2'><b><i class="fa fa-plus"></i> ADD</b>
								</font>
							</button>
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
							<div class="clearfix"></div>
						</form>
					</div>
				</div>
			</div></div>
			<div class="row">
			<div class="col-md-2">
			</div>
			<div class="col-md-8">
				<div class="card">
					<div class="card-header" data-background-color="red">
					  <h4 class="title"><strong>Admin Data</strong></h4>
					  <p class="category"><span id="rowcount"></span> Admin Found</p>
					</div>
					
					<div class="card-content table-responsive">

					   <div class="box clearfix" style="margin-top: 20px;">
					   

						<table class="table table-striped table-hover table-bordered" id="bootstrap-table">
							<thead class="text-primary">
								<tr style='text-align: center;'>
									<th style="text-align: center;"><b>#ID</b></th>
									<th style="text-align: center;"><b>Name/UserName</b></th>
									<th style="text-align: center;"><b>Contact No</b></th>
									<th style="text-align: center;"><b>Email</b></th>
									<th style="text-align: center;"><b>Loc<br>Dept<br>Type</b></th>
									<th style="text-align: center;"><b>Status</b></th>
									<th style="text-align: center;"><b>Updated At</b></th>
									<th style="text-align: center;"><b>Action</b></th>
								</tr>
							</thead>
							<tbody>
								
							</tbody>
						</table>

				</div>
					</div>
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
        $('#bootstrap-table').bdt({
            
            showEntriesPerPageField: 1,
			showSearchForm: 1
			
        });
		
    });
</script>
<!-- <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script> -->
<script src="../assets/newjs/jquery-2.1.1.min" type="text/javascript"></script>
<script type="text/javascript">
/// On page start
	$(window).load(function() {
        loadData();
        laodlocation();
        loadddept();
        $("#hidnidname").css("display", "none");
        $("#submit").prop('disabled', true);
	});
// show location on select option
	function laodlocation(){
		var token="showloc";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/admin_model.php",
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
// show location on select option
	function loadddept(){
		var token="showdept";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/admin_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#dept').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
/// Fetch Admin Data;

	function loadData(){
		var userid="0";
		var token="view";
        var queryString = 'adm_id='+userid+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/admin_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#bootstrap-table > tbody:last-child').html(response);

                var count = $('#bootstrap-table tr').length-1;
                $("#rowcount").text(count);

            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
/// Data EDIT Delete

	$(document).ready(function(){

	    $("#bootstrap-table").on('click','.edit',function(){
	         var currentRow=$(this).closest("tr"); 
	         
	         var adm_id=currentRow.find("td:eq(0)").text();
	         var adminname=currentRow.find("td:eq(1)").text();
	         var contact=currentRow.find("td:eq(2)").text();
	         var email=currentRow.find("td:eq(3)").text().trim();
	         var locdepttype=currentRow.find("td:eq(4)").text();
	         var status=currentRow.find("td:eq(5)").text();

	         var adminname_break = adminname.split(";");
			 var contact_break = contact.split(";");
			 var locdepttype_brack = locdepttype.split(";");
	       	
			 $("#pass").hide();
			 $("#repass").hide();
			 $("#editpass").hide();
			 $("#editrepass").hide();
	         currentRow.css("background","#D9FAA5");
	         $(this).closest("tr").siblings().add(this).css('background-color', '#fff');
	         // currentRow.css("color","#fff");
	         $("#hidnid").text(adm_id);
	         // $("#hidnshort").text(categorysname);
	         // $("#hidndesc").text(categoryDesc);

	         $(".label-floating").removeClass("is-empty");
	         $("#hidnidname").css("display", "inline");
	         $("#editfname").text("Enter New Full Name");
	         $("#edituname").text("Enter New User Name");
	         $("#editcontact1").text("Enter New Contact No #1");
	         $("#editcontact2").text("Enter New Contact No #2");
	         $("#editemail").text("Enter New Email");
	         // $("#editpass").text("Enter New Password");
	         // $("#editrepass").text("Enter New Password");
	         $("#submit").prop('disabled', true);
	         $("#update").prop('disabled', false);
			 $("#matchMessage").val("");
	         $("#name").val(adminname_break[0]);
	         $("#uname").val(adminname_break[1]);
	         $("#contact1").val(contact_break[0]);
	         $("#contact2").val(contact_break[1]);
	         $("#email").val(email);

	         $("#location").val(locdepttype_brack[0]).attr("selected","selected");
	         $("#dept").val(locdepttype_brack[1]).attr("selected","selected");
	         $("#type").val(locdepttype_brack[2]).attr("selected","selected");

	         if(parseInt(status) == 0){
			 	 $('#is_active').prop('checked', false);
			 }
			 else{
			 	$('#is_active').prop('checked', true);
			 }

	         $("#name").focus().select();

	         
	        
	         

    	});
    	$("#bootstrap-table").on('click','.delete',function(){

	         var currentRow=$(this).closest("tr"); 
	         
	         var id=currentRow.find("td:eq(0)").text();
	         var Admin=currentRow.find("td:eq(1)").text();
	         var x = confirm("Are you sure you want to delete this Admin : "+Admin+" ?");
	         var token="delete";
	         var queryString = 'adm_id='+id+'&token='+ token;

			 if (x){
			 	jQuery.ajax({
				url: "../Models/admin_model.php",
				data:queryString,
				type: "POST",
                success:function(response){
	                // alert(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Deleted Successfully</font>");
						demo.showNotification('top','center','Admin Deleted Successfully','3');
						loadData();
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Deleted Unsccessfully</font>");
	                	demo.showNotification('top','center','Admin Deleted Unsuccessfully','4');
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
		     	
			 else{}
			   	

    	});
});

   $(document).ready(function(){
        $("#submit").click(function(){
        	savedata();
        });

        $("#update").click(function(){
        	updatedata();
        });
   });
   function passmatch(){
   		var password=$("#pass").val().trim();
        var repassword=$("#repass").val().trim();
        if(password != repassword ){
        	$("#matchMessage").html("<font color='#E72C07'><b>Password Didn't Match.</b></font>");
        	$("#submit").prop('disabled', true);
	        $("#update").prop('disabled', true);
        }else{
        	$("#matchMessage").html("<font color='#10A95D'><b>Password Match.</b></font>");
        	$("#submit").prop('disabled', false);
	        $("#update").prop('disabled', true);
        }
   }
/// Save Method
 function savedata(){
		$(".bubbles-wrapper").css("display", "inline");

        var full_name=$("#name").val().trim();
        var user_name=$("#uname").val().trim();
        var contact1=$("#contact1").val().trim();
        var contact2=$("#contact2").val().trim();
        var email=$("#email").val().trim();
       
        var password=$("#pass").val().trim();
        var repassword=$("#repass").val().trim();
        var status=0;

        var loc_id = $("#location option").filter(":selected").val().trim();
		var loc_name = $("#location option").filter(":selected").text().trim();
		var dept_id = $("#dept option").filter(":selected").val().trim();
		var dept_name = $("#dept option").filter(":selected").text().trim();
		var type_id = $("#type option").filter(":selected").val().trim();
		var type_name = $("#type option").filter(":selected").text().trim();

        var user="Default";
        var userid="0";
        var token="insert";

        if($("#is_active").is(':checked')){
		     status = '1';
		} else {
		     status = '0';
		}


		if(loc_id == "null"){
			demo.showNotification('top','center','Please Select Valid Location','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#location").focus();
		}
		else if(dept_id == "null"){
			demo.showNotification('top','center','Please Select Valid Department','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#dept").focus().select();
		}
		else if(type_id == "null"){
			demo.showNotification('top','center','Please Select Valid Admin Type','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#type").focus().select();
		}
		else{

			
				
			if(full_name.length == 0 || full_name==""){
	        	demo.showNotification('top','center','Please Enter Full Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#name").focus().select();
	        } 
	        else if(user_name.length == 0 || user_name==""){
	        	demo.showNotification('top','center','Please Enter User Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#uname").focus().select();
	        }
	        else if(contact1.length == 0 || contact1==""){
	        	demo.showNotification('top','center','Please Enter Contact No #1','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#contact1").focus().select();
	        }
	        else if(password.length == 0 || password==""){
	        	demo.showNotification('top','center','Please Enter Password','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#pass").focus().select();
	        }
	        else if(repassword.length == 0 || repassword==""){
	        	demo.showNotification('top','center','Please Re-Type Password','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#repass").focus().select();
	        }
	        
        	else{
        		var queryString = 'name='+full_name+'&uname='+ user_name+'&contact1='+ contact1+'&contact2='+ contact2+'&email='+ email+'&password='+ password+'&type='+ type_id+'&location='+ loc_id+'&department='+ dept_id+'&status='+ status+'&user='+ user+'&userid='+ userid+'&token='+ token;
		        // alert(queryString);
		        $("#hidnidname").css("display", "none");
				jQuery.ajax({
					url: "../Models/admin_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                // alert(response);
						if (response.trim() == "exits") {
							demo.showNotification('top','center','This Username Already Exits','4');
							$("#uname").focus().select();		
						}
		                if (response.trim() == "true") {
							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
							demo.showNotification('top','center','Admin Created Successfully','2');
							loadData();
							$("#matchMessage").val("");
							$("#name").val("");
							$("#uname").val("");
							$("#contact1").val("");
							$("#email").val("");
							$("#contact2").val("");
							$("#pass").val("");
							$("#repass").val("");
							$('#is_active').prop('checked', true);
							$('#location option[value=null]').attr('selected', true);
							$('#dept option[value=null]').attr('selected', true);
							$('#type option[value=null]').attr('selected', true);
		                	$("#submit").prop('disabled', true);
		                }else{
		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
							demo.showNotification('top','center','Admin Created Unsccessfully','4');
							$("#name").focus().select();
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
		        
   }
/// Update Method
  function updatedata(){
   		$(".bubbles-wrapper").css("display", "inline");

		var adm_id=$("#hidnid").text().trim();
		var full_name=$("#name").val().trim();
        var user_name=$("#uname").val().trim();
        var contact1=$("#contact1").val().trim();
        var contact2=$("#contact2").val().trim();
        var email=$("#email").val().trim();
       
        var status=0;

        var loc_id = $("#location option").filter(":selected").val().trim();
		var loc_name = $("#location option").filter(":selected").text().trim();
		var dept_id = $("#dept option").filter(":selected").val().trim();
		var dept_name = $("#dept option").filter(":selected").text().trim();
		var type_id = $("#type option").filter(":selected").val().trim();
		var type_name = $("#type option").filter(":selected").text().trim();

        var user="Default";
        var userid="0";
        var token="update";

        if($("#is_active").is(':checked')){
		     status = '1';
		} else {
		     status = '0';
		}


		if(loc_id == "null"){
			demo.showNotification('top','center','Please Select Valid Location','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#location").focus();
		}
		else if(dept_id == "null"){
			demo.showNotification('top','center','Please Select Valid Department','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#dept").focus().select();
		}
		else if(type_id == "null"){
			demo.showNotification('top','center','Please Select Valid Admin Type','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#type").focus().select();
		}
		else{
	
			if(full_name.length == 0 || full_name==""){
	        	demo.showNotification('top','center','Please Enter Full Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#name").focus().select();
	        } 
	        else if(user_name.length == 0 || user_name==""){
	        	demo.showNotification('top','center','Please Enter User Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#uname").focus().select();
	        }
	        else if(contact1.length == 0 || contact1==""){
	        	demo.showNotification('top','center','Please Enter Contact No #1','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#contact1").focus().select();
			}
        	else{
        		var queryString = 'adm_id='+adm_id+'&name='+full_name+'&uname='+ user_name+'&contact1='+ contact1+'&contact2='+ contact2+'&email='+ email+'&type='+ type_id+'&location='+ loc_id+'&department='+ dept_id+'&status='+ status+'&user='+ user+'&userid='+ userid+'&token='+ token;
		        // alert(queryString);
		        $("#hidnidname").css("display", "none");
				jQuery.ajax({
					url: "../Models/admin_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                // alert(response);
						if (response.trim() == "exits") {
							demo.showNotification('top','center','This Username Already Exits','4');
							$("#uname").focus().select();		
						}
		                if (response.trim() == "true") {
							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
							demo.showNotification('top','center','Admin Updated Successfully','2');
							loadData();
							$("#name").val("");
							$("#uname").val("");
							$("#contact1").val("");
							$("#email").val("");
							$("#contact2").val("");
							$("#pass").val("");
							$("#repass").val("");
							$('#is_active').prop('checked', true);
							$('#location option[value=null]').attr('selected', true);
							$('#dept option[value=null]').attr('selected', true);
							$('#type option[value=null]').attr('selected', true);
							
	         				$(".label-floating").addClass("is-empty");
		                	
		                }else{
		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
							demo.showNotification('top','center','Admin Updated Unsccessfully','4');
							$("#name").focus().select();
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
			
   }
   /// Data EDIT Delete

</script>
</body>
</html>

</html>