<?php
if(!isset($_SESSION['login_user'])){
	header('Location:../invlogin');
} 
else{
	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );

	require_once( '../Controllers/prbltype_controller.php' );
	// $token=$_POST["token"];
  	$topic_cntrl = new prbtopic_controller();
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
		if($value['url'] == "prblm_type.php"){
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

 $totalRow = 0;
 $totalPages = 0;
 $prbtopic_data = "";
 $start_from = 0;
 $limit = 15;
 $page = 0;
 function countrow(){

 	global $totalRow , $totalPages, $limit, $topic_cntrl, $adminid, $page, $prbtopic_data;

	$totalRow = $topic_cntrl->countprblmtopic($adminid);

	$totalPages = ceil($totalRow / $limit);


	if (isset($_GET["page"])) { 
		$page  = $_GET["page"]; 
	} 
	else { 
		$page=1; 
	};  
	$start_from = ($page-1) * $limit; 

	$prbtopic_data = $topic_cntrl->prblmtopicinfo($adminid,$start_from,$limit); 
 }
 	
 countrow();

?>

<!doctype html>
<html lang="en">
<head>
    <title>Problem Topic Entry</title>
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
			<div class="col-md-5">
				<div class="card">
					<div class="card-header" data-background-color="green">
					  <h4 class="title"><strong>Problem Topic Entry Form</strong></h4>
					  <p class="category">Add Problem Topic Quitely</p>
				  </div>
					<div class="card-content">
						<form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
							<span id="hidnidname" style="display: none;"><i>Current Problem Topic ID is: </i> <span id="hidnid" style="font-weight: bold; color: #ff2000; font-size: 17px;"></span> </span>
							<div class="row">
								
								<div class="col-md-10">
									<div class="form-group label-floating is-empty">
										<!-- <label id="editnamelabel" class="control-label">Problem Type</label> -->
										<select name="type" id="type" class="form-control">
									  		<option value="null">Select Problem Type</option>
									  	</select>
										<span class="material-input"></span>
										
									</div>
								</div>
								
							</div>
							<div class="row">
								<div class="col-md-10" >
									<div class="form-group label-floating is-empty">
									  	<select name="classifyadd" id="classifyadd" class="form-control">
									  		<option value="null">Problem Classification</option>
									  		<option value="None">None</option>
									  		<option value="Hardware">Hardware</option>
									  		<option value="Software">Software</option>
									  		<option value="Others">Others</option>
									  	</select>
										<span class="material-input"></span>
									</div>
								</div>
							</div>
							<div class="row">
								
								<div class="col-md-10">
									<div class="form-group label-floating is-empty">
										<label id="editsnamelabel"  class="control-label">Problem Topic</label>
									  <input type="text" id="txtprbtopic" name="txtprbtopic" class="form-control">
										<span class="material-input"></span>
									</div>
								</div>
							</div>
							
							<div class="row">
								<div class="col-md-10">
									<div class="form-group">
										
										<div class="form-group label-floating is-empty">
											<label id="editdesclabel"  class="control-label"> Problem Topic Description Here...</label>
											<textarea class="form-control" id="txtdesc" name="txtdesc"  rows="3" data-gramm="true"></textarea>
											<span class="material-input"></span>
										</div>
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
					  <h4 class="title"><strong>Problem Topic Data</strong></h4>
					 <?php
					 	if($totalRow > 1){
					 ?>
					 	<p class="category"><span id="rowcount"><?php echo $totalRow; ?></span> Topics Found</p>
					 <?php
					 	}else{
			 		?>
			 			<p class="category"><span id="rowcount"><?php echo $totalRow; ?></span> Topic Found</p>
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
						                 <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/prbtype_model.php?token=view&user=<?php echo $adminid ?>page=<?php echo $i;?>'><?php echo $i;?></a></li> 
						                <?php else:?>
						                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/prbtype_model.php?token=view&user=<?php echo $adminid ?>&page=<?php echo $i;?>'><?php echo $i;?></a></li>
						            <?php endif;?>          
						    <?php endfor;endif;?>
						    
						    </ul>
						    	

						</div>
				

							<div class="col-md-3 ">
							   	<div class="form-group label-floating is-empty">
									<label class="control-label" id="editid">Search Problem Topic</label>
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
									<th style="text-align: center;"><b>Problem Type</b></th>
									<th style="text-align: center;"><b>Classification</b></th>
									<th style="text-align: center;"><b>Problem Topic</b></th>
									<th style="text-align: center;"><b>Description</b></th>
									<th style="text-align: center;"><b>Updated Date</b></th>
									<th style="text-align: center;"><b>Added By</th>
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
						  					<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
						  					<button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-plus' style='color:red; font-size: 20px'></i></button>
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
						                <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/prbtype_model.php?token=view&user=<?php echo $adminid ?>page=<?php echo $i;?>'><?php echo $i;?></a></li> 
						                <?php else:?>
						                <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/prbtype_model.php?token=view&user=<?php echo $adminid ?>&page=<?php echo $i;?>'><?php echo $i;?></a></li>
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
		$("#type").select2({
				  // data: country
		});
		$("#classifyadd").select2({
				  // data: country
		});
		
    });
</script>

<!-- <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script> -->
<script type="text/javascript">
/// On page start
	$(window).load(function() {
        loadData();
        loaddept();
        $("#hidnidname").css("display", "none");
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
                $("#bootstrap-table #target-content").load("../Models/prbtype_model.php?token=view&user="+user+"&page=" + pageNumber);
                $("#srchinggg").html('');
            },
            onInit :function() {
                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                $("#bootstrap-table #target-content").load("../Models/prbtype_model.php?token=view&user="+user+"&page=" + 1);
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
        $("#bootstrap-table #target-content").load("../Models/prbtype_model.php?"+queryString );
        $("#srching").html('');
	}

	function loaddept(){
		var token="showdept";
        var queryString = 'token='+token;
			// alert(queryString);
		jQuery.ajax({
			url: "../Models/prbtype_model.php",
			data:queryString,
			type: "POST",
            success:function(response){
                // $("#datatable").html(response);
                $('#type').html(response);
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
	    	$("#bootstrap-table tr:even").css("background-color", "#fff");
  			 $("#bootstrap-table tr:odd").css("background-color", "#f4f4f4");
	         var currentRow=$(this).closest("tr"); 
	         
	         var id=currentRow.find("td:eq(0)").text();
	         var type=currentRow.find("td:eq(1)").text();
	         var classifyadd=currentRow.find("td:eq(2)").text();
	         var topic=currentRow.find("td:eq(3)").text();
	         var desc=currentRow.find("td:eq(4)").text();
	   		
	   		 var type_break = type.split("#");

	         $(".label-floating").removeClass("is-empty");
	         

	         $("#editsnamelabel").text("Enter New Problem Topic");
	         $("#submit").prop('disabled', true);
	         $("#update").prop('disabled', false);
	         
	         currentRow.css("background","#D9FAA5");
	         $(this).closest("tr").siblings().add(this).css('background-color', '#fff');
	         // currentRow.css("color","#fff");
	         $("#hidnid").text(id);
	         $("#hidnidname").css("display", "inline");

	         // $("#type").select2().val(type).trigger("change");
	         $("#type").select2().val(type_break[1].trim()).trigger("change");
	         if(classifyadd.trim() != ""){
	         	$("#classifyadd").select2().val(classifyadd.trim()).trigger("change");
	         }
	         $("#txtprbtopic").val(topic);
	         $("#txtdesc").val(desc);
	         

	         $("#txtcatname").focus().select();

	         
	         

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
	         var topic=currentRow.find("td:eq(3)").text();
	         var x = confirm("Are you sure want to delete this topic : "+topic+" ?");
	         var token="delete";
	         var queryString = 'id='+id+'&token='+ token;

			 if (x){
			 	jQuery.ajax({
				url: "../Models/prbtype_model.php",
				data:queryString,
				type: "POST",
                success:function(response){
	                console.log(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Deleted Successfully</font>");
						demo.showNotification('top','center','Data Deleted Successfully','3');
						loadData();
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Deleted Unsccessfully</font>");
	                	demo.showNotification('top','center','Data Deleted Unsuccessfully','4');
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

   			var prb_type_id = $("#type option").filter(":selected").val().trim();
			var prb_type = $("#type option").filter(":selected").text().trim();

			var classifyadd = $("#classifyadd option").filter(":selected").val().trim();

	        var prbTopic=$("#txtprbtopic").val();
	        var desc=$("#txtdesc").val();

	        var user=$("#loginid").val().trim();
	        var token="insert";


	        var queryString = 'type='+prb_type_id+'&topic='+ prbTopic+'&class='+ classifyadd+'&desc='+ desc+'&user='+ user+'&token='+ token;
	        $("#hidnidname").css("display", "none");
				// alert(queryString);
			if(prb_type_id == "null" ){
	        	demo.showNotification('top','center','Please Select Valid Problem Type','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#type").focus().select();
	        }else if (prbTopic.length == 0 || prbTopic=="") {
				demo.showNotification('top','center','Please Enter Problem Topic','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#txtprbtopic").focus().select();
        	}
        	else{
				jQuery.ajax({
					url: "../Models/prbtype_model.php",
					data:queryString,
					type: "POST",
		            success:function(response){
		                console.log(response);
		                if (response.trim() == "true") {
							// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
							demo.showNotification('top','center','Problem Topic Inserted Successfully','2');
							loadData();
							// reloadTableStatus();
							$("#type").select2().val("null").trigger("change");
							$("#txtprbtopic").val("");
							$("#txtdesc").val("");
		                	
		                }else{
		                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
							demo.showNotification('top','center','Problem Topic Inserted Unsccessfully','4');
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

   			var id=$("#hidnid").text().trim();
	      	var prb_type_id = $("#type option").filter(":selected").val().trim();
			var prb_type = $("#type option").filter(":selected").text().trim();
			var classifyadd = $("#classifyadd option").filter(":selected").val().trim();
	        var prbTopic=$("#txtprbtopic").val();
	        var desc=$("#txtdesc").val();

	        var user=$("#loginid").val().trim();
	        var token="update";


	        var queryString = 'id='+id+'&type='+prb_type_id+'&topic='+ prbTopic+'&class='+ classifyadd+'&desc='+ desc+'&user='+ user+'&token='+ token;
	        // alert(queryString);
	        if(prb_type_id == "null" ){
	        	demo.showNotification('top','center','Please Select Valid Problem Type','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#type").focus().select();
	        }else if (prbTopic.length == 0 || prbTopic=="") {
				demo.showNotification('top','center','Please Enter Problem Topic','4');
	        	$(".bubbles-wrapper").css("display", "none");
	        	$("#txtprbtopic").focus().select();
        	}
        	else{
	        	jQuery.ajax({
				url: "../Models/prbtype_model.php",
				data:queryString,
				type: "POST",
	            success:function(response){
	                // alert(response);
	                if (response.trim() == "true") {
						// $("#outputMessage").html("<font color='green' size='3'>Brand Inserted Successfully</font>");
						demo.showNotification('top','center','Topic Updated Successfully','2');
						loadData();
						$("#type").select2().val("null").trigger("change");
						$("#txtprbtopic").val("");
						$("#txtdesc").val("");

						$("#staff").prop("checked", true)

						$("#editsnamelabel").text("Problem Topic");
				        $("#editdesclabel").text("Problem Topic Description Here...");
						$("#submit").prop('disabled', false);
	         			$("#update").prop('disabled', true);

	         			$(".label-floating").addClass("is-empty");
	                	
	                }else{
	                	// $("#outputMessage").html("<font color='red' size='3'>Brand Inserted Unsccessfully</font>");
						demo.showNotification('top','center','Topic Updated Unsccessfully','4');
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
	
	function reloadTableStatus(){
</script>
<?php
	countrow();

?>
<script type="text/javascript">
	}

</script>
</body>
</html>

</html>
<?php
}
?>