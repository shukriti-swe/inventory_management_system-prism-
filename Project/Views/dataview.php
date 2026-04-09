<?php 

	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );
	require_once '../Controllers/Database/db_connect.php';
		// connecting to database
	$db = new DB_Connect();
	$user_cntrl = new useraction_controller();
	// $menuarray = $user_cntrl->getmenuperm($_SESSION['login_user'])
	$constants = new constants();
	$constants->setTitle( "Product Label Report" );





?>

<!doctype html>
<html lang="en">
<head>
    <title>User Role</title>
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
	<!-- link href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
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
			<div class="col-md-1">
			</div>
			<div class="col-md-10">
				<div class="card">
					<div class="card-header" data-background-color="red">
					  <h4 class="title"><strong>Product Assign Report</strong></h4>
					  <p class="category">Product Assign</p>
				  </div>
					<div class="card-content">
						<form method="post"  >
							
							<div class="row" style="display: inline">

								
								<div class="col-md-6">
									<div class="form-group label-floating is-empty">
										<!-- <label class="control-label" id="editfname">Enter Product Code</label> -->
										<input type="text" id="staffid" placeholder="Enter Staff ID" name="staffid"  class="form-control" style="font-weight: bold">
										<span class="material-input" style="color: #767676">Add comma (,) after an ID. <b>Example:</b> 12345,67989</span>
									</div>
								</div>
								<div class="col-md-2">
									
									<div class="form-group pull-left" style="margin-top: 5px">
										<input type="submit" id="btnSubmit" name="btnSubmit" class="btn btn-primary pull-right" style="  background-color: purple; " value="Get Data" />
										<!-- <input type="submit" value="SUBMIT" name="submit"> -->
										<!-- <button type="submit" id="submit_data" name="submit" name="btnSubmit" class="btn btn-primary pull-right" style="  background-color: green; ">
											<font size='2'><b><i class="material-icons">done</i> SUBMIT</b>
											</font>
										</button> -->
									</div>
								</div>
							</div>


							<div class="row" id="tableData">
									
									<input type="button" id="btnExport" name="btnExport" onClick="printdiv('bootstrap-table');" class="btn btn-primary pull-right" style="  background-color: green; color: #fff; " value="Print Data" />
									<!-- <button type="submit pull-right" id="exportexc" name="btnExport" class="btn btn-primary pull-right" style="  background-color: purple; ">
										<font size='2'><b><i class="material-icons">unarchive</i> Export Excel</b>
										</font>
									</button> -->
								<div class="box clearfix" style="margin-top: 5%">

									<table class="table table-striped table-hover table-bordered" id="bootstrap-table">
										
										<thead class="text-primary">
								<tr style='text-align: center;'>

									<th style="text-align: center;"><b> Assign ID</b></th>
									<th style="text-align: center;"><b>Staff ID</b></th>
									<th style="text-align: center;"><b>Staff Name</b></th>
									<th style="text-align: center;"><b>Location</b></th>
									<th style="text-align: center;"><b>Building</b></th>
									<th style="text-align: center;"><b>Product Code</b></th>
									<th style="text-align: center;"><b>Product Serial</b></th>
									<th style="text-align: center;"><b>QTY</th>
									<th style="text-align: center;"><b>Date</b></th>
									<th style="text-align: center;"><b>Remarks</b></th>
									<th style="text-align: center;"><b>Assign By</b></th>
									<!-- <th style="text-align: center;"><b>Action</b></th> -->
								</tr>
							</thead>

							<tbody id="target-content">
								<?php  
								if ($_SERVER['REQUEST_METHOD'] === 'POST') {
								    //something posted
									// echo "asdasd";
								    
							
								if(isset($_POST['btnSubmit']) && isset($_POST['staffid'])){
								

								$staffids = $_POST['staffid'];
								$abc = substr($staffids, -1);
								if($abc == ","){
									$staffids = substr($staffids, 0, -1);
								}
								$ind_staff = (explode(",",$staffids));
								$finalstaff = "";
								for($i = 0; $i<count($ind_staff); $i++){
									$finalstaff .= "'".$ind_staff[$i]."',";
								}
								$finalstaff = substr($finalstaff, 0, -1);
								// echo $finalstaff;
									
								
								$assign_data = mysqli_query($db->connect(),"SELECT t1.`id`,t1.`staff_id`,t2.`fullname`,t1.`location` as locid,
				t6.`building`,t7.`location`,t1.`building` as buildid, t1.`pdt_code`,t3.`serialno`,t4.`cat_name`,t1.`qty`,t1.`alloation_date`,t1.`remarks`,t1.`allocated_by_id`,t1.`allocated_by` FROM `inv_p_pdt_alloc` t1 
			JOIN `inv_staff_info` t2
			ON t1.`staff_id` = t2.`id`
			JOIN `inv_p_pdt_info`t3
			ON t1.`pdt_code` = t3.`id` 
			JOIN `inv_p_pdt_cat` t4
			ON t3.`cat_id` = t4.`cat_id`
			JOIN `inv_ls_building`t6
            ON t6.`id` = t1.`building`
            JOIN `inv_ls_location`t7
            ON t7.`id` = t1.`location`
			WHERE t1.`allocated_by_id` IN(".$finalstaff.") ORDER BY t1.`alloation_date` DESC");
								if($assign_data){
									$rowcount=mysqli_num_rows($assign_data);
									echo "Showing Data of <b>".$finalstaff."</b><br>";
									  echo("Total rows <b>".$rowcount."</b>	 found");
								while ($fetch_assign_data = mysqli_fetch_assoc($assign_data)) {
									// echo 1;
								?>  

									<tr style='text-align: center;'>
						  				<td><?php echo $fetch_assign_data['id'];?></td>
						  				<td><b><?php echo $fetch_assign_data['staff_id']; ?></b></td>
						  				<td><?php echo $fetch_assign_data['fullname']; ?></td>
						  				<td><?php echo $fetch_assign_data['location']."<br>#<b>".$fetch_assign_data['locid']."</b>"; ?></td>
						  				<td><?php echo $fetch_assign_data['building']."<br>#<b>".$fetch_assign_data['buildid']."</b>"; ?></td>
						  				<td><b><?php echo $fetch_assign_data['pdt_code']; ?></b></td>
						        		<td><b><?php echo $fetch_assign_data['serialno']; ?></td>
						  				<td><b><?php echo $fetch_assign_data['qty']; ?></td>
						          		<td><b><?php echo $fetch_assign_data['alloation_date']; ?></td>
						          		<td><b><?php echo $fetch_assign_data['remarks']; ?></td> 
						          		<td><b><?php echo "<b>".$fetch_assign_data['allocated_by_id']."</b><br>".$fetch_assign_data['allocated_by']; ?></td> 
										<!-- <th style="text-align: center;"><b>Assign By</b></th> -->
						  				<!-- <td  style='text-align: right;'>
						  					<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
						  					<button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button>
						  				</td> -->
						  			</tr>

						          
								<?php  
								}}}else{
									echo "Error";
								}}
								?>
							</tbody>
									</table>
								</div>

							</div>
							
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
<!-- <script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script> -->
<!-- <script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script> -->
<script>

	

   //  $(document).ready( function () {
   //      $('#bootstrap-table').bdt({
            
   //          showEntriesPerPageField: 0,
			// showSearchForm: 1
			
   //      });


   //  });

</script>
<!-- <script type="text/javascript" src="../assets/js/tabletojson.min.js"></script> -->
<!-- select all menu option -->
<script type="text/javascript">


</script><!-- 
<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script> -->

 <!-- <script src="../assets/newjs/jquery-2.1.1.min" type="text/javascript"></script> -->
<script type="text/javascript">
/// On page start
	// $(window).load(function() {
 //        // loadData();
 //        // $("#hidnidname").css("display", "none");
	// });
	// function printdiv(printpage)
	// {
		 
	// }
	function printdiv(printpage)
	{
	   var divToPrint=document.getElementById(printpage);
	   newWin= window.open("");
	   newWin.document.write(divToPrint.outerHTML);
	   newWin.print();
	   newWin.close();
	}

   /// Fetch Brand Data;

	// function loadData(){
	// 	 var token="pdtlabel";
	// 	var startcode = $("#pdtcodestart").val().trim();
	// 	var endcode = $("#pdtcodeend").val().trim();
 //        var queryString = 'startCode='+startcode+'&endCode='+endcode+'&token='+token;
	// 		// alert(queryString);
	// 	jQuery.ajax({
	// 		url: "../Models/product_model.php",
	// 		data:queryString,
	// 		type: "POST",
 //            success:function(response){
 //            	// alert(response);
 //            	console.log(response);
 //                // $("#datatable").html(response);
 //                $('#bootstrap-table > tbody:last-child').html(response);

 //            },
 //            error:function (xhr, ajaxOptions, thrownError){

 //            }
 //          });
	// }


   </script>


</body>
</html>

</html>
