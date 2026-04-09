<?php
if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );

	require_once( '../Controllers/material_inout_controller.php' );
	// $token=$_POST["token"];
  	$material_cntrl = new materialIO_controller();
	$user_cntrl = new useraction_controller();

	$adminid = $_SESSION['login_user'];


	$constants = new constants();
	$constants->setTitle( "Material In-Out" );

	
$limit = 15;

$totalRow = $material_cntrl->countData($adminid);

$totalPages = ceil($totalRow / $limit);


if (isset($_GET["page"])) { 
	$page  = $_GET["page"]; 
} 
else { 
	$page=1; 
};  

$start_from = ($page-1) * $limit; 
 
 
?>

<!doctype html>
<html lang="en">
<head>
    <title>Material In Out</title>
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

/* The Modal (background) */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    padding-top: 100px; /* Location of the box */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-contentMaterial {
    background-color: rgba(0,0,0,.1);
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 75%;
}

/* The Close Button */
.close {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}
.hidden{
    display:none;
}
.shown{
    display:inline;
}
</style>

</head>

<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user'] ?>">
<div class="content">
	<div class="container-fluid">

		<div class="row">
			<div class="col-md-12">
				<div class="card">

					<div class="card-header" data-background-color="green">
						<button type="submit" id="openModal" class="btn btn-primary pull-right" style="background-color: white;  color: #000; height: 30px; padding: 8px">
							<font size='2'><b><i class="fa fa-plus"></i> ADD New</b>
							</font>
						</button>
					  <h4 class="title"><strong>Material In-Out Status</strong></h4>

					 <?php
					 	if($totalRow > 1){
					 ?>
					 	<p class="category"><span id="rowcount"><?php echo $totalRow; ?></span> Material Found</p>
					 <?php
					 	}else{
			 		?>
			 			<p class="category"><span id="rowcount"><?php echo $totalRow; ?></span> Material Found</p>
			 		<?php
					 	}
					 ?>
					  
					</div>
					
					<div class="card-content table-responsive">

					   <div class="box clearfix">
					   <nav>

					   	<div class="col-md-8">	<span id="srchinggg" ></span>
					   		<ul class="pagination" >
						    <?php 
						    if(!empty($totalPages)):for($i=1; $i<=$totalPages; $i++):  
						                if($i == 1):?>
						                 <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/prblentry_model.php?token=view&user=<?php echo $adminid ?>page=<?php echo $i;?>'><?php echo $i;?></a></li> 
						                <?php else:?>
						                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/prblentry_model.php?token=view&user=<?php echo $adminid ?>&page=<?php echo $i;?>'><?php echo $i;?></a></li>
						            <?php endif;?>          
						    <?php endfor;endif;?>
						    
						    </ul>
						    	

						</div>
				

							<div class="col-md-3 " style="display: none">
							   	<div class="form-group label-floating is-empty">
									<label class="control-label" id="editid">Search Problem/Service</label>
									<input type="text" id="txtsearch" name="txtsearch" onkeyup="loadsrcData(this)" required="" class="form-control" >
									<span class="material-input"></span>
									
								</div>
							</div>
							<div class="col-md-1" style="margin-top: 1%; margin-left: -5%">
								<span id="srching" ></span>
							</div>
						</nav>


						<table class="table table-striped table-hover table-bordered" id="bootstrap-table">
							<thead class="text-primary">
								<tr style='text-align: center;'>
									<th style="text-align: center;"><b>#</b></th>
									<th style="text-align: center;"><b>Sender / Receiver</b></th>
									<th style="text-align: center;"><b>Item</b></th>
									<th style="text-align: center;"><b>Problem</b></th>
									<th style="text-align: center;"><b>Receive</b></th>
									<th style="text-align: center;"><b>Warranty</b></th>
									<th style="text-align: center;"><b>Repair</b></th>
									<th style="text-align: center;"><b>Damage</b></th>
									<th style="text-align: center;"><b>Return</b></th>
									<th style="text-align: center;"><b>Confirm</b></th>
									<th style="text-align: center;"><b>Last Updated At</b></th>
								</tr>
							</thead>
							<tbody id="target-content">

							</tbody>
						</table>

						<span id="btmpagin"></span>
						<nav>
					   		<ul class="pagination" style="background-color: #f4f4f4; ">
						    <?php 
						    if(!empty($totalPages)):for($i=1; $i<=$totalPages; $i++):  
						                if($i == 1):?>
						                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/prblentry_model.php?token=view&user=<?php echo $adminid ?>page=<?php echo $i;?>'><?php echo $i;?></a></li> 
						                <?php else:?>
						                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/prblentry_model.php?token=view&user=<?php echo $adminid ?>&page=<?php echo $i;?>'><?php echo $i;?></a></li>
						            <?php endif;?>          
						    <?php endfor;endif;?>
						    </ul>
						</nav>

				</div>
				</div>
			</div>
		</div>
		</div>



<div id="myModalMaterial" class="modal" style="overflow: auto;">

	<div class="row" >
		<div class="row modal-contentMaterial" style="width: 75%; margin-left: 15%">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header" style="background-color: #fff; height: 60px">
					  <h4 class="title" style="color: #000"><strong>Material In Out Form</strong>
					  	<span class="close pull-right" id="closeMaterial" style="color: #000; font-size: 25px"><i class="fa fa-close" style="font-size: 30px; font-weight: bold; margin-top: -50%"></i></span></h4>
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							
							<div class="row">
								
								<div class="col-md-3">
									<div class="form-group label-floating is-empty">
										<label id="lblReceiver"  class="control-label">Receiver ID</label>
									 	<input type="text" autocomplete="off" id="txtReceiverID" name="txtReceiverID" class="form-control">

										<div id="result" style=" max-height: 130px; overflow:auto"></div>
										<span class="material-input"></span>
										<input type="submit" value="GET" id="getstaffMat" style="display: none; background-color: green; color: #fff; border-radius: 10px;">
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group label-floating is-empty" id="ReceiverInfo">

										<label id="lblReceiver"  class="control-label">Receiver Name</label>
									 	<input type="text" id="ReceiverName" name="ReceiverName" class="form-control">
										
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group label-floating is-empty" id="ReceiverInfo1">

										<label id="lblReceiverCnt"  class="control-label">Receiver Contact No</label>
									 	<input type="text" id="ReceiverContactNo" name="ReceiverContactNo" class="form-control">
									
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group label-floating is-empty" id="ReceiverInfo2">
	
									 	<label id="lblReceiverEmail"  class="control-label">Receiver Email</label>
									 	<input type="text" id="ReceiverEmail" name="ReceiverEmail" class="form-control">
										
										
									</div>
								</div>
							</div>
							<div class="row">
								
								<div class="col-md-4">
									<div class="form-group label-floating is-empty" id="servicee">
										<label id="editItem"  class="control-label">Enter Item Name</label>
									 	<input type="text" id="txtItem" name="txtItem" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label id="editItemRemarks"  class="control-label">Enter Problem</label>
									 	<input type="text" id="txtRemarks" name="txtRemarks" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-2">
									<div class="form-group label-floating is-empty">
										<label id="editItemQty"  class="control-label">Enter Quantity</label>
									 	<input type="number" min="1" id="txtQuantity" name="txtQuantity" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-2">
									<button type="submit" id="addItm" class="btn btn-primary pull-right" style="margin-top: 30px; margin-left:-25px; background-color: purple; height: 30px; padding: 8px">
										<font size='2'><b><i class="fa fa-plus"></i> ADD</b>
										</font>
									</button>
								</div>
							</div>

							<div class="row">
								<div class="col-md-12">
									<table class="table table-striped table-hover table-bordered" id="item-shorlist" align="center">
										<thead class="text-primary">
											<tr style='text-align: center;'>
												<th style="text-align: center;"><b>#SL</b></th>
												<th style="text-align: center;"><b>Item</b></th>
												<th style="text-align: center;"><b>Problem</b></th>
												<th style="text-align: center;"><b>Quantity</b></th>
												<th style="text-align: center;"><b>Action</b></th>
											</tr>
										</thead>
										<tbody id="target-content1">

										</tbody>
									</table>

									
								</div>
							</div>
							


							<span id="msgsshow"></span>
							<button type="submit" id="submit" class="btn btn-primary pull-right" style="margin-left:5px; background-color: green;  height: 40px; padding: 10px">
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


							<div class="clearfix"></div>
						</form>
					</div>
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

<script type="text/javascript">
$(function(){
	$("#txtReceiverID").keyup(function() 
	{ 
		var searchid = $(this).val();
		var user=$("#loginid").val().trim();

		var dataString = 'token=showstfid&data='+ searchid +'&user='+user;
		if(searchid!='')
		{
		    $.ajax({
			    type: "POST",
			    url: "../Models/material_inout_model.php",
			    data: dataString,
			    cache: false,
			    success: function(response)
			    {
			    	// console.log(response.trim());
	    			$("#result").fadeIn();
			    	$("#result").html(response.trim());


			    	if($("#result").text() == "")
			    		$("#getstaffMat").css("display","inline");

			    }
		    });
		}return false;    
	});

	$("#result").on("click",function(e){ 
	    var $clicked = $(e.target);
	    var $name = $clicked.find('.name').html();
	    var decoded = $("<div/>").html($name).text().trim();
	    $('#txtReceiverID').val(decoded);

		var dataString = 'token=indstaff&id='+ decoded;
		if(decoded!='')
		{
		    $.ajax({
			    type: "POST",
			    url: "../Models/material_inout_model.php",
			    data: dataString,
			    cache: false,
			    success: function(response)
			    {
			    	// console.log(response.trim());
			    	var getinfo = response.trim().split(";");
	    			$("#ReceiverName").fadeIn();
	    			$("#ReceiverContactNo").fadeIn();
	    			$("#ReceiverEmail").fadeIn();
			    	$("#ReceiverName").val(getinfo[0]);
			    	$("#ReceiverContactNo").val(getinfo[1]+" ; "+getinfo[2]);
			    	$("#ReceiverEmail").val(getinfo[3]);
			    	$("#ReceiverInfo").removeClass('is-empty');
			    	$("#ReceiverInfo1").removeClass('is-empty');
			    	$("#ReceiverInfo2").removeClass('is-empty');

			    }
		    });
		}
	});

	$(document).on("click", function(e) { 
	    var $clicked = $(e.target);
	    if (! $clicked.hasClass("search")){
	    	$("#result").fadeOut(); 
	    }
	});
	$('#txtReceiverID').click(function(){
	    $("#result").fadeIn();
	});
});
</script>

<script>

    $(document).ready( function () {
   //      $('#bootstrap-table').bdt({
            
   //          showEntriesPerPageField: 1,
			// showSearchForm: 1
			
   //      });
		$("form").submit(function(){
			//alert('Form is submitting....');
			// Or Do Something...
			return false;
		});
		$( "form" ).keypress(function() {
		  	return event.keyCode != 13;
		});


		$("#getstaffMat").click(function(){
            getstafffMat($("#txtReceiverID").val().trim());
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

	function getstafffMat(staffid){
        $("#getstafffMat").attr("disabled",true);
        var id = staffid;
        var token="staffhr";
        var queryString = 'id='+id+'&token='+token;
            // alert(queryString);
        jQuery.ajax({
            url: "../Models/product_assign_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                // console.log(response);
                    // alert(name loc);
                    if(response.trim() == "nouser"){
                        // alert(1);
                        demo.showNotification('bottom','center','<i>No User Found</i>','4');
                        $("#getstaffMat").attr("disabled",false);
                        $("#getstaffMat").fadeOut(500);
                        $("#getstaffMat").css("display","none");
                    }else{
                        var info = response.trim().split(";");
                        // alert(nameloc);
                        staffinfoTkt(id);
                        $("#getstaffMat").fadeOut(500);
                        $("#getstaffMat").css("display","none");
                        $("#getstaffMat").attr("disabled",false);
                        // $nameloc = $fetch_staffinfo['fullname'].";".$fetch_staffinfo['contact1'].";".$fetch_staffinfo['company'].";".$fetch_staffinfo['dept'].";".$fetch_staffinfo['building'].";".$fetch_staffinfo['location'].";";

                        $("#ReceiverName").fadeIn();
		    			$("#ReceiverContactNo").fadeIn();
		    			$("#ReceiverEmail").fadeIn();
				    	$("#ReceiverName").val(info[0]);
				    	$("#ReceiverContactNo").val(info[1]);
				    	$("#ReceiverEmail").val(info[6]);
				    	$("#ReceiverInfo").removeClass('is-empty');
				    	$("#ReceiverInfo1").removeClass('is-empty');
				    	$("#ReceiverInfo2").removeClass('is-empty');
                    }
                
                // $("#location").val(nameloc[1]).attr("selected","selected");
            },
            error:function (xhr, ajaxOptions, thrownError){
                alert(thrownError);
            }
          });
    } 

    

	function loadData(){
		var user=$("#loginid").val().trim();
		$('.pagination').pagination({
            items: <?php echo $totalRow;?>,
            itemsOnPage: <?php echo $limit;?>,
            cssStyle: 'light-theme',
            currentPage : 1,
            onPageClick : function(pageNumber) {
            	// if(pageNumber <=0 )
            	// 	pageNumber = 0;

                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                $("#bootstrap-table #target-content").load("../Models/material_inout_model.php?token=view&user="+user+"&page=" + pageNumber);
                $("#srchinggg").html('');
            },
            onInit :function() {
                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                $("#bootstrap-table #target-content").load("../Models/material_inout_model.php?token=view&user="+user+"&page=" + 1);
                $("#srchinggg").html('');
            }
        });
		
	}

	function loadsrcData(srctext){
		var user=$("#loginid").val().trim();
		var token="srcview";
        var queryString = 'token='+token+'&user='+user+'&srcvalue='+srctext.value.trim();
			// alert(queryString);
		$("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
        $("#bootstrap-table #target-content").load("../Models/material_inout_model.php?"+queryString );
        $("#srching").html('');
	}

	

/// Data EDIT Delete
</script>


 <script type="text/javascript">

   	$(document).ready(function(){
    	$("#item-shorlist").on('click','.delete',function(){
	         var currentRow=$(this).closest("tr"); 
	         
	         var id=currentRow.find("td:eq(0)").text();
	         var problem=currentRow.find("td:eq(2)").text();
	         var x = confirm("Are you sure want to delete this Item : "+problem+" ?");
	         var token="delete";
	         var queryString = 'id='+id+'&token='+ token;

			 if (x){
			 	currentRow.remove();
			 	 addSerialNumber();
			 }
			   	

    	});
	});

	$(document).ready(function(){
    	$("#bootstrap-table").on('click','.recieve',function(){
	        var getTr=$(this).closest("tr"); 
	        var currentRow=$(this).attr("id"); 

	        var str = currentRow.split("#");

	        var id = str[1].trim();
	        var item = getTr.find("td:eq(2)").text().trim();


	        var x = confirm("Are you recieve this item : "+item+" ?");
	        if(x){
	        	var queryString = 'token=recieve&id='+id+'&item='+item;
	        	jQuery.ajax({
					url: "../Models/material_inout_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                console.log(response);
		                if (response.trim() == "true") {
							
		    		 		demo.showNotification('top','center','<b>Successfully Receive This Item.</b>','2');
		    		 		// loadData();

		    		 		location.reload();
		                	
		                }else{
		    				demo.showNotification('top','center','<b>There is a Problem. Please Try Again.</b>','4');
		                	
		                }

		               	$(".bubbles-wrapper").css("display", "none");

		            },
		            error:function (xhr, ajaxOptions, thrownError){
		    		 	demo.showNotification('top','center','<b>There is a Server Problem. Please Try Again.</b>','3');
		            	
		            }
		  		});
	        }  	

    	});

    	$("#bootstrap-table").on('click','.warranty',function(){
	        var getTr=$(this).closest("tr"); 
	        var currentRow=$(this).attr("id"); 

	        var str = currentRow.split("#");

	        var id = str[1].trim();
	        var item = getTr.find("td:eq(2)").text().trim();


	        var x = confirm("Is This Item ("+item+") on Warranty State?  ?");
	        if(x){
	        	var queryString = 'token=warranty&id='+id+'&item='+item;
	        	jQuery.ajax({
					url: "../Models/material_inout_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                console.log(response);
		                if (response.trim() == "true") {
							
		    		 		demo.showNotification('top','center','<b>Successfully status set to Warranty.</b>','2');
		    		 		// loadData();
		    		 		location.reload();
		                	
		                }else{
		    				demo.showNotification('top','center','<b>There is a Problem. Please Try Again.</b>','4');
		                	
		                }

		               	$(".bubbles-wrapper").css("display", "none");

		            },
		            error:function (xhr, ajaxOptions, thrownError){
		    		 	demo.showNotification('top','center','<b>There is a Server Problem. Please Try Again.</b>','3');
		            	
		            }
		  		});
	        }  	

    	});

    	$("#bootstrap-table").on('click','.repair',function(){
	        var getTr=$(this).closest("tr"); 
	        var currentRow=$(this).attr("id"); 

	        var str = currentRow.split("#");

	        var id = str[1].trim();
	        var item = getTr.find("td:eq(2)").text().trim();


	        var x = confirm("Is This Item ("+item+") on Repair State?  ?");
	        if(x){
	        	var queryString = 'token=repair&id='+id+'&item='+item;
	        	jQuery.ajax({
					url: "../Models/material_inout_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                console.log(response);
		                if (response.trim() == "true") {
							
		    		 		demo.showNotification('top','center','<b>Successfully status set to Repair.</b>','2');
		    		 		// loadData();
		    		 		location.reload();
		                	
		                }else{
		    				demo.showNotification('top','center','<b>There is a Problem. Please Try Again.</b>','4');
		                	
		                }

		               	$(".bubbles-wrapper").css("display", "none");

		            },
		            error:function (xhr, ajaxOptions, thrownError){
		    		 	demo.showNotification('top','center','<b>There is a Server Problem. Please Try Again.</b>','3');
		            	
		            }
		  		});
	        }  	

    	});

    	$("#bootstrap-table").on('click','.damage',function(){
	        var getTr=$(this).closest("tr"); 
	        var currentRow=$(this).attr("id"); 

	        var str = currentRow.split("#");

	        var id = str[1].trim();
	        var item = getTr.find("td:eq(2)").text().trim();


	        var x = confirm("Is This Item ("+item+") on Damage State?  ?");
	        if(x){
	        	var queryString = 'token=damage&id='+id+'&item='+item;
	        	jQuery.ajax({
					url: "../Models/material_inout_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                console.log(response);
		                if (response.trim() == "true") {
							
		    		 		demo.showNotification('top','center','<b>Successfully status set to Damage.</b>','2');
		    		 		// loadData();
		    		 		location.reload();
		                	
		                }else{
		    				demo.showNotification('top','center','<b>There is a Problem. Please Try Again.</b>','4');
		                	
		                }

		               	$(".bubbles-wrapper").css("display", "none");

		            },
		            error:function (xhr, ajaxOptions, thrownError){
		    		 	demo.showNotification('top','center','<b>There is a Server Problem. Please Try Again.</b>','3');
		            	
		            }
		  		});
	        }  	

    	});

    	$("#bootstrap-table").on('click','.return',function(){
	        var getTr=$(this).closest("tr"); 
	        var currentRow=$(this).attr("id"); 

	        var str = currentRow.split("#");

	        var id = str[1].trim();
	        var item = getTr.find("td:eq(2)").text().trim();


	        var x = confirm("Is This Item ("+item+") on Return State?  ?");
	        if(x){
	        	var queryString = 'token=return&id='+id+'&item='+item;
	        	jQuery.ajax({
					url: "../Models/material_inout_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                console.log(response);
		                if (response.trim() == "true") {
							
		    		 		demo.showNotification('top','center','<b>Successfully status set to Return.</b>','2');
		    		 		// loadData();
		    		 		location.reload();
		                	
		                }else{
		    				demo.showNotification('top','center','<b>There is a Problem. Please Try Again.</b>','4');
		                	
		                }

		               	$(".bubbles-wrapper").css("display", "none");

		            },
		            error:function (xhr, ajaxOptions, thrownError){
		    		 	demo.showNotification('top','center','<b>There is a Server Problem. Please Try Again.</b>','3');
		            	
		            }
		  		});
	        }  	

    	});

    	$("#bootstrap-table").on('click','.confirm',function(){
	        var getTr=$(this).closest("tr"); 
	        var currentRow=$(this).attr("id"); 

	        var str = currentRow.split("#");

	        var id = str[1].trim();
	        var item = getTr.find("td:eq(2)").text().trim();


	        var x = confirm("Is This Item ("+item+") on Confirm State?  ?");
	        if(x){
	        	var queryString = 'token=confirm&id='+id+'&item='+item;
	        	jQuery.ajax({
					url: "../Models/material_inout_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                console.log(response);
		                if (response.trim() == "true") {
							
		    		 		demo.showNotification('top','center','<b>Successfully status set to Confirm.</b>','2');
		    		 		// loadData();
		    		 		location.reload();
		                	
		                }else{
		    				demo.showNotification('top','center','<b>There is a Problem. Please Try Again.</b>','4');
		                	
		                }

		               	$(".bubbles-wrapper").css("display", "none");

		            },
		            error:function (xhr, ajaxOptions, thrownError){
		    		 	demo.showNotification('top','center','<b>There is a Server Problem. Please Try Again.</b>','3');
		            	
		            }
		  		});
	        }  	

    	});

	});
</script>

<script type="text/javascript">

   $(document).ready(function(){
        $("#addItm").click(function(){
        	addItem();
        });

        $("#submit").click(function(){
        	savedata();
        });

        $("#txtQuantity").keyup(function(e){ 
		    var code = e.which;
		    if(code==13){
		    	addItem();
		    }
		    
		});
		$("#addItm").keyup(function(e){ 
		    var code = e.which;
		    if(code==13){
		    	addItem();
		    }
		    
		});

   });

   function addItem(){

   		var itemName = $("#txtItem").val().trim();
   		var remarks = $("#txtRemarks").val().trim();
   		var itmQty = $("#txtQuantity").val().trim();

   		var tr = "<tr>";

   		tr += "<td style='text-align:center'></td>";
   		tr += "<td id='item' style='text-align:center'>"+itemName+"</td>";
   		tr += "<td id='remarks' style='text-align:center'>"+remarks+"</td>";
   		tr += "<td id='qty' style='text-align:center'>"+itmQty+"</td>";
   		tr += "<td style='text-align:center'><button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td>";
   		tr += "</tr>";
   		$("#target-content1").append(tr);
   		addSerialNumber();

   		$("#txtItem").val("");
   		$("#txtRemarks").val("");
   		$("#txtQuantity").val("");

   		$("#txtItem").focus().select();

   }

   var addSerialNumber = function () {
	    var i = 1;
	    $('#target-content1 tr').each(function(index) {
	        $(this).find('td:nth-child(1)').html(index+1);
	    });
	};

/// Save Method
   function savedata(){
   		$(".bubbles-wrapper").css("display", "inline");
   		var i = 1;
   		
   		var res = [];

        var receiverID = $("#txtReceiverID").val().trim();
   		var senderID = $("#loginid").val().trim();

		$('#target-content1 tr').each(function() {
		var $this = $(this);

			if (receiverID.length == 0 || receiverID=="") {
				demo.showNotification('top','center','Please Enter Receiver Info','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#txtReceiverID").focus().select();
			}else{
				var queryString = 'sender='+senderID+'&reciever='+ receiverID+'&remarks='+ $this.find('#remarks').text().trim()+'&item='+ $this.find('#item').text().trim()+'&qty='+ $this.find('#qty').text().trim()+'&token=insert';
				saveAction(queryString);
			}
			

			// res.push({
			//   'item' : $this.find('#item').text().trim(),
			//   'remarks' : $this.find('#remarks').text().trim(),
			//   'qty' : $this.find('#qty').text().trim()
			  
			// });
		});

		// if(JSON.stringify(res)=="[]"){
		// 	res.push({
		// 	  'item' : "",
		// 	  'remarks' : "",
		// 	  'qty' : ""
		  
		// 	});
		// }

    	
   }

   function saveAction(queryString){
    		
		jQuery.ajax({
			url: "../Models/material_inout_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                console.log(response);
                if (response.trim() == "true") {
					
					$("#msgsshow").fadeIn(700);
					$("#msgsshow").html("<b><font color='green'>Data Inserted Successfully.</font></b>")
					loadData();

					$("#txtReceiverID").val("");
   					$("#loginid").val("");
   					$("#txtQuantity").val("");
   					$("#target-content1").empty();

                	
                }else{
                	$("#msgsshow").fadeIn(700);
					$("#msgsshow").html("<b><font color='red'>Data Could not Insert!! Please Try Again.</font></b>")
					
					$("#txtReceiverID").focus().select();
                }

               	$(".bubbles-wrapper").css("display", "none");

            },
            error:function (xhr, ajaxOptions, thrownError){
            	$("#msgsshow").fadeIn(700);
				$("#msgsshow").html("<i><font color='red'>There is an error !! Please Try Again.</font></i>")
					
                $(".bubbles-wrapper").css("display", "none");
            }
  		});
   }


</script>
<script type="text/javascript">
    // Get the modal
    var grpModal = document.getElementById('myModalMaterial');

    // Get the button that opens the modal
    // var btn = document.getElementById("myBtn");
    var opnGbtn = document.getElementById("openModal");

    // Get the <span> element that closes the modal
    var closeG = document.getElementById("closeMaterial");

    // When the user clicks the button, open the modal 
    opnGbtn.onclick = function() {
        grpModal.style.display = "block";
 
    }

    // When the user clicks on <span> (x), close the modal
    closeG.onclick = function() {
        grpModal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    // window.onclick = function(event) {
    //     if (event.target == subgrpModal) {
    //         subgrpModal.style.display = "none";
    //     }
    // }
</script>
</body>
</html>

</html>
<?php
}
?>