<?php
if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );
	$getpdtcode = "";
	if(isset($_REQUEST['pdtcode'])){
		$getpdtcode = $_REQUEST['pdtcode'];
	}
	$user_cntrl = new useraction_controller();
	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

	$userinfo = $user_cntrl->gertuserinfo($_SESSION['login_user']);

	$type = "";

	if($userinfo != false){
		if(mysqli_num_rows($userinfo) > 0){
			while ($fetch_user = mysqli_fetch_array($userinfo,MYSQLI_ASSOC)) {
				$type = $fetch_user["type"];
			}
		}
	}
	$constants = new constants();	
	$constants->setTitle( "Product Update" );
	// if(isset($_POST["category"])){
 //       $country=$_POST["category"];
 //       echo "select country is => ".$country;
 //   	}

	$is_update = false;
	$is_delete = false;
	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "product_entry.php"){
			// echo $key.'<br/>';
			// echo $value['title'];
			// echo $value['is_create'].'<br/>';
			// echo $value['is_read'].'<br/>';
			// echo $value['is_update'].'<br/>';
			// echo $value['is_delete'].'<br/>';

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

	if($is_update){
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

<div id="productUpdate">
<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user'] ?>">
<!-- <input type="text" id="getpdtid" name="getpdtid" value="<?php echo $getpdtcode ?>"> -->
<div class="content" >
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-7">
				<div class="card">
					<div class="card-header" data-background-color="green" >
					  <h4 class="title" ><strong>Product Update Form</strong></h4>
					  <!-- <p class="category">Update Product Quitely</p> -->
					</div>
					<div class="card-content">
						<form method="post" onsubmit="return false;" onkeypress="return event.keyCode != 13;">
						<div class="row">

							<input type="hidden" id="allpdtid" name="allpdtid" />
								<div class="col-md-4">
									<input id="product_id"  name="product_id" type="text" autocomplete="off" class="form-control" placeholder="Enter Product ID" value="<?php echo $getpdtcode ?>" />
									<div id="dropdown" style="margin-top: -10px; ">
									    <select name="pdt_id_list" id="pdt_id_list" style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
									</div>
									<!-- <div class="form-group label-floating is-empty bs-example">
										<label class="control-label" id="editid">Staff ID</label>
										<input type="text" id="staff_id"  name="staff_id" required="" class="form-control" >
										<span class="material-input"></span>
									</div> -->
								</div>
								<!-- <div class="col-md-4">
									<div class="form-group label-floating" >

										<label class="control-label">Type Product ID</label>
										<input required="" type="text" name="productid" class="form-control" id="productid" style="color: #1d1d1d"/>
										<span class="material-input-error"></span>
										
									</div>
								</div> -->
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										
									  	<select name="category" id="category" class="form-control" onchange="getCategory(this);" style="overflow: auto;">


									  		<option value="null">Select Category</option>
									  		
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating" >
										<input required="" placeholder="Product Serial" type="text" name="serialno" class="form-control" id="serialno" />
										<span class="material-input-error"></span>
										
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<select name="supplier" id="supplier" class="form-control" >
											<option value="null">Select Supplier</option>
									  		<!-- <option>Select Supplier</option>	
									  		<option>Global Brand</option>
									  		<option>Smart Technology</option>
									  		<option>HP Exclusive Shop</option>
									  		<option>Apple Store</option> -->
									  		
									  	</select>

										
									  	
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<select name="brand" id="brand" class="form-control" onchange="getModel(this);">
											<option value="null">Select Brand</option>
									  		<!-- <option>Select a Brand</option>
									  		<option>Apple</option>
									  		<option>Dell</option>
									  		<option>Asus</option>
									  		<option>Lenovo</option>
									  		<option>HP</option> -->
									  	</select>
									</div>
								</div>
							</div>
							<div class="row">
								
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<select name="txtmodel" id="txtmodel" class="form-control" >
											<option value="null">Select Model</option>
											<!-- <option value="no-model">no-model</option> -->
									  		
									  	</select>
									  	<input type="hidden" id="hidenmodel" name="hidenmodel" />
										<!-- <label class="control-label">Model No</label>
										<input type="text" id="txtmodel" name="txtmodel" class="form-control">
										<span class="material-input"></span> -->
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating ">
										<label class="control-label"> Purchase Date</label>
											<input type="text" name="txtpurchase" class="form-control" id="purDate">
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="form-group">
										<div class="form-group label-floating ">

											<select name="warrenty" id="warrenty" class="form-control">
										  		<option value="0">No Warranty</option>
										  		<option value="6m">6 Month</option>
										  		<option value="1y">1 Year</option>
										  		<option value="1.6y">1.6 Year</option>
										  		<option value="2y">2 Year</option>
										  		<option value="3y">3 Years</option>
										  	</select>
										  	<span class="material-input"><font color="red"><b>Please Confirm Warranty.</b></font></span>
										  	<br><span class="material-input" id="warrentydate"></span>
										</div>
									</div>

								</div>
							</div>
							<div class="row">
								
								
							</div>
							<div class="row">
								<div class="col-md-3">
									<div class="form-group label-floating">
										<label class="control-label">Product Quantity</label>
										<input type="number" min="0" id="qty" class="form-control" value="0" disabled="true" onchange="return validatePrice(this, event)">
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group label-floating">
										<label class="control-label">Unit Price</label>
										<input type="number"  min="0" id="price" class="form-control" value="0"  onchange='return validatePrice(this, event)'>
										<span class="material-input"></span>
									</div>
								
								</div>
								<div class="col-md-3">
									<div class="form-group label-floating">
										<label class="control-label">Total Price</label>
										<input type="text" name="total" disabled class="form-control" id="total" value="0" />
										<span class="material-input"></span>
									</div>
								
								</div>

							</div>
							<div class="row">
								<div class="col-md-4">
								
									<div class="form-group label-floating is-empty">
										<label class="control-label"> Write Product Remarks Here...</label>
										<textarea class="form-control" name="pdtremarks" id="pdtremarks" rows="1" data-gramm="true"></textarea>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label class="control-label "> Write Purchase Remarks Here...</label>
										<textarea class="form-control" name="purremarks" id="purremarks" rows="1" data-gramm="true"></textarea>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-sm-4">
									<div class="form-group">
										<div class="form-group label-floating ">

											<select name="pdtstatus" id="pdtstatus" class="form-control">
										  		<option value="null">Select Status</option>
										  		<option value="Lost">Lost</option>
										  		<option value="Damage">Damage</option>
										  		<option value="Used">Used</option>
                                                <option value="MIS Support Backup">MIS Support Backup</option>
                                                <option value="Repair">Repair</option>
                                                <option value="Return">Return</option>
<!--
Damage
Lost
NEW
Select Status
Used -->

										  	</select>
										  
										</div>
									</div>

								</div>
							</div>
							
							<div class="row">
								<div class="col-md-12">
									<!-- <div class="form-group label-floating is-empty">
										<label ><b>Product Specification</b></label>
									
									</div> -->
<!-- 									<div class="input-group control-group after-add-more">
									  <input type="text" name="addmore[]" class="form-control" placeholder="Enter Name Here">
									  <div class="input-group-btn"> 
										<button class="btn btn-success add-more" type="button"><i class="glyphicon glyphicon-plus"></i> Add</button>
									  </div>
									</div> -->
									
									<!-- Copy Fields -->
								
								<div class="row">
										<button type="submit" id="submit_data" class="btn btn-primary pull-right" style="margin-left:5px; background-color: green;">
											<font size='2'><b><i class="material-icons">edit</i> UPDATE</b>
											</font>
										</button>
										<button type="submit" id="delete_data" class="btn btn-primary pull-right" style="margin-left:5px; background-color: red;">
											<font size='2'><b><i class="material-icons">delete</i> DELETE</b>
											</font>
										</button>
								</div>

								</div>
							</div>
<div id="hidntable" style="display: none;"></div>
							
							<div class="clearfix"></div>
						</form>
					</div>
				</div>
			</div>
			<div class="col-md-5">
				<div class="row">
								
				<div class="col-md-12">

				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Product Specification</strong></h4>
					  <p class="category"></p>
					</div>
					<div class="card-content table-responsive">
					 	<div class="box clearfix" >
					   		<div id="tempdiv" style="visibility:hidden">
					   		</div>
					   		<form id="my_form">
								<table class="table table-striped table-hover table-bordered" id="bootstrap-table1"  data-page-length='5'>
									<thead class="text-primary">
										<tr>
											<th style="text-align: center;"><b>Item</b></th>
											<th style="text-align: center;"><b>Item Value</b></th>
										</tr>
									</thead>
									<tbody>
										<!-- <tr>
											<td>Item</td>
											<td>Item Value</td>
										</tr> -->
									</tbody>
								</table>
							</form>
						</div>
					</div>
				</div>
				</div>

				</div>
			</div>
<!--     Display none -->			
			<div class="col-md-6" style="display: none">
				<div class="card">
					<div class="card-header" style="background-color: #f4f4f4">
					  <!-- <h4 class="title" style="color: #000"><strong>Serial No and ID Entry</strong></h4> -->
					  <form method="post" onsubmit="return false;">
						<div class="form-group label-floating" id="serialnodiv" style="display: none">
							
								

							
							<label class="control-label" style="color: #1d1d1d">Serial No</label>
							<input required="" type="text" name="serialno" class="form-control" id="serialno" style="color: #1d1d1d"/>
							<span class="material-input-error"></span>
							<!-- <input type="submit" name="add" value="ADD" id="adddd"> -->
							 <!-- <a href="#" id="adddd"> Add New Row </a> -->

						</div>
					</form>
						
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
							<button type="submit" class="btn btn-white btn-round btn-just-icon"><em class="material-icons">search</em>
							<div class="ripple-container"></div>
                    		</button>
						
						</form>
					</div>
-->
					   <div class="box clearfix" >
					   
						<table class="table table-striped table-hover table-bordered" id="bootstrap-table"  style="display: none" data-page-length='5'>
							<b><span id="rows"></span></b> rows added.
							<thead class="text-primary">
								<tr>
									<th>ID</th>
									<th>SL No</th>
									<th>Category</th>
									<th>Model No</th>
									<th>Delete</th>
									<!-- <th>Description</th>
									<th>Created Date</th> -->
								</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
						<span id="jsonshow"></span>
					</div>
							<!-- <button type="submit" onclick="return false" class="btn btn-primary pull-right" style="margin-left:5px; background-color: red;">
								<font size='2'><b><i class="material-icons">remove_circle</i> DELETE</b>
								</font>
							</button>
							<button type="submit" class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
								<font size='2'><b><i class="material-icons">create</i> UPDATE</b>
								</font>
							</button> -->
							<button type="submit" id="submit_data" class="btn btn-primary pull-right" style="margin-left:5px; background-color: green;">
								<font size='2'><b><i class="material-icons">save</i> Confirm</b>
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
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
<?php 
	if($type == "Store-Admin" || $type == "Admin" || $type == "Developer"){

	}
	else{
?>

<script type="text/javascript">
	// console.log("asd");
	// $('#supplier').prop('disabled', true);
	$("#supplier").attr("disabled", "disabled");
	$("#warrenty").attr("disabled", "disabled");
	$("#purDate").attr("disabled", "disabled");
	$("#serialno").attr("disabled", "disabled");
	$("#price").attr("disabled", "disabled");
	$("#price").hide();
	$("#qty").hide();
	$("#total").hide();
</script>
<?php
	}
?>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>
<script>
    jQuery(document).ready(function ($){
        $('#bootstrap-table').bdt({
            showEntriesPerPageField: 0,
            showSearchForm: 1
        });
        $('#bootstrap-table1').bdt({
            showEntriesPerPageField: 0,
            showSearchForm: 0
        });
    });
    $(document).ready( function () {
    	laodCategory();
        loadsupp();
        loadbrand();

		$('.search-form').keypress(function () {
	       return event.keyCode != 13;
	   }); 
        


       $("#category").select2({
				  // data: country
		});
       $("#supplier").select2({
				  // data: country
		});
       $("#brand").select2({
				  // data: country
		});
       $("#txtmodel").select2({
				  // data: country
		});
       $("#pdtstatus").select2({
				  // data: country
		});
       // var country = ["No Warranty", "Bangladesh", "Denmark", "Hong Kong", "Indonesia", "Netherlands", "New Zealand", "South Africa"];
				
       $("#warrenty").select2({
				  // data: country
		});
        $("#category").next(".select2").find(".select2-selection").focus(function() {
		    $("#category").select2("open");
		});
		$("#brand").next(".select2").find(".select2-selection").focus(function() {
		    $("#brand").select2("open");
		});
		$("#supplier").next(".select2").find(".select2-selection").focus(function() {
		    $("#supplier").select2("open");
		});
		$("#txtmodel").next(".select2").find(".select2-selection").focus(function() {
		    $("#txtmodel").select2("open");
		});
		$("#warrenty").next(".select2").find(".select2-selection").focus(function() {
		    $("#warrenty").select2("open");
		});
		
    });

</script>

<script type="text/javascript">
/// On page start
	$(window).load(function() {
        // loadData();
        var productCheck = false;
        // laodCategory();
        // loadsupp();
        // loadbrand();
        $("#hidnidname").css("display", "none");
        getrows();

        if($("#product_id").val().trim() != ""){

	 		pdtinfo($("#product_id").val().trim());
	 	}
	});
// show category on select option
	function laodCategory(){
		var token="showCategory";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#category').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });


		$("#category").val("null").attr("selected","selected");
	}
// show supplier on select option
	function loadsupp(){
		var token="showSupp";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#supplier').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });

		// $('#supplier').val("null");
		$("#supplier").val("null").attr("selected","selected");
	}
// show supplier on select option
	function loadbrand(){
		var token="showBrand";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#brand').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });

		$("#brand").val("null").attr("selected","selected");
	}
// show model on select option
	function loadModel1(){
		var cat_id = $("#category option").filter(":selected").val().trim();
		var cat_name = $("#category option").filter(":selected").text().trim();
		var brand_id = $("#brand option").filter(":selected").val().trim();
		var brand_name = $("#brand option").filter(":selected").text().trim();

		var token="showModel";
        var queryString = 'catid='+cat_id+'&brandid='+brand_id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	console.log(response);
                // $("#datatable").html(response);
                $('#txtmodel').html(response);
                // var val = $("#hidenmodel").val();
                // $('#txtmodel').val(getOptId($("#hidenmodel").val()).change();
                getOptId($("#hidenmodel").val());
                // $("#txtmodel").select2().val("null").trigger("change");
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });

// $("#txtmodel").select2().val('45').trigger("change");	
		
		// $("#txtmodel").text(val).attr("selected","selected");
	}
function getOptId(text) {
  var id = '';
  $('#txtmodel').select2().find('*').filter(function() {
    if ($(this).text().trim() === text) {
      id = $(this).val();
    }
  });
  console.log("get id: "+id);
  $("#txtmodel").select2().val(id).trigger("change");
  // $('#txtmodel').val(getOptId(id).change();
  return id;
}
// show category wise specification on table
	function getSpec(){
		var cat_id = $("#category option").filter(":selected").val().trim();
		var cat_name = $("#category option").filter(":selected").text().trim();
		var token="catspec";
        var queryString = 'cat_id='+cat_id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#bootstrap-table1 > tbody:last-child').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
// Check Serial
	function chkSerial(){
		var cat_id = $("#category option").filter(":selected").val().trim();
		var cat_name = $("#category option").filter(":selected").text().trim();

		var token="serialCheck";
        var queryString = 'cat_id='+cat_id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                if(response.trim() == "true"){
                	productCheck = true;
                	document.getElementById("qty").value = 1;
	    			document.getElementById("qty").disabled = true;
	    			
	    			$("#bootstrap-table").show();
					$("#serialnodiv").show();
                }else{
                	// alert("No");
                	productCheck = false;
                	document.getElementById("qty").value = 1;
	    			document.getElementById("qty").disabled = false;
	    			$("#bootstrap-table").hide();
                	$("#serialnodiv").hide();
                }
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
</script>
<script>
var rowCount = 0;
var check = true;
 $("#serialno").keyup(function () {
 	if(event.keyCode == 13){

		var serialValue = $('#serialno').val(); 
 		
 		var cat_id = $("#category option").filter(":selected").val().trim();

					var token="check";
			        var queryString = 'cat_id='+cat_id+'&sl='+serialValue+'&token='+token;
						// alert(queryString);
					jQuery.ajax({
						url: "../Models/product_model.php",
						data:queryString,
						type: "POST",
			            success:function(response){
			            	// alert(response);
			                if (response.trim() == "true") {
								check = false;
								// alert(check);
								 $("#bootstrap-table td").text(function(index, currentText) 
						        {
						            if(currentText.trim()==serialValue)
						                $(this).parent().remove();
						        }); 
								// $("#bootstrap-table tr:contains("+serialValue+")").remove();
								jQuery(".material-input-error").html("<font color='RED'><b>This Serial no already on database.</b> </font>");
								$('#serialno').focus().select();
			                	
			                }else{

			                	check = true;

			                }
			            },
			            error:function (xhr, ajaxOptions, thrownError){

			            }
	      			});
		$("#bootstrap-table tr").each(function(){


			$(this).children('td').each(function(i){
			var base = this;
			if (i == 0){}
				// alert(base.innerHTML.trim());
			// if(serialValue != base.innerHTML.trim()){
				
			// }
				if(serialValue == base.innerHTML.trim()){
					check = false;
					// serialValue.addClass('form-group label-floating has-error is-empty');
					// serialValue.css("color", "red");
					jQuery(".material-input-error").html("<font color='RED'><b>This Serial no already inputed.</b> </font>");
					$('#serialno').focus().select();

					
					// alert('');
				}
				
				
			});


		});

		if(check){
			if($("#serialno").val().trim().length > 0){
	 			// alert('asd');
	 			 $("#bootstrap-table").each(function () {
					var cat_id = $("#category option").filter(":selected").val().trim();
					var cat_name = $("#category option").filter(":selected").text().trim();

					var sup_id = $("#supplier option").filter(":selected").val().trim();
					var sup_name = $("#supplier option").filter(":selected").text().trim();

					var brand_id = $("#brand option").filter(":selected").val().trim();
					var brand_name = $("#brand option").filter(":selected").text().trim();

					if(cat_id == "null"){
						demo.showNotification('top','center','Please Select Valid Category','4');
			        	
			        	$("#category").focus();
					}
					else if(sup_id == "null"){
						demo.showNotification('top','center','Please Select Valid Supplier','4');
			        	
			        	$("#supplier").focus().select();
					}
					else if(brand_id == "null"){
						demo.showNotification('top','center','Please Select Valid Brand','4');
			        	
			        	$("#brand").focus().select();
					}else{
						rowCount ++;

				     	 var serialNo = $('#serialno').val();
				     	 var category = $("select#category option").filter(":selected").text();
				     	 var supplier = $("select#supplier option").filter(":selected").text();
				     	 
				     	 var modelno_id = $("#txtmodel option").filter(":selected").val().trim();
						 var modelno = $("#txtmodel option").filter(":selected").text().trim();
						 if(modelno_id == "null"){
						 	modelno = "null";
						 }
				     	 // alert(serialNo);
				         var tds = '<tr id="rowCount'+rowCount+	'">';
				         tds+= '<td>';
				         tds+= "";
				         tds+= '</td>';
				         tds+= '<td id="slno">';
				         tds+= serialNo;
				         tds+= '</td>';
				         tds+= '<td id="category">';
				         tds+= category;
				         tds+= '</td>';
				         tds+= '<td>';
				         tds+= modelno;
				         tds+= '</td>';
				         tds+= '<td><a href="javascript:void(0);" onclick="removeRow('+rowCount+');"><i class="material-icons">delete_forever</i></a></td>';
				    
				         tds += '</tr>';
				         if ($('tbody', this).length > 0) {
				             $('tbody', this).append(tds);
				         } else {
				             $(this).append(tds);

				         }
						$("#serialno").val("");
						jQuery(".material-input-error").html("");

					}
					getrows();
			     	 
		     	});
	 		}
	 		else{
	 			$("#serialno").required="true";
	 		}
		}
	 		
      
      // $('tr').each(function() {
      
	     //  $(this).find('td').each(function(i) {
	        
	     //    if(values[i].indexOf($(this).text()) > -1) {
	     //      alert('1')
	     //    }
	        
	     //    values[i].push($(this).text());          
      // });
      
    }
     
});

 function getrows(){
 	var count = $('#bootstrap-table tr').length-1;
 	$("#rows").text(count);
 }

function removeRow(removeNum) {
	// alert(2);
	 var x = confirm("Are you sure you want to delete ?");
	 if(x){
	 	jQuery('#rowCount'+removeNum).remove();
	 }
	getrows();
}


</script>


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
//		$(function() {
//  			$('#datetimepicker1').datetimepicker({
//				format: 'YYYY-MM-DD HH:mm:SS'
//				
//			})
//			
//		});
	$(document).ready(function() {
        	$.datetimepicker.setLocale('en');
       		$('#misRDate').datetimepicker({
//				format: 'YYYY-MM-DD HH:mm:SS'
				format: 'Y-m-d h:i:s',
				value: new Date()
//				timeFormat: 'h:mm:s p'
				
			}).val()
      });
		
	$(document).ready(function() {
        	$.datetimepicker.setLocale('en');
       		$('#purDate').datetimepicker({
//				format: 'YYYY-MM-DD HH:mm:SS'
				format: 'Y-m-d h:i:s',
				value: new Date()
//				timeFormat: 'h:mm:s p'
				
			}).val()
      });
		
	 $(document).ready(function() {

	 	
        	// $.datetimepicker.setLocale('en');
       		// $('#warrenty').datetimepicker({
//				format: 'YYYY-MM-DD HH:mm:SS'
				// format: 'Y-m-d h:i:s',
//				value: new Date(),
//				showButtonPanel: true,
        		// minDate: new Date()
//				timeFormat: 'h:mm:s p'
				
			// }).val()
      });
	</script>
		
	<script>


		
		function validatePrice(txt, evt){ 

			var charCode = (evt.which) ? evt.which : evt.keyCode;
			if (charCode == 46) {
				//Check if the text already contains the . character
				if (txt.value.indexOf('.') === -1) {
					return true;
				} else {

					return false;
				}
			} else {
				if (charCode > 31
					 && (charCode < 48 || charCode > 57))
					return false;
			}
			var uPrice = document.getElementById("price").value;
			var qty = document.getElementById("qty").value;
			if(qty.length == 0){
//				alert(parseInt(qty));
				var total = parseInt(uPrice) * 0;
				document.getElementById("total").value = parseFloat(total);
			}
			else{
				var total = parseInt(qty) * parseFloat(uPrice);
				document.getElementById("total").value = total;
			}
			return true;
		}
		
		



		

	</script>

<!--  Get All Table Value -->
<script type="text/javascript">
	$('#delete_data').click( function() {
		var pdt_id=$("#product_id").val().trim();
		var token = "delete";
		var queryString = 'pdtid='+pdt_id+'&token='+token;
		var x = confirm("Are you sure you want to delete this Product : "+pdt_id+" ?");
		// alert(queryString)
		if (x){
			jQuery.ajax({
				url: "../Models/product_model.php",
				data:queryString,
				type: "POST",
	            success:function(response){
	            	// alert(response);
	                if (response.trim() == "true") {
	                	alert("This Product is deleted Successfully.");
						demo.showNotification('top','center','This Product is deleted Successfully.','2')
						location.reload();
	                	// alert($('#hidntable').text());
	                }else if (response.trim() == "false"){
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
						demo.showNotification('top','center','This Product is deleted Unsuccessfully. SL NO: ','4');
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
	});
</script>

<script type="text/javascript" src="../assets/js/tabletojson.min.js"></script>
<script src="../assets/newjs/jquery-2.1.1.min.js" type="text/javascript"></script>
<script>


	$('#submit_data').click( function() {
		var res = [];
		var res1 = [];
		// function now expects an id string passed
		$('#bootstrap-table1 tbody tr').each(function() {
		var $this = $(this);

			res.push({
			  'item' : $this.find('#item').text(),
			  'value' : $this.find('#itvalue').val()
			  
			});
		});
		if(JSON.stringify(res)=="[]"){
			res.push({
			  'item' : "",
			  'value' : ""
		  
		});
		}
		// $('#bootstrap-table tbody tr').each(function() {
		// 	var $this = $(this);

		// 	res1.push({
		// 	  'slno' : $this.find('#slno').text()
			  
		// 	});
		// });
		// if(JSON.stringify(res1)=="[]"){
		// 		res1.push({
		// 	  	'slno' : ""
			  
		// 	});
		// }
		// var table = $('#bootstrap-table').tableToJSON({
		//       }
		// );
		// var sldata = JSON.stringify(res1);

		// jQuery("#jsonshow").html("Specification: "+JSON.stringify(res)+"<br>PDT: "+JSON.stringify(res1));



		$(".bubbles-wrapper").css("display", "inline");


		var pdt_id=$("#product_id").val().trim();
		var slno=$("#serialno").val().trim();
		slno = '[{"slno":"'+slno+'"}]'
        var modelno_id = $("#txtmodel option").filter(":selected").val().trim();
		var modelno = $("#txtmodel option").filter(":selected").text().trim();
		 if(modelno_id == "null"){
		 	modelno = "null";

		 }
		 console.log(modelno_id+"++modelL"+modelno);
        var purdate=$("#purDate").val().trim();
        var warrenty=$("#warrenty").val().trim();
        var qty=$("#qty").val().trim();
        var uprice=$("#price").val().trim();
        var tprice=$("#total").val().trim();
       
        var pdtrem=$("#pdtremarks").val().trim();
        var purrem=$("#purremarks").val().trim();
        var specification = JSON.stringify(res);
        // var slno = JSON.stringify(res1);

        var category_id = $("#category option").filter(":selected").val().trim();
		var category_name = $("#category option").filter(":selected").text().trim();
		var supplier_id = $("#supplier option").filter(":selected").val().trim();
		var supplier_name = $("#supplier option").filter(":selected").text().trim();
		var brand_id = $("#brand option").filter(":selected").val().trim();
		var brand_name = $("#brand option").filter(":selected").text().trim();
		var pdtstatus = $("#pdtstatus option").filter(":selected").text().trim();

        var user="Default";
        var userid=$("#loginid").val().trim();
        var token="update";

		if(category_id == "null"){
			demo.showNotification('top','center','Please Select Valid Category','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#category").focus();
		}
		else if(supplier_id == "null"){
			demo.showNotification('top','center','Please Select Valid Supplier','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#supplier").focus().select();
		}
		else if(brand_id == "null"){
			demo.showNotification('top','center','Please Select Valid Brand','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#brand").focus().select();
		}
		else{
			// alert(slno);
			if(productCheck){
				if( slno != '[{"slno":""}]') {
					var queryString = 'pdtid='+pdt_id+'&category='+category_id+'&supplier='+ supplier_id+'&brand='+ brand_id+'&modelno='+ modelno+'&purchasedate='+ purdate+'&warrenty='+ warrenty+'&qty='+ qty+'&uprice='+ uprice+'&tprice='+ tprice+'&pdtremarks='+ pdtrem+'&purremarks='+ purrem+'&spec='+ specification+'&pdt_sl='+ slno+'&user='+ user+'&userid='+ userid+'&token='+token+'&pdtstatus='+pdtstatus;
		    		// alert(queryString);

		   //  		$('#bootstrap-table tbody tr').each(function() {
					// var $this = $(this);

					// $this.find('#slno').text()

					// });
					jQuery.ajax({
						url: "../Models/product_model.php",
						data:queryString,
						type: "POST",
			            success:function(response){
//			            	 alert(response);
							console.log(response);
			                if (response.trim() == "true") {

			                	// $('#bootstrap-table tbody').empty();
								// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
								demo.showNotification('top','center','This Product is updated Successfully.','2');
								
			                	// alert($('#hidntable').text());
			                }else if (response.trim() == "false"){
			                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
								demo.showNotification('top','center','This Product is updated Unsuccessfully. SL NO: ','4');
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
				else{
					demo.showNotification('top','center','<i>Please input at least one input</i>','4');
			                $(".bubbles-wrapper").css("display", "none");
				}
    		}else{
    			var queryString = 'category='+category_id+'&supplier='+ supplier_id+'&brand='+ brand_id+'&modelno='+ modelno+'&purchasedate='+ purdate+'&warrenty='+ warrenty+'&qty='+ qty+'&uprice='+ uprice+'&tprice='+ tprice+'&pdtremarks='+ pdtrem+'&purremarks='+ purrem+'&spec='+ specification+'&pdt_sl='+ slno+'&user='+ user+'&userid='+ userid+'&token='+token;
		    		// alert(queryString);

		   //  		$('#bootstrap-table tbody tr').each(function() {
					// var $this = $(this);

					// $this.find('#slno').text()

					// });
					jQuery.ajax({
						url: "../Models/product_model.php",
						data:queryString,
						type: "POST",
			            success:function(response){
			            	// alert(response);
			                if (response.trim() == "true") {

			                	// $('#bootstrap-table tbody').empty();
								// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
								demo.showNotification('top','center','This Product is inserted Successfully.','2');

								$('#bootstrap-table tbody tr').each(function() {
									var sl = $(this).find('#slno').text();
									var category = $(this).find('#category').text();

									var token="afInsview";
							        var queryString = 'cat_id='+category+'&sl='+sl+'&token='+token;
										// alert(queryString);
									jQuery.ajax({
										url: "../Models/product_model.php",
										data:queryString,
										type: "POST",
							            success:function(response){
							                // alert(response);
							                $('#hidntable').append(response);
											// $('#hidntable').append($('#hidntable').html())
							    //             if ($('#bootstrap-table > tbody tbody', this).length > 0) {
									  //            $('#bootstrap-table > tbody tbody', this).append($('#hidntable').html());
									  //        } else {
									  //            $(this).append($('#hidntable').html());

									  //        }
									         
											// ; 
											
									         
							                $('#bootstrap-table > tbody').html( $('#hidntable').html());

							                getrows();
							                jQuery(".material-input-error").text("");

							            },
							            error:function (xhr, ajaxOptions, thrownError){

							            }
							          });

								});
			                	// alert($('#hidntable').text());
			                }else if (response.trim() == "false"){
			                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
								demo.showNotification('top','center','This Product is inserted Unsuccessfully. SL NO: ','4');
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
	});
	  
</script>


<script>
	$(function() {
	  $('.dropdown-menu a').click(function() {
		console.log($(this).attr('data-value'));
		$(this).closest('.dropdown').find('input.countrycode')
  			.val('(' + $(this).attr('data-value') + ')');
	 });
});
</script>
<script>
	function getCategory(sel)
	{
		chkSerial();
		getSpec();


	}
	function getModel(sel)
	{
		loadModel1();
		
	}

</script>
<!---   Staff ID AutoComplete -->
<script type="text/javascript">
// load staff
	function loadpdt($data){
		var token="showpdtid";
        var queryString = 'data='+$data+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
               // console.log(response);
				$('#allpdtid').val(response);
				// var obj = JSON.parse(response);
				// var shareInfoLen = obj.length;
    //             alert(obj[]);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
	
var input = document.getElementById('product_id');
var optionsVal = document.getElementById('pdt_id_list');


input.addEventListener('keyup', show);
optionsVal.onclick = function () {

    setVal(this);
};


//shows the list
function show() {
	$("#pdt_id_list").css("display","inline");
	loadpdt(input.value);
	var value = $("#allpdtid").val();
	var arr = JSON.parse(value);
	// alert(arr);
    var dropdown = document.getElementById('dropdown');
    dropdown.style.display = 'none';

    optionsVal.options.length = 0;

    if (input.value) {
        dropdown.style.display = 'block';
        optionsVal.size = 5;
        var textCountry = input.value;

        for (var i = 0; i < arr.length; i++) {
            // var testableRegExp = new RegExp(RegExp.escape(textCountry), "i");
            //if (arr[i].includes(input.value)) {
            //   addValue(arr[i], arr[i]);
                // alert(arr[i]);
            //}else{
            //	$("#pdt_id_list").css("display","none");
            //}
            addValue(arr[i], arr[i]);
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
    pdtinfo(input.value);
    $(".label-floating").removeClass("is-empty");
}




/// fetch staff name loca

	function pdtinfo(pdtid){
		var id = pdtid;
		var token="indpdt";
        var queryString = 'id='+id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	var pdtinfoo = response.split(";");
            	console.log(response);
            	// alert(pdtinfoo);
// `id`,`serialno`,`cat_id`,`brand`,`modelno`,`spec`,`warranty`,`inv_p_pdt_info`. `remarks` AS pdt_rem,`recived_date`,`inv_p_stock`.`qty`,`pur_id`,`purchase_date`, `sup_id`,`unit_price`,`t_ammount`,`inv_p_pdt_purchase`.`remarks` AS pur_rem
//spec
//pur_id
				var spec = pdtinfoo[5];
				var pur_id = pdtinfoo[5];
				var date1 = new Date(pdtinfoo[8]);
                var newdate = (date1.getMonth() + 1) + '/' + date1.getDate() + '/' +  date1.getFullYear();

                // $("#warrenty").select2().focus();

            	$("#category").select2().val(pdtinfoo[2].trim()).trigger("change"); /// for select2 jquery select option
                $("#serialno").val(pdtinfoo[1]);
                $("#supplier").select2().val(pdtinfoo[12].trim()).trigger("change");
                $("#hidenmodel").val(pdtinfoo[4].trim());
                $("#brand").select2().val(pdtinfoo[3].trim()).trigger("change");
                $("#txtmodel").select2().val(pdtinfoo[4].trim()).trigger("change");


    			// var modelID = $('select[name="txtmodel"] > option:contains("Optiplex 3020")').val();
    			// console.log("change val=" + modelID);
                // $("#txtmodel").select2().val(modelID).trigger("change");
				// console.log("1231:"+pdtinfoo[4]);
				getOptId(pdtinfoo[4].trim());
				// $("#txtmodel").select2().val('45').trigger("change");
// $("#txtmodel").select2("val", "5").trigger("change");
				// $("#txtmodel option:contains('"+pdtinfoo[4].trim()+"'')").val()
				// $('#txtmodel').val($("#txtmodel option:contains('"+pdtinfoo[4].trim()+"')").val()).change();
				// $('#txtmodel').val(getOptId(pdtinfoo[4].trim())).change();
				// $("#txtmodel").text(pdtinfoo[4].trim()).attr("selected","selected");

				// $("#txtmodel").select2("val", $("#txtmodel option:contains()").val()).trigger("change");
				// $("#txtmodel option").selected(text());
				// $("#txtmodel").select2().text().trigger("change");
				// $("#txtmodel").val(pdtinfoo[17].trim());
				
                $("#purDate").val(pdtinfoo[8]);
                // alert(pdtinfoo[16]);
                $("#warrenty").select2().val(pdtinfoo[16].trim()).trigger("change");
                $("#warrentydate").html("<b> Last Date of Warranty: </b> <font color='red'>"+pdtinfoo[6]+"</font>");

                $("#qty").val(pdtinfoo[9]);
                $("#price").val(pdtinfoo[13]);
                $("#total").val(pdtinfoo[14]);
                $("#pdtremarks").val(pdtinfoo[7]);
                $("#purremarks").val(pdtinfoo[15]); 
                console.log(pdtinfoo[19].trim()); 
            	$("#pdtstatus").select2().val(pdtinfoo[19].trim()).trigger("change"); /// for select2 jquery select option
                

                setspec(spec);
                // $("#location").val(nameloc[1]).attr("selected","selected");
            },
            error:function (xhr, ajaxOptions, thrownError){
            	alert(thrownError);
            }
          });
	}  

	function setspec(specdata){
		chkSerial();

		var itemarray = new Array();
		var itemVarray = new Array();	
		// alert(specdata);
		var obk = jQuery.parseJSON(specdata);
    	// alert(obk.item);
    	obk.forEach(function(element) {
		    console.log(element);
		    itemarray.push(element.item);
		    itemVarray.push(element.value);
		    console.log(element.item+"#"+element.value);
		});
		// $("#bootstrap-table1 tr").each(function() {
		//     var this_row = $("#bootstrap-table1 tbody tr");
	 //        var productId = $.trim(this_row.find('td:eq(0)').html());
	 //        var product = $.trim(this_row.find('td:eq(1)').text());
	 //        alert(productId);
		// })

		var cat_id = $("#category option").filter(":selected").val().trim();
		var cat_name = $("#category option").filter(":selected").text().trim();
		var token="catspec";
        var queryString = 'cat_id='+cat_id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#bootstrap-table1 > tbody:last-child').html(response);
                var html_table_data = "";
			    var bRowStarted = true;
			    var i = 0;
			    $("#bootstrap-table1 tbody tr").each(function() {

			    	var index = $(this).index();
			    	var productId = $.trim($(this).find('td:eq(0)').text());
	        		var product = $.trim($(this).find('td:eq(1)').html());
        			if(jQuery.inArray(productId, itemarray) != -1) {
        					var index = itemarray.indexOf(productId);
						    console.log(productId+"is in array");
						    $(this).find('td:eq(1)').find("select").val(itemVarray[index]).change();
						    // $(this).find('td:eq(1)').find("select").val(itemVarray[i]);
						    // $(this).find('td:eq(1)').find("select").prop("selected", true);
						   	// $("div.id_100 option[value=" + value + "]").prop("selected",true);
						   	// $("div.id_100 > select > option[value=" + value + "]").prop("selected",true);	
						   	// $("#itvalue option[value=" + itemVarray[index] + "]").prop("selected",true);										
						    i++;
						    console.log(itemVarray[index]);
						    // bRowStarted = false;
						    // if(bRowStarted == false){
						    // 	var product = $(this).find('td:eq(1)').text();
						    // 	console.log(product+" value");
						    // }
					} else {
					     console.log(productId+"is not in array");
					} 
			    //     $('td', this).each(function () {

			    //     	// console.log(obk[0].item);
			    //         if (html_table_data.length == 0 || bRowStarted == true) {
			    //         	// if($(this).text() == "Display")
			    //         	// 	alert("display");
			    //         	if(jQuery.inArray($(this).text().trim(), itemarray) != -1) {
							//     console.log($(this).text().trim()+"is in array");
							//     bRowStarted = false;
							//     if(bRowStarted == false){
							//     	var product = $(this).find('td:eq(1)').text();
							//     	console.log(product+" value");
							//     }
							// } else {
							//      console.log($(this).text().trim()+"is not in array");
							// } 

			    //             html_table_data += $(this).text();
			    //             bRowStarted = false;
			    //         }
			    // //         else{
			            	
						 // //    var value = $(this).text();
						 // //    alert('This row index is ' + index + ' This row value is ' + value)
						 // //    console.log(index);
			    // //         	// console.log($(this).text().trim());
			    // // //         	if(jQuery.inArray($(this).text().trim(), itemVarray) != -1) {
							// // //     console.log($(this).text().trim()+"is in array");
							// // // } else {
							// // //      console.log($(this).text().trim()+"is not in array");
							// // // } 
			    // //             html_table_data += " | " + $(this).text();
			    // //         }
			    //     });
			        html_table_data += "\n";
			        bRowStarted = true;
			    });
			    console.log(html_table_data)
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });

		
	    // alert(html_table_data);


		

	}
</script>
<?php
	}
	else{
?>
		<div class="card-header" style="background-color: #ff2000">
		 <center>
		 	 <h4 class="title" style="color: #fff">You have no permission to access this</strong></h4>
		 </center>
			
		</div>



<?php
	}
}
?>