<?php

	require_once( '../Constants/constants.php' );
	require_once( '../Controllers/useraction.php' );
	// $token=$_POST["token"];
  	$user_cntrl = new useraction_controller();

$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

$assign_is_create = false;
$assign_is_read = false;
$assign_is_update = false;
$assign_is_delete = false;


foreach ($menuarray as $key=>$value)
{
	if($value['url'] == "pdt_assign_entry.php"){
		// echo $key.'<br/>';
		// echo $value['title'];
		// echo $value['is_create'].'<br/>';
		// echo $value['is_read'].'<br/>';
		// echo $value['is_update'].'<br/>';
		// echo $value['is_delete'].'<br/>';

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

  } // echo $va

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
	$tokenEngrType = base64_encode( "EngrType" );
	$tokenEngrGroup = base64_encode( "EngrGroup" );
	 // echo gethostbyaddr($_SERVER['REMOTE_ADDR']);



	

////  menus
	$menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);
	
	// echo '<pre>';
	// print_r($menuarray);
	// echo '</pre>';
	



?>

	<!doctype html>
	<html lang="en">

	<head>
	<meta charset="utf-8"/>
	<link rel="apple-touch-icon" sizes="76x76" href="../assets/img/logo.png"/>
	<link rel="icon" type="image/png" href="../assets/img/logo.png"/>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
<!-- 	<title>Material Dashboard by Creative Tim</title> -->
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport'/>
	<meta name="viewport" content="width=device-width"/>
	<!-- Bootstrap core CSS     -->
	<link href="../assets/css/bootstrap.min.css" rel="stylesheet"/>
	<!--  Material Dashboard CSS    -->
	<link href="../assets/css/material-dashboard.css?v=1.2.0" rel="stylesheet"/>
	<!--  CSS for Demo Purpose, don't include it in your project     -->
	<link href="../assets/css/demo.css" rel="stylesheet"/>
	<!--     Fonts and icons     -->
	<link href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300|Material+Icons' rel='stylesheet' type='text/css'>

	<style type="text/css">
		.scrollbar
		{
			
			float: left;
			/*height: 300px;
			width: 65px;*/
			background: #F5F5F5;
			overflow-y: scroll;
		}

		.force-overflow
		{
			min-height: 450px;
		}
		/*
		 *  STYLE 3
		 */

		#style-3::-webkit-scrollbar-track
		{
			-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
			background-color: #f4f4f4;
		}

		#style-3::-webkit-scrollbar
		{
			width: 4px;
			background-color: #f4f4f4;
		}

		#style-3::-webkit-scrollbar-thumb
		{
			background-color: #909090;
		}
	</style>
	</head>

	<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
	<script type="text/javascript">
	$( document ).ready( function () {
	// $('#list1 li').bind("click", function(e)
	// {
	//     e = e || window.event;
	//     var ul = $(this).parent();
	//     var index = ul.children().index(this);
	//
	// 		  $("#list1 li").removeClass("active");
	// 		  $(this).addClass("active");
	//
	//
	// });

	// $('#list1 li a').click(function (e) {
	//     $('#list1 li').removeClass('active');
	//     $(e.currentTarget).parent('li').addClass('active');
	// });
	} );
	</script>
 
	<div class="sidebar scrollbar" id="style-3" style="width: 200px; background:#fff; overflow: auto;" data-color="red" data-image="../assets/img/sidebar-3.jpg">
				<div class="force-overflow">
			
	<!--
	Tip 1: You can change the color of the sidebar using: data-color="purple | blue | green | orange | red"

	Tip 2: you can also add an image using data-image tag
	-->
		<div class="logo">
			<a href="../index.php" class="simple-text" style="font-size: 15px">
				<!-- <h2>Masud Vai</h2> -->
				<img src="../assets/img/logo.png" height="100" width="100"/><br>
				<?php  echo $constants->PROJECTTITLE; ?>
			</a>

		</div>




		<div class="sidebar-wrapper" style=" height: 100%; width: 99%">

 	
            <div class="list-group" style=" font-size: 15px; font-weight: 600; ">
            	<a href="../index.php" class="list-group-item collapsed" data-parent="#sidebar"><i class="fa fa-dashboard"></i> <span class="hidden-sm-down">Dashboard</span> </a>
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
                <div class="collapse" id="menu1"  style="padding-left: 5px;  font-size: 14px; font-weight: 400;">

                	<?php
	            		if($user_cntrl->in_multiarray("group_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("company_entry.php", $menuarray,"url") ||$user_cntrl->in_multiarray("department_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("country_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("location_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("building_entry.php", $menuarray,"url")){		            		
		            ?>

                    <a href="#menu1sub1" class="list-group-item" data-toggle="collapse" aria-expanded="false"><i class="fa fa-university" aria-hidden="true"></i> Company Setup</a>
                    <div class="collapse" id="menu1sub1" style="padding-left: 3px; font-size: 14px; font-weight: 300;">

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
                    <div class="collapse" id="menu2sub1" style="padding-left: 3px; font-size: 14px; font-weight: 300;">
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
		            		if($user_cntrl->in_multiarray("engrtype_entry.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenEngrType; ?>" class="list-group-item" data-parent="#menu2sub1">Engineer Type</a>
                        <!-- engrtype_entry.php -->
                        <?php 
                    		}
                    	?>
                    	<?php
		            		if($user_cntrl->in_multiarray("engrgroup_entry.php", $menuarray,"url")){		            		
		            	?>
                        <a href="./home.php?token=<?php echo $tokenEngrGroup; ?>" class="list-group-item" data-parent="#menu2sub1">Engineer Group</a>
                        <!-- engrgroup_entry.php -->
                        <?php 
                    		}
                    	?>

                    </div>
                    <?php 
                    	}
                    ?>
                     <?php
	            		if($user_cntrl->in_multiarray("supplier_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("brand_entry.php", $menuarray,"url")
	            			|| $user_cntrl->in_multiarray("category_entry.php", $menuarray,"url") || $user_cntrl->in_multiarray("category_role.php", $menuarray,"url")){		            		
		            ?>
                    <a href="#menu3sub1" class="list-group-item" data-toggle="collapse" aria-expanded="false"><i class="fa fa-desktop" aria-hidden="true"></i> Product </a>
                    <div class="collapse" id="menu3sub1" style="padding-left: 5px; font-size: 14px; font-weight: 300;">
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
                <a href="#menu3" class="list-group-item collapsed" data-toggle="collapse" data-parent="#sidebar" aria-expanded="false"><i class="fa fa-pencil-square-o" aria-hidden="true"></i><span class="hidden-sm-down"> Product Entry </span></a>
                <div class="collapse" id="menu3"  style="padding-left: 3px;  font-size: 15px; font-weight: 400;">
                	<?php
	            		if($user_cntrl->in_multiarray("product_entry.php", $menuarray,"url")){		            		
	            	?>
                    <a href="./home.php?token=<?php echo $tokenPdt; ?>" class="list-group-item" data-parent="#menu3">Product Entry</a>
                    <a href="./home.php?token=<?php echo $tokenPdtU; ?>" class="list-group-item" data-parent="#menu3">Product Update</a>
                    <!-- product_entry.php -->
                    <?php } ?>
                    <!-- <a href="#" class="list-group-item" data-parent="#menu3">Old Product Entry</a> -->
                </div>
                <?php
                	}
                ?>
                 <?php
            		if($user_cntrl->in_multiarray("pdt_assign_entry.php", $menuarray,"url")){		            		
            	?>
                <a href="#menu4" class="list-group-item collapsed" data-toggle="collapse" data-parent="#sidebar" aria-expanded="false"><i class="fa fa-hand-lizard-o" aria-hidden="true"></i><span class="hidden-sm-down"> Assign Setup</span></a>
                <div class="collapse" id="menu4"  style="padding-left: 3px;  font-size: 15px; font-weight: 400;">
                	<?php
	            		if($user_cntrl->in_multiarray("pdt_assign_entry.php", $menuarray,"url")){		            		
	            	?>
                    <a href="./home.php?token=<?php echo $tokenAssign; ?>" class="list-group-item" data-parent="#menu3">Assign Entry</a>
                    <!-- pdt_assign_entry.php -->
                    <?php } ?>
                    <?php
	            		if($assign_is_update || $assign_is_delete){		            		
	            	?>
                    <a href="./home.php?token=<?php echo $tokenAssignU; ?>" class="list-group-item" data-parent="#menu3">Assign Realloation/Re-Store</a>
                    <!-- pdt_assign_entry.php -->
                    <?php } ?>
                </div>
                <?php } ?>
             
                
            </div>


			<ul class="nav" id="list1" style=" display: none; overflow: auto; height: 200%" >
				<li>
					<a href="../index.php">
						<i class="material-icons">dashboard</i>
						<p>Dashboard</p>
					</a>

				</li>

				<li>
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					<i class="material-icons">perm_data_setting</i>
					<p>Master Entry</p>
					</a>

					<ul id="MasterMenu" class="dropdown-menu" style="width:100%; height: auto; overflow: auto">
						<li>
							<a href="./home.php?token=<?php echo $tokenLoc; ?>">
								<i class="material-icons">add_circle_outline</i>
								<p>Location</p>
							</a>

						</li>
						<li>
							<a href="./home.php?token=<?php echo $tokenSupp; ?>">
								<i class="material-icons">add_circle_outline</i>
								<p>Supplier</p>
							</a>

						</li>
						<li>
							<a href="./home.php?token=<?php echo $tokenDept; ?>">
								<i class="material-icons">add_circle_outline</i>
								<p>Department</p>
							</a>

						</li>

					</ul>
				</li>

				<li>
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					<i class="material-icons">account_circle</i>
					<p>Admin Settings</p>
					</a>

					<ul id="AdminMenu" class="dropdown-menu" style="width:100%; height: auto; overflow: auto">
						<li>
							<a href="./home.php?token=<?php echo $tokenAdmin; ?>">
								<i class="material-icons">person_add</i>
								<p>Create Admin</p>
							</a>

						</li>
						<li>
							<a href="./home.php?token=<?php echo $tokenAdminR; ?>">
								<i class="material-icons">settings</i>
								<p>Admin Role Settings</p>
							</a>

						</li>
						<!-- <li>
							<a href="./home.php?token=<?php echo $tokenDept; ?>">
								<i class="material-icons">add_circle_outline</i>
								<p>Department</p>
							</a>

						</li> -->

					</ul>
				</li>

				<li>
					<!-- href="../Controllers/nav_controller.php?token=<?php echo $tokenInv; ?>" -->
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					<i class="material-icons">featured_play_list</i>
					<p>Product Inforamtion</p>
					</a>

					<ul id="InventoryMenu" class="dropdown-menu" style="width:100%;  height: auto; overflow: auto">
						<li>
							<a href="./home.php?token=<?php echo $tokenBrand; ?>">
								<i class="material-icons">add_circle_outline</i>
								<p>Brand Entry</p>
							</a>

						</li>
						<li>
							<a href="./home.php?token=<?php echo $tokenCat; ?>">
								<i class="material-icons">add_circle_outline</i>
								<p>Category Entry</p>
							</a>

						</li>
						<li>
							<a href="./home.php?token=<?php echo $tokenCatR; ?>">
								<i class="material-icons">add_circle_outline</i>
								<p>Category Role Settings</p>
							</a>

						</li>
						<li>
							<a href="./home.php?token=<?php echo $tokenPdt; ?>">
								<i class="material-icons">add_circle_outline</i>
								<p>Product Entry</p>
							</a>

						</li>
					</ul>
				</li>
				<li>
					<a href="./home.php?token=<?php echo $tokenStaff; ?>">
						<i class="material-icons">group_add</i>
						<p>Staff Entry</p>
					</a>

				</li>
				<li>
					<a href="./home.php?token=<?php echo $tokenAssign; ?>">
						<i class="material-icons">assignment_ind</i>
						<p>Product Assign</p>
					</a>

				</li>
				<!-- <li>
					<a href="./icons.html">
						<i class="material-icons">bubble_chart</i>
						<p>Icons</p>
					</a>

				</li>
				<li>
					<a href="./maps.html">
						<i class="material-icons">location_on</i>
						<p>Maps</p>
					</a>

				</li>
				<li>
					<a href="./notifications.html">
						<i class="material-icons text-gray">notifications</i>
						<p>Notifications</p>
					</a>

				</li>
				<li class="active-pro">
					<a href="upgrade.html">
						<i class="material-icons">unarchive</i>
						<p>Upgrade to PRO</p>
					</a>

				</li> -->


			</ul>
			</div>
		</div>

	<div class="sidebar-background" style="background-image: url(../assets/img/sidebar-1.jpg) "></div>
	</div>

	</html>