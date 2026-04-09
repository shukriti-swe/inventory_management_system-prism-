<?php

	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );

	require_once '../Controllers/Database/db_connect.php';
	require_once( '../Controllers/admin_controller.php' );

	$adm_cntrl = new admin_controller();
			// connecting to database
	$db = new DB_Connect();

	$user_cntrl = new useraction_controller();

	$admin_id = $_SESSION['login_user'];
	$admin_id = mysqli_real_escape_string($adm_cntrl->db->connect() ,$admin_id);

	$menuarray = $user_cntrl->getmenuperm($admin_id);


	$constants = new constants();
	$constants->setTitle( "Admin Entry" );
	$is_create = false;
	$is_read = false;
	$is_update = false;
	$is_delete = false;
	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "admin_entry.php"){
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
	// $countRow = mysqli_query($db->connect(),"SELECT COUNT(*) FROM `inv_staff_info`");
	$totalRow = $adm_cntrl->adminCount($admin_id);
	// echo $totalRow;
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
	  
	// echo $admin_id;
	$admin_data = $adm_cntrl->adminInfo($admin_id, $start_from, $limit);

?>

<style type="text/css">
/*body {
    height: 40vh;
    padding: 0;
    margin: 0;
    overflow: hidden;
}*/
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

#dialog-overlay {
    display: none;
    opacity: 0.25;
    position: fixed;
    top: 0px;
    left: 0px;
    background: #000;
    width: 100%;
    z-index: 100;
}
#dialog-box {
    display: none;
    position: fixed;
    background: #FFF;
    width: 550px;
    z-index: 101;
    -webkit-border-radius: 12px;
    -moz-border-radius: 12px;
    border-radius: 12px;
    -webkit-box-shadow: 4px 4px 3px 3px rgba(0, 0, 0, 0.35);
    -moz-box-shadow: 4px 4px 3px 3px rgba(0, 0, 0, 0.35);
    box-shadow: 4px 4px 3px 3px rgba(0, 0, 0, 0.35);
}
#dialog-box > div {
    background:#FFF;
    margin:8px;
}
#dialog-box > div > #dialog-box-head {
    background: #FFF;
    font-size: 19px;
    padding: 10px;
    color: #000;
}
#dialog-box > div > #dialog-box-body {
    background: #FFF;
    padding: 20px;
    color: #000;
}
#dialog-box > div > #dialog-box-foot {
    background: #FFF;
    padding: 10px;
    text-align: right;
}


</style>
<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user'] ?>">
<div id="dialog-overlay"></div>
<div id="dialog-box">
    <div>
        <div id="dialog-box-head"></div>
        <div id="dialog-box-body"></div>
        <div id="dialog-box-foot"></div>
    </div>
</div>
<div class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-5">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Admin Entry Form</strong></h4>
					  <p class="category">Add Admin Quitely</p>
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<span id="hidnidname" style="display: none;"><i>Current Admin ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
							<br><span id="authtype" style="display: none;"><b>HRMS Authentication Type: </b> <span id="hrmsauth" style="font-weight: bold; font-size: 17px;"></span> </span>
							<div class="row">
								<input type="hidden" id="allstaffid" name="allstaffid" />
								<div class="col-md-3">
									<input id="staff_id"  name="staff_id" type="text" autocomplete="off" class="form-control" placeholder="Enter Staff ID" /> 
									<div id="dropdown" style="margin-top: -10px; ">
									    <select name="staff_id_list" id="staff_id_list" style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
									</div>
									<!-- <div class="form-group label-floating is-empty">
										<label class="control-label" id="edituname">Staff ID</label>
										<input type="text" id="staffid" style="text-transform:lowercase" name="staffid" required="" class="form-control" >
										<span class="material-input"></span>
									</div> -->
								</div>
								<div class="col-md-5">
									<div class="form-group label-floating is-empty">
										<!-- <label class="control-label" id="editfname">Full Name</label> -->
										<input type="text" id="name" name="name" disabled="true" required="" class="form-control" >
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group label-floating is-empty">
									  	<select name="type" id="type" class="form-control">
									  		<option value="null">Select Admin Type</option>
									  		<option value="Admin">Admin</option>
									  		<option value="Sub-Admin">Sub-Admin</option>
									  		<option value="Engineer">Engineer</option>
									  		<option value="Store-Admin">Store-Admin</option>
									  		<option value="User">User</option>
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md-7">
									<div class="form-group label-floating" id="hrmssss">
										<!-- <label class="control-label">Have Serial No?</label> -->
									  <!-- <input type="text" class="form-control"> -->
									  	<input type="checkbox" id="hrms_auth" name="hrms_auth" style="zoom: 2;  padding: 5px;" value="hrms_auth" checked> <span style="font-size: 16px;"> &nbsp;HRMS Authentication ?. </span><br>
										<span class="material-input"></span>
									</div>
								</div>
							</div>

							<div class="row" id="passssss">
								<div class="col-md-6">
									<div class="form-group label-floating is-empty">
										<label class="control-label"  id="editpass">Password</label>
										<input type="password" name="pass" id="pass" class="form-control" >
										<span id="warning"></span>
										<span class="material-input"></span>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group label-floating is-empty">
										<label class="control-label" id="editrepass">Re-Type Password</label>
										<input type="password" onkeyup="passmatch();"  name="repass" id="repass" class="form-control" >
										<span id="matchMessage"></span>
										<span class="material-input"></span>
									</div>
								</div>
							
							</div>
							
							<div class="row">
								<div class="col-md-7">
									<div class="form-group label-floating">
										<!-- <label class="control-label">Have Serial No?</label> -->
									  <!-- <input type="text" class="form-control"> -->
									  	<input type="checkbox" id="is_active" name="is_active" style="zoom: 2;  padding: 5px;" value="is_active" checked> <span style="font-size: 16px;"> &nbsp;Active this admin by clicking this checkbox. </span><br>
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
			<?php
				if($is_read){
			?>
			<div class="col-md-7">
				<div class="card">
					<div class="card-header" data-background-color="red">
					  <h4 class="title"><strong>Admin Data</strong></h4>
					  <p class="category"><span id="rowcount"> <?php echo $totalRow;?></span> Admin Found</p>
					</div>
					
					<div class="card-content table-responsive">

					   <div class="box clearfix" style="margin-top: 0%">
					   	<nav>

					   	<div class="col-md-8">	<span id="srchinggg" ></span>
					   		<ul class="pagination" >
						    <?php 
						    if(!empty($totalPages)):for($i=1; $i<=$totalPages; $i++):  
						                if($i == 1):?>
						                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/admin_model.php?token=view&adm_id=<?php echo $_SESSION['login_user']; ?>&page=<?php echo $i;?>'><?php echo $i;?></a></li> 
						                <?php else:?>
						                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/admin_model.php?token=view&adm_id=<?php echo $_SESSION['login_user']; ?>&page=<?php echo $i;?>'><?php echo $i;?></a></li>
						            <?php endif;?>          
						    <?php endfor;endif;?>
						    
						    </ul>
						    	

						</div>
				

							<div class="col-md-3 ">
							   	<div class="form-group label-floating is-empty">
									<label class="control-label" id="editid">Search Staff</label>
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
									<th style="text-align: center;"><b>Name</b></th>
									<th style="text-align: center;"><b>HRMS Auth?</b></th>
									<th style="text-align: center;"><b>Type</b></th>
									<th style="text-align: center;"><b>Status</b></th>
									<th style="text-align: center;"><b>Updated At</b></th>
									<th style="text-align: center;"><b>Assign By</b></th>
									<th style="text-align: center;"><b>Action</b></th>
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
						                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/admin_model.php?token=view&adm_id=<?php echo $_SESSION['login_user']; ?>&page=<?php echo $i;?>'><?php echo $i;?></a></li> 
						                <?php else:?>
						                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/admin_model.php?token=view&adm_id=<?php echo $_SESSION['login_user']; ?>&page=<?php echo $i;?>'><?php echo $i;?></a></li>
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
<!--<script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script>-->
<!--<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>-->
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
    });
</script>
<!-- <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script> -->
<script src="../assets/newjs/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">
/// On page start
	$(window).load(function() {
        loadData();
        laodlocation();
        loadddept();
        $("#hidnidname").css("display", "none");
        $("#authtype").css("display", "none");
        $("#submit").prop('disabled', false);
	});
// show location on select option
	function laodlocation(){
		var token="showloc";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/admin_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#location').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}
// show location on select option
	function loadddept(){
		var token="showdept";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/admin_model.php",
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


	function loadsrcData(srctext){
		// alert(srctext.value.trim());
		var token="srchview";
        var queryString = 'token='+token+'&adm_id='+$("#loginid").val().trim()+'&src_id='+srctext.value.trim();
			// alert(queryString);
		$("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
        $("#bootstrap-table #target-content").load("../Models/admin_model.php?"+queryString );
        $("#srching").html('');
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

/// Fetch Admin Data;
	function loadData(){
		$('.pagination').pagination({
            items: <?php echo $totalRow;?>,
            itemsOnPage: <?php echo $limit;?>,
            cssStyle: 'light-theme',
            currentPage : 1,
            onPageClick : function(pageNumber) {
            	// if(pageNumber <=0 )
            	// 	pageNumber = 0;
                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                $("#bootstrap-table #target-content").load("../Models/admin_model.php?token=view&adm_id="+$("#loginid").val().trim()+"&page=" + pageNumber);
                $("#srchinggg").html('');
            },
            onInit :function() {
                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                $("#bootstrap-table #target-content").load("../Models/admin_model.php?token=view&adm_id="+$("#loginid").val().trim()+"&page=" + 1);
                $("#srchinggg").html('');
            }
        });
	}
	// function loadData(){
	// 	var userid="0";
	// 	var token="view";
 //        var queryString = 'adm_id='+userid+'&token='+token;
	// 		// alert(queryString);
	// 	jQuery.ajax({
	// 		url: "../Models/admin_model.php",
	// 		data:queryString,
	// 		type: "POST",
 //            success:function(response){
 //            	console.log(response);
 //                // $("#datatable").html(response);
 //                $('#bootstrap-table > tbody:last-child').html(response);

 //                var count = $('#bootstrap-table tr').length-1;
 //                $("#rowcount").text(count);

 //            },
 //            error:function (xhr, ajaxOptions, thrownError){

 //            }
 //          });
	// }
</script>
<?php
	if($is_update){
?>
<script type="text/javascript">
/// Data EDIT Delete

	$(document).ready(function(){

	    $("#bootstrap-table").on('click','.edit',function(){
	    	$("#bootstrap-table tr:even").css("background-color", "#fff");
  			 $("#bootstrap-table tr:odd").css("background-color", "#f4f4f4");
	         var currentRow=$(this).closest("tr"); 
	         
	         var adm_id=currentRow.find("td:eq(0)").text();
	         var adminname=currentRow.find("td:eq(1)").text();
	         var type=currentRow.find("td:eq(3)").text();
	         var hrms=currentRow.find("td:eq(2)").text();
	         var status=currentRow.find("td:eq(4)").text();
	         var hrmsstatus = "";

	         if(hrms == "false")
	         	hrmsstatus = "<font color='red'>"+hrms+"</font>";
	         else
	         	hrmsstatus = "<font color='green'>"+hrms+"</font>";
	       	
			 $("#pass").hide();
			 $("#repass").hide();
			 $("#hrms_auth").hide();
			 $("#hrmssss").hide();
			 $("#editpass").hide();
			 $("#editrepass").hide();

	         currentRow.css("background","#D9FAA5");
	         $(this).closest("tr").siblings().add(this).css('background-color', '#fff');
	         $("#hidnid").text(adm_id);
	         $('#hrmsauth').html("<font color='red'>"+hrmsstatus+"</font>");

	         $(".label-floating").removeClass("is-empty");
	         $("#hidnidname").css("display", "inline");
	      	 $("#authtype").css("display", "inline");

	         $("#submit").prop('disabled', true);
	         $("#update").prop('disabled', false);
			 $("#matchMessage").val("");

	         $("#staff_id").val(adm_id);
	         $("#staff_id").prop('disabled', true);
	         $("#name").val(adminname);
	         $("#name").prop('disabled', true);

	         $("#type").val(type).attr("selected","selected");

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

   	function DeleteConfirm() {
	    this.show23 = function (dialog, queryString) {
	        var winW = window.innerWidth;
	        var winH = window.innerHeight;
	        var dialogOverlay = document.getElementById('dialog-overlay');
	        var dialogBox = document.getElementById('dialog-box');

	        dialogOverlay.style.display = "block";
	        dialogOverlay.style.height = winH + "px";
	        dialogBox.style.left = ((winW / 2) - (550 / 2)) + "px";
	        dialogBox.style.top = "100px";
	        dialogBox.style.display = "block";

	        document.getElementById('dialog-box-head').innerHTML = "<b><font color='#E5250A'>Delete Warning !!!</font></b>";
	        document.getElementById('dialog-box-body').innerHTML = dialog;
	        document.getElementById('dialog-box-foot').innerHTML =
	            '<button onclick="delConfirm.yes(\'' + queryString + '\');">Yes</button> <button onclick="delConfirm.no();">No</button>';

	    }
	    this.no = function () {
	    	// check_dlt = false;
	        this.hide();

	        // return false;
	    }
	    this.yes = function (queryString) {
	    	this.hide();
	       	jQuery.ajax({
				url: "../Models/admin_model.php",
				data:queryString,
				type: "POST",
	            success:function(response){
	                console.log(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Deleted Successfully</font>");
						demo.showNotification('top','center','Admin Removed Successfully','3');
						loadData();
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Deleted Unsccessfully</font>");
	                	demo.showNotification('top','center','Admin Removed  Unsuccessfully','4');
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
	        
	    	// check_dlt = true;
	    	// alert(check_dlt);
	        
	        // return true;
	     }
	    this.hide = function () {
	        document.getElementById('dialog-box').style.display = "none";
	        document.getElementById('dialog-overlay').style.display = "none";
	    }
	    // return check_dlt;
	}

	var delConfirm = new DeleteConfirm();


   	$(document).ready(function(){
    	$("#bootstrap-table").on('click','.delete',function(){

	         var currentRow=$(this).closest("tr"); 
	         
	         var id=currentRow.find("td:eq(0)").text();
	         var Admin=currentRow.find("td:eq(1)").text();
	         // var x = confirm("Are you sure you want to delete this Admin : "+Admin+" ?");
	         var token="delete";
	         var queryString = 'adm_id='+id+'&token='+ token;

	         delConfirm.show23("Are you sure you want to remove this Admin : <b>"+Admin+"</b> ?",queryString);

			 // if (x){
			 // 	jQuery.ajax({
				// url: "../Models/admin_model.php",
				// data:queryString,
				// type: "POST",
    //             success:function(response){
	   //              // alert(response);
	   //              if (response.trim() == "true") {
				// 		// $("#outputMessage").html("<font color='green' size='3'>Brand Deleted Successfully</font>");
				// 		demo.showNotification('top','center','Admin Deleted Successfully','3');
				// 		loadData();
	                	
	   //              }else{
	   //              	// $("#outputMessage").html("<font color='red' size='3'>Brand Deleted Unsccessfully</font>");
	   //              	demo.showNotification('top','center','Admin Deleted Unsuccessfully','4');
	   //              }
	   //             $(".bubbles-wrapper").css("display", "none");

	   //          },
	   //          error:function (xhr, ajaxOptions, thrownError){
	   //              // $("#FormSubmit").show(); //show submit button
	   //              // $("#LoadingImage").hide(); //hide loading image
	   //              // alert(thrownError);
	   //              // $("#outputMessage").html("<font color='red' size='2'><i>There is an error !! Please Try Again</i></font>");
	   //              demo.showNotification('top','center','<i>There is an error !! Please Try Again</i>','4');
	   //              $(".bubbles-wrapper").css("display", "none");
	   //          }
    //           	});
			 // }
		     	
			 // else{}
			   	
		});
    });
</script>
<?php
	}
	else{

?>
<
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
   		
   		 $("#passssss").hide();
   		 $("#pass").hide();
		 $("#repass").hide();
		 $("#editpass").hide();
	 	 $("#editrepass").hide();


        $("#submit").click(function(){
        	savedata();
        });

        $("#update").click(function(){
        	updatedata();
        });

        $("#hrms_auth").click(function() {
	        if(!$(this).is(":checked")){

   		 		 $("#passssss").show();
	        	 $("#pass").show();
				 $("#repass").show();
				 $("#editpass").show();
				 $("#editrepass").show();
				 if(passmatch()){
				 	$("#submit").prop('disabled', false);
		        	$("#update").prop('disabled', true);
				 }
				 else{
				 	$("#submit").prop('disabled', true);
	        	 $("#update").prop('disabled', true);
				 }
				 
	        }else{
	        	$("#passssss").hide();
	        	 $("#pass").hide();
				 $("#repass").hide();
				 $("#editpass").hide();
				 $("#editrepass").hide();
				 $("#submit").prop('disabled', false);
		         $("#update").prop('disabled', true);
				 
				 
	        }
	        
	    }); 
   });
   function passmatch(){
   		var password=$("#pass").val().trim();
        var repassword=$("#repass").val().trim();
        if(password=="" || password.length == 0){
    		$("#warning").html("<font color='#E72C07'>Please Put Password</font>");
        	$("#pass").focus().select();
	        $("#submit").prop('disabled', true);
        	$("#update").prop('disabled', true);

        	return false;
    	}
    	else{
    		$("#warning").html("<font color='#E72C07'></font>");
    		if(password != repassword ){
	        	$("#matchMessage").html("<font color='#E72C07'><b>Password Didn't Match.</b></font>");
	        	$("#submit").prop('disabled', true);
		        $("#update").prop('disabled', true);

		  		return false;
	        }else{
	    		
	    		$("#matchMessage").html("<font color='#10A95D'><b>Password Match.</b></font>");
	        	$("#submit").prop('disabled', false);
		        $("#update").prop('disabled', true);
		        return true;

	        }
    	}

    	
    
        
   }
/// Save Method
 function savedata(){
		$(".bubbles-wrapper").css("display", "inline");

        var staffid=$("#staff_id").val().trim();
        var full_name=$("#name").val().trim();
       
        var password=$("#pass").val().trim();
        var repassword=$("#repass").val().trim();
        var status=0;
        var hrmsstatus="false";

		var type_id = $("#type option").filter(":selected").val().trim();
		var type_name = $("#type option").filter(":selected").text().trim();

        var user="Developer";
        var userid=$("#loginid").val().trim();
        var token="insert";

        if($("#is_active").is(':checked')){
		     status = '1';
		} else {
		     status = '0';
		}
		if($("#hrms_auth").is(':checked')){
		     hrmsstatus = 'true';

		} else {
		     hrmsstatus = 'false';
		}


	   
		if(staffid.length == 0 || staffid==""){
        	demo.showNotification('top','center','Please Enter Staff ID','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#staff_id").focus().select();
        } 
		else if(full_name.length == 0 || full_name==""){
        	demo.showNotification('top','center','Please Enter Staff ID','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#staff_id").focus().select();
        } 

        // else if(hrmsstatus == "false"){
        // 	alert(hrmsstatus);
        // 	if(password.length == 0 || password==""){
	       //  	demo.showNotification('top','center','Please Enter Password','4');
	       //  	$(".bubbles-wrapper").css("display", "none");
	       //  	$("#pass").focus().select();
	       //  }
	       //  else if(repassword.length == 0 || repassword==""){
	       //  	demo.showNotification('top','center','Please Re-Type Password','4');
	       //  	$(".bubbles-wrapper").css("display", "none");
	       //  	$("#repass").focus().select();
	       //  }
        // }
        else if(type_id == "null"){
			demo.showNotification('top','center','Please Select Valid Admin Type','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#type").focus().select();
		}

    	else{
    		if(hrmsstatus == "true"){
	        	// alert(hrmsstatus);
	        	password = "";
	        	// alert(password);
	        }
    		var queryString = 'id='+staffid+'&name='+ full_name+'&hrms='+hrmsstatus+'&password='+ password+'&type='+ type_id+'&status='+ status+'&userid='+ userid+'&token='+ token;
	        // alert(queryString);
	        $("#hidnidname").css("display", "none");
			jQuery.ajax({
				url: "../Models/admin_model.php",
				data:queryString,
				type: "POST",
	            success:function(response){
	                // alert(response);
					console.log(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
						demo.showNotification('top','center','Admin Created Successfully','2');
						loadData();
						
						$("#matchMessage").text(""); 
						$("#staff_id").val("");
						$("#name").val("");
						$("#pass").val("");
						$("#repass").val("");
						$('#is_active').prop('checked', true);
						
						$('#type option[value=null]').attr('selected', true);
	                	$("#submit").prop('disabled', false);
	                	$("#update").prop('disabled', true);
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
						demo.showNotification('top','center','Admin Created Unsccessfully','4');
						$("#staff_id").focus().select();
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
		
        var staffid=$("#staff_id").val().trim();
        var full_name=$("#name").val().trim();

        var status=0;

		var type_id = $("#type option").filter(":selected").val().trim();
		var type_name = $("#type option").filter(":selected").text().trim();

        var user="Developer";
        var userid=$("#loginid").val().trim();
        var token="update";

        if($("#is_active").is(':checked')){
		     status = '1';
		} else {
		     status = '0';
		}


		if(type_id == "null"){
			demo.showNotification('top','center','Please Select Valid Admin Type','4');
        	$(".bubbles-wrapper").css("display", "none");
        	$("#type").focus().select();
		}
    	else{
    		var queryString = 'id='+staffid+'&type='+type_id+'&status='+ status+'&userid='+ userid+'&token='+ token;
	        // alert(queryString);
	       
			jQuery.ajax({
				url: "../Models/admin_model.php",
				data:queryString,
				type: "POST",
	            success:function(response){
	                // alert(response);
					if (response.trim() == "exits") {
						demo.showNotification('top','center','This Username Already Exits','4');
						$("#uname").focus().select();		
					}
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
						demo.showNotification('top','center','Admin Updated Successfully','2');
						loadData();
						$("#pass").show();
						$("#repass").show();
						$("#editpass").show();
						$("#editrepass").show();
						$("#hrms_auth").show();
			 			$("#hrmssss").show();

			 			$("#hidnidname").css("display", "none");
			 			$("#authtype").css("display", "none");

						$("#staff_id").val("");
						$("#name").val("");
						
						$("#pass").val("");
						$("#repass").val("");
						$('#is_active').prop('checked', true);
						
						$('#type option[value=null]').attr('selected', true);
						
         				$(".label-floating").addClass("is-empty");
         				$("#staff_id").prop('disabled', false);
         				$("#submit").prop('disabled', false);
	                	$("#update").prop('disabled', true);
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
						demo.showNotification('top','center','Admin Updated Unsccessfully','4');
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
   /// Data EDIT Delete

</script>
<!---   Staff ID AutoComplete -->
<script type="text/javascript">

	
var input = document.getElementById('staff_id');
var optionsVal = document.getElementById('staff_id_list');


input.addEventListener('keyup', show);
optionsVal.onclick = function () {

    setVal(this);
};


//shows the list
function show() {
	$("#staff_id_list").css("display","inline");
	loadstaff(input.value);
	var value = $("#allstaffid").val().trim();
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
            	$("#staff_id_list").css("display","none");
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
    staffinfo(input.value);
    $(".label-floating").removeClass("is-empty");
}


// load staff
	function loadstaff($data){
		$("#name").val("");
		var token="showstfid";
        var queryString = 'data='+$data+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/admin_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// alert(response);
            	console.log(response);
                // $("#datatable").html(response);
               
				$('#allstaffid').val(response);
				// var obj = JSON.parse(response);
				// var shareInfoLen = obj.length;
    //             alert(obj[]);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
	}

/// fetch staff name loca

	function staffinfo(staffid){
		var id = staffid;
		var token="indstaff";
        var queryString = 'id='+id+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/admin_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	var nameloc = response.split(";");
            	// alert(nameloc);
                $("#name").val(nameloc[0]);
                // $("#location").val(nameloc[1]).attr("selected","selected");
            },
            error:function (xhr, ajaxOptions, thrownError){
            	alert(thrownError);
            }
          });
	}   


</script>
