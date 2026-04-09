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
	$constants->setTitle( "Engineer Group Entry" );

	$is_create = false;
	$is_read = false;
	$is_update = false;
	$is_delete = false;
	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "engrgroup_entry.php"){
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


?>

<!doctype html>
<html lang="en">
<head>
    <title>Engineer Group Entry</title>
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
	<!-- <link href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300|Material+Icons' rel='stylesheet' type='text/css'> -->
	<link href="../assets/newcss/googleapis.css" rel="stylesheet" />
    <link href="../assets/newcss/font-awesome.min.css" rel="stylesheet" />
    <link href="../assets/newcss/material-icon-css.css" rel="stylesheet" />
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
</head>


<div class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-6">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Engineer Group Entry Form</strong></h4>
					  <!-- <p class="category">Add Building Quitely</p> -->
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<span id="hidnidname" style="display: none;"><i>Current Engineer Group ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<input type="hidden"  name="adminsID" id="adminsID">
										<!-- <label id="editbuild"  class="control-label"></label> -->
										<input type="text" id="headgroup" name="headgroup" placeholder="Head of Group (Staff ID)" class="form-control" >
										<div id="dropdown1" style="margin-top: -10px; ">
									    	<select name="admin_id_list" id="admin_id_list" style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
										</div>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<input type="text" id="name" name="name" placeholder="Name" disabled="disabled" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<input type="text" id="location" name="location" placeholder="Location" disabled="disabled" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
							</div>
							
							<div class="row">
								<div class="col-md-12">
									<h5><b>Add Engineer in this group</b></h5>
									<!-- <div class="form-group label-floating is-empty">
										<select name="location" id="location" class="form-control">
									  		
									  	</select>
									  	
										<span class="material-input"></span>
									</div> -->
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										
										<div class="form-group label-floating is-empty">
											<label id="editbuildadd" class="control-label"> Type Building Address Here...</label>
											<textarea class="form-control" id="address" name="address" rows="3" data-gramm="true"></textarea>
											<span class="material-input"></span>
										</div>
									</div>
								</div>
							</div>
							

							<div class="row">
								<div class="col-md-12">
									
									  	<input type="checkbox" id="is_active" name="is_active" style="zoom: 2;  padding: 5px;" value="is_active" checked> <span style="font-size: 18px; color: #ff3000"> &nbsp;Is Active this Building? </span><br>
										<span class="material-input"></span>
									
								</div>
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
			<?php
				if($is_read){
			?>
			<div class="col-md-6">
				<div class="card">
					<div class="card-header" data-background-color="red" >
					  <h4 class="title"><strong>Building Data</strong></h4>
					  <p class="category"><span id="rowcount"></span> Building Found</p>
					</div>
					
					<div class="card-content table-responsive">

					   <div class="box clearfix" style="margin-top: 15px;">
					   

						<table class="table table-striped table-hover table-bordered" id="bootstrap-table">
							<thead class="text-primary">
								<tr style='text-align: center;'>
									<th style="text-align: center;"><b>#ID</b></th>
									<th style="text-align: center;"><b>Location</b></th>
									<th style="text-align: center;"><b>Building</b></th>
									<th style="text-align: center;"><b>Address</b></th>
									<th style="text-align: center;"><b>Status</b></th>
									<th style="text-align: center;"><b>Updated Date</b></th>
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
			<?php
			}
			?>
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

<script src="../assets/newjs/jquery-2.1.1.min" type="text/javascript"></script>
<script type="text/javascript">
/// On page start
	$(window).load(function() {
        loadData();
        loadCountry();
        $("#hidnidname").css("display", "none");
	});
// show Country on select option
	function loadCountry(){
		var token="showLocation";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/building_model.php",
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
/// Fetch Location Data;

	function loadData(){
		 var token="view";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/building_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// alert(response);
                // $("#datatable").html(response);
                $('#bootstrap-table > tbody:last-child').html(response);

                var count = $('#bootstrap-table tr').length-1;
                $("#rowcount").text(count);

            },
            error:function (xhr, ajaxOptions, thrownError){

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
	         var currentRow=$(this).closest("tr"); 
	         
	         var id=currentRow.find("td:eq(0)").text();
	         var building=currentRow.find("td:eq(2)").text();
	         var address=currentRow.find("td:eq(3)").text();
	         var status=currentRow.find("td:eq(4)").text().trim();
	         var locationid=currentRow.find("td:eq(1)").text().trim();
	         
	         currentRow.css("background","#D9FAA5");
	         $(this).closest("tr").siblings().add(this).css('background-color', '#fff');
	         // currentRow.css("color","#fff");
	         $("#hidnid").text(id);
	         // $("#hidnshort").text(categorysname);
	         // $("#hidndesc").text(categoryDesc);
	         $("#hidnidname").css("display", "inline");

	         $("#building").val(building);
	         $("#address").val(address);
	         if(parseInt(status) == 0){
			 	 $('#is_active').prop('checked', false);
			 }
			 else{
			 	$('#is_active').prop('checked', true);
			 }

			 $("#location").val(locationid).attr("selected","selected");

	         $("#location").focus().select();

	         $(".label-floating").removeClass("is-empty");
	         
	         $("#editbuild").text("Enter New Building Name");
	         $("#editbuildadd").text("Type New Building Address Here...");
	         $("#submit").prop('disabled', true);
	         $("#update").prop('disabled', false);
	         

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

   	$(document).ready(function(){
    	$("#bootstrap-table").on('click','.delete',function(){
	         var currentRow=$(this).closest("tr"); 
	         
	         var id=currentRow.find("td:eq(0)").text();
	         var building=currentRow.find("td:eq(2)").text();
	         var x = confirm("Are you sure you want to delete this Building : "+building+" ?");
	         var token="delete";
	         var queryString = 'build_id='+id+'&token='+ token;

			 if (x){
			 	jQuery.ajax({
				url: "../Models/building_model.php",
				data:queryString,
				type: "POST",
                success:function(response){
	                // alert(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Deleted Successfully</font>");
						demo.showNotification('top','center','Data Deleted Successfully','3');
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
			 }
		     	
			 else{}
			   	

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
        $("#submit").click(function(){
        	savedata();
        });

        $("#update").click(function(){
        	updatedata();
        });
   });
/// Save Method
   function savedata(){
   			$(".bubbles-wrapper").css("display", "inline");

	        var building=$("#building").val();
	        var address=$("#address").val();
	        var location_id = $("#location option").filter(":selected").val().trim();
			var location_name = $("#location option").filter(":selected").text().trim();
	        var status=0;
	        // var user=$("#txtcatname").val();
	        var user="Default";
	        var token="insert";

	        if($("#is_active").is(':checked')){
			     status = '1';
			} else {
			     status = '0';
			}

	        var queryString = 'location='+location_id+'&building='+building+'&address='+ address+'&status='+ status+'&user='+ user+'&token='+ token;
	        $("#hidnidname").css("display", "none");
				// alert(queryString);
			if(building.length == 0 || building==""){
	        	demo.showNotification('top','center','Please Enter Building Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#building").focus().select();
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
							demo.showNotification('top','center','Building Inserted Successfully','2');
							loadData();
							$("#building").val("");
							$("#address").val("");
							$('#location option').eq(0).prop('selected', true);
							$('#is_active').prop('checked', true);
		                	
		                }else{
		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
							demo.showNotification('top','center','Building Inserted Unsccessfully','4');
							$("#building").focus().select();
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
</body>
</html>

</html>
<?php
}
?>