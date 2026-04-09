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
	$constants->setTitle( "Supplier Entry" );

	$is_create = false;
	$is_read = false;
	$is_update = false;
	$is_delete = false;
	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "supplier_entry.php"){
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
			<div class="col-md-5">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Supplier Entry Form</strong></h4>
					  <p class="category">Add Supplier Quitely</p>
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<span id="hidnidname" style="display: none;"><i>Current Supplier ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
							<div class="row">
								<div class="col-md-7">
									<div class="form-group label-floating is-empty">
										<label id="editsupplier" class="control-label">Enter Supplier Name</label>
										<input type="text" id="supname" name="supname" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-5">
									<div class="form-group label-floating is-empty">
										<label id="editsupplier" class="control-label">Enter Contact Person</label>
										<input type="text" id="cnperson" name="cnperson" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>

							</div>
							<div class="row">
								<div class="col-md-6">
									<div class="form-group label-floating is-empty">
										<label id="editcontact1" class="control-label">Enter Contact No #1</label>
										<input type="text" id="contact1" name="contact1"  class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group label-floating is-empty">
										<label id="editcontact2" class="control-label">Enter Contact No #2</label>
										<input type="text" id="contact2" name="contact2"  class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-9">
									<div class="form-group label-floating is-empty">
										<label id="editemail" class="control-label">Enter Email</label>
										<input type="Email" id="email" name="email"  class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>

							
							</div>
							
							<div class="row">
								<div class="col-md-9">
									<div class="form-group label-floating is-empty">
										<label id="editaddress" class="control-label"> Type Supplier Address Here...</label>
										<textarea class="form-control" id="address" name="address"  rows="3" data-gramm="true"></textarea>
										<span class="material-input"></span>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									
									  	<input type="checkbox" id="is_active" name="is_active" style="zoom: 2;  padding: 5px;" value="is_active" checked> <span style="font-size: 18px; color: #ff3000"> &nbsp;Is Active this Supplier? </span><br>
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
					  <h4 class="title"><strong>Supplier Data</strong></h4>
					  <p class="category"><span id="rowcount"></span> Supplier Found</p>
					</div>
					
					<div class="card-content table-responsive" style="overflow-x: auto !important">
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
                                        <th style="text-align: center;"><b>#ID</b></th>
                                        <th style="text-align: center;"><b>Supplier</b></th>
                                        <th style="text-align: center;"><b>Contact Person</b></th>
                                        <th style="text-align: center;"><b>Contact No</b></th>
                                        <th style="text-align: center;"><b>Email</b></th>
                                        <th style="text-align: center;"><b>Address</b></th>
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
    jQuery(document).ready( function ($) {
        $('#bootstrap-table').bdt({

            showEntriesPerPageField: 1,
            showSearchForm: 1

        });
    });
    $(document).ready( function () {


		

// .search-form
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
			url: "../Models/supplier_model.php",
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
	    	$("#bootstrap-table tr:even").css("background-color", "#fff");
  			 $("#bootstrap-table tr:odd").css("background-color", "#f4f4f4");
	         var currentRow=$(this).closest("tr"); 
	         
	         var sup_id=currentRow.find("td:eq(0)").text();
	         var sup_name=currentRow.find("td:eq(1)").text();
	         var cn_person=currentRow.find("td:eq(2)").text();
	         var contact=currentRow.find("td:eq(3)").text();
	         var email=currentRow.find("td:eq(4)").text().trim();
	         var address=currentRow.find("td:eq(5)").text();
	         var status=currentRow.find("td:eq(6)").text();

	         var contact_break = contact.split(";");
	         
	         currentRow.css("background","#D9FAA5");
	         $(this).closest("tr").siblings().add(this).css('background-color', '#fff');
	         // currentRow.css("color","#fff");
	         $("#hidnid").text(sup_id);
	         // $("#hidnshort").text(categorysname);
	         // $("#hidndesc").text(categoryDesc);
	         $("#hidnidname").css("display", "inline");

	         $("#supname").val(sup_name);
	         $("#cnperson").val(cn_person);
	         $("#contact1").val(contact_break[0]);
	         $("#contact2").val(contact_break[1]);
	         $("#email").val(email);
	         $("#address").val(address);
	         if(parseInt(status) == 0){
			 	 $('#is_active').prop('checked', false);
			 }
			 else{
			 	$('#is_active').prop('checked', true);
			 }

	         $("#location").focus().select();

	         $(".label-floating").removeClass("is-empty");
	         
	         $("#editsupplier").text("Enter New Suppler Name");
	         $("#editcontact1").text("Enter New Contact No #1");
	         $("#editcontact2").text("Enter New Contact No #2");
	         $("#editemail").text("Enter New Email");
	         $("#editaddress").text("Type New Supplier Address Here...");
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
	         var supplier=currentRow.find("td:eq(1)").text();
	         var x = confirm("Are you sure you want to delete this Supplier : "+supplier+" ?");
	         var token="delete";
	         var queryString = 'sup_id='+id+'&token='+ token;

			 if (x){
			 	jQuery.ajax({
				url: "../Models/supplier_model.php",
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

	        var supname=$("#supname").val();
	        var cnperson=$("#cnperson").val();
	        var contact1=$("#contact1").val();
	        var contact2=$("#contact2").val();
	        var email=$("#email").val();
	        var address=$("#address").val();
	        var status=0;
	        // var phone = new RegExp('/^(?:\+?88)?01[15-9]\d{8}$/');
	        var user="Default";
	        var token="insert";

	        if($("#is_active").is(':checked')){
			     status = '1';
			} else {
			     status = '0';
			}

	        var queryString = 'name='+supname+'&cnperson='+cnperson+'&contact1='+ contact1+'&contact2='+ contact2+'&email='+ email+'&address='+ address+'&status='+ status+'&user='+ user+'&token='+ token;
	        $("#hidnidname").css("display", "none");
				// alert(queryString);
			if(supname.length == 0 || supname==""){
	        	demo.showNotification('top','center','Please Enter Department Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#supname").focus().select();
	        } 
	        else if(contact1.length == 0 || contact1==""){
	        	demo.showNotification('top','center','Please Enter Supplier Contatct No','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#contact1").focus().select();
	        }
	        // else if(contact1 != phone.exec(contact1)){
	        // 	demo.showNotification('top','center','Please Enter Correct Contatct No','4');
	        // 	$(".bubbles-wrapper").css("display", "none");
	        // 	$("#contact1").focus().select();
	        // }
        	else{
				jQuery.ajax({
					url: "../Models/supplier_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                console.log(response);
		                if (response.trim() == "true") {
							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
							demo.showNotification('top','center','Supplier Inserted Successfully','2');
							loadData();
							$("#supname").val("");
							$("#cnperson").val("");
							$("#contact1").val("");
							$("#contact2").val("");
							$("#email").val("");
							$("#address").val("");
							$('#is_active').prop('checked', true);
		                	
		                }else{
		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
							demo.showNotification('top','center','Supplier Inserted Unsccessfully','4');
							$("#supname").focus().select();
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

   			var sup_id=$("#hidnid").text().trim();
			var supname=$("#supname").val();
			var cnperson=$("#cnperson").val();
	        var contact1=$("#contact1").val();
	        var contact2=$("#contact2").val();
	        var email=$("#email").val();
	        var address=$("#address").val();
	        var status=0;

	        var user="Default";
	        var token="update";
  		
	       
	        if($("#is_active").is(':checked')){
			     status = '1';
			} else {
			     status = '0';
			}
	        
	        var queryString = 'sup_id='+sup_id+'&name='+supname+'&cnperson='+cnperson+'&contact1='+ contact1+'&contact2='+ contact2+'&email='+ email+'&address='+ address+'&status='+ status+'&user='+ user+'&token='+ token;
	        // alert(queryString);
	        if(supname.length == 0 || supname==""){
	        	demo.showNotification('top','center','Please Enter Department Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#supname").focus().select();
	        } 
	        else if(contact1.length == 0 || contact1==""){
	        	demo.showNotification('top','center','Please Enter Supplier Contatct No','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#contact1").focus().select();
	        }
        	else{
	        	jQuery.ajax({
				url: "../Models/supplier_model.php",
				data:queryString,
				type: "POST",
	            success:function(response){
	                console.log(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
						demo.showNotification('top','center','Supplier Updated Successfully','2');
						loadData();

						$("#supname").val("");
						$("#cnperson").val("");
						$("#contact1").val("");
						$("#contact2").val("");
						$("#email").val("");
						$("#address").val("");
						$('#is_active').prop('checked', true);
						$("#hidnidname").css("display", "none");

						$("#editsupplier").text("Enter Suppler Name");
				        $("#editcontact1").text("Enter Contact No #1");
				        $("#editcontact2").text("Enter Contact No #2");
				        $("#editemail").text("Enter Email");
				        $("#editaddress").text("Type Supplier Address Here...");
						
						$("#submit").prop('disabled', false);
	         			$("#update").prop('disabled', true);

	         			$(".label-floating").addClass("is-empty");
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
						demo.showNotification('top','center','Supplier Updated Unsccessfully','4');
						$("#location").focus().select();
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