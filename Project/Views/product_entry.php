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
	$constants->setTitle( "Product Entry" );
	// if(isset($_POST["category"])){
 //       $country=$_POST["category"];
 //       echo "select country is => ".$country;
 //   	}

	$is_create = false;
	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "product_entry.php"){
			// echo $key.'<br/>';
			// echo $value['title'];
			// echo $value['is_create'].'<br/>';
			// echo $value['is_read'].'<br/>';
			// echo $value['is_update'].'<br/>';
			// echo $value['is_delete'].'<br/>';

			if($value['is_create'] == "true"){
				$is_create = true;
			}



			break;
		}

	    // echo $value['picture'].'<br/><br/>';
	}

	if($is_create){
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
			<div class="col-md-6">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Product Entry Form</strong></h4>
					  <!-- <p class="category">Add Product Quitely</p> -->
					</div>
					<div class="card-content">
						<form method="post" >
						<div class="row">
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">

									  	<select name="category" id="category" class="form-control" onchange="getCategory(this);" style="overflow: auto;">


									  		<option value="null">Select Category</option>
									  		<!-- <option value="Laptop##1">Laptop</option>
									  		<option value="Desktop##1">Desktop</option>
									  		<option value="GPRS Modem##1">GPRS Modem</option>
									  		<option value="RAM##0">RAM</option>
									  		<option value="Connector##0">Connector</option> -->
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<select name="supplier" id="supplier" class="form-control">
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
										<select name="txtmodel" id="txtmodel" class="form-control" onclick="loadModel1()">
											<option value="null">Select Model</option>
											<!-- <option value="no-model">no-model</option> -->

									  	</select>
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
								<div class="col-md-6">

									<div class="form-group label-floating is-empty">
										<label class="control-label"> Write Product Remarks Here...</label>
										<textarea class="form-control" name="pdtremarks" id="pdtremarks" rows="1" data-gramm="true"></textarea>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group label-floating is-empty">
										<label class="control-label "> Write Purchase Remarks Here...</label>
										<textarea class="form-control" name="purremarks" id="purremarks" rows="1" data-gramm="true"></textarea>
										<span class="material-input"></span>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-12">
									<div class="form-group label-floating is-empty">
										<label ><b>Product Specification</b></label>

									</div>
<!-- 									<div class="input-group control-group after-add-more">
									  <input type="text" name="addmore[]" class="form-control" placeholder="Enter Name Here">
									  <div class="input-group-btn">
										<button class="btn btn-success add-more" type="button"><i class="glyphicon glyphicon-plus"></i> Add</button>
									  </div>
									</div> -->

									<!-- Copy Fields -->
								<div class="row">
								<!-- 	<?php

										$item = array("RAM", "Processor", "HDD", "Motherboard");
										for($i = 0; $i < count($item); $i++){
									?> -->

											<!-- <div class="col-md-6">
												<div class="form-group label-floating is-empty">
													<label class="control-label" style="color: #000"><b><?php echo $item[$i]; ?></b></label> -->
													<!-- <input type="text"  name="partsvalue[]" class="form-control" > -->
											<!-- 		<span class="material-input"></span>
												</div>
											</div>

											<div class="col-md-6">
												<div class="form-group label-floating is-empty">
													<label class="control-label">Enter Value Here </label>
													<input type="text"  name="partsvalue[]" class="form-control" >
													<span class="material-input"></span>
												</div>

											</div> -->
											<!-- <div class="input-group-btn">

											  <button class="btn-danger pull-right remove" style="margin-left:5px; width: 40px; height: 35px;" type="button"><i class="fa fa-close"></i></button>
											</div> -->

									<!-- <?php
										}

									?> -->
								<div class="col-md-12">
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


									<!-- <div class="copy hide">
										<div class="control-group input-group">
										<div class="col-md-6">
											<div class="form-group label-floating is-empty">
												<label class="control-label">Enter Accesories Here </label>
												<input type="text"  name="partsvalue[]" class="form-control" >
												<span class="material-input"></span>
											</div>
										</div>

										<div class="col-md-6">
											<div class="form-group label-floating is-empty">
												<label class="control-label">Enter Value Here </label>
												<input type="text"  name="partsvalue[]" class="form-control" >
												<span class="material-input"></span>
											</div>

										</div>
											<div class="input-group-btn">

										  <button class="btn-danger pull-right remove" style="margin-left:5px; width: 40px; height: 35px;" type="button"><i class="fa fa-close"></i></button>
										</div>
									</div>

								</div> -->
								</div>
							</div>
                            <div id="hidntable" style="display: none;"></div>

							<div class="clearfix"></div>
						</form>
					</div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="card">
					<div class="card-header" style="background-color: #f4f4f4">
					  <!-- <h4 class="title" style="color: #000"><strong>Serial No and ID Entry</strong></h4> -->
<!--					  <form method="post"  class="serialform">-->
						<div class="form-group label-floating" id="serialnodiv" style="display: none">

							<label class="control-label" style="color: #1d1d1d">Serial No</label>
							<input required="" type="text" name="serialno" class="form-control" id="serialno" style="color: #1d1d1d"/>
							<span class="material-input-error"></span>


							<!-- <input type="submit" name="add" value="ADD" id="adddd"> -->
							 <!-- <a href="#" id="adddd"> Add New Row </a> -->

						</div>
						<input type="file" id="bulkUpload" accept=".xls,.xlsx,.ods,.csv">
<!--					</form>-->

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
					   <div class="box clearfix" >

						<table class="table table-striped table-hover table-bordered" id="bootstrap-table"  style="display: none" data-page-length='5'>
							<!-- <b><span id="rows"></span></b> rows added. -->
							<button type="submit" id="clrtable" class="btn btn-primary pull-right" style="margin-left:5px; height: 35px; padding: 10px;  background-color: red; display: none">
								<font size='2'><b><i class="fa fa-close"></i> Clear</b>
								</font>
							</button>

							</button>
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
								<font size='2'><b><i class="fa fa-trash"></i> DELETE</b>
								</font>
							</button>
							<button type="submit" class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
								<font size='2'><b><i class="fa fa-edit"></i> UPDATE</b>
								</font>
							</button> -->
							<button type="submit" id="submit_data" class="btn btn-primary pull-right" style="margin-left:5px; height: 40px; padding: 10px;  background-color: green;">
								<font size='2'><b><i class="fa fa-save"></i> Confirm</b>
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

<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>
<script>
    jQuery(document).ready(function ($){
        $('#bootstrap-table').bdt({

            showEntriesPerPageField: 0,
            showSearchForm: 0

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

//        $('.serialform').keypress(function () {
//	       return event.keyCode != 13;
//	   });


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

 <script src="../assets/newjs/xlsx.full.min.js"></script>
<script type="text/javascript">
	$("#bulkUpload").on("change", function (e) {
       var file = e.target.files[0];

       // input canceled, return
       if (!file) return;

       var FR = new FileReader();
       FR.onload = function(e) {
         var data = new Uint8Array(e.target.result);


         var workbook = XLSX.read(data, {type: 'array'});
         var firstSheet = workbook.Sheets[workbook.SheetNames[0]];

         // header: 1 instructs xlsx to create an 'array of arrays'
         var result = XLSX.utils.sheet_to_json(firstSheet, { header: 1 });


         for (var i = 0 in result) {

		  var serialValue = result[i];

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
					// jQuery(".material-input-error").html("<font color='RED'><b>This Serial no already on database.</b> </font>");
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
					// $('#serialno').focus().select();


					// alert('');
				}


			});


		});

		if(check){
			if(serialValue.length > 0){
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

				     	 var serialNo = serialValue;
				     	 var category = $("select#category option").filter(":selected").text();
				     	 var supplier = $("select#supplier option").filter(":selected").text();
				     	 var modelno_id = $("#txtmodel option").filter(":selected").val().trim();
						 var modelno = $("#txtmodel option").filter(":selected").text().trim();

						 if(modelno_id == "null"){
						 	modelno = "null";
						 }
				     	 // var modelno = $('#txtmodel').val();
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
				         tds+= '<td><a href="javascript:void(0);" onclick="removeRow('+rowCount+');"><i class="fa fa-trash" style="font-size: 22px"></i></a></td>';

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


		}
		window.scrollTo(0,document.body.scrollHeight);
       };
       FR.readAsArrayBuffer(file);
       document.getElementById("bulkUpload").value = "";
    });
/// On page start
	$(window).load(function() {
        // loadData();
        var productCheck = false;
        // laodCategory();
        // loadsupp();
        // loadbrand();
        // loadModel();
        $("#hidnidname").css("display", "none");
        getrows();
	});
	function getCategory(sel)
	{
		chkSerial();
		getSpec();

	}
	function getModel(sel)
	{
		loadModel1();

	}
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
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });


		$("#txtmodel").val("null").attr("selected","selected");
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
	    			$("#clrtable").show();

					$("#serialnodiv").show();
                }else{
                	// alert("No");
                	productCheck = false;
                	document.getElementById("qty").value = 1;
	    			document.getElementById("qty").disabled = false;
	    			$("#bootstrap-table").hide();
                	$("#serialnodiv").hide();
                	$("#clrtable").hide();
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
    $("#serialno").keyup(function (event) {
	var key = event.charCode ? event.charCode : event.keyCode ? event.keyCode : 0;
 	if(key === "Enter" || key == 13){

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
				     	 // var modelno = $('#txtmodel').val();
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
				         tds+= '<td><a href="javascript:void(0);" onclick="removeRow('+rowCount+');"><i class="fa fa-trash" style="font-size: 22px"></i></a></td>';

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
	else{
		console.log("no");
	}

});
    function removeDuplicate(){
	var seen = {};
	$('#bootstrap-table tbody tr').each(function() {
	    var txt = $(this).text();
	    if (seen[txt])
	        $(this).remove();
	    else
	        seen[txt] = true;
	});
}
    function getrows(){
 	var count = $('#bootstrap-table tr').length-1;
 	$("#rows").text(count);
 	 removeDuplicate();
 }

    function removeRow(removeNum) {
	// alert(2);
	 var x = confirm("Are you sure you want to delete ?");
	 if(x){
	 	jQuery('#rowCount'+removeNum).remove();
	 }
	getrows();
}

    function resetform(){
		$("#txtmodel").select2().val("null").trigger("change");
		// $("#category").select2().val("null").trigger("change");
		$("#supplier").select2().val("null").trigger("change");
		$("#brand").select2().val("null").trigger("change");
		$("#warrenty").select2().val("0").trigger("change");
		// $("#purDate").val("");
		$("#qty").val("1");
		$("#price").val("0");
		$("#total").val("0");
		$("#pdtremarks").val("");
		$("#purremarks").val("");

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


<!--<script type="text/javascript" src="../assets/js/tabletojson.min.js"></script>-->
<!-- <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script> -->
<script type="text/javascript">

</script>
<script>
	$('#clrtable').click( function() {
		// alert(1);
		// $("#bootstrap-table > tbody").empty();
		$('#bootstrap-table tbody tr').remove();
	});

	$('#submit_data').click( function() {
		$('#submit_data').attr("disabled","disabled");
		// alert(1);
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
		$('#bootstrap-table tbody tr').each(function() {
			var $this = $(this);

			res1.push({
			  'slno' : $this.find('#slno').text()

			});
		});
		if(JSON.stringify(res1)=="[]"){
				res1.push({
			  	'slno' : ""

			});
		}
		// var table = $('#bootstrap-table').tableToJSON({
		//       }
		// );
		// var sldata = JSON.stringify(res1);

		// jQuery("#jsonshow").html("Specification: "+JSON.stringify(res)+"<br>PDT: "+JSON.stringify(res1));



		$(".bubbles-wrapper").css("display", "inline");


        // var modelno=$("#txtmodel").val().trim();
        var modelno_id = $("#txtmodel option").filter(":selected").val().trim();
		var modelno = $("#txtmodel option").filter(":selected").text().trim();
		 if(modelno_id == "null"){
		 	modelno = "null";
		 }
        var purdate=$("#purDate").val().trim();
        var warrenty=$("#warrenty").val().trim();
        var qty=$("#qty").val().trim();
        var uprice=$("#price").val().trim();
        var tprice=$("#total").val().trim();

        var pdtrem=$("#pdtremarks").val().trim();
        var purrem=$("#purremarks").val().trim();
        var specification = JSON.stringify(res);
        var slno = JSON.stringify(res1);

        var category_id = $("#category option").filter(":selected").val().trim();
		var category_name = $("#category option").filter(":selected").text().trim();
		var supplier_id = $("#supplier option").filter(":selected").val().trim();
		var supplier_name = $("#supplier option").filter(":selected").text().trim();
		var brand_id = $("#brand option").filter(":selected").val().trim();
		var brand_name = $("#brand option").filter(":selected").text().trim();

        var user="Default";
        var userid=$("#loginid").val().trim();
        var token="insert";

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
			// alert(productCheck);
			if(productCheck){
				if( slno != '[{"slno":""}]') {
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
			                	// alert(response);
			                	// $('#bootstrap-table tbody').empty();
			                	$('#hidntable').html("");
								// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
								demo.showNotification('top','center','This Product is inserted Successfully.','2');

								$('#submit_data').removeAttr("disabled");

								$('#bootstrap-table tbody tr').each(function() {

									var sl = $(this).find('#slno').text();
									var category = $(this).find('#category').text();
									// alert(sl);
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

									        // sortTable($('#hidntable'),'asc');

							                $('#bootstrap-table > tbody').html( $('#hidntable').html());
									        // sortTable($('#bootstrap-table'),'asc');

							                getrows();
							                jQuery(".material-input-error").text("");
							                // $("#bootstrap-table > tbody").find("tr:gt(0)").remove();
							                resetform();





							            },
							            error:function (xhr, ajaxOptions, thrownError){

							            }
							          });

								});
			                	// alert($('#hidntable').text());
			                }else if (response.trim() == "false"){
								$('#submit_data').removeAttr("disabled");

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

			                if (response.trim() == "true") {

			                	// $('#bootstrap-table tbody').empty();
								// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
								demo.showNotification('top','center','This Product is inserted Successfully.','2');
								var seen = {};

								$('#submit_data').removeAttr("disabled");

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
							                // console.log($('#hidntable').text());
							                $('#hidntable').append(response);
											// $('#hidntable').append($('#hidntable').html())
							    //             if ($('#bootstrap-table > tbody tbody', this).length > 0) {
									  //            $('#bootstrap-table > tbody tbody', this).append($('#hidntable').html());
									  //        } else {
									  //            $(this).append($('#hidntable').html());

									  //        }

											// ;

							                $('#bootstrap-table > tbody').html( $('#hidntable').html());

									        //sortTable($('#bootstrap-table'),'asc');

							                getrows();

							                jQuery(".material-input-error").text("");

							            },
							            error:function (xhr, ajaxOptions, thrownError){

							            }
							          });

								});
			                	// alert($('#hidntable').text());
			                }else if (response.trim() == "false"){
								$('#submit_data').removeAttr("disabled");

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


function sortTable($table,order){
    var $rows = $('tbody > tr', $table);
    $rows.sort(function (a, b) {
        var keyA = $('td', a).text();
        var keyB = $('td', b).text();
        if (order=='asc') {
            return (keyA > keyB) ? 1 : 0;
        } else {
            return (keyA > keyB) ? 0 : 1;
        }
    });
    $.each($rows, function (index, row) {
        $table.append(row);
    });
}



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