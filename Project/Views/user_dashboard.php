<?php

require_once( '../Constants/constants.php' );
require_once( '../Controllers/ticket_controller.php' );
require_once '../Controllers/Database/db_connect.php';
require_once('../Constants/constants.php');

$constants = new constants();
$constants->setTitle( "Dashboard" );

$db = new DB_Connect();


$admin_id = $_SESSION['login_user'];

$getActiveDept = mysqli_query($db->connect(), "SELECT t1.`id`,t1.`dept` FROM `inv_os_dept` t1 
													INNER JOIN `tkt_prb_topic` t2 ON t2.`prblmtype` = t1.`id`
													WHERE t1.`status` = '1'  GROUP BY `id` ");

?>

<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8"/>
	<link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png"/>
	<link rel="icon" type="image/png" href="../assets/img/favicon.png"/>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
	<!-- <title>Inventory Management</title> -->
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport'/>
	<meta name="viewport" content="width=device-width"/>
	<!-- Bootstrap core CSS     -->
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
</head>
	<center style="background-color: #fff; padding: 10px; margin-top: -27px;  
	background-color:#F0F0F0;
 	filter:progid:DXImageTransform.Microsoft.gradient(GradientType=1,startColorstr=#F0F0F0, endColorstr=#F7AB8F);
 	background-image:-moz-linear-gradient(left, #F0F0F0 0%, #F7AB8F 49%,#F0F0F0 100%);
	background-image:linear-gradient(left, #F0F0F0 0%, #F7AB8F 49%,#F0F0F0 100%);
	background-image:-webkit-linear-gradient(left, #F0F0F0 0%, #F7AB8F 49%,#F0F0F0 100%);
	background-image:-o-linear-gradient(left, #F0F0F0 0%, #F7AB8F 49%,#F0F0F0 100%);
	background-image:-ms-linear-gradient(left, #F0F0F0 0%, #F7AB8F 49%,#F0F0F0 100%);
	background-image:-webkit-gradient(linear, left bottom, right bottom, color-stop(0%,#F0F0F0), color-stop(49%,#F7AB8F),color-stop(100%,#F0F0F0));;" >


<input type="hidden" name="userid" id="userid" value="<?php echo $_SESSION['login_user']; ?>">

		<span id="info" style="display: inline; color: #0E2881; font-size: 26px;" >
			Welcome
			<span id='usrname' style="font-weight: 400; "><b><?php echo $username; ?></b></span>  
			<!-- <span id='userid' style="font-weight: bold; ">-<?php echo $admin_id; ?></span> -->
		</span>
	</center>
<div class="container-fluid">
				<!-- <div class="card-header" data-background-color="purple">
					
					<p class="category">Last Updated at <span id="updateTime">2:00:00 PM</span></p>
				</div> -->
	<div class="row">
		<center>
<!-- 			<button type="submit"  id="tktMIS"  class="btn btn-primary" style="margin-left:5px; background-color: green;">
				<font size='2'><b><i class="fa fa-edit"></i> Ticket For MIS</b>
				</font>
			</button>
			<button type="submit"  id="tktADMIN"  class="btn btn-primary" style="margin-left:5px; background-color: purple;">
				<font size='2'><b><i class="fa fa-edit"></i> Ticket For ADMIN</b>
				</font>
			</button>
			<button type="submit"  id="tktHR"  class="btn btn-primary" style="margin-left:5px; background-color: orange;">
				<font size='2'><b><i class="fa fa-edit"></i> Ticket For HR</b>
				</font>

			</button> -->

			<div id="elem" >

				<?php
					if($getActiveDept != false){
			  			if(mysqli_num_rows($getActiveDept)>0)
			  			{
			  				$colors = Array("#2C87CF", "#3BBF71", "#F26534",'#6D75C4');
			  				$c = 0;
			  				while($fetch_data = mysqli_fetch_array($getActiveDept,MYSQLI_ASSOC)){
			  					// echo 's';

			  					if($c == 4)
			  						$c = -1;
		
			  	?>
			  				<a id="opentktPopUp" onclick="openPopUp(<?php echo $fetch_data['id'] ?>);" >
			  					<button type="submit" id="dept#<?php echo $fetch_data['id'] ?>"  class="btn " style="margin-left:5px; background-color: <?php echo $colors[$c]; ?>; height: 37px;  border-radius: 20px;">
									<font size='2'>
										<b><i class="fa fa-ticket" aria-hidden="true"></i></i> 
											 For <?php echo $fetch_data['dept']  ?>
										</b> <br>
									</font> 
								</button>
							</a>
			  	<?php
			  				$c++;

			  				}
			  			}
			  		}

				?>
					
					
			</div>


		</center>
	</div>

	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header" data-background-color="green">
					<h4 class="title" style="color:#fff "><b>Your MIS Item</b></h4>
					<p class="category" style="color:#fff ">Toatl <span id="countPdt"><b></b></span> Assigned Item Found</p>
				</div>
				
				<center>
					<select id="pdtid" name="pdtid" style="margin-top: 1%; width: 200px" onchange="pdtinfo(this.value)">
						<!-- <option>Select Product</option> -->
					</select>
				</center>
				<div class="card-content table-responsive"  style="height: 200px; overflow: auto;">
					<table class="table table-striped table-hover table-bordered">
						<tbody>
							<tr>
								<td width="50%"><b>Product Code</b><br><span id="showpdid"></span></td>
								<td><b>Serial No</b><br><span id="showpdsl"></span></td>
							</tr>
							<tr>
								<td><b>Brand</b><br><span id="showpdbrand"></span></td>
								<td><b>Model</b><br><span id="showpdmodel"></span></td>
							</tr>
							<tr id="showSpec">
								<td colspan="2" style="color: #ff2000"><b>Specification</b></td>
							</tr>
							
						</tbody>

					</table>
					<div id="showpdtspec">
						
						
					</div>
							

				</div>
			<div style="height: 10px">

			</div>
		</div>
	</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header" data-background-color="green">
					<h4 class="title" style="color:#fff "><b>Your Ticket Info</b></h4>
				</div>
			
				<div class="card-content table-responsive"   style="height: 400px; overflow: auto">
					<?php include 'create_ticket_new.php';?>
				</div>
			</div>
		</div>
	
		
	</div>

</div>

<style type="text/css">
 #outer {
   float: left;
   margin-left: 10%;
   margin-right: 10%;
   width: 80%;
   overflow: hidden;
   white-space: nowrap;
   display: inline-block;
 }
 
 #left-button {
   float: left;
   width: 30px;
   text-align: center;
 }
 
 #right-button {
   float: left;
   width: 30px;
   text-align: center;
 }
 
 a {
   text-decoration: none;
   font-weight: bolder;
   color: red;
 }
 
 #inner:first-child {
   margin-left: 0;
 }
 
 label {
   margin-left: 10px;
 }
 
 .hide {
   display: none;
 }



</style>

<script type="text/javascript">
	$(window).load(function() {

        $("#loading").css("display", "none");


	});
	$(document).ready( function () {

 		$("#pdtid").select2({
				  // data: country
		});
        $("#pdtid").next(".select2").find(".select2-selection").focus(function() {
		    $("#pdtid").select2("open");
		});


        var staffid = $("#userid").val().trim();
        loadpdtID(staffid);
	});


	function loadpdtID(staffid){
		var token="getmisItem";
        var queryString = 'staffid='+staffid+'&token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/dashboard_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
            	// alert(response);
                $('#pdtid').html(response);
				$("#pdtid option:eq(0)").attr("selected", "selected").change();
				$("#countPdt").text($("#pdtid option").length);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });

		// // pdtinfo(pdtid)
		// alert(getfirstId);
		// $('#pdtid option[value='+getfirstId+']').attr('selected','selected').change();
	}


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
            	//LAP-0317-7213;G4NXCV09D937154;3;75;P2420LA;[{"item":"Processor","value":"Intel Core i3"},{"item":"RAM","value":"4 GB"},{"item":"HDD","value":"HDD 1 TB"},{"item":"Display","value":"14"},{"item":"Battery","value":"null"}];2017-03-14 00:00:00;;2017-03-14 00:00:00;0;7033;2017-03-14 00:00:00;SUP-003;33000;33000;;0

            	$("#showpdid").text(pdtinfoo[0]);
            	$("#showpdsl").text(pdtinfoo[1]);
            	$("#showpdbrand").text(pdtinfoo[17]);
            	$("#showpdmodel").text(pdtinfoo[18]);
            	var spec = pdtinfoo[5];
				
				drawTable($.parseJSON(spec));

				
            },
            error:function (xhr, ajaxOptions, thrownError){
            	alert(thrownError);
            }
          });
	}  
	function drawTable(data) {
		$("#showpdtspec").html("");
		// $("#showpdtspec").append("<table class='table table-striped table-hover table-bordered'>");
	 //        $("#showpdtspec").append("<tr>"); 
	    var table = "";
	    table += "<table class='table table-striped table-hover table-bordered'>";
	    for (var i = 0; i < data.length; i++) {

	        // drawRow(data[i]);
	        table += "<tr>";
	        table += "<td><b>" + data[i].item + "</b></td>";
	        table += "<td>" + data[i].value + "</td>";
	        table += "</tr>";
			// $("#showpdtspec").append("<td>" + data[i].item + "</td>"); 
			// $("#showpdtspec").append("<td>" + data[i].value + "</td>"); 
			// $("#showpdtspec").append("</tr>"); 

	    }
	    table += "</table>";
	    $("#showpdtspec").html(table);
	}

	function drawRow(rowData) {

		$("#showpdtspec").append("<tr>"); 
		$("#showpdtspec").append("<td>" + rowData.item + "</td>"); 
		$("#showpdtspec").append("<td>" + rowData.value + "</td>"); 
		$("#showpdtspec").append("</tr>"); 
	    // var row = $("<tr />")
	    // $("#showpdtspec").append(row); 
	    // row.append($("<td>" + rowData.item + "</td>"));
	    // row.append($("<td>" + rowData.value + "</td>"));
	}

	function openPopUp(value){
		// alert(value);
		loadTypeTkt(value);
		$("#crtTkt").fadeIn(700);
        $("#crtTkt").css("display","block"); 
	}
	 $(document).ready(function() {

        // $("#opentktPopUp").on('click', function(){
        //     $("#crtTkt").fadeIn(700);
        //     $("#crtTkt").css("display","block"); 

            
            
        // });

        $("#closeTktModal").on('click', function() {
            $("#crtTkt").css("display","none"); 
        });

        window.onclick = function(event) {
            if (event.target == modal) {
               $("#crtTkt").css("display","none"); 
            }
        }

    });


     $(function() {
       var print = function(msg) {
         alert(msg);
       };

       var setInvisible = function(elem) {
         elem.css('visibility', 'hidden');
       };
       var setVisible = function(elem) {
         elem.css('visibility', 'visible');
       };

       var elem = $("#elem");
       var items = elem.children();

       // Inserting Buttons
       elem.append('<div id="right-button" class="pull-left" style="visibility: hidden; margin-top:-3%; margin-right:5px;  margin-left:2%"><a href="#" class="pull-left"><button type="submit"  id="previous"  style="margin-left:5px; color:#000; background-color: #ccc; height: 25px; width:30px; padding:3px"><font size="4"><b> < </b></font></button></a></div>');
       elem.append(' <div id="left-button" class="pull-right" style=" margin-top:-3%; margin-right:2%"><a href="#" class="pull-right"><button type="submit"  id="next"  style=" color:#000; background-color: #ccc; height: 25px; width:30px; padding:3px"><font size="4"><b> > </b></font></button></a></div>');

       // Inserting Inner
       items.wrapAll('<div id="inner" />');

       // Inserting Outer
       debugger;
       elem.find('#inner').wrap('<div id="outer"/>');

       var outer = $('#outer');

       var updateUI = function() {
         var maxWidth = outer.outerWidth(true);
         var actualWidth = 0;
         $.each($('#inner >'), function(i, item) {
           actualWidth += $(item).outerWidth(true);
         });

         if (actualWidth <= maxWidth) {
           setVisible($('#left-button'));
         }
       };
       updateUI();



       $('#right-button').click(function() {
         var leftPos = outer.scrollLeft();
         outer.animate({
           scrollLeft: leftPos - 165
         }, 800, function() {
           debugger;
           if ($('#outer').scrollLeft() <= 0) {
             setInvisible($('#right-button'));
           }
         });
       });

       $('#left-button').click(function() {
         setVisible($('#right-button'));
         var leftPos = outer.scrollLeft();
         outer.animate({
           scrollLeft: leftPos + 165
         }, 800);
       });

       $(window).resize(function() {
         updateUI();
       });
     });

</script>


</html>