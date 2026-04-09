<?php
if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );
	$user_cntrl = new useraction_controller();
	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

	require( '../Controllers/product_controller.php' );
	$pdt_cntrl = new product_controller();

	$constants = new constants();
	$constants->setTitle( "Product Label Report" );


	$is_create = false;
	$is_read = false;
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

<input type="hidden" id="allpdtid" name="allpdtid" />

<div class="content">
	<div class="container-fluid">
		<div class="row">
<!-- 			<div class="col-md-1">
			</div> -->
			<div class="col-md-12">
				<div class="card">
					<div class="card-header" data-background-color="red">
					  <h4 class="title"><strong>Product Label Report</strong></h4>
					  <p class="category">Product Label</p>
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							
							<div class="row">
								<input type="hidden" id="allstaffid" name="allstaffid" />

								<div class="col-md-3">
									<div class="form-group label-floating is-empty">
										<!-- <label class="control-label" id="editfname">Enter Product Code</label> -->
										<input type="text" id="pdtcodestart" placeholder="Enter Product Code (Start)" name="pdtcodestart" required="" class="form-control" style="font-weight: bold">
										<div id="dropdown" style="margin-top: -10px; ">
									    	<select name="pdt_id_list" id="pdt_id_list"  style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
										</div>
										<Br>
										<span class="material-input" style="color: #767676"><b>Example:</b> LAP-0117-0001</span>

									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group label-floating is-empty">
										<!-- <label class="control-label" id="editfname">Enter Product Code</label> -->
										<input type="text" id="pdtcodeend" placeholder="Enter Product Code (End)" name="pdtcodeend" required="" class="form-control" style="font-weight: bold">
										<div id="dropdown1" style="margin-top: -10px; ">
									    	<select name="pdt_id_list" id="pdt_id_list1"  style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
										</div>
										<Br>
										<span class="material-input" style="color: #767676"><b>Example:</b> LAP-0117-1001</span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group pull-left" style="margin-top: 5px">
										<!-- <input type="submit" value="SUBMIT" name="submit"> -->
										<button type="submit" id="submit_data1" name="submit" class="btn btn-primary pull-right" style="  background-color: red; ">
											<font size='2'><b><i class="fa fa-check"></i> Clear Data & SUBMIT</b>
											</font>
										</button>
										<button type="submit" id="submit_data" name="submit" class="btn btn-primary pull-right" style="  background-color: green; ">
											<font size='2'><b><i class="fa fa-check"></i> SUBMIT</b>
											</font>
										</button>
									</div>
								</div>
							</div>


							<div class="row">
								<button type="submit pull-right" id="exportexc" class="btn btn-primary pull-right" style="  background-color: purple; ">
										<font size='2'><b><i class="fa fa-download"></i> Export Excel</b>
										</font>
									</button>
								 <div class="box clearfix" style="margin-top: 5%">

									<table class="table table-striped table-hover table-bordered" id="bootstrap-table">
										
										<thead class="text-primary">
											<tr style='text-align: center;'>
												<th style="text-align: center; width: 55%" ><b>Product Info</b></th>
												<th style="text-align: center; width: 20%" ><b>Product No</b></th>
												<th style="text-align: center; width: 20%"><b>Serial No</b></th>
											</tr>
										</thead>
										<tbody >
										</tbody>
									</table>
								</div>

							</div>
							<!-- <?php

								if($is_update){
							?>
							<button type="submit" id="update" disabled="true" class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
								<font size='2'><b><i class="fa fa-edit">create</i> </b>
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
							?> -->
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
<script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>
<script>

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

var input = document.getElementById('pdtcodestart');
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
            if (arr[i].includes(input.value)) {
                addValue(arr[i], arr[i]);
                // alert(arr[i]);
            }else{
            	$("#pdt_id_list").css("display","none");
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




var input1 = document.getElementById('pdtcodeend');
var optionsVal1 = document.getElementById('pdt_id_list1');


input1.addEventListener('keyup', show1);
optionsVal1.onclick = function () {

    setVal1(this);
};


//shows the list
function show1() {
	$("#pdt_id_list1").css("display","inline");
	loadpdt(input1.value);
	var value = $("#allpdtid").val();
	var arr = JSON.parse(value);
	// alert(arr);
    var dropdown = document.getElementById('dropdown');
    dropdown.style.display = 'none';

    optionsVal1.options.length = 0;

    if (input1.value) {
        dropdown.style.display = 'block';
        optionsVal1.size = 5;
        var textCountry = input1.value;

        for (var i = 0; i < arr.length; i++) {
            // var testableRegExp = new RegExp(RegExp.escape(textCountry), "i");
            if (arr[i].includes(input1.value)) {
                addValue1(arr[i], arr[i]);
                // alert(arr[i]);
            }else{
            	$("#pdt_id_list1").css("display","none");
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
    pdtinfo(input.value);
    $(".label-floating").removeClass("is-empty");
}

	
function addValue1(text, val) {
    var createOptions = document.createElement('option');
    optionsVal1.appendChild(createOptions);
    createOptions.text = text;
    createOptions.value = val;

}

//Settin the value in the box by firing the click event
function setVal1(selectedVal) {
    input1.value = selectedVal.value;
    document.getElementById('dropdown1').style.display = 'none';
    pdtinfo(input1.value);
    $(".label-floating").removeClass("is-empty");
}


    jQuery(document).ready( function ($) {
        $('#bootstrap-table').bdt({
            
            showEntriesPerPageField: 0,
			showSearchForm: 1
			
        });


    });

</script>
<script type="text/javascript" src="../assets/js/tabletojson.min.js"></script>
<!-- select all menu option -->
<script type="text/javascript">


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

        $("#exportexc").click(function(e) {
		    e.preventDefault();
        	var today = new Date();
        	var dd = today.getDate();
			var mm = today.getMonth()+1; //January is 0!

			var yyyy = today.getFullYear();
			if(dd<10){
			    dd='0'+dd;
			} 
			if(mm<10){
			    mm='0'+mm;
			} 
			var today = dd+'/'+mm+'/'+yyyy;
			// console.log(today);

		    //getting data from our table
		    var data_type = 'data:application/vnd.ms-excel';
		    var table_div = document.getElementById('bootstrap-table');
		    var table_html = table_div.outerHTML.replace(/ /g, '%20');

		    var a = document.createElement('a');
		    a.href = data_type + ', ' + table_html;
		    a.download = 'pdt_label_info_' + today + '.xls';
		    a.click();
	  	});
        $("#submit_data").click(function(){
        	// console.log("asdasd");
        	loadData2();
        });
        $("#submit_data1").click(function(){
        	// console.log("asdasd");
        	$('#bootstrap-table > tbody:last-child').html("");
        	loadData2();
        });
   });

   /// Fetch Brand Data;

	function loadData2(){
		var token="pdtlabel";
		var startcode = $("#pdtcodestart").val().trim();
		var endcode = $("#pdtcodeend").val().trim();
        var queryString = 'startCode='+startcode+'&endCode='+endcode+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/product_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// alert(response);
            	console.log(response);
                // $("#datatable").html(response);
                $('#bootstrap-table > tbody:last-child').append(response);

            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}


   </script>


<?php
	}
?>