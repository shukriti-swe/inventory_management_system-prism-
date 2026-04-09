<?php
if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );
	require_once '../Controllers/Database/db_connect.php';
		// connecting to database
	$db = new DB_Connect();

	$user_cntrl = new useraction_controller();
	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

	$constants = new constants();
	$constants->setTitle( "Staff Entry" );

	$is_create = false;
	$is_read = false;
	$is_update = false;
	$is_delete = false;
	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "staff_entry.php"){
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
$countRow = mysqli_query($db->connect(),"SELECT COUNT(*) FROM `inv_staff_info`");
$row = mysqli_fetch_row($countRow);	
$totalRow = $row[0];
// echo $totalRow."<br>";
$totalPages = ceil($totalRow / $limit);
// echo $totalPages;


if (isset($_GET["page"])) { 
	$page  = $_GET["page"]; 
} 
else { 
	$page=1; 
};  
$start_from = ($page-1) * $limit;  
  
$sql = "SELECT t1.`id`, t1.`fullname`,t1.`email`,t1.`contact1`,t1.`contact2`,t1.`desg`,t1.`dept` as dept_id, t4.`dept`, t1.`company` AS com_id,t3.`company`,t1.`building` AS buil_id,t2.`building`, t1.`location` AS loc_id,t5.`location`,t1.`status`,t1.`created_at`,t1.`updated_at`, t1.`added_by_id` FROM `inv_staff_info`t1 
														JOIN `inv_ls_building` t2 ON t1.`building` = t2.`id`
														JOIN `inv_os_company` t3 ON t1.`company` = t3.`id`
														JOIN `inv_os_dept` t4 ON t1.`dept` = t4.`id`
                                                        JOIN `inv_ls_location` t5 ON t1.`location` = t5.`id`ORDER BY t1.`created_at` DESC
                                                        LIMIT $start_from, $limit";  
$rs_result = mysqli_query($db->connect(), $sql); 

 

?>

<!doctype html>
<html lang="en">
<head>
    <title>Staff Entry</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../assets/css/vendor/bootstrap.min.css" type="text/css" rel="stylesheet">
    <link href="../assets/css/vendor/font-awesome.min.css" type="text/css" rel="stylesheet">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
    <link href="../assets/css/jquery.bdt.css" type="text/css" rel="stylesheet">
    <link href="../assets/css/style.css" type="text/css" rel="stylesheet">
    
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet"/>
	<!--  Material Dashboard CSS    -->
	<link href="../assets/css/material-dashboard.css?v=1.2.0" rel="stylesheet"/>
	<!--  CSS for Demo Purpose, don't include it in your project     -->
	<link href="../assets/css/demo.css" rel="stylesheet"/>
	<!--     Fonts and icons     -->
	<link href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300|Material+Icons' rel='stylesheet' type='text/css'>

	<!-- <link href="../assets/newcss/simplePagination.css"> -->
</head>
<style type="text/css">
/*body {
    height: 40vh;
    padding: 0;
    margin: 0;
    overflow: hidden;
}
*/
svg path,
svg rect{
  fill: #FF6700;
}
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
/*#location option:focus{
    background-color:#000;
    outline:inline;
    border:inline;
    box-shadow:inline;
}*/


</style>
<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user'] ?>">
<div class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-1">
			</div>
			<div class="col-md-10">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Staff Entry Form</strong></h4>
					  <p class="category">Add Staff Quitely</p>
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<span id="hidnidname" style="display: none;"><i>Current Staff ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
							<div class="row">
								<div class="col-md-3">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="editid">Staff ID</label>
										<input type="text" id="staff_id" name="staff_id" required="" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-5">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="editfname">Full Name</label>
										<input type="text" id="name" name="name" required="" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="editdesg">Designation</label>
										<input type="text" id="designation" name="designation" required="" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>

							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="editcontact1">Contact No #1</label>
										<input type="number" id="contact1" name="contact1" required="" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty"	>
										<label class="control-label" id="editcontact2">Contact No #2</label>
										<input type="number" id="contact2" name="contact2" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="editemail">Email</label>
										<input type="Email" id="email" name="email" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>

							</div>
							<div class="row">
								<div class="col-md-3">
									<div class="form-group label-floating is-empty">
									  	<select name="company" id="company" class="form-control" >
									  		<option value='null'>Select Company</option>
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group label-floating is-empty">
										<input type="text" placeholder="Group" disabled="true" id="group" name="group" class="form-control" >
										<input type="hidden"  disabled="true" id="group_id" name="group_id" class="form-control" >	
										<span   class="material-input"></span>
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group label-floating is-empty">
									  	<select name="dept" id="dept" class="form-control ">
									  		<option value='null'>Select Department</option>
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								
								
								
							</div>

							<div class="row">
								<div class="col-md-3">
									<!-- <div class="form-group label-floating is-empty">
										<input type="text" placeholder="Location" disabled="true" id="location" name="location" class="form-control" >
										<input type="hidden" disabled="true" id="location_id" name="location_id" class="form-control" >
										<span  class="material-input"></span>
									</div> -->
									<div class="form-group label-floating is-empty">
									  	<select name="location" id="location" class="form-control">
									  		<option value='null'>Select Location</option>
									  	</select>
										<span class="material-input"></span>
									</div>
									
								</div>
								<div class="col-md-3">
									<div class="form-group label-floating is-empty">
									  	<select name="building" id="building" class="form-control">
									  		<option value='null'>Select Building</option>
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
								
								<div class="col-md-3">
									<div class="form-group label-floating is-empty">
										<input type="text" placeholder="Country" disabled="true" name="country" id="country" class="form-control" >
										<input type="hidden" disabled="true" id="country_id" name="country_id" class="form-control" >	
										<span   class="material-input"></span>
									</div>
								</div>
								
								
							</div>
							
							<div class="row">
								<div class="col-md-7">
									<div class="form-group label-floating">
										<!-- <label class="control-label">Have Serial No?</label> -->
									  <!-- <input type="text" class="form-control"> -->
									  	<input type="checkbox" id="is_active" name="is_active" style="zoom: 2;  padding: 5px;" value="is_active" checked> <span style="font-size: 16px;"> &nbsp;Is this Staff is Active? </span><br>
										<span class="material-input"></span>
									</div>
								</div>
							</div>

							<?php

								if($is_update){
							?>
							<button type="submit" id="update" disabled="true" class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
								<font size='2'><b><i class="material-icons">create</i> UPDATE</b>
								</font>
							</button>
							<?php
								}
							?>
							<?php

								if($is_create){
							?>
							<button type="submit" id="submit" class="btn btn-primary pull-right" style="margin-left:5px; background-color: green;">
								<font size='2'><b><i class="material-icons">add_circle</i> ADD</b>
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
			</div></div>
			<div class="row">
			<div class="col-md-1">
			</div>
			<?php

				if($is_read){
			?>
			<div class="col-md-10">
				<div class="card">
					<div class="card-header" data-background-color="red">
					  <h4 class="title"><strong>Staff Data</strong></h4>
					  <p class="category"><span id="rowcount"><?php if(isset($totalRow)) echo $totalRow; else echo 0; ?></span> Staff Found</p>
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
					   <div style="" class="box clearfix" >
					   <nav>

					   	<div class="col-md-8">	<span id="srchinggg" ></span>
					   		<ul class="pagination" style="background-color: #f4f4f4; ">
						    <?php 
						    if(!empty($totalPages)):for($i=1; $i<=$totalPages; $i++):  
						                if($i == 1):?>
						                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/staff_model.php?token=view&page=<?php echo $i;?>'><?php echo $i;?></a></li> 
						                <?php else:?>
						                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/staff_model.php?token=view&page=<?php echo $i;?>'><?php echo $i;?></a></li>
						            <?php endif;?>          
						    <?php endfor;endif;?>
						    </ul>
						    	

						</div>
				

							<div class="col-md-3 ">
							   	<div class="form-group label-floating is-empty">
									<label class="control-label" id="editid">Search Staff</label>
									<input type="text" id="txtsearch" name="txtsearch"  required="" class="form-control" >
									<span class="material-input"></span>
									
								</div>
							</div>
							<div class="col-md-1" style="margin-top: 1%; margin-left: -5%">
								<span id="srching" ></span>
							</div>
						</nav>

						<table  class="table table-striped table-hover table-bordered" id="bootstrap-table">
							
							<thead class="text-primary">
								<tr style='text-align: center;'>
									<th style="text-align: center;"><b>#ID</b></th>
									<th style="text-align: center;"><b>Name</b></th>
									<th style="text-align: center;"><b>Contact No</b></th>
									<th style="text-align: center;"><b>Email</b></th>
									<th style="text-align: center;"><b>Designation</b></th>
									<th style="text-align: center;"><b>Company</b></th>
									<th style="text-align: center;"><b>Building</b></th>
									<th style="text-align: center;"><b>Location</b></th>
									<th style="text-align: center;"><b>Department</b></th>
									<th style="text-align: center;"><b>Status</b></th>
									<th style="text-align: center;"><b>Updated At</b></th>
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
						                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/staff_model.php?token=view&page=<?php echo $i;?>'><?php echo $i;?></a></li> 
						                <?php else:?>
						                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/staff_model.php?token=view&page=<?php echo $i;?>'><?php echo $i;?></a></li>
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
		</div>
	</div>
</div>
<!--
<script src="http://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script src="../assets/js/vendor/bootstrap.min.js" type="text/javascript"></script>
-->
<script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>

	<!-- <script src="../assets/newjs/jquery.simplePagination.js"></script> -->
        <script type="text/javascript">
        	

            $(document).ready(function(){
                loaddata();
            });
           
        </script>

<script>
    $(document).ready( function () {
   //      $('#bootstrap-table').bdt({
            
   //          showEntriesPerPageField: 1,
			// showSearchForm: 1
			
   //      });
        $("#company").select2({
				  // data: country
		});
		$("#dept").select2({
				  // data: country
		});
		$("#building").select2({
				  // data: country
		});
		$("#location").select2({
				  // data: country
		});

		var $eventSelect = $("#company");

		// $eventSelect.on("select2:open", function (e) { alert(1); });
		// $eventSelect.on("select2:close", function (e) { alert(2); });
		$("#company").on("select2:select", function (e) { 
			loadgroup();
		});
		// $("#building").on("select2:select", function (e) { 
		// 	loadlocacountry();
		// });
		$("#location").on("select2:select", function (e) { 
			loadBuildacountry("null");
		});
		$("#location").next(".select2").find(".select2-selection").focus(function() {
		    $("#location").select2("open");
		});
		$("#building").next(".select2").find(".select2-selection").focus(function() {
		    $("#building").select2("open");
		});
		$("#dept").next(".select2").find(".select2-selection").focus(function() {
		    $("#dept").select2("open");
		});
		$("#company").next(".select2").find(".select2-selection").focus(function() {
		    $("#company").select2("open");
		});

		$("#txtsearch").keyup(function (event) {
 			
			if(event.keyCode == 13){
				loadsrcData($("#txtsearch").val().trim());
		  	}
		});

    });
// function select2Focus() {
//     var select2 = $(this).data('select2');
//     setTimeout(function() {
//         if (!select2.opened()) {
//             select2.open();
//         }
//     }, 0);  
// }
</script>
<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">
/// On page start
	$(window).load(function() {
        // loadData();
        loadlocation();
        loadstaff();
        loadcompany();
        $("#hidnidname").css("display", "none");
	});

	function loaddata(){
		// alert(1);
		$('.pagination').pagination({
            items: <?php echo $totalRow;?>,
            itemsOnPage: <?php echo $limit;?>,
            cssStyle: 'light-theme',
            currentPage : 1,
            onPageClick : function(pageNumber) {
            	// if(pageNumber <=0 )
            	// 	pageNumber = 0;
                $("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                setTimeout(function () {
	                $("#bootstrap-table #target-content").load("../Models/staff_model.php?token=view&page=" + pageNumber);
                	$("#srching").html('');
	            }, 2000);
	           
               
            },
            onInit :function() {
                $("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                 setTimeout(function () {
	                $("#bootstrap-table #target-content").load("../Models/staff_model.php?token=view&page=" + 1);
                	
               	 	$("#srching").html('');
	            }, 2000);
            }
        });
	}
	function loaddataafterOps(){

		$("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
		setTimeout(function () {
            $("#bootstrap-table #target-content").load("../Models/staff_model.php?token=view&page=" + 1);
        	$("#srching").html('');
        }, 2000);
       
	}
// show company on select option
	function loadcompany(){
		var token="showCompany";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/staff_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#company').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
// fetch group  by company



	function loadgroup(){
		var token="f_company";
   		var company_id = $("#company option").filter(":selected").val().trim();
		var company = $("#company option").filter(":selected").text().trim();
   		
        var queryString = 'company_id='+company_id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/staff_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
// alert(response);
            	var info = response.trim().split(";");
            	$("#group_id").val(info[0]);
            	$("#group").val(info[1]);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}

	function loadlocation(){
		var token="showLocation";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/staff_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	console.log(response);
                // $("#datatable").html(response);
                $('#location').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
		// $("#locaiton").select2().val("null").trigger("change");
	}
// fetch Buildin & country by location


	function loadBuildacountry(buildingValue){

		var token="f_location";
   		var locaiton_id = $("#location option").filter(":selected").val().trim();
		var locaiton = $("#location option").filter(":selected").text().trim();
		// alert("asd"+locaiton_id);
   		loadbuilding(locaiton_id,buildingValue);

        var queryString = 'locaiton_id='+locaiton_id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/staff_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
// alert(response);
				console.log(response);
            	var info = response.trim().split(";");
            	// $("#location_id").val(info[0]);
            	// $("#location").val(info[1]);
            	$("#country_id").val(info[0]);
            	$("#country").val(info[1]);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
	// show building on select option
	function loadbuilding(location,value){
		// alert("asdsdd"+location);
		var token="showBuilding";
        var queryString = 'token='+token+'&locaiton_id='+location;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/staff_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// alert(response);
                // $("#datatable").html(response);
                $('#building').html(response);
                if ( $("#building option[value='"+value+"']").length == 0 ){
				 	$("#building").select2().val("null").trigger("change");
				}else{
					$("#building").select2().val(value).trigger("change");
				}
            
				// $("#building").select2().val(value).trigger("change");
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
// fetch location & country by building


	function loadlocacountry(){
		var token="f_building";
   		var building_id = $("#building option").filter(":selected").val().trim();
		var building = $("#building option").filter(":selected").text().trim();
   		
        var queryString = 'building_id='+building_id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/staff_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
// alert(response);
            	var info = response.trim().split(";");
            	$("#location_id").val(info[0]);
            	$("#location").val(info[1]);
            	$("#country_id").val(info[2]);
            	$("#country").val(info[3]);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
// show staff on select option
	function loadstaff(){
		var token="showdept";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/staff_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#dept').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
/// Fetch Admin Data;

	function loadsrcData(srctext){
		// alert(srctext.value.trim());
		var token="srchview";
        var queryString = 'token='+token+'&srcvalue='+srctext;
			// alert(queryString);
		$("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
		setTimeout(function () {
	        $("#bootstrap-table #target-content").load("../Models/staff_model.php?"+queryString );
            $("#srching").html('');
	    }, 2000);
        
        
		// jQuery.ajax({
		// 	url: "../Models/staff_model.php",
		// 	data:queryString,
		// 	type: "POST",
  //           success:function(response){
  //               // $("#datatable").html(response);
               
  //               // $('#bootstrap-table > tbody:last-child').html(response);

  //               // var count = $('#bootstrap-table tr').length-1;
  //               // $("#rowcount").text(count);

  //           },
  //           error:function (xhr, ajaxOptions, thrownError){

  //           }
  //         });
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

// #ID	Name	Contact No	Email	Designation	Company	Building	Department	Status	Updated At	Action
	         var staff_id=currentRow.find("td:eq(0)").text();
	         var staff_name=currentRow.find("td:eq(1)").text();
	         var contact=currentRow.find("td:eq(2)").text();
	         var email=currentRow.find("td:eq(3)").text().trim();
	         var designation=currentRow.find("td:eq(4)").text().trim();
	         var company=currentRow.find("td:eq(5)").text();
	         var building=currentRow.find("td:eq(6)").text();
	         var lcoation=currentRow.find("td:eq(7)").text();
	         var dept=currentRow.find("td:eq(8)").text();
	         var status=currentRow.find("td:eq(9)").text();

			 var contact_break = contact.split(";");
			 var company_brack = company.split("#");
			 var lcoation_brack = lcoation.split("#");
	       	 var building_brack = building.split("#");
	       	 var dept_brack = dept.split("#");

	         currentRow.css("background","#D9FAA5");
	         $(this).closest("tr").siblings().add(this).css('background-color', '#fff');
	         // currentRow.css("color","#fff");
	         $("#hidnid").text(staff_id);
	         $("#staff_id").val(staff_id);
	         // $("#hidnshort").text(categorysname);
	         // $("#hidndesc").text(categoryDesc);

	         $(".label-floating").removeClass("is-empty");
	         $("#hidnidname").css("display", "inline");

	         $("#staff_id").prop('disabled', true);
	         $("#editfname").text("Enter New Full Name");
	         $("#editdesg").text("Enter New Designation");
	         $("#editcontact1").text("Enter New Contact No #1");
	         $("#editcontact2").text("Enter New Contact No #2");
	         $("#editemail").text("Enter New Email");
	         $("#editcom").text("Enter New Company");
	         // $("#editrepass").text("Enter New Password");
	         $("#submit").prop('disabled', true);
	         $("#update").prop('disabled', false);

	         $("#name").val(staff_name);
	         $("#designation").val(designation);
	         $("#contact1").val(contact_break[0]);
	         $("#contact2").val(contact_break[1]);
	         $("#email").val(email);

	         // $("#location").val(lcoation_brack[0]);
	         // $("#location_id").val(lcoation_brack[1]);

	         $("#company").select2().val(company_brack[1].trim()).trigger("change"); /// for select2 jquery select option
	         // $('#company option:contains("' + company_brack[0].trim() + '")').prop('selected', true);
	         // $("#company").val(company_brack[1]).attr("selected","selected");
	         loadgroup();

	         $("#location").select2().val(lcoation_brack[1].trim()).trigger("change");
	         // $('#building option:contains("' + building_brack[0].trim() + '")').prop('selected', true);
	         // $("#building").val(building_brack[1]).attr("selected","selected");
	         loadBuildacountry(building_brack[1].trim());

	         $("#dept").select2().val(dept_brack[1].trim()).trigger("change");
	         // alert(building_brack[1]);
	         // $("#building").select2().val("1").trigger("change");
	         // $('#dept option:contains("' + dept_brack[0].trim() + '")').prop('selected', true);
	         // $("#dept").val(dept_brack[1]).attr("selected","selected");

	         if(parseInt(status) == 0){
			 	 $('#is_active').prop('checked', false);
			 }
			 else{
			 	$('#is_active').prop('checked', true);
			 }

	         $("#name").focus().select();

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
	         var satff=currentRow.find("td:eq(1)").text();
	         var x = confirm("Are you sure you want to delete this Staff : "+satff+" ?");
	         var token="delete";
	         var queryString = 'staff_id='+id+'&token='+ token;

			 if (x){
			 	jQuery.ajax({
				url: "../Models/staff_model.php",
				data:queryString,
				type: "POST",
                success:function(response){
	                // alert(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Deleted Successfully</font>");
						demo.showNotification('top','center','Staff Deleted Successfully','3');
						loadData();
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Deleted Unsccessfully</font>");
	                	demo.showNotification('top','center','Staff Deleted Unsuccessfully','4');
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

        var staffid=$("#staff_id").val().trim();
        var staffname=$("#name").val().trim();
        var designation=$("#designation").val().trim();
        var contact1=$("#contact1").val().trim();
        var contact2=$("#contact2").val().trim();
        var email=$("#email").val().trim();
        var group_id=$("#group_id").val().trim();	
        var country_id=$("#country_id").val().trim();	
        // var locaiton_id=$("#location_id").val().trim();	

        var status=0;


		
		var company_id = $("#company option").filter(":selected").val().trim();
		var company_name = $("#company option").filter(":selected").text().trim();
        var building_id = $("#building option").filter(":selected").val().trim();
		var building_name = $("#building option").filter(":selected").text().trim();
		var dept_id = $("#dept option").filter(":selected").val().trim();
		var dept_name = $("#dept option").filter(":selected").text().trim();
		var loca_id = $("#location option").filter(":selected").val().trim();
		var loca_name = $("#location option").filter(":selected").text().trim();

        var user="Default";
        var userid=$("#loginid").val().trim();
        var token="insert";

        if($("#is_active").is(':checked')){
		     status = '1';
		} else {
		     status = '0';
		}


		if(company_id == "null"){
			demo.showNotification('top','center','Please Select Valid Company','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#company").focus().select();
		}
	 	else if(dept_id == "null"){
			demo.showNotification('top','center','Please Select Valid Department','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#dept").focus().select();
		}
		// else if(building_id == "null"){
		// 	demo.showNotification('top','center','Please Select Valid Building','4');
  //       	$(".bubbles-wrapper").css("display", "none");
  //       	$("#building").focus().select();
		// }
		else{

			
				
			if(staffid.length == 0 || staffid==""){
	        	demo.showNotification('top','center','Please Enter Staff ID','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#staff_id").focus().select();
	        } 
	        else if(staffname.length == 0 || staffname==""){
	        	demo.showNotification('top','center','Please Enter Staff Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#name").focus().select();
	        }
	        else if(contact1.length == 0 || contact1==""){
	        	demo.showNotification('top','center','Please Enter Contact No #1','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#contact1").focus().select();
	        }
        	else{

        		var queryString = 'id='+staffid+'&fullname='+ staffname+'&contact1='+ contact1+'&contact2='+ contact2+'&email='+ email+'&desg='+ designation+'&group='+group_id+'&company='+ company_id+'&dept='+ dept_id+'&country='+ country_id+'&location='+ loca_id+'&building='+ building_id+'&status='+ status+'&userid='+ userid+'&token='+ token;
		        // alert(queryString);
		        $("#hidnidname").css("display", "none");
				jQuery.ajax({
					url: "../Models/staff_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                // alert(response);
						if (response.trim() == "exits") {
							demo.showNotification('top','center','This Staff Already Exits','4');
							$("#uname").focus().select();	
							$(".bubbles-wrapper").css("display", "none")	
						}
		                if (response.trim() == "true") {
							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
							alert("Staff Created Successfully.");
							location.reload();
							// demo.showNotification('top','center','Staff Created Successfully','2');
							// // loaddataafterOps();

							// $("#name").val("");
							// $("#staff_id").val("");
							// $("#contact1").val("");
							// $("#email").val("");
							// $("#contact2").val("");
							// $("#company").val("");
							// $("#designation").val("");
							// $('#is_active').prop('checked', true);
							// $('#company option[value=null]').attr('selected', true);
							// $('#dept option[value=null]').attr('selected', true);
							// $('#building option[value=null]').attr('selected', true);
							// loadlocacountry();
							// loadgroup();
							// $(".bubbles-wrapper").css("display", "none")

		                }else{
		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
							demo.showNotification('top','center','Staff Created Unsccessfully','4');
							$("#staff_id").focus().select();
		                }

		               	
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
$(".bubbles-wrapper").css("display", "none");
			}
		}
		        
   }
/// Update Method
  function updatedata(){
   		$(".bubbles-wrapper").css("display", "inline");

		 var staffid=$("#staff_id").val().trim();
        var staffname=$("#name").val().trim();
        var designation=$("#designation").val().trim();
        var contact1=$("#contact1").val().trim();
        var contact2=$("#contact2").val().trim();
        var email=$("#email").val().trim();
        var group_id=$("#group_id").val().trim();	
        var country_id=$("#country_id").val().trim();	
        // var locaiton_id=$("#location_id").val().trim();	

        var status=0;


		
		var company_id = $("#company option").filter(":selected").val().trim();
		var company_name = $("#company option").filter(":selected").text().trim();
        var building_id = $("#building option").filter(":selected").val().trim();
		var building_name = $("#building option").filter(":selected").text().trim();
		var dept_id = $("#dept option").filter(":selected").val().trim();
		var dept_name = $("#dept option").filter(":selected").text().trim();
		var loca_id = $("#location option").filter(":selected").val().trim();
		var loca_name = $("#location option").filter(":selected").text().trim();
// alert(loca_id+" "+loca_name);
        var user="Default";
        var userid=$("#loginid").val().trim();
        var token="update";

        if($("#is_active").is(':checked')){
		     status = '1';
		} else {
		     status = '0';
		}


		 if($("#is_active").is(':checked')){
		     status = '1';
		} else {
		     status = '0';
		}


		if(company_id == "null"){
			demo.showNotification('top','center','Please Select Valid Company','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#company").focus().select();
		}
	 	else if(dept_id == "null"){
			demo.showNotification('top','center','Please Select Valid Department','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#dept").focus().select();
		}
		else if(loca_id == "null"){
			demo.showNotification('top','center','Please Select Valid Location','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#location").focus().select();
		}
		// else if(building_id == "null"){
		// 	demo.showNotification('top','center','Please Select Valid Building','4');
  //       	$(".bubbles-wrapper").css("display", "none");
  //       	$("#building").focus().select();
		// }
		else{

			
				
			if(staffid.length == 0 || staffid==""){
	        	demo.showNotification('top','center','Please Enter Staff ID','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#staff_id").focus().select();
	        } 
	        else if(staffname.length == 0 || staffname==""){
	        	demo.showNotification('top','center','Please Enter Staff Name','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#name").focus().select();
	        }
	        else if(contact1.length == 0 || contact1==""){
	        	demo.showNotification('top','center','Please Enter Contact No #1','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#contact1").focus().select();
	        }
        	else{
        		if(building_id == "null"){
        			building_id = '1';
        		}
        		var queryString = 'id='+staffid+'&fullname='+ staffname+'&contact1='+ contact1+'&contact2='+ contact2+'&email='+ email+'&desg='+ designation+'&group='+group_id+'&company='+ company_id+'&dept='+ dept_id+'&country='+ country_id+'&location='+ loca_id+'&building='+ building_id+'&status='+ status+'&userid='+ userid+'&token='+ token;
		        // alert(queryString);
		        $("#hidnidname").css("display", "none");
				jQuery.ajax({
					url: "../Models/staff_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		            	// alert(response)
		                if (response.trim() == "true") {
							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
							alert("Staff Created Successfully.");
							location.reload();	
				   //          $("#editfname").text("Full Name");
				   //          $("#editdesg").text("Designation");
				   //          $("#editcontact1").text("Contact No #1");
				   //          $("#editcontact2").text("Contact No #2");
				   //          $("#editemail").text("Email");
				   //          $("#editcom").text("Company");

	      //    				$("#staff_id").prop('disabled', false);
							// $("#staff_id").val("");
							// $("#designation").val("");
							// $("#company").val("");
							// $("#name").val("");
							// $("#contact1").val("");
							// $("#email").val("");
							// $("#contact2").val("");
							// $('#is_active').prop('checked', true);
							// $('#company option[value=null]').attr('selected', true);
							// $('#dept option[value=null]').attr('selected', true);
							// $('#building option[value=null]').attr('selected', true);
							// loadlocacountry();
							// loadgroup();

	      //    				$(".label-floating").addClass("is-empty");
		                		
		                }else{
		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
							demo.showNotification('top','center','Staff Updated Unsccessfully','4');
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
	      		$(".bubbles-wrapper").css("display", "none");
			}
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