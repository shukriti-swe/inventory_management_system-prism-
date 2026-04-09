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
	$constants->setTitle( "Category Role Management" );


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
		if($value['url'] == "category_role.php"){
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

<div class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-6">
				<div class="card">
					<div class="card-header" data-background-color="green">

					  <h4 class="title"><strong>Category Specification</strong></h4>
					  	
					 	<!-- <div class="form-group label-floating is-empty pull-right" style="margin-top: -5%">
							<label class="control-label" style="color: yellow">Search...</label>
							<input type="text"   name="txt_src" class="form-control" style="color:yellow">
							<span class="material-input"></span>
						</div>		 -->
					  <p class="category">Add Specification Quitely</p>

											
										 	
						
				  </div>

					<div class="card-content">

						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
						<!-- 	<span id="hidniditem" style="display: none;"><i>Current Category ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> <i>And Item is:</i> <span id="hidnitem" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span> -->
							<div class="row">
								<div class="col-md-7">
									<div class="form-group label-floating is-empty">
									  	<!-- <select id="category" name="category" class="form-control">
									  	</select> -->
									  	<select name="category" id="category" class="form-control" style="overflow: auto;">


									  		<option value="null">Select Category</option>
									  		
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								
							</div>
							
						
							
							<div class="row">
								<div class="col-md-12">
									<div class="form-group label-floating is-empty">
										<label ><b>Specification Item</b></label>
									
									</div>
									<!-- <div class="input-group control-group after-add-more"> -->
<!--									  <input type="text" name="addmore[]" class="form-control" placeholder="Enter Name Here">-->
									  <!-- <div class="input-group-btn"> 
										<button class="btn btn-success add-more" type="button"><i class="glyphicon glyphicon-plus"></i> Add</button>
									  </div>
									</div> -->
									
									<!-- Copy Fields -->
									<div class="copy" iaaaad="">
										<span class="tutorial"><b style="color: #ff2000">Tutorial:</b> <br>1. Please don't add <i> comma ( , ) </i> as input on Item Value. <br>
																					2. For remove an Item Value using this command <i> ( r- 'value' )</i> </span>
										<div class="control-group input-group">
										<div class="col-md-5">
											<div class="form-group label-floating is-empty">
												<label class="control-label">Enter Item Here </label>
												<input type="text" id="item" name="item" class="form-control" >
												<span class="material-input"></span>
												<div id="crntvaluediv" style="display: none;" ><b>Current Item Name:</b> <span class="crntvalue"></span></div>
											</div>

										</div>
								
										<div class="col-md-7">

											<div class="form-group label-floating is-empty">
												<label class="control-label">Enter Item Value </label>
												<input type="text" id="valuetag" autocomplete="off" onkeyup="getValue(this,event)" name="valuetag" class="quantity form-control " >
												<input type="text" readonly="true" id="finalvalue" name="finalvalue" class="form-control">

												<!-- <input type="hidden"  id="crntvalue" name="crntvalue" class="form-control"> -->
											 
												
											</div>

										</div>
										<!-- 	<div class="card table-responsive">
												<table width="200px" class="table table-striped table-hover table-bordered" name="addtag[]" id="addtag">
												    <tr>
												   
												    </tr>
												</table>
											</div>	 -->
										<!-- <div class="col-md-6">
											<div class="form-group label-floating is-empty">
												<label class="control-label">Enter Value Here </label>
												<input type="text"  name="partsvalue[]" class="form-control" >
												<span class="material-input"></span>
											</div>
											
										</div> -->
											<!-- <div class="input-group-btn"> 
											
										 	 <button class="btn-danger pull-right remove" style="margin-left:5px; width: 40px; height: 35px;" type="button"><i class="material-icons">delete_forever</i></button>
										</div> -->
									</div>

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
					  <h4 class="title"><strong>Category Specification Data</strong></h4>
					  <p class="category"><span id="rowcount"></span> Data Found</p>
					</div>
					
					<div class="card-content table-responsive" style="overflow: auto;">
<!--
					<div class="col-md-12"   >
						<form class="navbar-form navbar-right" role="search">
							<div class="form-group is-empty">
								<input type="text" class="form-control" placeholder="Search... ">
								<span class="material-input"></span>
								<span class="material-input"></span>
							</div>
							<button type="submit" class="btn btn-white btn-round btn-just-icon"><em class="material-icons">search</em>
							<div class="ripple-container"></div>
                    		</button>
						
						</form>
					</div>
-->
					   <div class="box clearfix" style="margin-top: 2%">
					   

						<table class="table table-striped table-hover table-bordered" id="bootstrap-table">
							<thead class="text-primary">
								<tr style='text-align: center;'>
									<th style="text-align: center;"><b>#ID</b></th>
									<th style="text-align: center;"><b>Category</b></th>
									<th style="text-align: center;"><b>Item</b></th>
									<th style="text-align: center;"><b>Item Value</b></th>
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
	// $(document).on("keypress", "form", function(event) { 
	//     return event.keyCode != 13;
	// });

// item add
	function getValue(val,event){
		var key = event.charCode ? event.charCode : event.keyCode ? event.keyCode : 0;
 		
		if((key === "Enter" || key == 13)  && val.value.trim().search(",") < 0){
			var input_value = val.value.trim();
			var lat_val =  $("#finalvalue").val().trim();
			var chekEntry = "true";

			if(input_value.search("r-") != -1){
				  
			    var string = input_value.split("r-");
			    demo.showNotification('top','center','<font size="4"> Remove Command Found. Value is: '+string[1].trim()+'</font>','3');
			    lat_val = lat_val.replace(string[1].trim()+',','');
			    // alert(lat_val.trim());
			    chekEntry = "false";
			    jQuery("#valuetag").focus().select();

			    // alert(string[1].trim());
			}

			else if(lat_val.length > 0){
				var single_tag = lat_val.split(",");
				for(var i=0;i<single_tag.length-1;i++){

					 if(input_value == single_tag[i]){
						demo.showNotification('top','center','<font size="4"> You Already Add This Value: "'+input_value+'"	</font>','4');
		        		// alert(single_tag[i]+" Match= "+input_value);
		        		chekEntry = "false";
		        		jQuery("#valuetag").focus().select();
					}

		    	}
				
			}
			if(chekEntry=="true"){
				if(input_value.length != 0 || input_value != ""){
					lat_val = lat_val +input_value+",";
					// val.value("");
					jQuery("#valuetag").val("");
				}
				
			}
			jQuery("#finalvalue").val(lat_val);
	 	}	
	}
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
    });
</script>


<script type="text/javascript">
/// On page start
	$(window).load(function() {
        loadData();
        laodcategory();
        // $("#hidniditem").css("display", "none");
	});
// show category on select option
	function laodcategory(){
		var token="showcategory";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/category_role_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#category').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}

/// Fetch Category Role Data;

	function loadData(){
		var token="view";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/category_role_model.php",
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
	         
	         var id=currentRow.find("td:eq(0)").text().trim();
	         var category=currentRow.find("td:eq(1)").text().trim();
	         var cat_item=currentRow.find("td:eq(2)").text().trim();
	         var item_value=currentRow.find("td:eq(3)").text().trim();
	         // var serial=currentRow.find("td:eq(3)").text().trim();
	         
	         currentRow.css("background","#D9FAA5");

	         $(this).closest("tr").siblings().add(this).css('background-color', '#fff');

	         $("#finalvalue").val(item_value);
	         $(".crntvalue").text(cat_item);
	         $("#item").val(cat_item);

	         $("#crntvaluediv").css("display", "inline");
			
	         // alert(category);
	         // $('#category').find("option[text=" + category + "]").attr("selected", true);
	         $("#category").select2().val(id).trigger("change"); /// for select2 jquery select option
			 
			 // $('#category option[value='+id+']').attr('selected', true);
			 // $('#category').val=id;
			 // if(parseInt(serial) == 0){
			 // 	 $('#is_serial').prop('checked', false);
			 // }
			 // else{
			 // 	$('#is_serial').prop('checked', true);
			 // }
			// $('#is_serial').prop('disabled', true);

			$('#category').prop( "disabled", true );
			$("#valuetag").focus();
	         // $("#txtcatname").focus().select();

	         $(".label-floating").removeClass("is-empty");
	         
	         $("#item").text("Enter New Item Name");
	         $("#finalvalue").text("Enter New Item Value");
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
	         
	         var id=currentRow.find("td:eq(0)").text().trim();
	         var item=currentRow.find("td:eq(2)").text().trim();
	         // var category=currentRow.find("td:eq(1)").text();
	         var x = confirm("Are you sure you want to delete this category : "+item+" ?");
	         var token="delete";
	         var queryString = 'cat_id='+id+'&item_name='+item+'&token='+token;
	         	// alert(queryString);
			 if (x){
			 	jQuery.ajax({
				url: "../Models/category_role_model.php",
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

	        var cat_item=$("#item").val().trim();
	        var cat_item_value=$("#finalvalue").val().trim();
	       

			var category_id = $("#category option").filter(":selected").val().trim();
			var category_name = $("#category option").filter(":selected").text().trim();
	

			
	        var user="Default";
	        var token="insert";

	        if(category_id != "null"){
	        	var queryString = 'cat_id='+category_id+'&cat_item='+ cat_item+'&itemvalue='+ cat_item_value+'&user='+ user+'&token='+ token;
		        $("#hidnidname").css("display", "none");
					// alert(queryString);
				if(cat_item.length == 0 || cat_item==""){
		        	demo.showNotification('top','center','Please Enter Category Item','4');
		        	$(".bubbles-wrapper").css("display", "none");
		        	$("#item").focus().select();
		        }else if (cat_item_value.length == 0 || cat_item_value=="") {
					demo.showNotification('top','center','Please Enter Category Item Value','4');
		        	$(".bubbles-wrapper").css("display", "none");
		        	$("#finalvalue").focus().select();
	        	}
	        	else{
					jQuery.ajax({
						url: "../Models/category_role_model.php",
						data:queryString,
						type: "POST",
			            success:function(response){
			                // alert(response);
			                if (response.trim() == "true") {
								// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
								demo.showNotification('top','center','Category Role Inserted Successfully','2');
								loadData();

								// $('.category option[value="null"]').prop('selected', 'selected');
								$("#item").val("");
								$("#finalvalue").val("");
								$("#cat_item_value").val("");

			                	
			                }else{
			                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
								demo.showNotification('top','center','Category Role Inserted Unsccessfully','4');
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
	        else{
	        	demo.showNotification('top','center','Please Select Vaild Category','3');
	        }
	        
   }
/// Update Method
   function updatedata(){
   			$(".bubbles-wrapper").css("display", "inline");
 			var cat_item=$("#item").val().trim();
	        var cat_item_value=$("#finalvalue").val().trim();
	        var crnt_item=$(".crntvalue").text().trim();


			var category_id = $("#category option").filter(":selected").val().trim();
			var category_name = $("#category option").filter(":selected").text().trim();
	        // var user=$("#txtcatname").val();
	        var user="Default";
	        var token="update";

	        var queryString = 'cat_id='+category_id+'&cat_new_item='+cat_item+'&cat_item='+crnt_item+'&itemvalue='+ cat_item_value+'&user='+ user+'&token='+ token;
	        // alert(queryString);
	        if(cat_item.length == 0 || cat_item==""){
	        	demo.showNotification('top','center','Please Enter Category Item','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        }else if (cat_item_value.length == 0 || cat_item_value=="") {
				demo.showNotification('top','center','Please Enter Category Item Value','4');
	        	$(".bubbles-wrapper").css("display", "none");
        	}
        	else{
        	jQuery.ajax({
					url: "../Models/category_role_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
                // alert(response);
		                if (response.trim() == "true") {
								// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
								demo.showNotification('top','center','Category Role Updated Successfully','2');
								loadData();

								// $('.category option[value="null"]').prop('selected', 'selected');
								$("#item").val("");
								$("#cat_item_value").val("");
								$("#finalvalue").val("");
								$('#category option[value=null]').attr('selected', true);	
								$("#crntvaluediv").css("display", "none");
								$('#category').prop('disabled', false);
								$("#submit").prop('disabled', false);
	         					$("#update").prop('disabled', true);
			                	
		                }else{
		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
							demo.showNotification('top','center','Category Role Updated Unsccessfully','4');
							$("#item").focus().select();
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

<?php
}
?>