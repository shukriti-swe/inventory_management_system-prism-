<?php

require_once( '../Constants/constants.php' );
require_once( '../Controllers/brand_controller.php' );
require_once( '../Controllers/useraction.php' );
$user_cntrl = new useraction_controller();
$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

$constants = new constants();
$constants->setTitle( "Brand Entry" );

$brand_cntrl = new brand_controller();

$brand_data = $brand_cntrl->BrandInfo();


$is_create = false;
$is_read = false;
$is_update = false;
$is_delete = false;
foreach ($menuarray as $key=>$value)
{
	if($value['url'] == "brand_entry.php"){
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
	<meta charset="utf-8"/>
	<link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png"/>
	<link rel="icon" type="image/png" href="../assets/img/favicon.png"/>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
	<title> Brand | Inventory Management </title>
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
						<h4 class="title"><b>Brand Entry Form</b></h4>
						<p class="category">Add Brand Quitely</p>
					</div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<div class="row">
								<div class="col-md-8">
									<span id="hidnidname" style="display: none;">Current Brand Name is: <span id="hidnbrand" style="font-weight: bold; font-size: 16px;"></span></span>
								
									<div class="form-group label-floating is-empty">
										<label id="afteredit" class="control-label">Brand Name</label>
										<input type="text" required="" id="txtbrand" name="txtbrand" class="form-control">
										<span class="material-input"></span>
									</div>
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
			</div>
			<?php
				if($is_read){
			?>
			<div class="col-md-5">
				<div class="card">
					<div class="card-header" data-background-color="red">
						<h4 class="title"><b>Brand Data</b></h4>
						<p class="category"><span id="rowcount"></span> Brand Found</p>
					</div>
					<div class="card-content table-responsive">
					<div class="col-md-12"  style="margin-top: -7%; margin-bottom: -5%;" >
					
					</div>

					<div class="box clearfix" >
						<table class='table table-bordered' id='bootstrap-table' data-page-length='5'> 
							<thead class='text-primary'>
								<tr>
									<th style='text-align: center;'><b>ID</b></th>
									<th style="text-align: center;"><b>Name</b></th>
									<th align="center" style="text-align: center;"><b>Action</b></th>
								</tr>
							</thead>
							<tbody>
							<span id="datatable"></span>	
<!-- <tr id="datatable">
</tr> -->
							</tbody></table>
								
					</div> 
				</div>
			</div>
		</div>
		<?php
				}
			?>
	</div>
</div>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>
<script>

/// Bootstrap-Table Control

    jQuery(document).ready(function ($){
        $('#bootstrap-table').bdt({
            showEntriesPerPageField: 1,
            showSearchForm: 1,
        });
    });
    $(document).ready( function () {

		$(".search-form").submit(function(){
			//alert('Form is submitting....');
			// Or Do Something...
			return false;
		});
		$( ".search-form" ).keypress(function() {
		  return event.keyCode != 13;
		});
    });
	
</script>


<!-- <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script> -->
<script src="../assets/newjs/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">
/// On page start
	$(window).load(function() {
        loadData();
        $("#hidnidname").css("display", "none");
	});

/// Fetch Brand Data;

	function loadData(){
		 var token="view";
        var queryString = 'brand=0&token='+ token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/brand_model.php",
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
</script>
<?php
	if($is_update){
?>
<script type="text/javascript">

/// Data EDIT Delete

	$(document).ready(function(){

	    $("#bootstrap-table").on('click','.edit',function(){
	         var currentRow=$(this).closest("tr"); 
	         
	         var col1=currentRow.find("td:eq(0)").text();
	         var col2=currentRow.find("td:eq(1)").text();

	         currentRow.css("background","#D9FAA5");
	         
	         $("#hidnbrand").text(col2);
	         $("#hidnidname").css("display", "inline");afteredit
	         $("#afteredit").text("Enter New Brand Name");submit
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
	         var brand=currentRow.find("td:eq(1)").text();
	         var x = confirm("Are you sure you want to delete this brand : "+brand+" ?");
	         var token="delete";
	         var queryString = 'brand='+brand+'&token='+ token;

			 if (x){
			 	jQuery.ajax({
				url: "../Models/brand_model.php",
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

         $("#txtbrand").keyup(function () {
 			
			if(event.keyCode == 13){


 				if($("#submit").prop('disabled')){
 					// alert("Submit Button: disabled");
		  			// updatedata();
		  			$("#update").trigger("click")
 				}
		  		else{
		  			// alert("update Button: disabled");
		  			// savedata();
		  			$("#submit").trigger("click")
		  		}
		  	}
		});
        $("#update").click(function(){
        	updatedata();
        });
   });
/// Save Method
   function savedata(){
   		$(".bubbles-wrapper").css("display", "inline");

	        var brand=$("#txtbrand").val();
	        var token="insert";
	        var queryString = 'brand='+brand+'&token='+ token;
	        $("#hidnidname").css("display", "none");
				// alert(queryString);
			if(brand.length == 0 || brand==""){
	        	demo.showNotification('top','center','Please Enter Brand Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#txtbrand").focus().select();
	        }else{
				jQuery.ajax({
					url: "../Models/brand_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                // alert(response);
		                if (response.trim() == "true") {
							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
							demo.showNotification('top','center','Brand Inserted Successfully','2');
							loadData();
							$("#txtbrand").val("");
		                	
		                }else{
		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
							demo.showNotification('top','center','Brand Inserted Unsccessfully','4');
							$("#txtbrand").focus().select();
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

	        var brand=$("#txtbrand").val();
	        var crntbrand=$("#hidnbrand").text();
	        var token="update";
	        var queryString = 'brand='+brand+'&crntbrand='+crntbrand+'&token='+token;
	        // alert(queryString);
	        if(brand.length == 0 || brand==""){
	        	demo.showNotification('top','center','Please Enter Brand Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#txtbrand").focus().select();
	        }else{
	        	jQuery.ajax({
				url: "../Models/brand_model.php",
				data:queryString,
				type: "POST",
	            success:function(response){
	                // alert(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
						demo.showNotification('top','center','Brand Updated Successfully','2');
						loadData();
						$("#txtbrand").val("");
						$("#hidnidname").css("display", "none");
						$("#submit").prop('disabled', false);
	         			$("#update").prop('disabled', true);

	         			$("#afteredit").text("Enter Brand Name");submit
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
						demo.showNotification('top','center','Brand Updated Unsccessfully','4');
						$("#txtbrand").focus().select();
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

</html>

