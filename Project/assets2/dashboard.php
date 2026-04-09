<?php
if(!isset($_SESSION['login_user'])){
    header('Location:../invlogin');
} else{


	require_once( '../Constants/constants.php' );


	$constants = new constants();
	$constants->setTitle( "Dashboard" );

?>

<!doctype html>
<html lang="en">
<style type="text/css">
	.table-header{
		margin-top: -2%;
	}
</style>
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
	<link rel="stylesheet" href="http://github.hubspot.com/odometer/themes/odometer-theme-car.css" />
	<script src="http://github.hubspot.com/odometer/odometer.js"></script>
</head>
<input type="hidden" name="logintoken" id="logintoken" value="<?php echo $_SESSION['login_user'] ?>">

<div class="container-fluid">
	<div class="row">
		<div class="col-lg-2 col-md-6 col-sm-6">
			<div class="card card-stats">
				<div class="card-header" data-background-color="purple">
					<i class="fa fa-ticket" aria-hidden="true"></i>
				</div>
				<div class="card-content">
					<p class="category" style="color: #1d1d1d; font-size: 13px"><b>Today's <br>Total Ticket</b></p>
					<h3 class="title" style="font-size: 18px"> <span id="totalTkt"></span> 
                                    </h3>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">remove_red_eye</i>
						<a href="./home.php?token=Q3JlYXRlVGlja2V0">View Details</a>
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-2 col-md-6 col-sm-6">
			<div class="card card-stats">
				<div class="card-header" data-background-color="red">
					<i class="fa fa-ticket" style="color: #f4f4f4" aria-hidden="true"></i>
				</div>
				<div class="card-content">
					<p class="category" style="color: #1d1d1d; font-size: 13px"><b>Today's <br>Open Ticket</b></p>
					<h3 class="title" style="font-size: 18px"> <span id="totalOtkt"></span>
                                    </h3>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">remove_red_eye</i>
						<a href="./home.php?token=Q3JlYXRlVGlja2V0&tag=open">View Details</a>
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-2 col-md-6 col-sm-6">
			<div class="card card-stats">
				<div class="card-header" data-background-color="orange">
					<i class="fa fa-ticket" style="color: #f4f4f4" aria-hidden="true"></i>
				</div>
				<div class="card-content">
					<p class="category" style="color: #1d1d1d; font-size: 13px"><b>Today's <br>Pending Ticket</b></p>
					<h3 class="title" style="font-size: 18px"> <span id="totalPtkt"></span> 
                                    </h3>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">remove_red_eye</i>
						<a href="./home.php?token=Q3JlYXRlVGlja2V0&tag=pending">View Details</a>
					</div>
				</div>
			</div>
		</div>
<!-- 		<div class="col-lg-2 col-md-6 col-sm-6">
			<div class="card card-stats">
				<div class="card-header" data-background-color="green">
					<i class="fa fa-ticket" style="color: #f4f4f4" aria-hidden="true"></i>
				</div>
				<div class="card-content">
					<p class="category" style="color: #1d1d1d; font-size: 13px"><b>Forward Ticket</b></p>
					<h3 class="title" style="font-size: 18px">  <span id="totalFtkt"></span> 
                                    </h3>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">remove_red_eye</i>
						<a href="#pablo">View Details</a>
					</div>
				</div>
			</div>
		</div> -->
		<div class="col-lg-2 col-md-6 col-sm-6">
			<div class="card card-stats">
				<div class="card-header" data-background-color="green">
					<i class="fa fa-ticket" style="color: #f4f4f4" aria-hidden="true"></i>
				</div>
				<div class="card-content">
					<p class="category" style="color: #1d1d1d; font-size: 13px"><b>Today's <br>Solved Ticket</b></p>
					<h3 class="title" style="font-size: 18px">  <span id="totalStkt"></span> 
                                    </h3>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">remove_red_eye</i>
						<a href="./home.php?token=Q3JlYXRlVGlja2V0&tag=solved">View Details</a>
					</div>
				</div>
			</div>
		</div>
<!-- 		<div class="col-lg-2 col-md-6 col-sm-6">
			<div class="card card-stats">
				<div class="card-header" data-background-color="green">
					<i class="fa fa-archive" aria-hidden="true"></i>
				</div>
				<div class="card-content">
					<p class="category" style="color: #1d1d1d; font-size: 13px"><b>Total MIS Product</b></p>
					<h3 class="title" style="font-size: 18px"><span id="totalMISitem"></span>  
                                    </h3>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">remove_red_eye</i>
						<a href="#pablo">View Details</a>
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-2 col-md-6 col-sm-6">
			<div class="card card-stats">
				<div class="card-header" data-background-color="orange">
					<i class="fa fa-archive" aria-hidden="true"></i>
				</div>
				<div class="card-content">
					<p class="category" style="color: #1d1d1d; font-size: 13px"><b>Assign Products</b></p>
					<h3 class="title" style="font-size: 18px"><span id="totalAsgnitem"></span>  
                                    </h3>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">remove_red_eye</i>
						<a href="#pablo">View Details</a>
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-2 col-md-6 col-sm-6">
			<div class="card card-stats">
				<div class="card-header" data-background-color="red">
					<i class="fa fa-archive" aria-hidden="true"></i>
				</div>
				<div class="card-content">
					<p class="category" style="color: #1d1d1d; font-size: 13px"><b>Stored Products</b></p>
					<h3 class="title" style="font-size: 18px"><span id="totalStoreitem"></span>  
                                    </h3>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">remove_red_eye</i>
						<a href="#pablo">View Details</a>
					</div>
				</div>
			</div>
		</div> -->
		<!-- <div class="col-lg-2 col-md-6 col-sm-6">
			<div class="card card-stats">
				<div class="card-header" data-background-color="red">
					<i class="material-icons">info_outline</i>
				</div>
				<div class="card-content">
					<p class="category">Fixed Issues</p>
					<h3 class="title">75</h3>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">local_offer</i> Tracked from Github
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-2 col-md-6 col-sm-6">
			<div class="card card-stats">
				<div class="card-header" data-background-color="blue">
					<i class="fa fa-twitter"></i>
				</div>
				<div class="card-content">
					<p class="category">Followers</p>
					<h3 class="title">+245</h3>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">update</i> Just Updated
					</div>
				</div>
			</div>
		</div> -->
		<div class="col-lg-4 col-md-12">
			<div class="card" >
				<div class="card-header" style="height: 25px;" data-background-color="green">
					<h4 class="title" style="margin-top: -2%; font-size: 14px"><b>Current Ticket Log</b></h4>
					<!-- <p class="category">New employees on 15th September, 2016</p> -->
				</div>
				<div class="card-content table-responsive" style="height: 130px">
					<table class="table table-hover" style="height: 110px; overflow: auto;">
						<tbody id="tktStatus2" >
							<!-- <tr>
								<td>21</td>			
							</tr>
							<tr>
								<td>21</td>
							</tr> -->

						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-lg-4 col-md-12">
			<div class="card">
				<div class="card-header" style="height: 42px" data-background-color="red">
					<h4 class="title" style="margin-top: -1.5%"><img src="../assets/img/leaderboard.png" style="height: 6%; width: 5%; color: #fff; background-color: #fff; padding: 2px" /> 
						<b>Leaderboard (Ticket)</b></h4>
					<!-- <p class="category">New employees on 15th September, 2016</p> -->
				</div>
				<div class="card-content table-responsive" style="height: 400px; overflow: auto;" >
					<table class="table table-hover table-striped table-bordered" id="ticketStatusTable">
						<thead class="text-warning">
							<tr>
								<th style="text-align: center; font-size: 15px"><b>Staff</b></th>
								<th style="text-align: left; font-size: 15px"><b>Solved</b></th>
								<th style="text-align: left; font-size: 15px"><b>Pending</b></th>
							</tr>
						</thead>
						<tbody id="tktStatus">
							
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="card">
				<div class="card-header card-chart" data-background-color="green">
					<div class="ct-chart" id="dailySalesChart">
						<svg xmlns:ct="http://gionkunz.github.com/chartist-js/ct" width="100%" height="100%" class="ct-chart-line" style="width: 100%; height: 100%;">
							<g class="ct-grids">
								<line x1="40" x2="40" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="80.42857142857143" x2="80.42857142857143" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="120.85714285714286" x2="120.85714285714286" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="161.28571428571428" x2="161.28571428571428" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="201.71428571428572" x2="201.71428571428572" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="242.14285714285717" x2="242.14285714285717" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="282.57142857142856" x2="282.57142857142856" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line y1="120" y2="120" x1="40" x2="323" class="ct-grid ct-vertical"></line>
								<line y1="96" y2="96" x1="40" x2="323" class="ct-grid ct-vertical"></line>
								<line y1="72" y2="72" x1="40" x2="323" class="ct-grid ct-vertical"></line>
								<line y1="48" y2="48" x1="40" x2="323" class="ct-grid ct-vertical"></line>
								<line y1="24" y2="24" x1="40" x2="323" class="ct-grid ct-vertical"></line>
								<line y1="0" y2="0" x1="40" x2="323" class="ct-grid ct-vertical"></line>
							</g>
							<g>
								<g class="ct-series ct-series-a">
									<path d="M 40 91.2 C 80.429 79.2 80.429 79.2 80.429 79.2 C 120.857 103.2 120.857 103.2 120.857 103.2 C 161.286 79.2 161.286 79.2 161.286 79.2 C 201.714 64.8 201.714 64.8 201.714 64.8 C 242.143 76.8 242.143 76.8 242.143 76.8 C 282.571 28.8 282.571 28.8 282.571 28.8" class="ct-line"></path>
									<line x1="40" y1="91.2" x2="40.01" y2="91.2" class="ct-point" value="12" opacity="1"></line>
									<line x1="80.42857142857143" y1="79.2" x2="80.43857142857144" y2="79.2" class="ct-point" value="17" opacity="1"></line>
									<line x1="120.85714285714286" y1="103.2" x2="120.86714285714287" y2="103.2" class="ct-point" value="7" opacity="1"></line>
									<line x1="161.28571428571428" y1="79.2" x2="161.29571428571427" y2="79.2" class="ct-point" value="17" opacity="1"></line>
									<line x1="201.71428571428572" y1="64.8" x2="201.7242857142857" y2="64.8" class="ct-point" value="23" opacity="1"></line>
									<line x1="242.14285714285717" y1="76.8" x2="242.15285714285716" y2="76.8" class="ct-point" value="18" opacity="1"></line>
									<line x1="282.57142857142856" y1="28.799999999999997" x2="282.58142857142855" y2="28.799999999999997" class="ct-point" value="38" opacity="1"></line>
								</g>
							</g>
							<g class="ct-labels">
								<foreignObject style="overflow: visible;" x="40" y="125" width="40.42857142857143" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 40px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">M</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="80.42857142857143" y="125" width="40.42857142857143" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 40px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">T</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="120.85714285714286" y="125" width="40.42857142857143" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 40px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">W</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="161.28571428571428" y="125" width="40.42857142857143" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 40px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">T</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="201.71428571428572" y="125" width="40.428571428571445" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 40px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">F</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="242.14285714285717" y="125" width="40.428571428571416" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 40px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">S</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="282.57142857142856" y="125" width="40.428571428571416" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 40px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">S</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="96" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">0</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="72" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">10</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="48" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">20</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="24" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">30</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="0" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">40</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="-30" x="0" height="30" width="30"><span class="ct-label ct-vertical ct-start" style="height: 30px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">50</span>
								</foreignObject>
							</g>
						</svg>
					</div>
				</div>
				<div class="card-content">
					<h4 class="title">Daily Target</h4>
					<p class="category">
						<span class="text-success"><i class="fa fa-long-arrow-up"></i> 55% </span> reach on your targer.</p>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">access_time</i> updated 4 minutes ago
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-4" style="display: none">
			<div class="card">
				<div class="card-header card-chart" data-background-color="orange">
					<div class="ct-chart" id="emailsSubscriptionChart">
						<svg xmlns:ct="http://gionkunz.github.com/chartist-js/ct" width="100%" height="100%" class="ct-chart-bar" style="width: 100%; height: 100%;">
							<g class="ct-grids">
								<line y1="120" y2="120" x1="40" x2="318" class="ct-grid ct-vertical"></line>
								<line y1="96" y2="96" x1="40" x2="318" class="ct-grid ct-vertical"></line>
								<line y1="72" y2="72" x1="40" x2="318" class="ct-grid ct-vertical"></line>
								<line y1="48" y2="48" x1="40" x2="318" class="ct-grid ct-vertical"></line>
								<line y1="24" y2="24" x1="40" x2="318" class="ct-grid ct-vertical"></line>
								<line y1="0" y2="0" x1="40" x2="318" class="ct-grid ct-vertical"></line>
							</g>
							<g>
								<g class="ct-series ct-series-a">
									<line x1="51.583333333333336" x2="51.583333333333336" y1="120" y2="54.959999999999994" class="ct-bar" value="542" opacity="1"></line>
									<line x1="74.75" x2="74.75" y1="120" y2="66.84" class="ct-bar" value="443" opacity="1"></line>
									<line x1="97.91666666666667" x2="97.91666666666667" y1="120" y2="81.6" class="ct-bar" value="320" opacity="1"></line>
									<line x1="121.08333333333333" x2="121.08333333333333" y1="120" y2="26.400000000000006" class="ct-bar" value="780" opacity="1"></line>
									<line x1="144.25000000000003" x2="144.25000000000003" y1="120" y2="53.64" class="ct-bar" value="553" opacity="1"></line>
									<line x1="167.41666666666669" x2="167.41666666666669" y1="120" y2="65.64" class="ct-bar" value="453" opacity="1"></line>
									<line x1="190.58333333333334" x2="190.58333333333334" y1="120" y2="80.88" class="ct-bar" value="326" opacity="1"></line>
									<line x1="213.75000000000003" x2="213.75000000000003" y1="120" y2="67.92" class="ct-bar" value="434" opacity="1"></line>
									<line x1="236.91666666666669" x2="236.91666666666669" y1="120" y2="51.84" class="ct-bar" value="568" opacity="1"></line>
									<line x1="260.0833333333333" x2="260.0833333333333" y1="120" y2="46.8" class="ct-bar" value="610" opacity="1"></line>
									<line x1="283.25" x2="283.25" y1="120" y2="29.28" class="ct-bar" value="756" opacity="1"></line>
									<line x1="306.4166666666667" x2="306.4166666666667" y1="120" y2="12.599999999999994" class="ct-bar" value="895" opacity="1"></line>
								</g>
							</g>
							<g class="ct-labels">
								<foreignObject style="overflow: visible;" x="40" y="125" width="23.166666666666668" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 23px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Jan</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="63.16666666666667" y="125" width="23.166666666666668" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 23px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Feb</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="86.33333333333334" y="125" width="23.166666666666664" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 23px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Mar</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="109.5" y="125" width="23.16666666666667" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 23px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Apr</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="132.66666666666669" y="125" width="23.16666666666667" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 23px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Mai</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="155.83333333333334" y="125" width="23.166666666666657" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 23px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Jun</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="179" y="125" width="23.166666666666686" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 23px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Jul</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="202.16666666666669" y="125" width="23.166666666666657" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 23px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Aug</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="225.33333333333334" y="125" width="23.166666666666657" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 23px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Sep</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="248.5" y="125" width="23.166666666666686" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 23px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Oct</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="271.6666666666667" y="125" width="23.166666666666657" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 23px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Nov</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="294.83333333333337" y="125" width="30" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 30px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">Dec</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="96" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">0</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="72" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">200</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="48" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">400</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="24" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">600</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="0" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">800</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="-30" x="0" height="30" width="30"><span class="ct-label ct-vertical ct-start" style="height: 30px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">1000</span>
								</foreignObject>
							</g>
						</svg>
					</div>
				</div>
				<div class="card-content" >
					<h4 class="title">Email Subscriptions</h4>
					<p class="category">Last Campaign Performance</p>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">access_time</i> campaign sent 2 days ago
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="card">
				<div class="card-header card-chart" data-background-color="red">
					<div class="ct-chart" id="completedTasksChart">
						<svg xmlns:ct="http://gionkunz.github.com/chartist-js/ct" width="100%" height="100%" class="ct-chart-line" style="width: 100%; height: 100%;">
							<g class="ct-grids">
								<line x1="40" x2="40" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="75.375" x2="75.375" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="110.75" x2="110.75" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="146.125" x2="146.125" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="181.5" x2="181.5" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="216.875" x2="216.875" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="252.25" x2="252.25" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line x1="287.625" x2="287.625" y1="0" y2="120" class="ct-grid ct-horizontal"></line>
								<line y1="120" y2="120" x1="40" x2="323" class="ct-grid ct-vertical"></line>
								<line y1="96" y2="96" x1="40" x2="323" class="ct-grid ct-vertical"></line>
								<line y1="72" y2="72" x1="40" x2="323" class="ct-grid ct-vertical"></line>
								<line y1="48" y2="48" x1="40" x2="323" class="ct-grid ct-vertical"></line>
								<line y1="24" y2="24" x1="40" x2="323" class="ct-grid ct-vertical"></line>
								<line y1="0" y2="0" x1="40" x2="323" class="ct-grid ct-vertical"></line>
							</g>
							<g>
								<g class="ct-series ct-series-a">
									<path d="M 40 92.4 C 75.375 30 75.375 30 75.375 30 C 110.75 66 110.75 66 110.75 66 C 146.125 84 146.125 84 146.125 84 C 181.5 86.4 181.5 86.4 181.5 86.4 C 216.875 91.2 216.875 91.2 216.875 91.2 C 252.25 96 252.25 96 252.25 96 C 287.625 97.2 287.625 97.2 287.625 97.2" class="ct-line"></path>
									<line x1="40" y1="92.4" x2="40.01" y2="92.4" class="ct-point" value="230" opacity="1"></line>
									<line x1="75.375" y1="30" x2="75.385" y2="30" class="ct-point" value="750" opacity="1"></line>
									<line x1="110.75" y1="66" x2="110.76" y2="66" class="ct-point" value="450" opacity="1"></line>
									<line x1="146.125" y1="84" x2="146.135" y2="84" class="ct-point" value="300" opacity="1"></line>
									<line x1="181.5" y1="86.4" x2="181.51" y2="86.4" class="ct-point" value="280" opacity="1"></line>
									<line x1="216.875" y1="91.2" x2="216.885" y2="91.2" class="ct-point" value="240" opacity="1"></line>
									<line x1="252.25" y1="96" x2="252.26" y2="96" class="ct-point" value="200" opacity="1"></line>
									<line x1="287.625" y1="97.2" x2="287.635" y2="97.2" class="ct-point" value="190" opacity="1"></line>
								</g>
							</g>
							<g class="ct-labels">
								<foreignObject style="overflow: visible;" x="40" y="125" width="35.375" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 35px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">12am</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="75.375" y="125" width="35.375" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 35px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">3pm</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="110.75" y="125" width="35.375" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 35px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">6pm</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="146.125" y="125" width="35.375" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 35px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">9pm</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="181.5" y="125" width="35.375" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 35px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">12pm</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="216.875" y="125" width="35.375" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 35px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">3am</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="252.25" y="125" width="35.375" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 35px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">6am</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" x="287.625" y="125" width="35.375" height="20"><span class="ct-label ct-horizontal ct-end" style="width: 35px; height: 20px" xmlns="http://www.w3.org/1999/xhtml">9am</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="96" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">0</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="72" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">200</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="48" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">400</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="24" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">600</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="0" x="0" height="24" width="30"><span class="ct-label ct-vertical ct-start" style="height: 24px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">800</span>
								</foreignObject>
								<foreignObject style="overflow: visible;" y="-30" x="0" height="30" width="30"><span class="ct-label ct-vertical ct-start" style="height: 30px; width: 30px" xmlns="http://www.w3.org/1999/xhtml">1000</span>
								</foreignObject>
							</g>
						</svg>
					</div>
				</div>
				<div class="card-content">
					<h4 class="title">Performance</h4>
					<p class="category">Last Campaign Performance</p>
				</div>
				<div class="card-footer">
					<div class="stats">
						<i class="material-icons">access_time</i> campaign sent 2 days ago
					</div>
				</div>
			</div>
		</div>
		
	</div>
	<div class="row">
		<div class="col-lg-6 col-md-12" style="display: none">
			<div class="card card-nav-tabs">
				<div class="card-header" data-background-color="purple">
					<div class="nav-tabs-navigation">
						<div class="nav-tabs-wrapper">
							<span class="nav-tabs-title">Tasks:</span>
							<ul class="nav nav-tabs" data-tabs="tabs">
								<li class="active">
									<a href="#profile" data-toggle="tab">
                                                        <i class="material-icons">bug_report</i> Bugs
                                                        <div class="ripple-container"></div>
                                                    </a>
								
								</li>
								<li class="">
									<a href="#messages" data-toggle="tab">
                                                        <i class="material-icons">code</i> Website
                                                        <div class="ripple-container"></div>
                                                    </a>
								
								</li>
								<li class="">
									<a href="#settings" data-toggle="tab">
                                                        <i class="material-icons">cloud</i> Server
                                                        <div class="ripple-container"></div>
                                                    </a>
								
								</li>
							</ul>
						</div>
					</div>
				</div>
				<div class="card-content">
					<div class="tab-content">
						<div class="tab-pane active" id="profile">
							<table class="table">
								<tbody>
									<tr>
										<td>
											<div class="checkbox">
												<label>
                                                                    <input type="checkbox" name="optionsCheckboxes" checked=""><span class="checkbox-material"><span class="check"></span></span>
                                                                </label>
											
											</div>
										</td>
										<td>Sign contract for "What are conference organizers afraid of?"</td>
										<td class="td-actions text-right">
											<button type="button" rel="tooltip" title="" class="btn btn-primary btn-simple btn-xs" data-original-title="Edit Task">
                                                                <i class="material-icons">edit</i>
                                                            </button>
										
											<button type="button" rel="tooltip" title="" class="btn btn-danger btn-simple btn-xs" data-original-title="Remove">
                                                                <i class="material-icons">close</i>
                                                            </button>
										
										</td>
									</tr>
									<tr>
										<td>
											<div class="checkbox">
												<label>
                                                                    <input type="checkbox" name="optionsCheckboxes"><span class="checkbox-material"><span class="check"></span></span>
                                                                </label>
											
											</div>
										</td>
										<td>Lines From Great Russian Literature? Or E-mails From My Boss?</td>
										<td class="td-actions text-right">
											<button type="button" rel="tooltip" title="" class="btn btn-primary btn-simple btn-xs" data-original-title="Edit Task">
                                                                <i class="material-icons">edit</i>
                                                            </button>
										
											<button type="button" rel="tooltip" title="" class="btn btn-danger btn-simple btn-xs" data-original-title="Remove">
                                                                <i class="material-icons">close</i>
                                                            </button>
										
										</td>
									</tr>
									<tr>
										<td>
											<div class="checkbox">
												<label>
                                                                    <input type="checkbox" name="optionsCheckboxes"><span class="checkbox-material"><span class="check"></span></span>
                                                                </label>
											
											</div>
										</td>
										<td>Flooded: One year later, assessing what was lost and what was found when a ravaging rain swept through metro Detroit
										</td>
										<td class="td-actions text-right">
											<button type="button" rel="tooltip" title="" class="btn btn-primary btn-simple btn-xs" data-original-title="Edit Task">
                                                                <i class="material-icons">edit</i>
                                                            </button>
										
											<button type="button" rel="tooltip" title="" class="btn btn-danger btn-simple btn-xs" data-original-title="Remove">
                                                                <i class="material-icons">close</i>
                                                            </button>
										
										</td>
									</tr>
									<tr>
										<td>
											<div class="checkbox">
												<label>
                                                                    <input type="checkbox" name="optionsCheckboxes" checked=""><span class="checkbox-material"><span class="check"></span></span>
                                                                </label>
											
											</div>
										</td>
										<td>Create 4 Invisible User Experiences you Never Knew About</td>
										<td class="td-actions text-right">
											<button type="button" rel="tooltip" title="" class="btn btn-primary btn-simple btn-xs" data-original-title="Edit Task">
                                                                <i class="material-icons">edit</i>
                                                            </button>
										
											<button type="button" rel="tooltip" title="" class="btn btn-danger btn-simple btn-xs" data-original-title="Remove">
                                                                <i class="material-icons">close</i>
                                                            </button>
										
										</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="tab-pane" id="messages">
							<table class="table">
								<tbody>
									<tr>
										<td>
											<div class="checkbox">
												<label>
                                                                    <input type="checkbox" name="optionsCheckboxes" checked=""><span class="checkbox-material"><span class="check"></span></span>
                                                                </label>
											
											</div>
										</td>
										<td>Flooded: One year later, assessing what was lost and what was found when a ravaging rain swept through metro Detroit
										</td>
										<td class="td-actions text-right">
											<button type="button" rel="tooltip" title="" class="btn btn-primary btn-simple btn-xs" data-original-title="Edit Task">
                                                                <i class="material-icons">edit</i>
                                                            </button>
										
											<button type="button" rel="tooltip" title="" class="btn btn-danger btn-simple btn-xs" data-original-title="Remove">
                                                                <i class="material-icons">close</i>
                                                            </button>
										
										</td>
									</tr>
									<tr>
										<td>
											<div class="checkbox">
												<label>
                                                                    <input type="checkbox" name="optionsCheckboxes"><span class="checkbox-material"><span class="check"></span></span>
                                                                </label>
											
											</div>
										</td>
										<td>Sign contract for "What are conference organizers afraid of?"</td>
										<td class="td-actions text-right">
											<button type="button" rel="tooltip" title="" class="btn btn-primary btn-simple btn-xs" data-original-title="Edit Task">
                                                                <i class="material-icons">edit</i>
                                                            </button>
										
											<button type="button" rel="tooltip" title="" class="btn btn-danger btn-simple btn-xs" data-original-title="Remove">
                                                                <i class="material-icons">close</i>
                                                            </button>
										
										</td>
									</tr>
								</tbody>
							</table>
						</div>
						<div class="tab-pane" id="settings">
							<table class="table">
								<tbody>
									<tr>
										<td>
											<div class="checkbox">
												<label>
                                                                    <input type="checkbox" name="optionsCheckboxes"><span class="checkbox-material"><span class="check"></span></span>
                                                                </label>
											
											</div>
										</td>
										<td>Lines From Great Russian Literature? Or E-mails From My Boss?</td>
										<td class="td-actions text-right">
											<button type="button" rel="tooltip" title="" class="btn btn-primary btn-simple btn-xs" data-original-title="Edit Task">
                                                                <i class="material-icons">edit</i>
                                                            </button>
										
											<button type="button" rel="tooltip" title="" class="btn btn-danger btn-simple btn-xs" data-original-title="Remove">
                                                                <i class="material-icons">close</i>
                                                            </button>
										
										</td>
									</tr>
									<tr>
										<td>
											<div class="checkbox">
												<label>
                                                                    <input type="checkbox" name="optionsCheckboxes" checked=""><span class="checkbox-material"><span class="check"></span></span>
                                                                </label>
											
											</div>
										</td>
										<td>Flooded: One year later, assessing what was lost and what was found when a ravaging rain swept through metro Detroit
										</td>
										<td class="td-actions text-right">
											<button type="button" rel="tooltip" title="" class="btn btn-primary btn-simple btn-xs" data-original-title="Edit Task">
                                                                <i class="material-icons">edit</i>
                                                            </button>
										
											<button type="button" rel="tooltip" title="" class="btn btn-danger btn-simple btn-xs" data-original-title="Remove">
                                                                <i class="material-icons">close</i>
                                                            </button>
										
										</td>
									</tr>
									<tr>
										<td>
											<div class="checkbox">
												<label>
                                                                    <input type="checkbox" name="optionsCheckboxes"><span class="checkbox-material"><span class="check"></span></span>
                                                                </label>
											
											</div>
										</td>
										<td>Sign contract for "What are conference organizers afraid of?"</td>
										<td class="td-actions text-right">
											<button type="button" rel="tooltip" title="" class="btn btn-primary btn-simple btn-xs" data-original-title="Edit Task">
                                                                <i class="material-icons">edit</i>
                                                            </button>
										
											<button type="button" rel="tooltip" title="" class="btn btn-danger btn-simple btn-xs" data-original-title="Remove">
                                                                <i class="material-icons">close</i>
                                                            </button>
										
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
		
	</div>
</div>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>

<script type="text/javascript">
	$(document).ready( function () {
        $('#ticketStatusTable').bdt({
            
            showEntriesPerPageField: 1,
			showSearchForm: 1
			
        });

    });
	
	$(window).load(function() {
		var userID = $("#logintoken").val().trim();
		var userType = $("#usertype2tkt").val().trim()
		// alert(userID);
        loadAllTicket(userID);
	    loadOpenTicket(userID);
	    loadSolveTicket(userID);
	    loadPendingTicket(userID);
	    // loadForwardTicket(userID);
	    // loadPDT();
	    // loadStorePDT();
	    // loadAssignPDT();


	 //    if(userType == 'Admin' || userType == 'Developer' )
		// {
			loadTktStaus();
		// }
        $("#hidnidname").css("display", "none");

	});

	function loadAllTicket(user){

		var queryString = 'token=allTicketData&user='+user;
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           console.log(response);
	           if($("#totalTkt").text().trim() != response.trim())
	           	$("#totalTkt").text(response.trim());
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}

	function loadOpenTicket(user){

		var queryString = 'token=countOpndata&user='+user;
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           console.log(response);
	           $("#totalOtkt").text(response.trim());
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}
	function loadPendingTicket(user){

		var queryString = 'token=countPendingData&user='+user;
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           console.log(response);
	           $("#totalPtkt").text(response.trim());
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}

	function loadForwardTicket(user){

		var queryString = 'token=countForwardData&user='+user;
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           console.log(response);
	           $("#totalFtkt").text(response.trim());
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}

	function loadSolveTicket(user){

		var queryString = 'token=countSolvedata&user='+user;
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           console.log(response);
	           $("#totalStkt").text(response.trim());
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}

	function loadPDT(){

		var queryString = 'token=countProduct';
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           console.log(response);
	           $("#totalMISitem").text(response.trim());
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}

	function loadAssignPDT(){

		var queryString = 'token=countAProduct';
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           console.log(response);
	           $("#totalAsgnitem").text(response.trim());
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}

	function loadStorePDT(){

		var queryString = 'token=countNProduct';
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           console.log(response);
	           $("#totalStoreitem").text(response.trim());
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}

	function loadTktStaus(){

		var queryString = 'token=viewTktStatus';
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           console.log(response);
	           $("#tktStatus").html(response);
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}


	$(document).ready( function () {


		

    	
    	setInterval(function(){
     
        	// $('#totalTkt').text('');
        	// $('#totalOtkt').text('');
        	// $('#totalPtkt').text('');
        	// $('#totalStkt').text('');
        	// $('#totalFtkt').text('');
	        // $("#totalMISitem").text('');
	        // $("#totalStoreitem").text('');
	        // $("#totalAsgnitem").text('');


        	var userID = $("#logintoken").val().trim();

	        loadAllTicket(userID);
	        loadOpenTicket(userID);
	        loadPendingTicket(userID);
	        loadSolveTicket(userID);
	        // loadForwardTicket(userID);
	     	// loadPDT();
	     	// loadStorePDT();
	     	// loadAssignPDT();
	     	if(userType == 'Admin' || userType == 'Developer' )
			{
				loadTktStaus();
			}

	    }, Math.floor(Math.random() * ((10000-4000)+1) + 4000));

    });






</script>
</html>
<?php
	}
?>
