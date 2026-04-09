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

.count{
	color: green;
}

.html2canvas-container { width: 1376px !important; height: 20000px !important; }

#drop {
    display:none; /* Hide it first of all */
    background:#F8F8F8;
    border:1px solid #CCC;
    box-shadow:0 1px 3px rgba(0,0,0,0.15);
    position:absolute;
    top:46px;
    left:20px;
    width:200px;
    border-radius:3px;
}

#drop a {
    color:#333;
    display:block;
    padding:5px 10px;
    font-family:Helvetica, Arial, sans-serif;
    font-size:12px;
    text-decoration:none;
}

#drop a:hover {
    background:#333;
    color:#FFF;
}
.loader{
  margin: 0 0 2em;
  height: 50px;
  color: #fff;
  width: 10%;
  display: inline-block;
  vertical-align: top;
}
</style>

<!--</head>-->

<input type="hidden" id="loginid" name="loginid" value="<?php echo $_SESSION['login_user']; ?> ">
<div class="content" id="fullcontent">
	<div class="container-fluid">
		<div class="row">
<!-- 			<div class="col-md-1">
			</div> -->
			<div class="col-md-12">
				<div class="card">
					<div class="card-header" data-background-color="green" style="height: 50px">
					  <h4 class="title pull-left"><b>Ticketing Statistics</b></h4>
					  <div class="pull-right loader" title="0" style="display: none;">
						  <svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
						   width="40px" height="40px" viewBox="0 0 40 40" enable-background="new 0 0 40 40" xml:space="preserve">
						  <path opacity="0.2" fill="#000" d="M20.201,5.169c-8.254,0-14.946,6.692-14.946,14.946c0,8.255,6.692,14.946,14.946,14.946
						    s14.946-6.691,14.946-14.946C35.146,11.861,28.455,5.169,20.201,5.169z M20.201,31.749c-6.425,0-11.634-5.208-11.634-11.634
						    c0-6.425,5.209-11.634,11.634-11.634c6.425,0,11.633,5.209,11.633,11.634C31.834,26.541,26.626,31.749,20.201,31.749z"/>
						  <path fill="#000" d="M26.013,10.047l1.654-2.866c-2.198-1.272-4.743-2.012-7.466-2.012h0v3.312h0
						    C22.32,8.481,24.301,9.057,26.013,10.047z">
						    <animateTransform attributeType="xml"
						      attributeName="transform"
						      type="rotate"
						      from="0 20 20"
						      to="360 20 20"
						      dur="0.5s"
						      repeatCount="indefinite"/>
						    </path>
						  </svg>
						</div>
					  <!-- <p class="category">Product Label</p> -->
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							
						
							<div class="row">
								<input type="hidden" id="allstaffid" name="allstaffid" />
								<input type="hidden" id="locallstaffid" name="locallstaffid" />
								<input type="hidden" id="teamallstaffid" name="teamallstaffid" />
								<input type="hidden" id="overallstaffid1" name="overallstaffid1" />


								<div class="col-md-2" id="rpt_t_lcoationdiv">
									<div class="form-group label-floating is-empty">
										<select name="rpt_t_lcoation" id="rpt_t_lcoation" class="form-control">
									  		<!-- <option value="null">Select Location</option> -->
									  		<option value="all">All Location</option>
									  	</select>
									</div>
								</div>
								<div class="col-md-2" id="rpt_t_teamdiv">
									<div class="form-group label-floating is-empty">
										<select name="rpt_t_team" id="rpt_t_team" class="form-control">
									  		<!-- <option value="null">Select Team</option> -->
									  		<option value="all">All Team</option>
									  	</select>
									</div>
								</div>

								<div class="col-md-2">
									<div class="form-group label-floating is-empty">
										<select name="rpt_t_staffid" id="rpt_t_staffid" class="form-control">
									  		<option value="all">All Staff</option>
									  	</select>
									</div>
								</div>
								<div class="col-md-2">
									<div class="form-group label-floating ">
										<label class="control-label"> Start Date</label>
											<input type="text" name="txtStartDate" style="font-size: 18px" class="form-control" 
											id="txtStartDate">
										<span class="material-input"></span>
									</div>
								</div>

								<div class="col-md-2">
									<div class="form-group label-floating ">
										<label class="control-label"> End Date</label>
											<input type="text" name="txtEndDate" style="font-size: 18px" class="form-control" 
											id="txtEndDate">
										<span class="material-input"></span>
									</div>
								</div>
								
								<div class="col-md-2">
									<div class="form-group pull-left" style="margin-top: 5px; margin-left: 15px">
										<!-- <input type="submit" value="SUBMIT" name="submit"> -->
										<button type="submit" id="show_statistic" name="submit" class="btn btn-primary pull-right" style="  background-color: green; padding: 10px ">
											<font size='2'><i class="fa fa-eye"></i> Show Statistics
											</font>
										</button>
										<button type="submit" id="show_summary" name="submit" class="btn btn-primary pull-right"  style="  background-color: green; padding: 10px ">
											<font size='2'><i class="fa fa-eye"></i> Show Summary  
											</font>
										</button>

											



									</div>
								</div>
							</div>

						
							<div id="showStatistic" style="display: none;">
							<div class="row"> 
								<div class="col-lg-3 col-md-6 col-sm-6" >
									<div class="card card-stats">
										<div class="card-header" data-background-color="red" style=" margin-left: 3%; height: 80px; width: 50px">
											<i class="fa fa-ticket" style="color: #fff; margin-left: -90% " aria-hidden="true"></i>
										</div>
										<div class="card-content">
											<p class="category" style="color: #1d1d1d; font-size: 17px"><b>Total Pending</b></p>
											<h3 class="title" style="font-size: 22px; font-weight: bold;"> <span class="count" id="totalPtkt"></span></h3>
											<a href="#pending" id="viewPendingReport" > <u>View Pending Tickets</u></a>
										</div>
										<div class="card-footer">
							
										</div>
									</div>
								</div>
								<div class="col-lg-3 col-md-6 col-sm-6" >
									<div class="card card-stats">
										<div class="card-header" data-background-color="green" style="margin-left: 3%;  height: 80px; width: 50px">
											<i class="fa fa-ticket" style="color: #fff; margin-left: -90% " aria-hidden="true"></i>
										</div>
										<div class="card-content">
											<p class="category" style="color: #1d1d1d; font-size: 17px"><b>Total Solved</b></p>
											<h3 class="title" style="font-size: 22px; font-weight: bold;"> <span class="count" id="totalSTkt"></span></h3>
											<a href="#solve" id="viewSolveReport" > <u>View Solved Tickets</u></a>
										</div>
										<div class="card-footer">
											
										</div>
									</div>
								</div>
								<div class="col-lg-3 col-md-6 col-sm-6" >
									<div class="card card-stats">
										<div class="card-header" data-background-color="purple" style="margin-left: 3%;  height: 80px; width: 50px">
											<i class="fa fa-ticket" style="color: #fff; margin-left: -90% " aria-hidden="true"></i>
										</div>
										<div class="card-content">
											<p class="category" style="color: #1d1d1d; font-size: 17px"><b>Total Ticket</b></p>
											<h3 class="title" style="font-size: 22px; font-weight: bold;"> <span class="count" id="totalTkt"></span></h3>
											<a href="#all" id="viewAllReport" > <u>View All Tickets</u></a>
										</div>
										<div class="card-footer">
											
										</div>
									</div>
								</div>

								<div class="col-lg-3 col-md-6 col-sm-6" >
									<div class="card card-stats">
										<div class="card-header" data-background-color="red" style="margin-left: 3%;  height: 80px; width: 50px">
											<i class="fa fa-ticket" style="color: #fff; margin-left: -90% " aria-hidden="true"></i>
										</div>
										<div class="card-content">
											<p class="category" style="color: #1d1d1d; font-size: 17px"><b>Avg. Time Taken</b></p>
											<h3 class="title" style="font-size: 22px; font-weight: bold;"> <span class="count" id="avgtime"></span> </h3>

											<a href="#all" id="viewAllReport" > <u>View All Tickets</u></a>
										</div>
										<div class="card-footer">
											
										</div>
									</div>
								</div>
								
							</div>


							<div class="row">
								<center>
									<button type="submit" id="showDetails" class="btn btn-primary" style=" padding:9px;  background-color: green; ">
										<font size='2'><b><i class="fa fa-list-ul"></i> Show Details</b>
										</font>
									</button>
								</center>
							</div>
							</div>

							<div id="showDetailsDiv" style="display: none; ">
							<div class="row" id="hidewhenprint">
								<div class="col-md-5" ></div>
								<div class="col-md-3" >
									<select name="report_type" class="pull-right" id="report_type" onchange="loadStatisticReport(this.value)" style="width: 65%; margin-top: -3%" class="form-control">
								  		<option value='"P","C","F","W"'>All</option>
								  		<option value='"P","F","W"'>Only Pending</option>
								  		<option value='"C"'>Only Solved</option>
								  	</select>
								  </div>

								<div class="col-md-1 pull-right"  style="margin-top: -2%">
								  	<a href="#"  class="btn btn-primary pull-right" id="exportData"><i class="fa fa-download"></i> Download</a>
    
								    <div id="drop" class="pull-left" style="margin-left: -110px; margin-top: 10px">
								        
								        <a href="#" id="pdfexport">PDF </a>
								        <a href="#" id="excelexport">Excel</a>
								        <a href="#" id="imgexport">Image</a>
								    
								    </div>
								</div>

							</div>
							<div class="row" id="fullreport">
								

								 <div class="box clearfix" style="margin-top: 1%">

									<table class="table table-striped table-hover table-bordered"  border="1" cellpadding="0" cellspacing="0" id="datatable">
										
										<thead class="text-primary" style="background: #ACC7EE; color: black; border-color: #000; ">
											<tr style='text-align: center; '>
												<th style="text-align: center; width: 15%" ><b>Ticket Code</b></th>
												<th style="text-align: center; width: 15%" ><b>Assign To</b></th>
												<th style="text-align: center; width: 15%" ><b>User</b></th>
												<th style="text-align: center; width: 30%"><b>Problem</b></th>
												<th style="text-align: center; width: 15%"><b>Created At</b></th>
												<th style="text-align: center; width: 10%"><b>Solving Time</b><br></th>
											</tr>
										</thead>
										<tbody id="ticketshow">
										</tbody>
									</table>
								</div>

							</div>
							</div>
							<!-- <?php

								if($is_update){
							?>
							<button type="submit" id="update" disabled="true" class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
								<font size='2'><b><i class="fa fa-edit">create</i> UPDATE</b>
								</font>
							</button>
							<?php
								}
							?>
							<?php

								if($is_create){
							?>
							<button type="submit" id="submit" class="btn btn-primary pull-right" style="margin-left:5px; background-color: green;">
								<font size='2'><b><i class="fa fa-plus">add_circle</i> ADD</b>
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
			
			</div>
		</div>
	
</div>

 <div id="previewImage">
    </div>
    <!-- Modal -->
    <button type="button" id="showSum" style="display: none;" class="btn btn-info btn-lg" data-toggle="modal" data-target="#SummaryView">show</button>

<div id="SummaryView" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><B>Summary View</B></h4>
      </div>
      <div class="modal-body" style="overflow: auto;">
        <p id="sumcontent"></p>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="copyDivToClipboard()" class="btn btn-primary" >Copy to Clipboard</button>
        <button type="button" onclick="openWhatsAPP()" class="btn btn-info" >Send to WhatsAPP</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
    </div>	

  </div>
</div>
<!--
<script src="http://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<script src="../assets/js/vendor/bootstrap.min.js" type="text/javascript"></script>
-->

<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script> -->
<!-- <script src="https://files.codepedia.info/files/uploads/iScripts/html2canvas.js"></script> -->

<script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>
<script>
	function copyDivToClipboard() {
         var range = document.createRange();
         range.selectNode(document.getElementById("sumcontent"));
         window.getSelection().removeAllRanges();
         window.getSelection().addRange(range);
         document.execCommand("copy")
    }

    function openWhatsAPP() {
    	var htmlString = $("#sumcontent").html();
    	
		htmlString = htmlString.replace("<b>", "*");
		htmlString = htmlString.replace("</b>", "*");

		var find = '<br>';
		var re = new RegExp(find, 'g');

		htmlString = htmlString.replace(re, '');

    	console.log("https://web.whatsapp.com/send?text="+encodeURI(htmlString));
    	window.open("https://web.whatsapp.com/send?text="+encodeURI(htmlString),"_blank");
    }
    function replaceAll(str, find, replace) {
	    return str.replace(new RegExp(find, 'g'), replace);
	}
	

    $(document).ready( function () {

		var user = $("#loginid").val().trim();
        if(user == '163214' || user == '13856' || user == '16490')
        	loadAllStaffID(user);
        else{
        	$("#rpt_t_lcoationdiv").hide();
        	$("#rpt_t_teamdiv").hide();
        	loadAllTicketStaffID(user);
        }


    	var clickCount = 0;




        $("#rpt_t_staffid").select2({
				  // data: country
		});
        $("#rpt_t_staffid").next(".select2").find(".select2-selection").focus(function() {
		    $("#rpt_t_staffid").select2("open");
		});

		$("#rpt_t_lcoation").select2({
				  // data: country
		});
        $("#rpt_t_lcoation").next(".select2").find(".select2-selection").focus(function() {
		    $("#rpt_t_lcoation").select2("open");
		});

		$("#rpt_t_team").select2({
				  // data: country
		});
        $("#rpt_t_team").next(".select2").find(".select2-selection").focus(function() {
		    $("#rpt_t_team").select2("open");
		});
 		
 		$("#report_type").select2({
				  // data: country
		});
        $("#report_type").next(".select2").find(".select2-selection").focus(function() {
		    $("#report_type").select2("open");
		});



		$("#rpt_t_lcoation option:eq(1)").attr("selected", "selected").change();
		$("#rpt_t_team option:eq(1)").attr("selected", "selected").change();


        $('#showDetails').click(function () {
    		clickCount++;
    		if(clickCount%2 == 0){
				$("#showDetailsDiv").slideUp();
    		}else{
    			$("#showDetailsDiv").slideDown();
    			loadStatisticReport('"P","C","F","W"');
    		}
    		
	    });

        $('#show_statistic').click(function () {
    		loadStatistic();
    		$("#showStatistic").fadeIn(600);
			// $("#showStatistic").css("display","inline");
	    });

        $('#show_summary').click(function () {
    		loadSummaryReport();
			// $("#showStatistic").css("display","inline");
	    });

	    $('#viewPendingReport').click(function () {
    		
    		$("#showDetailsDiv").slideDown();
			$("#report_type option:eq(1)").attr("selected", "selected").change();
	    });
	    $('#viewSolveReport').click(function () {
    		
    		$("#showDetailsDiv").slideDown();
			$("#report_type option:eq(2)").attr("selected", "selected").change();
	    });
	    $('#viewAllReport').click(function () {
    		
    		$("#showDetailsDiv").slideDown();
			$("#report_type option:eq(0)").attr("selected", "selected").change();
	    });

    });
    jQuery(document).ready(function($){
        $('#datatable').bdt({
            showEntriesPerPageField: 0,
            showSearchForm: 0
        });
    });
</script>
<script type="text/javascript" src="../assets/js/tabletojson.min.js"></script>
<script type="text/javascript" src="../assets/js/pdf/jspdf.plugin.autotable.js"></script>
<script type="text/javascript" src="../assets/js/pdf/jspdf.min.js"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.5/jspdf.debug.js"></script> -->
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

        loadLcoaiton();

		

        $("#rpt_t_lcoation").on("change",function() {
		    var location = this.value;
		    if(location == "all"){
		    	// ;
		    	$("#allstaffid").val($("#overallstaffid1").val().trim());

		    }else{
			    loadTeam(location.trim());
			    loadTeamMemberByLoc(location.trim());
			}

			$("#rpt_t_team option:eq(0)").attr("selected", "selected").change();
			$("#rpt_t_staffid option:eq(0)").attr("selected", "selected").change();
		}); 
		$("#rpt_t_team").on("change",function() {
		    var team = this.value;
		    if(team == "all"){

		    	$("#allstaffid").val($("#locallstaffid").val().trim());

		    }else{

		    	loadTeamMember(team.trim(),user);

		    }

			$("#rpt_t_staffid option:eq(0)").attr("selected", "selected").change();
		}); 
	});

   $(document).ready(function(){

        $("#exportexc").click(function(e) {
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
			console.log(today);
		    e.preventDefault();

		    //getting data from our table
		    var data_type = 'data:application/vnd.ms-excel';
		    var table_div = document.getElementById('bootstrap-table');
		    var table_html = table_div.outerHTML.replace(/ /g, '%20');

		    var a = document.createElement('a');
		    a.href = data_type + ', ' + table_html;
		    a.download = 'pdt_label_info_' + today + '.xls';
		    a.click();
	  	});
   });



   	function loadLcoaiton(){
		 var token="getLocationRef";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	console.log(response);
                $("#rpt_t_lcoation").html(response.trim());

            },
            error:function (xhr, ajaxOptions, thrownError){
	            demo.showNotification('top','center','There is an server error. Please Try Again After Some Time','4');

            }
         });
	}

	function loadTeam(locaiton){
		var token="getTeamRef";
        var queryString = 'token='+token+'&locaiton='+locaiton;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
                $("#rpt_t_team").html(response.trim());

            },
            error:function (xhr, ajaxOptions, thrownError){
	            demo.showNotification('top','center','There is an server error. Please Try Again After Some Time','4');

            	// alert()
            }
        });
	}

	function loadTeamMember(team,userid){
		var token="getTeamMemberref";

        var queryString = 'token='+token+'&team='+team+'&userid='+userid;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
                $("#rpt_t_staffid").html(response.trim());
                loadallstaffTeam();

            },
            error:function (xhr, ajaxOptions, thrownError){
	            demo.showNotification('top','center','There is an server error. Please Try Again After Some Time','4');

            }
         });


		// var allstaff_id = "";
		// $("#rpt_t_staffid option:not(:first)").each(function()
		// {
		//     // Add $(this).val() to your list
		//     var getstaff_idnameVal = $(this).val().trim();
		// 	var getstaff_id = getstaff_idnameVal.split("-");
		// 	allstaff_id += "'"+getstaff_id[0]+"',";
		// });

		// allstaff_id = allstaff_id.substring(0,allstaff_id.length - 1);
		
		// $("#allstaffid").val(allstaff_id);
		// $("#teamallstaffid").val(allstaff_id);


	}

	function loadTeamMemberByLoc(locaiton){
		var token="getTeamMemberrefLoc";

        var queryString = 'token='+token+'&locaiton='+locaiton;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
                $("#rpt_t_staffid").html(response.trim());
                loadallstaffLocation();
            },
            error:function (xhr, ajaxOptions, thrownError){
	            demo.showNotification('top','center','There is an server error. Please Try Again After Some Time','4');

            }
         });

		// var allstaff_id = "";
		// $("#rpt_t_staffid option:not(:first)").each(function()
		// {
		//     // Add $(this).val() to your list
		//     var getstaff_idnameVal = $(this).val().trim();
		// 	var getstaff_id = getstaff_idnameVal.split("-");
		// 	allstaff_id += "'"+getstaff_id[0]+"',";
		// });

		// allstaff_id = allstaff_id.substring(0,allstaff_id.length - 1);
		
		// $("#allstaffid").val(allstaff_id);
		// $("#locallstaffid").val(allstaff_id);
		
	}

	function loadAllTicketStaffID(user){
		var token="getMemberfr";
	
        var queryString = 'user='+user+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
                $('#rpt_t_staffid').html(response);
                loadallstaff();
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });



	}

	function loadAllStaffID(user){
		var token="getAllMember";
	
        var queryString = 'user='+user+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// console.log(response);
                $('#rpt_t_staffid').html(response);
                loadallstaff();
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });

        
	}


   	function loadStatistic(){
		$(".loader").show();
   		var staff_id = "";
   		var token="getrepStatus";
		var staff_idnameVal = $("#rpt_t_staffid option").filter(":selected").val().trim();
		if(staff_idnameVal == "null" || rpt_t_staffid == null){
			staff_idnameVal = "all";
		}
		// var staff_idnameText = $("#rpt_t_staffid option").filter(":selected").text().trim();
		var startDate = $("#txtStartDate").val().trim();
		var endDate = $("#txtEndDate").val().trim();
		if(staff_idnameVal == "all"){
			staff_id = $("#allstaffid").val().trim();
			var queryString = 'staffid='+staff_id+'&startDate='+startDate+'&endDate='+endDate+'&token='+token;
		}
		else{
			staff_id = staff_idnameVal.split("-");
			var queryString = 'staffid='+staff_id[0].trim()+'&startDate='+startDate+'&endDate='+endDate+'&token='+token;
		}

		
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	console.log(response);
            	// {"total":0,"solved":0,"pending":0,"totaltkt":"0","totaltime":"0","avgtime":"0h 0m"}
              	var statisticsJson = JSON.parse(response.trim());

              	$("#totalPtkt").text(statisticsJson.pending);
              	$("#totalSTkt").text(statisticsJson.solved);
              	$("#totalTkt").text(statisticsJson.total);
              	$("#avgtime").text(statisticsJson.avgtime);

              	$("#totalPtkt").prop('Counter', 0).animate({
				    Counter: $("#totalPtkt").text()
				}, {
				    duration: 500,
				    easing: 'swing',
				    step: function(now) {
				      $("#totalPtkt").text(Math.ceil(now));
				    }
				});

				$("#totalSTkt").prop('Counter', 0).animate({
				    Counter: $("#totalSTkt").text()
				}, {
				    duration: 500,
				    easing: 'swing',
				    step: function(now) {
				      $("#totalSTkt").text(Math.ceil(now));
				    }
				});

				$("#totalTkt").prop('Counter', 0).animate({
				    Counter: $("#totalTkt").text()
				}, {
				    duration: 500,
				    easing: 'swing',
				    step: function(now) {
				      $("#totalTkt").text(Math.ceil(now));
				    }
				});
   				$(".loader").hide();



            },
            error:function (xhr, ajaxOptions, thrownError){
   				$(".loader").hide();

            }
        });

        clickCount = 0;
        $("#showDetailsDiv").slideUp();
   	}


   	function loadStatisticReport(type){
   				
   		$(".loader").show();

   		var staff_id = "";
   		var token="getTicketReport";
		var staff_idnameVal = $("#rpt_t_staffid option").filter(":selected").val().trim();
		if(staff_idnameVal == "null" || rpt_t_staffid == null){
			staff_idnameVal = "all";
		}
		// var staff_idnameText = $("#rpt_t_staffid option").filter(":selected").text().trim();
		var startDate = $("#txtStartDate").val().trim();
		var endDate = $("#txtEndDate").val().trim();

		if(staff_idnameVal == "all"){
			staff_id = $("#allstaffid").val().trim();
			var queryString = 'staffid='+staff_id+'&startDate='+startDate+'&endDate='+endDate+'&type='+type+'&token='+token;
		}
		else{
			staff_id = staff_idnameVal.split("-");
			var queryString = 'staffid='+staff_id[0].trim()+'&startDate='+startDate+'&endDate='+endDate+'&type='+type+'&token='+token;
		}

		// alert(staff_id[0].trim());

        
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	console.log(response);
            	$("#ticketshow").html(response);
   				$(".loader").hide();

            },
            error:function (xhr, ajaxOptions, thrownError){
   				$(".loader").hide();

            }
        });
   	}


   	function loadSummaryReport(){

   		$(".loader").show();
   		var staff_id = "";
   		var token="getTicketSummaryReport";
		var staff_idnameVal = $("#rpt_t_staffid option").filter(":selected").val().trim();
		if(staff_idnameVal == "null" || rpt_t_staffid == null){
			staff_idnameVal = "all";
		}
		// var staff_idnameText = $("#rpt_t_staffid option").filter(":selected").text().trim();
		var startDate = $("#txtStartDate").val().trim();
		var endDate = $("#txtEndDate").val().trim();

		if(staff_idnameVal == "all"){
			staff_id = $("#allstaffid").val().trim();
			var queryString = 'staffid='+staff_id+'&startDate='+startDate+'&endDate='+endDate+'&token='+token;
		}
		else{
			staff_id = staff_idnameVal.split("-");
			var queryString = 'staffid='+staff_id[0].trim()+'&startDate='+startDate+'&endDate='+endDate+'&token='+token;
		}

		// alert(staff_id[0].trim());

        
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/ticket_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	console.log(response);
            	$("#sumcontent").html(response);
            	$("#showSum").trigger("click");

   				$(".loader").hide();
            },
            error:function (xhr, ajaxOptions, thrownError){
   				$(".loader").hide();

            }
        });
   	}



	function loadallstaff(){
		var allstaff_id = "";
		$("#rpt_t_staffid option:not(:first)").each(function()
		{
		    // Add $(this).val() to your list
		    var getstaff_idnameVal = $(this).val().trim();
			var getstaff_id = getstaff_idnameVal.split("-");
			allstaff_id += "'"+getstaff_id[0]+"',";
		});

		allstaff_id = allstaff_id.substring(0,allstaff_id.length - 1);
		
		$("#allstaffid").val(allstaff_id);
		$("#overallstaffid1").val(allstaff_id);		
	}

	function loadallstaffTeam(){
		var allstaff_id = "";
		$("#rpt_t_staffid option:not(:first)").each(function()
		{
		    // Add $(this).val() to your list
		    var getstaff_idnameVal = $(this).val().trim();
			var getstaff_id = getstaff_idnameVal.split("-");
			allstaff_id += "'"+getstaff_id[0]+"',";
		});

		allstaff_id = allstaff_id.substring(0,allstaff_id.length - 1);
		
		$("#allstaffid").val(allstaff_id);
		$("#teamallstaffid").val(allstaff_id);		
	}

	function loadallstaffLocation(){
		var allstaff_id = "";
		$("#rpt_t_staffid option:not(:first)").each(function()
		{
		    // Add $(this).val() to your list
		    var getstaff_idnameVal = $(this).val().trim();
			var getstaff_id = getstaff_idnameVal.split("-");
			allstaff_id += "'"+getstaff_id[0]+"',";
		});

		allstaff_id = allstaff_id.substring(0,allstaff_id.length - 1);
		
		$("#allstaffid").val(allstaff_id);
		$("#locallstaffid").val(allstaff_id);		
	}

   </script>

   <script type="text/javascript">
   		
   		$(document).ready(function() {
        	$.datetimepicker.setLocale('en');
       		$('#txtStartDate').datetimepicker({
//				format: 'YYYY-MM-DD HH:mm:SS'
				format: 'Y-m-d',
				value: new Date(),
				timepicker:false,
				// theme:'dark'
//				timeFormat: 'h:mm:s p'
				
			}).val()



      	});


		$(document).ready(function() {
        	$.datetimepicker.setLocale('en');
       		$('#txtEndDate').datetimepicker({
//				format: 'YYYY-MM-DD HH:mm:SS'
				format: 'Y-m-d',
				value: new Date(),
				timepicker:false,
				// theme:'dark'
//				timeFormat: 'h:mm:s p'
				
			}).val()
      	});

   		$('#endDate').click(function(){
   			var mindate = $('#startDate').val();
        	$.datetimepicker.setLocale('en');
       		$('#txtEndDate').datetimepicker({
//				format: 'YYYY-MM-DD HH:mm:SS'
				format: 'Y-m-d',
				value: mindate,
				minDate: mindate,
				timepicker:false,
				// theme:'dark'
//				timeFormat: 'h:mm:s p'
				
			}).val()
   		});
     

   </script>
<!-- Table to PDF -->
<script type="text/javascript">
        $(document).ready(function() {

        	$('#exportData').click( function(event){
  		        event.stopPropagation();
		        $('#drop').toggle();  
		    });
		    
		    $(document).click( function(){
		        $('#drop').hide();
		    });

            $("#pdfexport").click(function() {
				printpage("fullreport");
			});

			// $("#imgexport").click(function() { 
			// 	$('#drop').hide();
		 //        html2canvas($("#fullcontent"), {
		 //            onrendered: function(canvas) {
		 //                theCanvas = canvas;
		 //                document.body.appendChild(canvas);

		 //                var a = document.createElement('a');
			// 	        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
			// 	        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
			// 	        a.download = 'ticket_statistic.jpg';
			// 	        a.click();
		 //                // // Convert and download as image 
		 //                // Canvas2Image.saveAsPNG(canvas); 
		 //                // $("#previewImage").append(canvas);
		 //                // // Clean up 
		 //                //document.body.removeChild(canvas);
		 //            }
		 //        });
		 //    });

		 $("#imgexport").click(function() { 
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
				$('#drop').hide();
		        html2canvas($("#fullcontent"), {
		            onrendered: function(canvas) {
		                theCanvas = canvas;
		                document.body.appendChild(canvas);

		                var a = document.createElement('a');
				        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
				        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
				        a.download = 'ticket_statistic_' + today + '.jpg';
				        a.click();
		                // // Convert and download as image 
		                // Canvas2Image.saveAsPNG(canvas); 
		                // $("#previewImage").append(canvas);
		                // // Clean up 
		                //document.body.removeChild(canvas);
		            }
		        });
		    });

		    $("#excelexport").click(function(e) {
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
			    e.preventDefault();

			    //getting data from our table
			    var data_type = 'data:application/vnd.ms-excel';
			    var table_div = document.getElementById('datatable');
			    var table_html = table_div.outerHTML.replace(/ /g, '%20');

			    var a = document.createElement('a');
			    a.href = data_type + ', ' + table_html;
			    a.download = 'ticket_statistic_' + today + '.xls';
			    a.click();
		  	});


        });


        function printpage(htmlcompID) {
           var getpanel = document.getElementById(htmlcompID);
           var MainWindow = window.open('', '', 'height=586,width=20000');
           MainWindow.document.write('<html><head><title></title>');
           MainWindow.document.write("<link rel=\"stylesheet\" href=\"../assets/css/style.css\" type=\"text/css\" media=\"print\"/>");
           MainWindow.document.write("<link rel=\"stylesheet\" href=\"../assets/css/material-dashboard.css?v=1.2.0\" type=\"text/css\" media=\"print\"/>");
           MainWindow.document.write("<link rel=\"stylesheet\" href=\"../assets/css/demo.css\" type=\"text/css\" media=\"print\"/>");
           MainWindow.document.write("<link rel=\"stylesheet\" href=\"../assets/css/demo.css\" type=\"text/css\" media=\"print\"/>");


           MainWindow.document.write('</head><body onload="window.print();window.close()" style="font-size:12px">');
           MainWindow.document.write(getpanel.innerHTML);
           MainWindow.document.write('</body></html>');
           MainWindow.document.close();
           setTimeout(function () {
               MainWindow.print();
           }, 500)
           return false;
		}
    </script>


    <script>

// $(function() { 
//     $("#exportData").click(function() { 
//         html2canvas($("#fullreport"), {
//             onrendered: function(canvas) {
//                 theCanvas = canvas;
//                 document.body.appendChild(canvas);

//                 // Convert and download as image 
//                 Canvas2Image.saveAsPNG(canvas); 
//                 $("#previewImage").append(canvas);
//                 // Clean up 
//                 //document.body.removeChild(canvas);
//             }
//         });
//     });
// });



</script>

<?php
	}
?>