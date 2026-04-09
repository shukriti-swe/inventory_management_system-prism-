<?php

	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );
	require_once '../Controllers/Database/db_connect.php';
	// $token=$_POST["token"];
	$db = new DB_Connect();
  	$user_cntrl = new useraction_controller();

	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

	$getUser = mysqli_query($db->connect(), "SELECT `name` as fullname, `type`  FROM `inv_r_admin` 
											WHERE `staff_id` = '".$_SESSION['login_user']."' ");

	if($getUser){
		if($fetch = mysqli_fetch_assoc($getUser)){
			// echo "1";
			$username = $fetch['fullname'];
			$type = $fetch['type'];
		}
	}

	$assign_is_create = false;
	$assign_is_read = false;
	$assign_is_update = false;
	$assign_is_delete = false;

	$pdt_is_create = false;
	$pdt_is_read = false;
	$pdt_is_update = false;
	$pdt_is_delete = false;

	foreach ($menuarray as $key=>$value)
	{
		if($value['url'] == "pdt_assign_entry.php"){

			if($value['is_create'] == "true"){
				$assign_is_create = true;
			}
			if($value['is_read'] == "true"){
				$assign_is_read = true;
			}
			if($value['is_update'] == "true"){
				$assign_is_update = true;
			}
			if($value['is_delete'] == "true"){
				$assign_is_delete = true;
			}


			break;
		}

	  }
	foreach ($menuarray as $key1=>$value1)
	{
		if($value1['url'] == "product_entry.php"){

			if($value1['is_create'] == "true"){
				$pdt_is_create = true;
			}
			if($value1['is_read'] == "true"){
				$pdt_is_read = true;
			}
			if($value1['is_update'] == "true"){
				$pdt_is_update = true;
			}
			if($value1['is_delete'] == "true"){
				$pdt_is_delete = true;
			}


			break;
		}

  	} 
  	//Check


	$constants = new constants();
	$constants->setTitle( "Dashboard" );

	$tokenBrand = base64_encode( "Brand" );
	$tokenCat = base64_encode( "Category" );
	$tokenLoc = base64_encode( "Location" );
	$tokenSupp = base64_encode( "Supplier" );
	$tokenUser = base64_encode( "User" );
	$tokenPdt = base64_encode( "Product" );
	$tokenPdtU = base64_encode( "ProductU" );
	$tokenLoc = base64_encode( "Location" );
	$tokenSupp = base64_encode( "Supplier" );
	$tokenCatR = base64_encode( "CategorySpec" );
	$tokenDept = base64_encode( "Department" );
	$tokenAdmin = base64_encode( "Admin" );
	$tokenAdminR = base64_encode( "AdminRole" );
	$tokenStaff = base64_encode( "Staff" );
	$tokenAssign = base64_encode( "Assign" );
	$tokenAssignU = base64_encode( "AssignU" );
	$tokenGroup = base64_encode( "Group" );
	$tokenCompany = base64_encode( "Company" );
	$tokenCountry = base64_encode( "Country" );
	$tokenBuilding = base64_encode( "Building" );
	$tokenMenu = base64_encode( "Menu" );
	// $tokenEngrType = base64_encode( "EngrType" );
	// $tokenEngrGroup = base64_encode( "EngrGroup" );
	$tokenModel = base64_encode( "Model" );
	$tokenPdtLabel = base64_encode( "PDTLabel" );
	$tokenExtPDT = base64_encode( "extPDT" );

	$tokenUGroup = base64_encode( "UserGroup" );
	$tokenShowroom = base64_encode( "ShowRoom" );
	$tokenPrb = base64_encode( "Problem" );
	$tokenPrbT = base64_encode( "ProblemT" );
	$tokenCreateTicket = base64_encode( "CreateTicket" );
	$tokenViewTicket = base64_encode( "ViewTicket" );
	$tokenTicketForward = base64_encode( "TicketForward" );
	$tokenTeam = base64_encode( "Team" );
	$tokenProject = base64_encode( "Project" );
	$tokenTask = base64_encode( "Task" );
	$tokenMeetingMin = base64_encode( "MeetingMin" );
	$materialIO = base64_encode( "materialIO" );
	$reports = base64_encode( "reports" );
	$ticketingReports = base64_encode( "Treports" );
	$productReports = base64_encode( "Preports" );
	 // echo gethostbyaddr($_SERVER['REMOTE_ADDR']);

    //  menus
	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);


?>
	<script type="text/javascript" src="../assets/newjs/jquery.googleapi.min.js"></script>

 
	<div class="sidebar scrollbar" style="background:#fff; overflow: hidden;" data-color="red" data-image="../assets/img/sidebar-3.jpg">
				<div class="force-overflow">
			
	<!--
	Tip 1: You can change the color of the sidebar using: data-color="purple | blue | green | orange | red"

	Tip 2: you can also add an image using data-image tag
	-->
		<div class="logo">
			<a href="../index.php" class="simple-text" style="font-size: 15px">
				<img src="../assets/img/logo.png" height="120" width="120">
				<!-- <img src="../assets/img/logo.png" height="150" width="160"/><br> -->
				<?php  //echo $constants->PROJECTTITLE; ?>
			</a>

		</div>


	

		<div class="sidebar-wrapper" id="style-3"  style=" width: 98%; overflow: auto; padding-bottom: 50%">

 		    <input type="hidden" id="url" name="url">
            <div id="allmenu" class="list-group" style=" font-size: 13px; font-weight: 600; ">
            	<a href="./home.php?token=SG9tZQ==" class="list-group-item collapsed" id="dashboard" onclick="menuactive('dashboard#')" data-parent="#sidebar"><i class="fa fa-dashboard"></i> <span class="hidden-sm-down">Dashboard</span> </a>
            	<?php
            		if($user_cntrl->in_multiarray("add_menu.php", $menuarray,"url")){

            		
            	?>
            	 <a href="./home.php?token=<?php echo $tokenMenu; ?>" class="list-group-item" data-parent="#menu3"><i class="fa fa-user-circle" aria-hidden="true"></i> Menu entry</a> <!-- add_menu.php -->
        		<?php
        			}
        		?>
        		<?php
	            		if($user_cntrl->in_multiarray("group_entry.php", $menuarray,"url") || 
	            			$user_cntrl->in_multiarray("company_entry.php", $menuarray,"url") ||
	            			$user_cntrl->in_multiarray("department_entry.php", $menuarray,"url") || 
	            			$user_cntrl->in_multiarray("country_entry.php", $menuarray,"url") || 
	            			$user_cntrl->in_multiarray("location_entry.php", $menuarray,"url") || 
	            			$user_cntrl->in_multiarray("building_entry.php", $menuarray,"url") ||
	            			$user_cntrl->in_multiarray("staff_entry.php", $menuarray,"url") || 
	            			$user_cntrl->in_multiarray("admin_entry.php", $menuarray,"url") || 
	            			$user_cntrl->in_multiarray("userrole_entry.php", $menuarray,"url") || 
	            			$user_cntrl->in_multiarray("brand_entry.php", $menuarray,"url") || 
	            			$user_cntrl->in_multiarray("supplier_entry.php", $menuarray,"url") || 
	            			$user_cntrl->in_multiarray("category_entry.php", $menuarray,"url") || 
	            			$user_cntrl->in_multiarray("category_role.php", $menuarray,"url")){		            		
		            ?>
                <a href="#menu1" class="list-group-item collapsed" data-toggle="collapse" data-parent="#sidebar" aria-expanded="false"><i class="fa fa-cog"></i> <span class="hidden-sm-down">Setup </span> </a>
                <div class="collapse" id="menu1"  style="padding-left: 5px;  font-size: 12px; font-weight: 400;">

                	<?php
	            		if($user_cntrl->in_multiarray("group_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("company_entry.php", $menuarray,"url") ||$user_cntrl->in_multiarray("department_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("country_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("location_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("building_entry.php", $menuarray,"url")){		            		
		            ?>

                    <a href="#menu1sub1" class="list-group-item" data-toggle="collapse" aria-expanded="false"><i class="fa fa-university" aria-hidden="true"></i> Company Setup</a>
                    <div class="collapse" id="menu1sub1" style="padding-left: 3px; font-size: 12px; font-weight: 300;">

                    	<?php
		            		if($user_cntrl->in_multiarray("group_entry.php", $menuarray,"url")){		            		
		            	?>

                        <a href="./home.php?token=<?php echo $tokenGroup; ?>" class="list-group-item" data-parent="#menu1sub1">Group </a>
                        <!--- group_entry.php -->
                        <?php } ?>

                        <?php
		            		if($user_cntrl->in_multiarray("company_entry.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenCompany; ?>" class="list-group-item" data-parent="#menu1sub1">Company</a>
                        <!--- company_entry.php -->
                        <?php } ?>

                        <?php
		            		if($user_cntrl->in_multiarray("department_entry.php", $menuarray,"url")){		            		
		            	?>

                        <a href="./home.php?token=<?php echo $tokenDept; ?>" class="list-group-item" data-parent="#menu1sub1">Department</a>
                        <!--- department_entry.php -->
                        <?php } ?>

                        <?php
		            		if($user_cntrl->in_multiarray("country_entry.php", $menuarray,"url")){		            		
		            	?>

                        <a href="./home.php?token=<?php echo $tokenCountry; ?>" class="list-group-item" data-parent="#menu1sub1">Country</a>
                        <!--- country_entry.php -->
                        <?php } ?>

                        <?php
		            		if($user_cntrl->in_multiarray("location_entry.php", $menuarray,"url")){		            		
		            	?>

                        <a href="./home.php?token=<?php echo $tokenLoc; ?>" class="list-group-item" data-parent="#menu1sub1">Location</a>
                        <!--- location_entry.php -->
                        <?php } ?>

                        <?php
		            		if($user_cntrl->in_multiarray("building_entry.php", $menuarray,"url")){		            		
		            	?>

                        <a href="./home.php?token=<?php echo $tokenBuilding; ?>" class="list-group-item" data-parent="#menu1sub1">Building</a><!--- building_entry.php -->
                        <?php 
                    	}
                    
                    	?>

                        
                    </div>
                    <?php 
                    	}
                    
                    	?>
                    <?php
		            	if($user_cntrl->in_multiarray("staff_entry.php", $menuarray,"url")){		            		
		            ?>
                    <a href="./home.php?token=<?php echo $tokenStaff; ?>" class="list-group-item" data-parent="#menu3"><i class="fa fa-user-circle" aria-hidden="true"></i> Staff Entry</a>
                    <!-- staff_entry.php -->
                    <?php } ?>
                    <?php
	            		if($user_cntrl->in_multiarray("admin_entry.php", $menuarray,"url") 
	            			|| $user_cntrl->in_multiarray("userrole_entry.php", $menuarray,"url") 
	            			|| $user_cntrl->in_multiarray("engrtype_entry.php", $menuarray,"url")
	            			|| $user_cntrl->in_multiarray("engrgroup_entry.php", $menuarray,"url")){		            		
		            ?>
                    <a href="#menu2sub1" class="list-group-item" data-toggle="collapse" aria-expanded="false"><i class="fa fa-user-circle-o" aria-hidden="true"></i> User Setup</a>
                    <div class="collapse" id="menu2sub1" style="padding-left: 3px; font-size: 12px; font-weight: 300;">
                    	<?php
		            		if($user_cntrl->in_multiarray("admin_entry.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenAdmin; ?>" class="list-group-item" data-parent="#menu2sub1">Create User</a>
                        <!-- admin_entry.php -->
                        <?php } ?>

                        <?php
		            		if($user_cntrl->in_multiarray("userrole_entry.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenAdminR; ?>" class="list-group-item" data-parent="#menu2sub1">User Role</a>
                        <!-- userrole_entry.php -->
                        <?php 
                    		}
                    	?>
                    	<?php
		            		// if($user_cntrl->in_multiarray("engrtype_entry.php", $menuarray,"url")){		            		
		            	?>
                  <!--       <a href="./home.php?token=<?php echo $tokenEngrType; ?>" class="list-group-item" data-parent="#menu2sub1">Engineer Type</a> -->
                        <!-- engrtype_entry.php -->
                        <?php 
                    		// }
                    	?>
                    	<?php
		            		if($user_cntrl->in_multiarray("usergroup_entry.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenUGroup; ?>" class="list-group-item" data-parent="#menu2sub1">User Group Info</a>
                        <!-- usergroup_entry.php -->
                        <?php 
                    		}
                    	?>

                    </div>
                    <?php 
                    	}
                    	
	            		if($user_cntrl->in_multiarray("supplier_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("brand_entry.php", $menuarray,"url")
	            			|| $user_cntrl->in_multiarray("category_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("category_role.php", $menuarray,"url")|| $user_cntrl->in_multiarray("model_entry.php", $menuarray,"url")){		            		
		            ?>
                    <a href="#menu3sub1" class="list-group-item" data-toggle="collapse" aria-expanded="false"><i class="fa fa-desktop" aria-hidden="true"></i> Product </a>
                    <div class="collapse" id="menu3sub1" style="padding-left: 5px; font-size: 12px; font-weight: 300;">
                    	<?php
		            		if($user_cntrl->in_multiarray("supplier_entry.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenSupp; ?>" class="list-group-item" data-parent="#menu3sub1">Supplier</a>
                        <!-- supplier_entry.php -->
                        <?php } ?>
                        <?php
		            		if($user_cntrl->in_multiarray("brand_entry.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenBrand; ?>" class="list-group-item" data-parent="#menu3sub1">Brand</a>
                        <!-- brand_entry.php -->
                        <?php } ?>
                        <?php
		            		if($user_cntrl->in_multiarray("category_entry.php", $menuarray,"url")){		            		
		            	?>
                       	<a href="./home.php?token=<?php echo $tokenCat; ?>" class="list-group-item" data-parent="#menu3sub1">Category</a>
                       	<!-- category_entry.php -->
                       	<?php } ?>
                       	<?php
		            		if($user_cntrl->in_multiarray("category_role.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenCatR; ?>" class="list-group-item" data-parent="#menu3sub1">Category Specification</a>
                        <?php } ?>
                        <!-- category_role.php -->
                        <?php
		            		if($user_cntrl->in_multiarray("model_entry.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenModel; ?>" class="list-group-item" data-parent="#menu3sub1">Model Entry</a>
                        <?php } ?>
                        <!-- model_entry.php -->
                    </div>
                     <?php
	            		}  		

		            	if($user_cntrl->in_multiarray("prblm_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("prblm_type.php", $menuarray,"url")){		            		
		            ?>
                    <a href="#menu4sub1" class="list-group-item" data-toggle="collapse" aria-expanded="false"><i class="fa fa-ticket" aria-hidden="true"></i> Ticket Setup </a>
                    <div class="collapse" id="menu4sub1" style="padding-left: 5px; font-size: 12px; font-weight: 300;">

		            	<?php
		            		if($user_cntrl->in_multiarray("prblm_type.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenPrbT; ?>" class="list-group-item" data-parent="#menu2sub1">Problem Type</a>
                        <!-- prblm_type.php -->
                        <?php } ?>
                        <?php
		            		if($user_cntrl->in_multiarray("prblm_entry.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenPrb; ?>" class="list-group-item" data-parent="#menu2sub1">Problem Entry</a>
                        <!-- prblm_entry.php -->
                        <?php } ?>

                    </div>
                    <?php
	            		} 
	            	?>

                </div>
                <?php
	            		}  		
		            ?>
                <?php
            		if($user_cntrl->in_multiarray("product_entry.php", $menuarray,"url")){		            		
            	?>
                <a href="#menu3" class="list-group-item collapsed" data-toggle="collapse" data-parent="#sidebar" aria-expanded="false"><i class="fa fa-pencil-square-o" aria-hidden="true"></i><span class="hidden-sm-down"> Product Setup </span></a>
                <div class="collapse" id="menu3"  style="padding-left: 3px;  font-size: 12px; font-weight: 400;">
                	<?php
	            		if($user_cntrl->in_multiarray("product_entry.php", $menuarray,"url")){		            		
	            	?>
                    <a href="./home.php?token=<?php echo $tokenPdt; ?>" class="list-group-item" data-parent="#menu3">Product Entry</a>
                    <a href="./home.php?token=<?php echo $tokenExtPDT; ?>" class="list-group-item" data-parent="#menu3">External Product Entry</a>
                   	<?php
                   	 if($pdt_is_update || $pdt_is_delete){
                   	?>
                    <a href="./home.php?token=<?php echo $tokenPdtU; ?>" class="list-group-item" data-parent="#menu3">Product Update</a>
                    <?php
                	}
                	if ($pdt_is_read){
                    ?>
                    <a href="./home.php?token=<?php echo $tokenPdtLabel; ?>" class="list-group-item" data-parent="#menu3">Product Label Printing</a>
                    <!-- product_entry.php -->
                    <?php 
                    }
                	} 
                	?>
                    <!-- <a href="#" class="list-group-item" data-parent="#menu3">Old Product Entry</a> -->
                </div>
                <?php
                	}
                ?>
                 <?php
            		if($user_cntrl->in_multiarray("pdt_assign_entry.php", $menuarray,"url")){		            		
            	?>
                <a href="./home.php?token=<?php echo $tokenAssignU; ?>" class="list-group-item collapsed" data-parent="#sidebar" aria-expanded="false"><i class="fa fa-hand-lizard-o" aria-hidden="true"></i><span class="hidden-sm-down"> Assign Setup</span></a>
                <div class="collapse" id="menu4"  style="padding-left: 3px;  font-size: 12px; font-weight: 400;">
                	<?php
	            		// if($user_cntrl->in_multiarray("pdt_assign_entry.php", $menuarray,"url")){		            		
	            	?>
                    <!-- <a href="./home.php?token=<?php echo $tokenAssign; ?>" class="list-group-item" data-parent="#menu3">Assign Entry</a> -->
                    <!-- pdt_assign_entry.php -->
                    <?php 

                	// }

                    ?>
                    <?php
	            		// if($assign_is_update || $assign_is_delete){		            		
	            	?>
                   <!--  <a href="./home.php?token=<?php echo $tokenAssignU; ?>" class="list-group-item" data-parent="#menu3">Re-Alloation &amp;Re-Store</a> -->
                    <!-- pdt_assign_entry.php -->
                    <?php 
                	// } 
                	?>
                </div>
                <?php } 
             		// if($user_cntrl->in_multiarray("create_ticket.php", $menuarray,"url") ){		            		
		            ?>
                    <a href="#menu5sub1" class="list-group-item" data-toggle="collapse" aria-expanded="false"><i class="fa fa-ticket" aria-hidden="true"></i> Ticketing</a>
                    <div class="collapse" id="menu5sub1" style="padding-left: 3px; font-size: 12px; font-weight: 300;">
                    	
                    	<?php           		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenCreateTicket; ?>" class="list-group-item" data-parent="#menu2sub1">Ticket Info </a> 
                <!--         <a href="./home.php?token=<?php echo $materialIO; ?>" class="list-group-item" data-parent="#menu2sub1">Material In Out </a>  -->

		            	<?php
		            	if($user_cntrl->in_multiarray("material_inout.php", $menuarray,"url")){	
		            	?>	 
                        <a href="materialhsitory.php" target="_blank" class="list-group-item" data-parent="#menu2sub1">Material History </a> 
                       <!--  <a href="./home.php?token=<?php echo $tokenViewTicket; ?>" class="list-group-item" data-parent="#menu2sub1">View Ticket</a> -->
                        <!-- create_ticket.php -->
                        <?php 
                    	} 
                    ?>

                        

                    </div>
                    <?php 

                    	if($type != "User"){
                    		if($type != "Common"){

                    ?>
                     <a href="#menu6sub1" class="list-group-item" data-toggle="collapse" aria-expanded="false"><i class="fa fa-ticket" aria-hidden="true"></i> Reports</a>
                   	 <div class="collapse" id="menu6sub1" style="padding-left: 3px; font-size: 12px; font-weight: 300;">
                    	
                    	<?php
		            		// if($user_cntrl->in_multiarray("create_ticket.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $ticketingReports; ?>" class="list-group-item" data-parent="#menu2sub1">Ticket Reports </a> 
                        <!-- <a href="./home.php?token=<?php echo $productReports; ?>" class="list-group-item" data-parent="#menu2sub1">Product Reports</a>  -->
                       <!--  <a href="./home.php?token=<?php echo $tokenViewTicket; ?>" class="list-group-item" data-parent="#menu2sub1">View Ticket</a> -->
                        <!-- create_ticket.php -->
                         <a href="<?php echo 'http://172.17.2.173:4040/auto-login/'.$_SESSION['login_user']; ?>" target="_blank" class="list-group-item" data-parent="#menu2sub1">Product Assign Report </a>
                    <?php
                			}
                    	} 
                    ?>

                        

                    </div>
                     <?php
                     	// }
                     ?>
                
            </div>
			</div>
		</div>

	<div class="sidebar-background" style="background-image: url(../assets/img/sidebar-1.jpg) "></div>
	</div>

	<!-- </html> -->
    <script type="text/javascript">
	/// 1st token menuId, 2nd---n token inner div,
	$( document ).ready(function() {
		var presentUrl = window.location.href;
	    // console.log( "sdad"+window.location.href );
	    var getToken= presentUrl.split('?');
	    var tokenVal = getToken[1].substr(6);
	    var tokenStr = decode_base64(tokenVal);
	    $("#url").val(tokenStr);

		// var x = document.getElementsByTagName("a");
		var x = $('#allmenu a');

		for (var i = 0; i < x.length; i++) {
			var url = $(x[i]).attr('href').trim();
			var getLinkToken= url.split('?');
			var LinktokenVal = String(getLinkToken[1]).substr(6);
			var LinktokenStr = decode_base64(String(LinktokenVal).trim());

			

			// 
				// console.log(x[i].text.trim()+"------"+LinktokenStr+"-----id-"+ currentId+"---- innerDiv- "+ innerDiv);
			// }
		 // 	else{
		 // 		console.log(x[i].text.trim()+"-----id-"+ currentId+"---- innerDiv- null");
		 // 	}
		 // console.log(x[i].text.trim());
		 	if(LinktokenStr == $("#url").val().trim()){
		 		// alert("getit");

		 		var currentId = $(x[i]).closest('div').attr('id');

		 		var innerDiv = $("#"+currentId).parent().attr('id');

		 		if(String(innerDiv) != "undefined"){
					$("#"+innerDiv).removeClass( "collapse" );
					$("#"+innerDiv).addClass( "collapsed" );
				}
				$("#"+currentId).removeClass( "collapse" );
				$("#"+currentId).addClass( "collapsed" );

				$(x[i]).css("background-color","#1272B8");
				$(x[i]).css("color","#fff");
		 		break;
		 	}
		 	// alert(x[i].text);
		}
    	// document.getElementById("demo").innerHTML = ;
	});

	function decode_base64(s) {
	 var Base64={_keyStr:"ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/=",encode:function(e){var t="";var n,r,i,s,o,u,a;var f=0;e=Base64._utf8_encode(e);while(f<e.length){n=e.charCodeAt(f++);r=e.charCodeAt(f++);i=e.charCodeAt(f++);s=n>>2;o=(n&3)<<4|r>>4;u=(r&15)<<2|i>>6;a=i&63;if(isNaN(r)){u=a=64}else if(isNaN(i)){a=64}t=t+this._keyStr.charAt(s)+this._keyStr.charAt(o)+this._keyStr.charAt(u)+this._keyStr.charAt(a)}return t},decode:function(e){var t="";var n,r,i;var s,o,u,a;var f=0;e=e.replace(/[^A-Za-z0-9+/=]/g,"");while(f<e.length){s=this._keyStr.indexOf(e.charAt(f++));o=this._keyStr.indexOf(e.charAt(f++));u=this._keyStr.indexOf(e.charAt(f++));a=this._keyStr.indexOf(e.charAt(f++));n=s<<2|o>>4;r=(o&15)<<4|u>>2;i=(u&3)<<6|a;t=t+String.fromCharCode(n);if(u!=64){t=t+String.fromCharCode(r)}if(a!=64){t=t+String.fromCharCode(i)}}t=Base64._utf8_decode(t);return t},_utf8_encode:function(e){e=e.replace(/rn/g,"n");var t="";for(var n=0;n<e.length;n++){var r=e.charCodeAt(n);if(r<128){t+=String.fromCharCode(r)}else if(r>127&&r<2048){t+=String.fromCharCode(r>>6|192);t+=String.fromCharCode(r&63|128)}else{t+=String.fromCharCode(r>>12|224);t+=String.fromCharCode(r>>6&63|128);t+=String.fromCharCode(r&63|128)}}return t},_utf8_decode:function(e){var t="";var n=0;var r=c1=c2=0;while(n<e.length){r=e.charCodeAt(n);if(r<128){t+=String.fromCharCode(r);n++}else if(r>191&&r<224){c2=e.charCodeAt(n+1);t+=String.fromCharCode((r&31)<<6|c2&63);n+=2}else{c2=e.charCodeAt(n+1);c3=e.charCodeAt(n+2);t+=String.fromCharCode((r&15)<<12|(c2&63)<<6|c3&63);n+=3}}return t}}

		// Decode the String
		var decodedString = Base64.decode(s);
		// console.log(decodedString); // Outputs: "Hello World!"
		return decodedString;
	}

</script>