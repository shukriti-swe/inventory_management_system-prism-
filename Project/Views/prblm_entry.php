<?php
if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );

	require_once( '../Controllers/prblentry_controller.php' );
	// $token=$_POST["token"];
  	$prb_cntrl = new prb_controller();
	$user_cntrl = new useraction_controller();

	$adminid = $_SESSION['login_user'];

	$menuarray = $user_cntrl->getmenuperm($adminid);

	$constants = new constants();
	$constants->setTitle( "Problem Type" );

	$is_create = false;
	$is_read = false;
	$is_update = false;
	$is_delete = false;
	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "prblm_entry.php"){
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
$limit = 15;

$totalRow = $prb_cntrl->countPrb($adminid);

$totalPages = ceil($totalRow / $limit);


if (isset($_GET["page"])) { 
	$page  = $_GET["page"]; 
} 
else { 
	$page=1; 
};  
$start_from = ($page-1) * $limit; 

$prb_data = $prb_cntrl->prblInfo($adminid,$start_from,$limit); 
 
 
?>

<!doctype html>
<html lang="en">
<head>
    <title>Problem/Service Entry</title>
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


</style>

</head>

<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user'] ?>">
<div class="content">
	<div class="container-fluid">
		<div class="row">
			
			<?php
				if($is_read){
			?>
			<div class="col-md-12">
				<div class="card">
					<div class="card-header" data-background-color="green">
						<button type="submit" id="opnprblmSrvcModal" class="btn btn-primary pull-right" style="margin-left:5px; background-color: white; color: #000; height: 40px; padding:10px">
							<font size='2'><b><i class="fa fa-plus-circle" aria-hidden="true"></i> Add Problem / Service</b>
							</font>
						</button>
					  <h4 class="title"><strong>Problem/Service Data</strong></h4>
					 <?php
					 	if($totalRow > 1){
					 ?>
					 	<p class="category"><span id="rowcount"><?php echo $totalRow; ?></span> Problems/Services Found</p>
					 <?php
					 	}else{
			 		?>
			 			<p class="category"><span id="rowcount"><?php echo $totalRow; ?></span> Problem/Service Found</p>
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
				

							<div class="col-md-3 ">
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
									<th style="text-align: center;"><b>#ID</b></th>
									<th style="text-align: center;"><b>Problem/Service <br> Type &amp; Topic</b></th>
									<th style="text-align: center;"><b>Problem</b></th>
									<th style="text-align: center;"><b>Market Cost</b></th>
									<th style="text-align: center;"><b>Company Cost</b></th>
									<th style="text-align: center;"><b>Cost Per Point</b></th>
									<th style="text-align: center;"><b>Service Weight</b></th>
									<th style="text-align: center;"><b>Cost Per Weight</b></th>
									<th style="text-align: center;"><b>Updated Date</b></th>
									<th style="text-align: center;"><b>Added By</b></th>
									<th style="text-align: center;"><b>Status</b></th>
									<th style="text-align: center;"><b>Action</b></th>
								</tr>
							</thead>
							<tbody id="target-content">
								<!-- <?php  
								while ($fetch_staff = mysqli_fetch_assoc($rs_result)) {
								?>  
									<tr style='text-align: center;'>
						  				<td><b><font color='red'><?php echo $fetch_staff['id'];?></font></b></td>
						  				<td><b><?php echo $fetch_staff['fullname']; ?></b></td>
						  				<td><?php echo $fetch_staff['contact1'].";<br>". $fetch_staff['contact2']; ?></td>
						  				<td><?php echo $fetch_staff['email']; ?></td>
						  				<td><?php echo $fetch_staff['desg']; ?></td>
						        		<td><b><?php echo $fetch_staff['company']."</b>#". $fetch_staff['com_id']; ?></td>
						  				<td><b><?php echo $fetch_staff['building']."</b>#". $fetch_staff['buil_id']; ?></td>
						          		<td><b><?php echo $fetch_staff['location']."</b>#". $fetch_staff['loc_id']; ?></td>
						          		<td><b><?php echo $fetch_staff['dept']."</b>#". $fetch_staff['dept_id']; ?></td> 
						          		<td><?php echo $fetch_staff['status']; ?></td>
						  				<td><?php echo ($fetch_staff['updated_at'] == "" ?  $fetch_staff['created_at'] : $fetch_staff['updated_at']); ?></td>
						  				<td  style='text-align: right;'>
						  					<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
						  					<button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button>
						  				</td>
						  			</tr>

						          
								<?php  
								}
								?> -->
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
		<?php
			}
		?>
		<div class="row modal"  id="problemSrvcModal" style="height: auto; margin-top: -4%; overflow: auto; background-color: rgba(64, 64, 64, 0.1);">
			<div class="col-md-2"></div>
	    	<div class="col-md-8 modal-content" style="margin-left: 0%; ">
				<div class="card">
					<div class="card-header" data-background-color="green">
						<span class="close" id="closeproblemSrvcModal" style="color: #ff2000; font-size: 20px"><i class="material-icons" style=" font-size: 35px">clear</i></span>
					  <h4 class="title"><strong>Problem/Service Entry Form</strong></h4>
					  <p class="category">Add Problem/Service Quitely</p>
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<span id="hidnidname" style="display: none;"><i>Current Problem/Service ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
							<div class="row">
								
								<div class="col-md-5">
									<div class="form-group label-floating is-empty">
										<!-- <label id="editnamelabel" class="control-label">Problem Type</label> -->
										<select name="topic" id="topic" style="width: 100%" class="form-control">
									  		<option value="null">Select Problem Topic</option>
									  	</select>
										<span class="material-input"></span>
										
									</div>
								</div>
								<div class="col-md-5">
									<div class="form-group label-floating is-empty">
										<!-- <label id="editProblemType"  class="control-label">Problem Type</label> -->
										<input type="text" id="txtPrbType" disabled="disabled" placeholder="Problem Type" name="txtPrbType" class="form-control">
										<input type="hidden" id="hidntTypeID" name="hidntTypeID" disabled="disabled">
										<span class="material-input"></span>
										
									</div>

								</div>
							</div>
							<div class="row">
								
								<div class="col-md-10">
									<div class="form-group label-floating is-empty">
										<label id="editProblemName"  class="control-label">Enter Problem</label>
									 	<input type="text" id="txtPrblm" name="txtPrblm" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
							</div>
							<div class="row">
								
								<div class="col-md-4">
									<div class="form-group label-floating is-empty" id="servicee">
										<label id="editMarketSrvcC"  class="control-label">Market Service Cost</label>
									 	<input type="number" min="0" id="txtSrvcCost" name="txtSrvcCost" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label id="editCompanySrvcC"  class="control-label">Company Service Cost</label>
									 	<input type="number" min="0" id="txtCompCost" name="txtCompCost" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label id="editCostPerPoint"  class="control-label">Cost Per Point</label>
									 	<input type="number" min="0" id="txtCostPoint" name="txtCostPoint" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
							</div>
							<div class="row">
								
								<div class="col-md-5">
									<div class="form-group label-floating is-empty" id="wieghttt">
										<label id="editSrvcWeight"  class="control-label">Service Weight</label>
									 	<input type="number" min="0" id="txtSrvcWeght" name="txtSrvcWeght" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-5">
									<div class="form-group label-floating is-empty">
										<label id="editCostPerWeight"  class="control-label">Cost Per Weight</label>
									 	<input type="number" min="0" id="txtWghtPoint" name="txtWghtPoint" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-7">
									<div class="form-group label-floating">
										<!-- <label class="control-label">Have Serial No?</label> -->
									  <!-- <input type="text" class="form-control"> -->
									  	<input type="checkbox" id="is_active" name="is_active" style="zoom: 2;  padding: 5px;" value="is_active" checked > <span style="font-size: 16px;"> &nbsp;Is this problem Active? </span><br>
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
	// $(document).on("keypress", "form", function(event) { 
	//     return event.keyCode != 13;
	// });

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
		$("#topic").select2({
				  // data: country
		});
		$("#topic").on("select2:select", function (e) { 
			var topicID = $("#topic option").filter(":selected").val().trim();
			loadtype(topicID);
		});
		$( "#txtSrvcCost" ).keyup(function() {
			
		  	if(parseFloat($("#txtSrvcCost").val().trim()) < 0 || isNaN(parseFloat($("#txtSrvcCost").val().trim()))){
		  		$("#txtSrvcCost").val("0");
		  	}else{
		  		if(parseFloat($("#txtSrvcCost	").val().trim()) > 0){
			  		$("#txtSrvcWeght").val("0");
			  		$("#txtWghtPoint").val("0");
			  		// $("#txtSrvcWeght").attr("disabled","disabled");
			  		$("#wieghttt").removeClass();
			  		$("#wieghttt").addClass('form-group label-floating');
			  	}
		  	}
		  
		});
		$( "#txtCompCost" ).keyup(function() {
			// alert($("#txtSrvcCost").val());
		  	if(parseFloat($("#txtCompCost").val().trim()) < 0 || isNaN(parseFloat($("#txtCompCost").val().trim()))){
		  		$("#txtCompCost").val("0");
		  	}
		  
		});
		$( "#txtCostPoint" ).keyup(function() {
			// alert($("#txtSrvcCost").val());
		  	if(parseFloat($("#txtCostPoint").val().trim()) < 0 || isNaN(parseFloat($("#txtCostPoint").val().trim()))){
		  		$("#txtCostPoint").val("0");
		  	}
		  
		});
		$( "#txtSrvcWeght" ).keyup(function() {
			// alert($("#txtSrvcCost").val());
		  	if(parseFloat($("#txtSrvcWeght").val().trim()) < 0 || isNaN(parseFloat($("#txtSrvcWeght").val().trim()))){
		  		$("#txtSrvcWeght").val("0");
		  	}
		  	else{
		  		if(parseFloat($("#txtSrvcWeght").val().trim()) > 0){
		  			$("#txtSrvcCost").val("0");
			  		$("#txtCompCost").val("0");
			  		$("#txtCostPoint").val("0");
			  		// $("#txtSrvcCost").attr("disabled","disabled");
			  		$("#servicee").removeClass();
			  		$("#servicee").addClass('form-group label-floating');
		  		}
		  		
		  	}
		  
		});
		$( "#txtWghtPoint" ).keyup(function() {
		  	if(parseFloat($("#txtWghtPoint").val().trim()) < 0 || isNaN(parseFloat($("#txtWghtPoint").val().trim()))){
		  		$("#txtWghtPoint").val("0");
		  	}
		  
		});

    });
</script>

<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">
/// On page start
	$(window).load(function() {
        loadData();
        loadtopic();
        $("#hidnidname").css("display", "none");
        $("#loading").css("display", "none");
	});

/// Fetch Brand Data;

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
                $("#bootstrap-table #target-content").load("../Models/prblentry_model.php?token=view&user="+user+"&page=" + pageNumber);
                $("#srchinggg").html('');
            },
            onInit :function() {
                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                $("#bootstrap-table #target-content").load("../Models/prblentry_model.php?token=view&user="+user+"&page=" + 1);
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
        $("#bootstrap-table #target-content").load("../Models/prblentry_model.php?"+queryString );
        $("#srching").html('');
	}

	function loadtopic(){
		var token="showPrbTopic";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/prblentry_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#topic').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });
	}

	function loadtype(topic){
		var token="getTopicInfo";
        var queryString = 'token='+token+'&topicid='+topic;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/prblentry_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// alert(response);
            	var data = response.trim().split("#");
            	$("#hidntTypeID").val(data[0]);
            	$("#txtPrbType").val(data[1]);
                // $('#topic').html(response);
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
	    	$('#problemSrvcModal').css("display","block");
	    	$("#bootstrap-table tr:even").css("background-color", "#fff");
  			 $("#bootstrap-table tr:odd").css("background-color", "#f4f4f4");
	         var currentRow=$(this).closest("tr"); 


// 	         #ID	Problem/Service 
// Type & Topic	Problem	Market Cost	Company Cost	Cost Per Point	Service Weight	Cost Per Weight	Updated Date	Added By	Action
	         
	         var id=currentRow.find("td:eq(0)").text();
	         var typeTopic=currentRow.find("td:eq(1)").text();
	         var problem=currentRow.find("td:eq(2)").text();
	         var mkCost=currentRow.find("td:eq(3)").text();
	         var comCost=currentRow.find("td:eq(4)").text();
	         var CpP=currentRow.find("td:eq(5)").text();
	         var srvcWeight=currentRow.find("td:eq(6)").text();
	         var WpP=currentRow.find("td:eq(7)").text();
	         var updatedDate=currentRow.find("td:eq(8)").text();
	         var addedBy=currentRow.find("td:eq(9)").text();
	         var status=currentRow.find("td:eq(10)").text();
	   		
	   		 var tt_break = typeTopic.split("-");
	   		 var type_break = tt_break[0].split("#");
	   		 var type_id = type_break[1];
	   		 var type = type_break[0];
	   		 var topic_break = tt_break[1].split("#");
	   		 var topic_id = topic_break[1];
	   		 var topic = topic_break[0];

	         $(".label-floating").removeClass("is-empty");
	         
	         
	         currentRow.css("background","#D9FAA5");
	         $(this).closest("tr").siblings().add(this).css('background-color', '#fff');
	         // currentRow.css("color","#fff");
	         $("#hidnid").text(id);
	         $("#hidnidname").css("display", "inline");

	         $("#topic").select2().val(topic_id.trim()).trigger("change");

	         loadtype(topic_id.trim());

	         $("#hidntTypeID").val(type_id);
	         $("#txtPrblm").val(problem);
	         $("#txtSrvcCost").val(mkCost);
	         $("#txtCompCost").val(comCost);
	         $("#txtCostPoint").val(CpP);
	         $("#txtSrvcWeght").val(srvcWeight);
	         $("#txtWghtPoint").val(WpP);


	         if(parseInt(status) == 0){
			 	 $('#is_active').prop('checked', false);
			 }
			 else{
			 	$('#is_active').prop('checked', true);
			 }
	         

	         $("#txtPrblm").focus().select();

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
	         var problem=currentRow.find("td:eq(2)").text();
	         var x = confirm("Are you sure want to delete this problem/service : "+problem+" ?");
	         var token="delete";
	         var queryString = 'id='+id+'&token='+ token;

			 if (x){
			 	jQuery.ajax({
				url: "../Models/prblentry_model.php",
				data:queryString,
				type: "POST",
                success:function(response){
	                // alert(response);
	                if (response.trim() == "true") {

						demo.showNotification('top','center','Data Deleted Successfully','3');
						loadData();
	                	
	                }else{

	                	demo.showNotification('top','center','Data Deleted Unsuccessfully','4');
	                }
	               $(".bubbles-wrapper").css("display", "none");

	            },
	            error:function (xhr, ajaxOptions, thrownError){
	                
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
   		var i = 1;
   		var check = true;
		var prb_topic_id = $("#topic option").filter(":selected").val().trim();
		var prb_topic = $("#topic option").filter(":selected").text().trim();

        var prbType=$("#hidntTypeID").val();
        var problem=$("#txtPrblm").val();
        var serviceCost=$("#txtSrvcCost").val();
        var companyCost=$("#txtCompCost").val();
        var costPpoitn=$("#txtCostPoint").val();
        var serviceWght=$("#txtSrvcWeght").val();
        var wghtPpoitn=$("#txtWghtPoint").val();

        var status = '0';

        var user=$("#loginid").val().trim();
        var token="insert";

        if($("#is_active").is(':checked')){
		     status = '1';
		} else {
		     status = '0';
		}

        
        $("#hidnidname").css("display", "none");
			// alert(queryString);
		if(prb_topic_id == "null" ){
        	demo.showNotification('top','center','Please Select Valid Problem Topic','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#type").focus().select();
        }else if (problem.length == 0 || problem=="") {
			demo.showNotification('top','center','Please Enter Problem','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#txtPrblm").focus().select();
    	}else{
    		 if (i == 1) {
	    		
	    		if(serviceCost.length > 0 || serviceCost != "" ){
	    			// alert(1);
	        		if (companyCost.length == 0 || companyCost=="") {
	        			check = false;
	        			
	        			demo.showNotification('top','center','Please Enter Inter Company Service Cost','4');
			        	$(".bubbles-wrapper").css("display", "none");
			        	$("#txtCompCost").focus().select();
	        		}
	        		if (costPpoitn.length == 0 || costPpoitn=="") {
	        			check = false;
	        			demo.showNotification('top','center','Please Enter Cost Per Point','4');
			        	$(".bubbles-wrapper").css("display", "none");
			        	$("#txtCostPoint").focus().select();
	        		} 
	    		}
	    		else if(serviceWght.length != 0 || serviceWght !="" ){
	    			check = false;
	        		if (wghtPpoitn.length == 0 || wghtPpoitn=="") {
	        			check = false;
	        			demo.showNotification('top','center','Please Enter Cost Per Weight','4');
			        	$(".bubbles-wrapper").css("display", "none");
			        	$("#txtWghtPoint").focus().select();
	        		} 
	    		}
	    		else{
	    			check = false;
	    			demo.showNotification('top','center','Please Enter Market Cost of this Service or Weight of this Service.','4');
		        	$(".bubbles-wrapper").css("display", "none");
		        	$("#txtCompCost").focus().select();
	    		}	
    		}    		
			
    	}
    	if(check){
    		
    		var queryString = 'type='+prbType+'&topic='+ prb_topic_id+'&problem='+ problem+'&mCost='+ serviceCost+'&cCost='+ companyCost+'&cPp='+ costPpoitn+'&srvcWght='+ serviceWght+'&wPp='+ wghtPpoitn+'&status='+ status+'&user='+ user+'&token='+ token;
    		// alert(queryString);
			jQuery.ajax({
				url: "../Models/prblentry_model.php",
				data:queryString,
				type: "POST",
	            success:function(response){
	                console.log(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
						demo.showNotification('top','center','Problem/Service Inserted Successfully','2');
						loadData();
						$("#hidntTypeID").val("");
				    	$("#txtPrblm").val("");
				        $("#txtSrvcCost").val("");
				        $("#txtCompCost").val("");
				       	$("#txtCostPoint").val("");
				        $("#txtSrvcWeght").val("");
				       	$("#txtWghtPoint").val("");
				       	$("#txtPrbType").val("");
				       	$("#topic").select2().val("null").trigger("change");
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
						demo.showNotification('top','center','Problem/Service  Inserted Unsccessfully','4');
						$("#type").focus().select();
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

   		var i = 1;
   		var check = true;
   		var id=$("#hidnid").text().trim();
		var prb_topic_id = $("#topic option").filter(":selected").val().trim();
		var prb_topic = $("#topic option").filter(":selected").text().trim();

        var prbType=$("#hidntTypeID").val();
        var problem=$("#txtPrblm").val();
        var serviceCost=$("#txtSrvcCost").val();
        var companyCost=$("#txtCompCost").val();
        var costPpoitn=$("#txtCostPoint").val();
        var serviceWght=$("#txtSrvcWeght").val();
        var wghtPpoitn=$("#txtWghtPoint").val();

        var user=$("#loginid").val().trim();
        var token="update";

        var status = '0';

        if($("#is_active").is(':checked')){
		     status = '1';
		} else {
		     status = '0';
		}

        
        $("#hidnidname").css("display", "none");
			// alert(queryString);
		if(prb_topic_id == "null" ){
        	demo.showNotification('top','center','Please Select Valid Problem Topic','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#type").focus().select();
        }else if (problem.length == 0 || problem=="") {
			demo.showNotification('top','center','Please Enter Problem','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#txtPrblm").focus().select();
    	}else{
    		 if (i == 1) {
	    		
	    		if(serviceCost.length > 0 || serviceCost != "" ){
	    			// alert(1);
	        		if (companyCost.length == 0 || companyCost=="") {
	        			check = false;
	        			
	        			demo.showNotification('top','center','Please Enter Inter Company Service Cost','4');
			        	$(".bubbles-wrapper").css("display", "none");
			        	$("#txtCompCost").focus().select();
	        		}
	        		if (costPpoitn.length == 0 || costPpoitn=="") {
	        			check = false;
	        			demo.showNotification('top','center','Please Enter Cost Per Point','4');
			        	$(".bubbles-wrapper").css("display", "none");
			        	$("#txtCostPoint").focus().select();
	        		} 
	    		}
	    		else if(serviceWght.length != 0 || serviceWght !="" ){
	    			check = false;
	        		if (wghtPpoitn.length == 0 || wghtPpoitn=="") {
	        			check = false;
	        			demo.showNotification('top','center','Please Enter Cost Per Weight','4');
			        	$(".bubbles-wrapper").css("display", "none");
			        	$("#txtWghtPoint").focus().select();
	        		} 
	    		}
	    		else{
	    			check = false;
	    			demo.showNotification('top','center','Please Enter Market Cost of this Service or Weight of this Service.','4');
		        	$(".bubbles-wrapper").css("display", "none");
		        	$("#txtCompCost").focus().select();
	    		}	
    		}    		
			
    	}
    	if(check){
    		var queryString = 'id='+id+'&type='+prbType+'&topic='+ prb_topic_id+'&problem='+ problem+'&mCost='+ serviceCost+'&cCost='+ companyCost+'&cPp='+ costPpoitn+'&srvcWght='+ serviceWght+'&wPp='+ wghtPpoitn+'&status='+ status+'&user='+ user+'&token='+ token;
    		// alert(queryString);
        	jQuery.ajax({
			url: "../Models/prblentry_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // alert(response);
                if (response.trim() == "true") {
					// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
					demo.showNotification('top','center','Problem/Service  Updated Successfully','2');
					loadData();
					$("#hidntTypeID").val("");
			    	$("#txtPrblm").val("");
			        $("#txtSrvcCost").val("");
			        $("#txtCompCost").val("");
			       	$("#txtCostPoint").val("");
			        $("#txtSrvcWeght").val("");
			       	$("#txtWghtPoint").val("");
			       	$("#txtPrbType").val("");
			       	$("#topic").select2().val("null").trigger("change");
	         		
					// location.reload();

                	
                }else{
                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
					demo.showNotification('top','center','Problem/Service Updated Unsccessfully','4');
					$("#type").focus().select();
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
<script type="text/javascript">

    $( "#opnprblmSrvcModal" ).click(function() {
	  	$('#problemSrvcModal').css("display","block");
	});

    $( "#closeproblemSrvcModal" ).click(function() {
	  	$('#problemSrvcModal').css("display","none");
	});

</script>
</body>
</html>

</html>
<?php
}
?>