<?php
if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );
	$user_cntrl = new useraction_controller();
	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

	require( '../Controllers/userrole_controller.php' );
	$role_cntrl = new userrole_controller();

	$constants = new constants();
	$constants->setTitle( "User Role" );


	$is_create = false;
	$is_read = false;
	$is_update = false;
	$is_delete = false;
	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "userrole_entry.php"){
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

// $dir    = './';
// $files1 = scandir($dir);
// $files2 = scandir($dir, 1);
// echo json_encode($files1);
// print_r($files1);
// print_r($files2);



?>

<!--<!doctype html>-->
<!--<html lang="en">-->
<!--<head>-->
<!--    <title>User Role</title>-->
<!--    <meta name="viewport" content="width=device-width, initial-scale=1">-->
<!--    <link href="../assets/css/vendor/bootstrap.min.css" type="text/css" rel="stylesheet">-->
<!--    <link href="../assets/css/vendor/font-awesome.min.css" type="text/css" rel="stylesheet">-->
<!--     <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>-->
<!--    <link href="../assets/css/jquery.bdt.css" type="text/css" rel="stylesheet">-->
<!--    <link href="../assets/css/style.css" type="text/css" rel="stylesheet">-->
    
<!--    <link href="../assets/css/bootstrap.min.css" rel="stylesheet"/>-->
	<!--  Material Dashboard CSS    -->
<!--	<link href="../assets/css/material-dashboard.css?v=1.2.0" rel="stylesheet"/>-->
	<!--  CSS for Demo Purpose, don't include it in your project     -->
<!--	<link href="../assets/css/demo.css" rel="stylesheet"/>-->
	<!--     Fonts and icons     -->
<!--	<link href="../assets/newcss/googleapis.css" rel="stylesheet" />-->
<!--	<link href="../assets/newcss/font-awesome.min.css" rel="stylesheet" />-->
<!--    <link href="../assets/newcss/material-icon-css.css" rel="stylesheet" />-->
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

<!--</head>-->


<div class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-8">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>User Role Settings Form</strong></h4>
					  <p class="category">User Role</p>
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							
							<div class="row">
								<input type="hidden" id="allstaffid" name="allstaffid" />
								<div class="col-md-4">
									<input id="staff_id"  style="font-weight: bold" name="staff_id" type="text" autocomplete="off" class="form-control" placeholder="Enter Staff ID/Admin ID" /> 
									<div id="dropdown" style="margin-top: -10px; ">
									    <select name="staff_id_list" id="staff_id_list" style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
									</div>
									<!-- <div class="form-group label-floating is-empty">
										<label class="control-label" id="edituname">Staff ID</label>
										<input type="text" id="staffid" style="text-transform:lowercase" name="staffid" required="" class="form-control" >
										<span class="material-input"></span>
									</div> -->
								</div>
								<div class="col-md-5">
									<div class="form-group label-floating is-empty">
										<!-- <label class="control-label" id="editfname">Full Name</label> -->
										<input type="text" id="name" placeholder="Name"  name="name" disabled="true" required="" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group label-floating is-empty">
										<input type="text" id="type" placeholder="Type" name="type" disabled="true" required="" class="form-control" >
										<span class="material-input"></span>
									  	
									</div>
								</div>
							</div>

							<div class="row">
								<table id="menutable" class="table table-striped table-hover table-bordered" >
									<thead class="text-primary">
										<tr style='text-align: center;'>
											<th style="text-align: center; width: 5%" ><b><input type="checkbox" name="selectall" id="selectall"></b></th>
											<th style="text-align: center; width: 5%" ><b>ID</b></th>
											<th style="text-align: center; width: 50%" ><b>Menu</b></th>
											<th style="text-align: center; width: 50%"><b>Priviliges</b></th>
										</tr>
									</thead>
									<tbody>
									<?php
										  $menudata = $role_cntrl->showMenu();
									      // $value = "";
									      if($menudata != false){
									        if(mysqli_num_rows($menudata)>0)
									      	{
									      		// return $menudata;
										        while($fetch_menu = mysqli_fetch_array($menudata,MYSQLI_ASSOC)){
										          // $value = $fetch_menu['id'].";".$fetch_menu['title'];
									        
									        	
									?>
										<tr>
											<td id="slct"><center><input type="checkbox" name="selectMenu[<?php echo $fetch_menu['id']; ?>]" id="selectMenu"></center></td>
											<td id="menuid" class="menuid<?php echo $fetch_menu['id']; ?>" style="text-align: center;"><?php echo $fetch_menu['id']; ?></td>

											<td id="menu" class="menu<?php echo $fetch_menu['id']; ?>" style="text-align: center;"><?php echo $fetch_menu['title']; ?></td>

											<td id="priviliges" style="text-align: center; font-size: 15px;">

												<input type="checkbox"  name="allpriviliges[<?php echo $fetch_menu['id']; ?>]" id="allpriviliges" onclick="selectPriviliges(<?php echo $fetch_menu['id']; ?>, this)"> <b>All</b> 

										 		<input type="checkbox" name="isCreate[<?php echo $fetch_menu['id']; ?>]" id="isCreate" onclick="checkPriviliges(<?php echo $fetch_menu['id']; ?>, this)"> Add 

												<input type="checkbox" name="isUpdate[<?php echo $fetch_menu['id']; ?>]" id="isUpdate" onclick="checkPriviliges(<?php echo $fetch_menu['id']; ?>, this)"> Update 

												<input type="checkbox" name="isRead[<?php echo $fetch_menu['id']; ?>]" id="isRead" onclick="checkPriviliges(<?php echo $fetch_menu['id']; ?>, this)"> View 

												<input type="checkbox" name="isDelete[<?php echo $fetch_menu['id']; ?>]" id="isDelete" onclick="checkPriviliges(<?php echo $fetch_menu['id']; ?>, this)"> Delete

											</td>
										</tr>
									<?php
											}
									      }
										} 

									?>	
									</tbody>
								</table>
							</div>
							<?php

								if($is_update){
							?>
							<button type="submit" id="update" disabled="true" class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
								<font size='2'><b><i class="fa fa-edit"></i> UPDATE</b>
								</font>
							</button>
							<?php
								}
							?>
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
						</form>
					</div>
				</div>
			</div>
			<!-- <input type="submit" value="SUBMIT" id="submit1"><samp id="message"></samp> -->
			
			<div class="col-md-4">
				<div class="card" id="Operation" style="display: none;">
					<div class="card-header" data-background-color="red">
					  <h4 class="title"><strong>Operation Status</strong></h4>
					  <!-- <p class="category"><span id="rowcount"></span> Menu Found</p> -->
					</div>

					<div  class="row" id="statusss">
						<div class="card-content table-responsive" style="margin-left: 20px">

					 
						<!-- <div class="form-group label-floating is-empty"> -->
							
							<samp id="opsStatus"> </samp>
							
						</div>
						

					</div>
					<!-- 
					<div class="card-content table-responsive">

					   <div class="box clearfix" >
					   

						<table class="table table-striped table-hover table-bordered" id="bootstrap-table">
							<thead class="text-primary">
								<tr style='text-align: center;'>
									<th style="text-align: center;"><b>#ID</b></th>
									<th style="text-align: center;"><b>Title</b></th>
									<th style="text-align: center;"><b>URL</b></th>
									<th style="text-align: center;"><b>Action</b></th>
								</tr>
							</thead>
							<tbody>
							</tbody>
						</table>

				</div> -->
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
<!--<script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script>-->
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>
<script>

    jQuery(document).ready(function($){
        $('#bootstrap-table').bdt({

            showEntriesPerPageField: 1,
            showSearchForm: 1

        });
    });

    $(document).ready( function () {

        // loadstaff(404564); 
		   loadstaff(0);
		 $('#menutable tbody tr td:nth-child(4) input[type=checkbox]').prop('disabled',true);
         $('#menutable tbody tr td:nth-child(4) input[type=checkbox]').prop('checked',false);
         $('#Operation').hide();

    });

</script>
<script type="text/javascript" src="../assets/js/tabletojson.min.js"></script>
<!-- select all menu option -->
<script type="text/javascript">
    $("#selectall").click(function(){
	   if($(this).prop("checked") == true){
          $("#menutable tbody tr td:nth-child(1) input[type=checkbox]").prop("checked", true);

          $('#menutable tbody tr td:nth-child(4) input[type=checkbox]').prop('disabled',false);
    //       $('input:checkbox[id="allpriviliges['+val+']"]').prop('disabled',false);
		  // $('input:checkbox[id="isCreate['+val+']"]').prop('disabled',false);
		  // $('input:checkbox[id="isRead['+val+']"]').prop('disabled',false);
		  // $('input:checkbox[id="isUpdate['+val+']"]').prop('disabled',false);
		  // $('input:checkbox[id="isDelete['+val+']"]').prop('disabled',false);
       }
       else if($(this).prop("checked") == false){


          $("#menutable tbody tr td:nth-child(1) input[type=checkbox]").prop("checked", false);
          $('#menutable tbody tr td:nth-child(4) input[type=checkbox]').prop('disabled',true);
          $('#menutable tbody tr td:nth-child(4) input[type=checkbox]').prop('checked',false);
    
       }
	   
	});
	$("#menutable tbody tr td:nth-child(1) input[type=checkbox]").click(function(){

		var notselected = new Array();

		$('#menutable input[type="checkbox"][id="selectMenu"]').not(':checked').each(function() {
			notselected.push($(this).attr('name'));

			var str = $(this).attr('name');
		    var res = str.split("[");
		    var res = res[1].split("]");
		    var onlyid = parseInt(res[0]);
		    
		    // alert(onlyid);

		    $('input:checkbox[name="allpriviliges['+onlyid+']"]').prop('disabled',true);
		    $('input:checkbox[name="isCreate['+onlyid+']"]').prop('disabled',true);
		    $('input:checkbox[name="isRead['+onlyid+']"]').prop('disabled',true);
		    $('input:checkbox[name="isUpdate['+onlyid+']"]').prop('disabled',true);
		    $('input:checkbox[name="isDelete['+onlyid+']"]').prop('disabled',true);
		    $('input:checkbox[name="allpriviliges['+onlyid+']"]').prop('checked',false);
		    $('input:checkbox[name="isCreate['+onlyid+']"]').prop('checked',false);
		    $('input:checkbox[name="isRead['+onlyid+']"]').prop('checked',false);
		    $('input:checkbox[name="isUpdate['+onlyid+']"]').prop('checked',false);
		    $('input:checkbox[name="isDelete['+onlyid+']"]').prop('checked',false);

		});
		console.log(notselected);
		
		var selected = new Array();
		$('#menutable input[type="checkbox"][id="selectMenu"]:checked').each(function() {
			selected.push($(this).attr('name'));

			var str = $(this).attr('name');
		    var res = str.split("[");
		    var res = res[1].split("]");
		    var onlyid = parseInt(res[0]);
		    
		    //alert(onlyid);

		    $('input:checkbox[name="allpriviliges['+onlyid+']"]').prop('disabled',false);
		    $('input:checkbox[name="isCreate['+onlyid+']"]').prop('disabled',false);
		    $('input:checkbox[name="isRead['+onlyid+']"]').prop('disabled',false);
		    $('input:checkbox[name="isUpdate['+onlyid+']"]').prop('disabled',false);
		    $('input:checkbox[name="isDelete['+onlyid+']"]').prop('disabled',false);


		});
		console.log(selected);



		if($("#menutable tbody tr td:nth-child(1) input[type=checkbox]").not(':checked').length > 0){

			$("#selectall").prop("checked", false);
		}else{
			$("#selectall").prop("checked", true);
		}
		
	});


/// Select All Priviliges

	function selectPriviliges(val, e){

		var table= $('#table');
		if($(e).prop("checked") == true){
		 	// $("#menutable tbody tr:nth-child("+val+") td:nth-child(4) input[type=checkbox]").prop("checked", true);
		 	$('input:checkbox[name="isCreate['+val+']"]').prop('checked', true);
			$('input:checkbox[name="isRead['+val+']"]').prop('checked', true);
			$('input:checkbox[name="isUpdate['+val+']"]').prop('checked', true);
			$('input:checkbox[name="isDelete['+val+']"]').prop('checked', true);
		}
		else{
			// $("#menutable tbody tr:nth-child("+val+") td:nth-child(4) input[type=checkbox]").prop("checked", false);
			$('input:checkbox[name="isCreate['+val+']"]').prop('checked', false);
			$('input:checkbox[name="isRead['+val+']"]').prop('checked', false);
			$('input:checkbox[name="isUpdate['+val+']"]').prop('checked', false);
			$('input:checkbox[name="isDelete['+val+']"]').prop('checked', false);
			
		}	
	}
/// Select Specific Priviliges

	function checkPriviliges(val, e){
		var table= $('#table');
		if($(e).prop("checked") == false){
		 	$('input:checkbox[name="allpriviliges['+val+']"]').prop('checked',false);
		}

		if($('input:checkbox[name="isCreate['+val+']"]').prop('checked') == true && 
			$('input:checkbox[name="isRead['+val+']"]').prop('checked') == true &&
			 $('input:checkbox[name="isUpdate['+val+']"]').prop('checked') == true &&
			  $('input:checkbox[name="isDelete['+val+']"]').prop('checked') == true){

			$('input:checkbox[name="allpriviliges['+val+']"]').prop('checked',true);
		}
	
	}
	$('#submit1').click( function() {
	
		
	});
/// getPriviliges single by single
	// function getPriviliges(i) {
	// 	var res1 = [];
	// 	res1.push({
	// 				'create' : $('input:checkbox[name="isCreate['+i+']"]').prop('checked'),
	// 				'read' : $('input:checkbox[name="isRead['+i+']"]').prop('checked'),
	// 				'update' : $('input:checkbox[name="isUpdate['+i+']"]').prop('checked'),
	// 				'delete' : $('input:checkbox[name="isDelete['+i+']"]').prop('checked')
	// 			})
	// 	return res1;
	// }
	
</script><!-- 
<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script> -->

 <script src="../assets/newjs/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">
/// On page start
	$(window).load(function() {
        // loadData();
        // $("#hidnidname").css("display", "none");
	});

   $(document).ready(function(){
        $("#submit").click(function(){
        	savedata();
        });

        $("#update").click(function(){
        	updatedata();
        });
   });
/// Save Method
   function savedata(){
   		var userid=$("#staff_id").val();

		var added_by_id="0";
        var added_by_id="0";
        var token="insert";

		var res = [];
		var menuIds = [];
		$('#menutable tbody tr').each( function( ) {
			var $this = $(this);
			// console.log($this.find('#menuid').text().trim())

			menuIds.push($this.find('#menuid').text().trim());
        } );
        // alert(menuIds);
        var idsLength =  parseInt(menuIds.length);
        if(userid.length == 0 || userid==""){
        	demo.showNotification('top','center','Please Enter Staff ID/Admin ID','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#staff_id").focus().select();
        }
        else{
        	// console.log(1);
       		for(i=0; i < idsLength; i++) {
       			// console.log(2);
       			var select = $('input:checkbox[name="selectMenu['+menuIds[i]+']"]').prop('checked');
       			var menuid = $('#menutable tbody tr').find('.menuid'+menuIds[i]+'').text().trim();
       			var menu = $('#menutable tbody tr').find('.menu'+menuIds[i]+'').text().trim();
       			var m_title = $('#menutable tbody tr').find('.menu'+menuIds[i]+'').text().trim();
       			var is_create = $('input:checkbox[name="isCreate['+menuIds[i]+']"]').prop('checked');
       			var is_read = $('input:checkbox[name="isRead['+menuIds[i]+']"]').prop('checked');
       			var is_update = $('input:checkbox[name="isUpdate['+menuIds[i]+']"]').prop('checked');
       			var is_delete = $('input:checkbox[name="isDelete['+menuIds[i]+']"]').prop('checked');
// console.log(select);
       			if(select){
       				// onsole.log(3);
       				if(is_create || is_read || is_update || is_delete)
       				{
       					// onsole.log(4);
       					var queryString = 'menuid='+menuid+'&userid='+ userid+'&is_create='+ is_create+'&is_read='+ is_read+'&is_update='+ is_update+'&is_delete='+ is_delete+'&added_by_id='+ added_by_id+'&token='+ token;
			    		// alert(queryString);

						jQuery.ajax({
							url: "../Models/userrole_model.php",
							data:queryString,
							type: "POST",
				            success:function(response){
				                // alert(response);
				                // $("#message").text(response);
				                if (response.trim() == "true") {
									
									// var data = "<b>ID: </b>"+menuid+" <b>Title: </b>"+menu+"<b>Status: Status</b>";
									// document.getElementById('opsStatus').innerHTML += data;
									
									demo.showNotification('top','center','Menu Permitted Successfully','2');

									loadData();
									$("#menu").val("");
									$("#url").val("");
				                	
				                }else{
				                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
									demo.showNotification('top','center','Menu Permitted Unsccessfully','4');
									$("#menu").focus().select();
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

    			
			  
			}
// $("#opsStatus").focus().select();
	$('html,body').animate({
        scrollTop: $("#statusss").offset().top},
        'slow');

		 //  	res.push({
			//   'select' : $('input:checkbox[name="selectMenu['+menuIds[i]+']"]').prop('checked'),
			//   'id' : $('#menutable tbody tr').find('.menuid'+menuIds[i]+'').text().trim(),
			//   'menu' : $('#menutable tbody tr').find('.menu'+menuIds[i]+'').text().trim(),
			//   'priviliges' :  ({ 
			// 					'create' : $('input:checkbox[name="isCreate['+menuIds[i]+']"]').prop('checked'),
			// 					'read' : $('input:checkbox[name="isRead['+menuIds[i]+']"]').prop('checked'),
			// 					'update' : $('input:checkbox[name="isUpdate['+menuIds[i]+']"]').prop('checked'),
			// 					'delete' : $('input:checkbox[name="isDelete['+menuIds[i]+']"]').prop('checked')
			// 				})
			  				
			// });
		}
		// $("#message").text(JSON.stringify(res));

/// fetching json		
		// var obj = $.parseJSON(JSON.stringify(res));
		//   $.each(obj, function() {
		//   	var select 
		//   	console.log(this['priviliges']);
		//       // lang +=  + "<br/>";
		// });
		// $(".bubbles-wrapper").css("display", "inline");

  //       

			   
		
    		
   }
/// Update Method
   	function updatedata(){
   		$('#Operation').show();
   		$("#opsStatus").text("");
   		var userid=$("#staff_id").val();
      
        var added_by_id="0";
        var token="update";
        var status = 0;
		var res = [];
		var menuIds = [];
		$('#menutable tbody tr').each( function( ) {
			var $this = $(this);
			// console.log($this.find('#menuid').text().trim())

			menuIds.push($this.find('#menuid').text().trim());
        });
        // alert(menuIds);
        var idsLength =  parseInt(menuIds.length);
        if(userid.length == 0 || userid==""){
        	demo.showNotification('top','center','Please Enter Staff ID/Admin ID','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#staff_id").focus().select();
        }
        else{
        	// console.log(1);
       		for(i=0; i < idsLength; i++) {
       			// console.log(2);
       			var select = $('input:checkbox[name="selectMenu['+menuIds[i]+']"]').prop('checked');
       			var menuid = $('#menutable tbody tr').find('.menuid'+menuIds[i]+'').text().trim();
       			var menu = $('#menutable tbody tr').find('.menu'+menuIds[i]+'').text().trim();
       			var m_title = $('#menutable tbody tr').find('.menu'+menuIds[i]+'').text().trim();
       			var is_create = $('input:checkbox[name="isCreate['+menuIds[i]+']"]').prop('checked');
       			var is_read = $('input:checkbox[name="isRead['+menuIds[i]+']"]').prop('checked');
       			var is_update = $('input:checkbox[name="isUpdate['+menuIds[i]+']"]').prop('checked');
       			var is_delete = $('input:checkbox[name="isDelete['+menuIds[i]+']"]').prop('checked');
// console.log(select);
       			// if(select){
       				// onsole.log(3);
       				// if(is_create || is_read || is_update || is_delete)
       				// {
       					// onsole.log(4);
       					var queryString = 'menuid='+menuid+'&userid='+ userid+'&is_create='+ is_create+'&is_read='+ is_read+'&is_update='+ is_update+'&is_delete='+ is_delete+'&added_by_id='+ added_by_id+'&token='+ token;

						// var queryString = 'menuid='+menuid+'&userid='+ userid+'&is_create='+ is_create+'&is_read='+ is_read+'&is_update='+ is_update+'&is_delete='+ is_delete+'&token='+ token;
			    		// alert(queryString);
			    		var data = "<b>ID: </b>"+menuid+" <b>Title: </b>"+menu+"";
			    		var d1 = menuid;
			    		// $("#opsStatus").append(menuid);
			    		up(queryString,data);
						
    			
			  
			}
			$('html,body').animate({
	        scrollTop: $("#statusss").offset().top},
	        'slow');
			// document.getElementById('opsStatus').innerHTML += status;


		 //  	res.push({
			//   'select' : $('input:checkbox[name="selectMenu['+menuIds[i]+']"]').prop('checked'),
			//   'id' : $('#menutable tbody tr').find('.menuid'+menuIds[i]+'').text().trim(),
			//   'menu' : $('#menutable tbody tr').find('.menu'+menuIds[i]+'').text().trim(),
			//   'priviliges' :  ({ 
			// 					'create' : $('input:checkbox[name="isCreate['+menuIds[i]+']"]').prop('checked'),
			// 					'read' : $('input:checkbox[name="isRead['+menuIds[i]+']"]').prop('checked'),
			// 					'update' : $('input:checkbox[name="isUpdate['+menuIds[i]+']"]').prop('checked'),
			// 					'delete' : $('input:checkbox[name="isDelete['+menuIds[i]+']"]').prop('checked')
			// 				})
			  				
			// });
		}
			
   }
    function up(queryString,menuuu){
   		jQuery.ajax({
			url: "../Models/userrole_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // alert(response);
                // $("#message").text(response);
                if (response.trim() == "true") {
					
					// demo.showNotification('top','center','Menu Permitted Successfully','2');
					$("#opsStatus").append(menuuu+"<b> Status: <font color='green'> Success<b></font><br><br>");
					
                	
                }else{
                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
					// demo.showNotification('top','center','Menu Permitted Unsccessfully','4');
					$("#opsStatus").append(menuuu+"<b> Status: <font color='red'> Unsuccess<b></font><br><br>");
					// $("#menu").focus().select();
                }

               	$(".bubbles-wrapper").css("display", "none");

            },
            error:function (xhr, ajaxOptions, thrownError){

                demo.showNotification('top','center','<i>There is an error !! Please Try Again</i>','4');
                $(".bubbles-wrapper").css("display", "none");
            }
  		});
    }
   /// Data EDIT Delete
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
	// alert(1);
	// loadstaff(input.value);
	var result = [];
	var value = $("#allstaffid").val();
	// console.log(value);
	var arr = JSON.parse(value);

    var dropdown = document.getElementById('dropdown');
    dropdown.style.display = 'none';

    optionsVal.options.length = 0;

	//    function find(arr) {
	//    

    for (var i in arr) {
	    if (arr[i].match(input.value)) {
	        result.push(arr[i]);
	    }
	}


	// window.onload = function() {
	//     console.log(find(['foo', 'fool', 'cool', 'god']));
	// };

    if (input.value) {
        dropdown.style.display = 'block';
        optionsVal.size = 5;
        var textCountry = input.value;

        for (var i = 0; i < result.length; i++) {
            // var testableRegExp = new RegExp(RegExp.escape(textCountry), "i");
            if (result[i].includes(input.value)) {
                addValue(result[i], result[i]);
                // alert(arr[i]);
            }else{
            	$("#staff_id_list").css("display","none");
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


// load staff
	function loadstaff($userid){
		$("#name").val("");
		// var token="showstfid";
		var token="view1";
        var queryString = 'adm_id='+$userid+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/userrole_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// alert(response);
                // $("#datatable").html(response);
               
				$('#allstaffid').val(response);
				// var obj = JSON.parse(response);
				// var shareInfoLen = obj.length;
                // alert(obj[]);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}

/// fetch staff name loca
</script>
<?php

	if($is_read){
?>
<script type="text/javascript">
	function staffinfo(staffid){
		var id = staffid;

		var token="indstaff";
        var queryString = 'id='+id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/userrole_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	
            	var info = response.split(";");
            	
                $("#name").val(info[1]);
                $("#type").val(info[2]);

                loadPermData(info[0])
            },
            error:function (xhr, ajaxOptions, thrownError){
            	alert(thrownError);
            }
          });
	}   
</script>
<?php
	}
	else{
?>
<script type="text/javascript">

// function staffinfo(staffid){
// 		var id = staffid;
// 		var token="indstaff";
//         var queryString = 'id='+id+'&token='+token;
// 			// alert(queryString);
// 		jQuery.ajax({
// 			url: "../Models/userrole_model.php",
// 			data:queryString,
// 			type: "POST",
//             success:function(response){
//             	var info = response.split(";");
//             	// alert(info);
//                 $("#name").val(info[1]);
//                 $("#type").val(info[2]);

//                 // loadPermData(info[0])
//             },
//             error:function (xhr, ajaxOptions, thrownError){
//             	alert(thrownError);
//             }
//           });
// 	}   
</script>
<?php
	}
?>
<script type="text/javascript">

	function loadPermData(userid){

		var menuIds = [];
		var cheked = [];
		$('#menutable tbody tr').each( function( ) {
			var $this = $(this);
			// console.log($this.find('#menuid').text().trim())

			menuIds.push($this.find('#menuid').text().trim());
        } );
        // alert(menuIds);
        var idsLength =  parseInt(menuIds.length);

// var obj = jQuery.parseJSON( '{ "name": "John" }' );
// alert( obj.name === "John" );
		var token="view";
        var queryString = 'userid='+userid+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/userrole_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
	            // alert(response);
	            // $("#message").text(response);
	            var obj = $.parseJSON(response);
				
				  	// $('#menutable').ajax.reload();
				  	if(obj.length > 0){
				  		$("#submit").prop('disabled', true);
	         			$("#update").prop('disabled', false);
				  		for(i=0; i < obj.length; i++) {
					  		// console.log(parseInt(obj[i].id));
						  	// console.log(parseInt(obj[i].menuid));
						  	// console.log(obj[i].isCreate);
						  	// console.log(obj[i].isRead);
						  	// console.log(obj[i].isUpdate);
						  	// console.log(obj[i].isDelete);
						  	// console.log(obj[i].added_by_id);
						  	cheked.push(obj[i].menuid);

						  	// console.log("Found: "+parseInt(obj[i].menuid));
					  			
				  			$('input:checkbox[name="selectMenu['+obj[i].menuid+']"]').prop('checked',true);

						  	if(obj[i].isCreate == "true"){
						    	$('input:checkbox[name="isCreate['+obj[i].menuid+']"]').prop('disabled',false);
						  		$('input:checkbox[name="isCreate['+obj[i].menuid+']"]').prop('checked', true);
						  	}else{
								$('input:checkbox[name="isCreate['+obj[i].menuid+']"]').prop('disabled',false);
								$('input:checkbox[name="isCreate['+obj[i].menuid+']"]').prop('checked', false);
							}

						  	if(obj[i].isRead == "true"){
						    	$('input:checkbox[name="isRead['+obj[i].menuid+']"]').prop('disabled',false);
								$('input:checkbox[name="isRead['+obj[i].menuid+']"]').prop('checked', true);
						  	}else{
								$('input:checkbox[name="isRead['+obj[i].menuid+']"]').prop('disabled',false);
								$('input:checkbox[name="isRead['+obj[i].menuid+']"]').prop('checked', false);
							}

							if(obj[i].isUpdate == "true"){
						    	$('input:checkbox[name="isUpdate['+obj[i].menuid+']"]').prop('disabled',false);
								$('input:checkbox[name="isUpdate['+obj[i].menuid+']"]').prop('checked', true);
							}else{
								$('input:checkbox[name="isUpdate['+obj[i].menuid+']"]').prop('disabled',false);
								$('input:checkbox[name="isUpdate['+obj[i].menuid+']"]').prop('checked', false);
							}

							if(obj[i].isDelete == "true"){
						    	$('input:checkbox[name="isDelete['+obj[i].menuid+']"]').prop('disabled',false);
								$('input:checkbox[name="isDelete['+obj[i].menuid+']"]').prop('checked', true);
							}else{
								$('input:checkbox[name="isDelete['+obj[i].menuid+']"]').prop('disabled',false);
								$('input:checkbox[name="isDelete['+obj[i].menuid+']"]').prop('checked', false);
							}

						    if(obj[i].isCreate == "true" && obj[i].isRead == "true"
						    		  && obj[i].isUpdate == "true"  && obj[i].isDelete == "true"){

						    	$('input:checkbox[name="allpriviliges['+obj[i].menuid+']"]').prop('disabled',false);
						    	$('input:checkbox[name="allpriviliges['+obj[i].menuid+']"]').prop('checked',true);
						    }else{
						    	$('input:checkbox[name="allpriviliges['+obj[i].menuid+']"]').prop('disabled',false);
						    	$('input:checkbox[name="allpriviliges['+obj[i].menuid+']"]').prop('checked',false);
						    }
				  		}

					  	// alert(cheked);
					  	
				  	}
				  	else{
				  		// alert(1);
				  		$("#submit").prop('disabled', false);
	         			$("#update").prop('disabled', true);
				  	}

				  	for(j=0; j < menuIds.length; j++) {
				  		if(jQuery.inArray(menuIds[j], cheked) != -1) {
						    console.log(menuIds[j]+"is in array");

						} else {
						    console.log(menuIds[j]+"is NOT in array");
						    // console.log("Not Found: "+menuIds[i]);
				  			$('input:checkbox[name="isCreate['+menuIds[j]+']"]').prop('disabled',true);
						  	$('input:checkbox[name="isCreate['+menuIds[j]+']"]').prop('checked', false);
				  			$('input:checkbox[name="isRead['+menuIds[j]+']"]').prop('disabled',true);
							$('input:checkbox[name="isRead['+menuIds[j]+']"]').prop('checked', false);
				  			$('input:checkbox[name="isUpdate['+menuIds[j]+']"]').prop('disabled',true);
							$('input:checkbox[name="isUpdate['+menuIds[j]+']"]').prop('checked', false);
				  			$('input:checkbox[name="isDelete['+menuIds[j]+']"]').prop('disabled',true);
							$('input:checkbox[name="isDelete['+menuIds[j]+']"]').prop('checked', false);
				  			$('input:checkbox[name="allpriviliges['+menuIds[j]+']"]').prop('disabled',true);
						    $('input:checkbox[name="allpriviliges['+menuIds[j]+']"]').prop('checked',false);
						    $('input:checkbox[name="selectMenu['+menuIds[j]+']"]').prop('checked',false);
						} 
				  	}

				  	if($("#menutable tbody tr td:nth-child(1) input[type=checkbox]").not(':checked').length > 0){
						$("#selectall").prop("checked", false);
					}else{
						$("#selectall").prop("checked", true);
					}
				  	


            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}


</script>

<!--</body>-->
<!--</html>-->
<!---->
<!--</html>-->
<?php
	}
?>