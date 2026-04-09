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
	$constants->setTitle( "Category Entry" );

	$is_create = false;
	$is_read = false;
	$is_update = false;
	$is_delete = false;
	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "category_entry.php"){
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


<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user'] ?>">
<div class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-5">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Category Entry Form</strong></h4>
					  <p class="category">Add Category Quitely</p>
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<span id="hidnidname" style="display: none;"><i>Current Category ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
							<div class="row">
								
								<div class="col-md-10">
									<div class="form-group label-floating is-empty">
										<label id="editnamelabel" class="control-label">Category Name</label>
										<input type="text" id="txtcatname" name="txtcatname" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
								
							</div>
							<div class="row">
								
								<div class="col-md-10">
									<div class="form-group label-floating is-empty">
										<label id="editsnamelabel"  class="control-label">Short Name (* Should Be 3 Digit)</label>
									  <input type="text" maxlength="6"  style="text-transform:uppercase" id="txtshortname" name="txtshortname" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
							</div>
							
							<div class="row">
								<div class="col-md-10">
									<div class="form-group">
										
										<div class="form-group label-floating is-empty">
											<label id="editdesclabel"  class="control-label"> Type Description Here...</label>
											<textarea class="form-control" id="txtdesc" name="txtdesc"  rows="3" data-gramm="true"></textarea>
											<span class="material-input"></span>
										</div>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-5">
									<div class="form-group label-floating ">
										<!-- <label class="control-label">Have Serial No?</label> -->
									  <!-- <input type="text" class="form-control"> -->
									  	<input type="checkbox" id="is_serial" name="is_serial" style="zoom: 2;  padding: 5px;" value="is_serial" checked> <span style="font-size: 18px; color: #ff3000"> &nbsp;Have Serial No? </span><br>
										<span class="material-input"></span>
									</div>
								</div>

								<!-- <div class="col-md-7">
									<div class="form-group label-floating ">
										<input type="radio" id="staff" style="zoom: 2;  padding: 5px;" name="type" value="to_staff" checked><span style="font-size: 15px; "> Assign to Staff</span>&nbsp;
  										<input type="radio" id="dept" style="zoom: 2;  padding: 5px;" name="type" value="to_department"><span style="font-size: 15px; "> Assign to Department</span>
									  	
										<span class="material-input"></span>
									</div>
								</div> -->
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
			<div class="col-md-7">
				<div class="card">
					<div class="card-header" data-background-color="red">
					  <h4 class="title"><strong>Category Data</strong></h4>
					  <p class="category"><span id="rowcount"></span> Category Found</p>
					</div>
					
					<div class="card-content table-responsive">

					   <div class="box clearfix" style="margin-top: 2%">
					   

						<table class="table table-striped table-hover table-bordered" id="bootstrap-table">
							<thead class="text-primary">
								<tr style='text-align: center;'>
									<th style="text-align: center;"><b>#ID</b></th>
									<th style="text-align: center;"><b>Name</b></th>
									<th style="text-align: center;"><b>Short Name</b></th>
									<th style="text-align: center;"><b>Description</b></th>
									<th style="text-align: center;"><b>Have<br>Serial</b></th>
									<!-- <th style="text-align: center;"><b>Assign<br>Type</b></th> -->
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
<!--
<script src="http://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script src="../assets/js/vendor/bootstrap.min.js" type="text/javascript"></script>
-->
<script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>
<script>
	// $(document).on("keypress", "form", function(event) { 
	//     return event.keyCode != 13;
	// });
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
		
    });
</script>

    <script type="text/javascript" src="../assets/newjs/jquery-2.1.1.min.js"></script>
<script type="text/javascript">
/// On page start
	$(window).load(function() {
        loadData();
        $("#hidnidname").css("display", "none");
	});

/// Fetch Brand Data;

	function loadData(){
		 var token="view";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/category_model.php",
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
	         
	         var id=currentRow.find("td:eq(0)").text();
	         var category=currentRow.find("td:eq(1)").text();
	         var categorysname=currentRow.find("td:eq(2)").text();
	         var categoryDesc=currentRow.find("td:eq(3)").text();
	         var serial=currentRow.find("td:eq(4)").text().trim();
	         var assigntype=currentRow.find("td:eq(5)").text().trim();



	         $(".label-floating").removeClass("is-empty");
	         
	         $("#editnamelabel").text("Enter New Category Name");
	         $("#editdesclabel").text("Type Update Description Here...");
	         $("#editsnamelabel").text("Enter New Short name(* Should be 3 Digit)");
	         $("#submit").prop('disabled', true);
	         $("#update").prop('disabled', false);
	         
	         currentRow.css("background","#D9FAA5");
	         $(this).closest("tr").siblings().add(this).css('background-color', '#fff');
	         // currentRow.css("color","#fff");
	         $("#hidnid").text(id);
	         // $("#hidnshort").text(categorysname);
	         // $("#hidndesc").text(categoryDesc);
	         $("#hidnidname").css("display", "inline");

	         $("#txtcatname").val(category);
	         $("#txtshortname").val(categorysname);
	         $("#txtdesc").val(categoryDesc);
	         
	         if(assigntype != "")
	         	$("input[type=radio][value="+assigntype+"]").attr('checked','checked');
	         else
	     		$("#staff").prop("checked", true)
	         
	         if(parseInt(serial) == 0){
			 	 $('#is_serial').prop('checked', false);
			 }
			 else{
			 	$('#is_serial').prop('checked', true);
			 }


	         $("#txtcatname").focus().select();

	         
	         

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
	         var category=currentRow.find("td:eq(1)").text();
	         var x = confirm("Are you sure you want to delete this category : "+category+" ?");
	         var token="delete";
	         var queryString = 'id='+id+'&token='+ token;

			 if (x){
			 	jQuery.ajax({
				url: "../Models/category_model.php",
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

	        var catename=$("#txtcatname").val();
	        var cateSname=$("#txtshortname").val();
	        var desc=$("#txtdesc").val();

	        var desc=$("#txtdesc").val();
	        var hasSerial = '0';

	        var user=$("#loginid").val().trim();
	        var token="insert";

	        if($("#is_serial").is(':checked')){
			     hasSerial = '1';
			} else {
			     hasSerial = '0';
			}

			// var assigntype = $("input[name='type']:checked").val();
            var assigntype = "";


	        var queryString = 'catname='+catename+'&shortname='+ cateSname+'&desc='+ desc+'&is_serial='+hasSerial+'&assigntype='+assigntype+'&user='+ user+'&token='+ token;
	        $("#hidnidname").css("display", "none");
				// alert(queryString);
			if(catename.length == 0 || catename==""){
	        	demo.showNotification('top','center','Please Enter Category Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#txtcatname").focus().select();
	        }else if (cateSname.length == 0 || cateSname=="") {
				demo.showNotification('top','center','Please Enter Category Short Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#txtshortname").focus().select();
        	}
        	else{
				jQuery.ajax({
					url: "../Models/category_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                // alert(response);
		                if (response.trim() == "true") {
							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
							demo.showNotification('top','center','Category Inserted Successfully','2');
							loadData();
							$("#txtcatname").val("");
							$("#txtshortname").val("");
							$("#txtdesc").val("");
							$("#staff").prop("checked", true)
		                	
		                }else{
		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
							demo.showNotification('top','center','Category Inserted Unsccessfully','4');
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

   			var id=$("#hidnid").text().trim();
	        var catename=$("#txtcatname").val();
	        var cateSname=$("#txtshortname").val();
	        var desc=$("#txtdesc").val();
	        // var user=$("#txtcatname").val();

	        var hasSerial = '0';

	        var user=$("#loginid").val().trim();
	        var token="update";

	        if($("#is_serial").is(':checked')){
			     hasSerial = '1';
			} else {
			     hasSerial = '0';
			}

			// var assigntype = $("input[name='type']:checked").val();

	        var assigntype = "";
	        var queryString = 'id='+id+'&catname='+catename+'&shortname='+ cateSname+'&desc='+ desc+'&is_serial='+hasSerial+'&assigntype='+assigntype+'&user='+ user+'&token='+ token;
	        // alert(queryString);
	        if(catename.length == 0 || catename==""){
	        	demo.showNotification('top','center','Please Enter Category Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        }else if (cateSname.length == 0 || cateSname=="") {
				demo.showNotification('top','center','Please Enter Category Short Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
        	}
        	else{
	        	jQuery.ajax({
				url: "../Models/category_model.php",
				data:queryString,
				type: "POST",
	            success:function(response){
	                // alert(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
						demo.showNotification('top','center','Category Updated Successfully','2');
						loadData();
						$("#txtcatname").val("");
						$("#txtshortname").val("");
						$("#txtdesc").val("");
						$("#hidnidname").css("display", "none");

						$("#staff").prop("checked", true)

						$("#editnamelabel").text("Category Name");
				        $("#editdesclabel").text("Type Description Here...");
				        $("#editsnamelabel").text("Short name(* Should be 3 Digit)");
						$("#submit").prop('disabled', false);
	         			$("#update").prop('disabled', true);

	         			$(".label-floating").addClass("is-empty");
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
						demo.showNotification('top','center','Category Updated Unsccessfully','4');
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

<?php
}
?>