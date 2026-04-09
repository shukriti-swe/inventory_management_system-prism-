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
	$constants->setTitle( "External Product Entry" );


	// if(isset($_POST['submit_data'])){
	// 	$parts = $_POST["parts"];
	// 	$value = $_POST["valuetag"];
	// 	echo count($parts);

	// 	for($i = 0; $i<count($parts)-1; $i++){
	// 		echo " Value[".$i."] :\t".$parts[$i]."  parts[".$i."]: ".$value[$i].",<br>";
	// 	}

	// }

	$is_create = false;
	$is_read = false;
	$is_update = false;
	$is_delete = false;
	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "extPdt_entry.php"){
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
    <title>External Product Entry</title>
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
	<!-- <link href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300|Material+Icons' rel='stylesheet' type='text/css'>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" /> -->

</head>


<div class="content">
	<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user'] ?>">

	<div class="container-fluid">
		<div class="row">
			<div class="col-md-6">
				<div class="card">
					<div class="card-header" data-background-color="green">

					  <h4 class="title"><strong>External Product Entry(Temporary)</strong></h4>
					  	
					 	<!-- <div class="form-group label-floating is-empty pull-right" style="margin-top: -5%">
							<label class="control-label" style="color: yellow">Search...</label>
							<input type="text"   name="txt_src" class="form-control" style="color:yellow">
							<span class="material-input"></span>
						</div>		 -->
					  <p class="category">Add Product Quitely</p>

											
										 	
						
				  </div>

					<div class="card-content">

						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<span id="hidniditem" style="display: none;"><i>Current Product ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
							<div class="row">
								<div class="col-md-5">
									<div class="form-group label-floating is-empty">
									  	<!-- <select id="category" name="category" class="form-control">
									  	</select> -->
									  	<select name="category" id="category" class="form-control" style="overflow: auto;">


									  		<option value="null">Select Category</option>
									  		
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								<!-- <div class="col-md-5">
									<div  class="form-group label-floating is-empty"> -->
									  	<!-- <select id="category" name="category" class="form-control">
									  	</select> -->
									  	<!-- <select name="brand" id="brand" class="form-control"> -->
											<!-- <option value="null">Select Brand</option> -->
									  		<!-- <option>Select a Brand</option>
									  		<option>Apple</option>
									  		<option>Dell</option>
									  		<option>Asus</option>
									  		<option>Lenovo</option>
									  		<option>HP</option> -->
									  	<!-- </select> -->
									<!-- </div> -->
								<!-- </div> -->
							</div>
							<!-- <div class="row">
								<div class="col-md-6">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="lblmodel">Enter Model No </label>
										<input type="text" class="form-control" name="txtmodel" id="txtmodel">
										
									</div>
								</div>
							</div> -->
						
							
							
							<?php

								if($is_update){
							?>
							<!-- <button type="submit" id="update" disabled="true" class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
								<font size='2'><b><i class="fa fa-edit"></i> UPDATE</b>
								</font>
							</button> -->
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
							<!-- <input type="submit" name="submit_data" value="Submit"> -->
							<div class="clearfix"></div>
						</form>
					</div>
				</div>
			</div>
			<?php
				if($is_read){
			?>
			<div class="col-md-6">
				<div class="card">
					<div class="card-header" data-background-color="red">
					  <h4 class="title"><strong>External Product Data</strong></h4>
					  <p class="category"><span id="rowcount"></span> Data Found</p>
					</div>
					
					<div class="card-content table-responsive">
					   <div class="box clearfix" style="margin-top: 2%">
					   

						<table class="table table-striped table-hover table-bordered" id="bootstrap-table">
							<thead class="text-primary">
								<tr style='text-align: center;'>
									<th style="text-align: center;"><b>Category ID</b></th>
									<th style="text-align: center;"><b>Category</b></th>
									<!-- <th style="text-align: center;"><b>Brand ID</b></th> -->
									<!-- <th style="text-align: center;"><b>Model</b></th> -->
									<!-- <th style="text-align: center;"><b>Have Serial</b></th> -->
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
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js"></script> -->
<script type="text/javascript">

//     $(document).ready(function() {

//       $(".add-more").click(function(){ 
//           var html = $(".copy").html();
//           $(".after-add-more").after(html);
//       });

//       $("body").on("click",".remove",function(){ 
// //		  alert('2');
//           $(this).parents(".control-group").remove();
//       });
	
//     });

</script>


<script>
    jQuery(document).ready(function ($){
        $('#bootstrap-table').bdt({

            showEntriesPerPageField: 1,
            showSearchForm: 1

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

		$("#category").select2({
				  // data: country
		});
		$("#brand").select2({
				  // data: country
		});
    });
</script>


<script type="text/javascript">
/// On page start
	$(window).load(function() {
        loadData();
        // loadBrand();
        laodcategory();
        // $("#hidniditem").css("display", "none");
	});
// show category on select option
	function laodcategory(){
		var token="showCategory";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/extpdt_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// alert(response);
                // $("#datatable").html(response);
                $('#category').html(response);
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
                // $("#datatable").html(response);
                $('#brand').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}

/// Fetch Category Role Data;

	function loadData(){
		var token="viewExt";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/extpdt_model.php",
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
</script>
<?php
	if($is_update){
?>
<script type="text/javascript">
	$(document).ready(function(){

	    $("#bootstrap-table").on('click','.edit',function(){
	         var currentRow=$(this).closest("tr"); 
	         
	         var categoryID=currentRow.find("td:eq(0)").text().trim();
	         var category1=currentRow.find("td:eq(1)").text().trim();
	         // var brand1=currentRow.find("td:eq(2)").text().trim();
	         // var model1=currentRow.find("td:eq(3)").text().trim();
	         // var serial=currentRow.find("td:eq(3)").text().trim();
	         
	         currentRow.css("background","#D9FAA5");

	         $(this).closest("tr").siblings().add(this).css('background-color', '#fff');
	         $("#hidniditem").css("display", "inline");
	         $("#hidnid").text(categoryID);
	         // $("#txtmodel").val(model1);

	         
	         $("#category").select2().val(categoryID).trigger("change"); /// for select2 jquery select option
			 // $("#brand").select2().val(brand1).trigger("change"); /// for select2 jquery select option
			
	         // $(".label-floating").removeClass("is-empty");
	         
	         // $("#lblmodel").text("Enter New Model");
	         $("#submit").prop('disabled', false);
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
	         
	         var catid=currentRow.find("td:eq(0)").text().trim();
	         var cat=currentRow.find("td:eq(1)").text().trim();

	         var x = confirm("Are you sure want to delete this external category : "+cat+" ?");
	         var token="delExt";
	         var queryString = 'catid='+catid+'&token='+token;
	         	// alert(queryString);
			 if (x){
			 	jQuery.ajax({
				url: "../Models/extpdt_model.php",
				data:queryString,
				type: "POST",
                success:function(response){
	                // alert(response);
	                console.log(response);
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

	        // var modelno=$("#txtmodel").val().trim();

			var category_id = $("#category option").filter(":selected").val().trim();
			var category_name = $("#category option").filter(":selected").text().trim();
			
			// var brand_id = $("#brand option").filter(":selected").val().trim();
			// var brand_name = $("#brand option").filter(":selected").text().trim();

			// var user="Default";
	  //      	var userid=$("#loginid").val().trim();
	        var token="insExt";

	        if(category_id != "null"){
	        	// var queryString = 'category='+category_id+'&brand='+ brand_id+'&modelno='+ modelno+'&user='+ user+'&userid='+ userid+'&token='+ token;
	        	var queryString = 'categoryid='+category_id+'&category='+ category_name+'&token='+ token;

		        $("#hidnidname").css("display", "none");
					// alert(queryString);
				if(category_id == "null"){
		        	demo.showNotification('top','center','Please Enter Category','4');
		        	$(".bubbles-wrapper").css("display", "none");
		        	$("#category").focus().select();
		        }
		   //      else if(brand_id == "null"){
		   //      	demo.showNotification('top','center','Please Enter Brand','4');
		   //      	$(".bubbles-wrapper").css("display", "none");
		   //      	$("#brand").focus().select();
		   //      }else if (modelno.length == 0 || modelno=="") {
					// demo.showNotification('top','center','Please Enter Model','4');
		   //      	$(".bubbles-wrapper").css("display", "none");
		   //      	$("#txtmodel").focus().select();
	    //     	}
	        	else{
					jQuery.ajax({
						url: "../Models/extpdt_model.php",
						data:queryString,
						type: "POST",
			            success:function(response){
			                // alert(response);
			                console.log(response);
			                if (response.trim() == "true") {
								demo.showNotification('top','center','External Product Category Inserted Successfully','2');
								loadData();

								// $("#txtmodel").val("");
								$("#category").select2().val("null").trigger("change"); /// for select2 jquery select option
			 					// $("#brand").select2().val("null").trigger("change"); /// for select2 jquery select option

			                	
			                }else{
								demo.showNotification('top','center','External Product Category Inserted Unsccessfully','4');
								$("#category").focus().select();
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
	        else{
	        	demo.showNotification('top','center','Please Select Vaild Category','3');
	        }
	        
   }
/// Update Method
   function updatedata(){
   			$(".bubbles-wrapper").css("display", "inline");

 			var pdtid=$("#hidnid").val().trim();
	        var modelno=$("#txtmodel").val().trim();

			var category_id = $("#category option").filter(":selected").val().trim();
			var category_name = $("#category option").filter(":selected").text().trim();
			
			var brand_id = $("#brand option").filter(":selected").val().trim();
			var brand_name = $("#brand option").filter(":selected").text().trim();

			var user="Default";
	       	var userid=$("#loginid").val().trim();
	        var token="update";

	        var queryString = 'pdtid='+pdtid+'&category='+category_id+'&brand='+ brand_id+'&modelno='+ modelno+'&user='+ user+'&userid='+ userid+'&token='+ token;
	        // alert(queryString);
	        if(category_id == "null"){
	        	demo.showNotification('top','center','Please Enter Category','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#category").focus().select();
	        }else if(brand_id == "null"){
	        	demo.showNotification('top','center','Please Enter Brand','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#brand").focus().select();
	        }else if (modelno.length == 0 || modelno=="") {
				demo.showNotification('top','center','Please Enter Model','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#txtmodel").focus().select();
        	}
        	else{
        	jQuery.ajax({
					url: "../Models/extpdt_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
                		console.log(response);
		                if (response.trim() == "true") {
							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
							demo.showNotification('top','center','External Product Updated Successfully','2');
							loadData();

							// $('.category option[value="null"]').prop('selected', 'selected');
							$("#txtmodel").val("");
							$("#lblmodel").text("Enter Model");
							$("#category").select2().val("null").trigger("change"); /// for select2 jquery select option
		 					$("#brand").select2().val("null").trigger("change"); /// for select2 jquery select option

							$("#submit").prop('disabled', false);
         					$("#update").prop('disabled', true);
			                	
		                }else{
		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
							demo.showNotification('top','center','External Product Updated Unsccessfully','4');
							$("#category").focus().select();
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