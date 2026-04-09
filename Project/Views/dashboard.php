
<?php
if(!isset($_SESSION['login_user'])){
    header('Location:../invlogin');
} else{

	date_default_timezone_set("Asia/Dhaka");

	require_once( '../Constants/constants.php' );
    require_once '../Controllers/Database/db_connect.php';

    $db = new DB_Connect();


	$constants = new constants();
	$constants->setTitle( "Dashboard" );


	$admin_id = $_SESSION['login_user'];
    $admin_id = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$admin_id);

	$type = "";

	$getUser = mysqli_query($db->connect(), "SELECT `name` as fullname, `type`  FROM `inv_r_admin` WHERE `staff_id` = '$admin_id' ");
    // echo "SELECT `fullname` FROM `inv_staff_info` WHERE `id` = '$adminid' ";
    if($getUser){
        
        if($fetch = mysqli_fetch_assoc($getUser)){
            // echo "1";
            $username = $fetch['fullname'];
            $type = $fetch['type'];

        }
        
    }

	$getActiveDept = mysqli_query($db->connect(), "SELECT t1.`id`,t1.`dept` FROM `inv_os_dept` t1 
													INNER JOIN `tkt_prb_topic` t2 ON t2.`prblmtype` = t1.`id`
													WHERE t1.`status` = '1'  GROUP BY `id` ");


	// if($type == "Admin" || $type == "Developer"){
	// 	$tkt_statusChart = mysqli_query($db->connect(), "SELECT DISTINCT(DATE(t1.`updatedat`)) as tktDate,DAYNAME(t1.`updatedat`) as dayName,
	// 													(SELECT count(t2.`id`) FROM tkt_create t2 
	// 														INNER JOIN `inv_staff_info` t3 ON t3.`id` = '$admin_id'
	// 														WHERE t2.`status` = 'C' AND t3.`dept` = t2.`prblmtype`
	// 														AND  DATE(t2.`updatedat`) = tktDate GROUP BY tktDate) AS 'solved',

	// 													(SELECT count(t2.`id`) FROM tkt_create t2 
	// 														INNER JOIN `inv_staff_info` t3 ON t3.`id` = '$admin_id'
	// 														WHERE t2.`status` NOT IN ('C') AND t3.`dept` = t2.`prblmtype`
	// 														AND  DATE(t2.`updatedat`) = tktDate GROUP BY tktDate) AS 'pending'
														    
	// 													FROM tkt_create t1
	// 													WHERE t1.`updatedat` BETWEEN CURRENT_TIMESTAMP - INTERVAL '7' DAY
	// 														AND CURDATE()
	// 													ORDER BY tktdate ASC");

	// }

	// else{
	// 	$tkt_statusChart = mysqli_query($db->connect(), "SELECT DISTINCT(DATE(t1.`updatedat`)) as tktDate,DAYNAME(t1.`updatedat`) as dayName,
	// 													(SELECT count(`id`) FROM tkt_create t2 
	// 														WHERE status = 'C' AND t2.`assignto` = '$admin_id'
	// 														AND  DATE(t2.`updatedat`) = tktDate GROUP BY tktDate) AS 'solved',

	// 													(SELECT count(`id`) FROM tkt_create t2 
	// 														WHERE status NOT IN ('C') AND t2.`assignto` = '$admin_id'
	// 														AND  DATE(t2.`updatedat`) = tktDate GROUP BY tktDate) AS 'pending'
														    
	// 													FROM tkt_create t1
	// 													WHERE t1.`updatedat` BETWEEN CURRENT_TIMESTAMP - INTERVAL '7' DAY
	// 														AND CURDATE()
	// 													AND t1.`assignto` = '$admin_id'
	// 													ORDER BY tktdate ASC");

	// }

 //  //// Ticket Status Chart 

 //    $chartTkt = array();

 //   	// $tkt_statusChart = mysqli_query($db->connect(), "SELECT DISTINCT(DATE(t1.`updatedat`)) as tktDate,DAYNAME(t1.`updatedat`) as dayName,
	// 			// 											(SELECT count(`id`) FROM tkt_create t2 
	// 			// 												WHERE status = 'C'
	// 			// 												AND  DATE(t2.`updatedat`) = tktDate GROUP BY tktDate) AS 'solved',

	// 			// 											(SELECT count(`id`) FROM tkt_create t2 
	// 			// 												WHERE status NOT IN ('C')
	// 			// 												AND  DATE(t2.`updatedat`) = tktDate GROUP BY tktDate) AS 'pending'
															    
	// 			// 											FROM tkt_create t1
	// 			// 											WHERE t1.`updatedat` >= curdate() - INTERVAL DAYOFWEEK(curdate())+6 DAY
	// 			// 											AND t1.`updatedat` < curdate() - INTERVAL DAYOFWEEK(curdate())-1 DAY 
	// 			// 											ORDER BY tktdate ASC");
    
 //   	$countTSolveTkt = 0;
 //   	$countTPendingTkt = 0;

	// if($tkt_statusChart != false){
	// 	if(mysqli_num_rows($tkt_statusChart)>0)
	// 	{
	// 		$value = array();
	// 		while($fetch_chart_tkt = mysqli_fetch_array($tkt_statusChart,MYSQLI_ASSOC)){
	// 			if ($fetch_chart_tkt['solved'] == "") {
	// 				$fetch_chart_tkt['solved'] = 0;
	// 			}
	// 			if ($fetch_chart_tkt['pending'] == "") {
	// 				$fetch_chart_tkt['pending'] = 0;
	// 			}
	// 			$value['day'] = substr($fetch_chart_tkt['dayName'], 0, 3);
	// 			$value['solved'] = $fetch_chart_tkt['solved'];
	// 			$value['pending'] = $fetch_chart_tkt['pending'];
	// 			$countTSolveTkt = $countTSolveTkt + $fetch_chart_tkt['solved'];
	// 			$countTPendingTkt = $countTPendingTkt + $fetch_chart_tkt['pending'];

	// 			array_push($chartTkt, $value);
	// 			// $chartTkt = json_encode($value);
	// 		}
	// 	}
	// }
	// $chartTkt = json_encode($chartTkt);
	

?>


<style type="text/css">
	.table-header{
		margin-top: -2%;
	}
	.scrollbartktlog
	{
		/*float: left;*/
		/*height: 300px;
		width: 65px;*/
		/*background: #F5F5F5;*/
		overflow-y: scroll;
	}

	.force-overflow
	{
		min-height: 450px;
	}
	/*
	 *  STYLE 3
	 */

	#tktlog::-webkit-scrollbartktlog-track
	{
		-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
		background-color: #f4f4f4;
	}

	#tktlog::-webkit-scrollbartktlog
	{
		width: 4px;
		background-color: #f4f4f4;
	}

	#tktlog::-webkit-scrollbartktlog-thumb
	{
		background-color: #909090;
	}

	#tktLeaderBoard::-webkit-scrollbartktlog-track
	{
		-webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
		background-color: #f4f4f4;
	}

	#tktLeaderBoard::-webkit-scrollbartktlog
	{
		width: 4px;
		background-color: #f4f4f4;
	}

	#tktLeaderBoard::-webkit-scrollbartktlog-thumb
	{
		background-color: #909090;
	}


	.tablestyle {
	    font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
	    border-collapse: collapse;
	    width: 100%;
	}

	.tablestyle td, .tablestyle th {
	    border: 1px solid #ddd;
	    padding: 8px;
	}

	.tablestyle tr:nth-child(even){background-color: #f2f2f2;}

	.tablestyle tr:hover {background-color: #ddd;}

	.tablestyle th {
	    padding-top: 12px;
	    padding-bottom: 12px;
	    text-align: left;
	    background-color: #4CAF50;
	    color: white;
	}
</style>



	 <link rel="stylesheet" href="../assets/morris/morris.css">
	 <script src="../assets/morris/raphael-min.js"></script>
	 <script src="../assets/morris/morris.min.js"></script>
    <!-- </head> -->
    <input type="hidden" name="logintoken" id="logintoken" value="<?php echo $_SESSION['login_user'] ?>">
    <input type="hidden" id="usertypeToken" name="usertypeToken" value="<?php echo $type; ?> ">

    <div class="container-fluid">

        <div class="row">
            <center>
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
            <div class="col-lg-3 col-md-6 col-sm-6" >
                <div class="card card-stats">
                    <div class="card-header" data-background-color="purple" style="margin-left: 3%;  height: 80px; width: 50px">
                        <i class="fa fa-ticket" style="color: #fff; margin-left: -90% " aria-hidden="true"></i>
                    </div>
                    <div class="card-content">
                        <p class="category" style="color: #1d1d1d; font-size: 18px">Today's Total</p>
                        <h3 class="title" style="font-size: 25px; font-weight: bold;"> <span id="totalTkt"></span>
                                        </h3>
                    </div>
                    <div class="card-footer">
                        <div class="stats">
                            <!-- <i class="material-icons">remove_red_eye</i> -->
                            <i class="fa fa-eye"></i>
                            <a href="./home.php?token=Q3JlYXRlVGlja2V0">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6" >
                <div class="card card-stats">
                    <div class="card-header" data-background-color="red" style=" margin-left: 3%;  height: 80px; width: 50px">
                        <i class="fa fa-ticket" style="color: #fff; margin-left: -90% " aria-hidden="true"></i>
                    </div>
                    <div class="card-content">
                        <p class="category" style="color: #1d1d1d; font-size: 18px">Today's Open</p>
                        <h3 class="title" style="font-size: 25px; font-weight: bold;"> <span id="totalOtkt"></span>
                                        </h3>
                    </div>
                    <div class="card-footer">
                        <div class="stats">
                            <i class="fa fa-eye"></i>
                            <a href="./home.php?token=Q3JlYXRlVGlja2V0&tag=open">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6" >
                <div class="card card-stats">
                    <div class="card-header" data-background-color="orange" style=" margin-left: 3%; height: 80px; width: 50px">
                        <i class="fa fa-ticket" style="color: #fff; margin-left: -90% " aria-hidden="true"></i>
                    </div>
                    <div class="card-content">
                        <p class="category" style="color: #1d1d1d; font-size: 18px">Today's Pending</p>
                        <h3 class="title" style="font-size: 25px; font-weight: bold;"> <span id="totalPtkt"></span>
                                        </h3>
                    </div>
                    <div class="card-footer">
                        <div class="stats">
                            <i class="fa fa-eye"></i>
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
            <div class="col-lg-3 col-md-6 col-sm-6"  >
                <div class="card card-stats">
                    <div class="card-header" data-background-color="green" style="margin-left: 3%;   height: 80px; width: 50px">
                        <i class="fa fa-ticket" style="color: #fff; margin-left: -90% " aria-hidden="true"></i>
                    </div>
                    <div class="card-content">
                        <p class="category" style="color: #1d1d1d; font-size: 18px">Today's Solved</p>
                        <h3 class="title" style="font-size: 25px; font-weight: bold;">  <span id="totalStkt"></span>
                                        </h3>
                    </div>
                    <div class="card-footer">
                        <div class="stats">
                            <i class="fa fa-eye"></i>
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
            <div class="col-lg-4 col-md-12" style="display: none;">

                <div class="card" >
                    <div class="card-header" style="height: 25px;background-color: #fff">
                        <h4 class="title" style="margin-top: -1em; color: #000; font-size: 14px"><img src="../assets/img/activity.png" style="width: 2em;  padding: 2px" /> <b> Current Ticket Activity</b></h4>
                        <!-- <p class="category">New employees on 15th September, 2016</p> -->
                    </div>
                    <div class="card-content table-responsive scrollbartktlog" id="tktLog" style="height: 130px; margin-left: -4%; width: 109%;  overflow: auto;">
                        <div class="force-overflow">
                            <table class="table table-hover table-bordered tablestyle" style="height: 110px; width:100%; margin-top:-2%; font-size:12px; overflow: auto;">
                                <thead style="color:#000; width:100%; background-color: #92DE8D">
                                    <th style="width:25%;"><b>ID</b></th>
                                    <th style="width:20%;"><b>Action</b></th>
                                    <th style="width:40%;"><b>Action By</b></th>
                                    <th style=""><b>Time</b></th>
                                </thed>

                                <tbody id="tktLogdata">

                                </tbody>
                            </table>

                    </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">




            <?php
                if($type == "Admin" || $type == "Developer"){
            ?>
            <div class="col-md-6" style="display: inline">
                <div class="card">

                    <div class="card-header" style="height: 42px; background-color: #fff;">
                        <h4 class="title" style="margin-top: -.5em; color: #000"><img src="../assets/img/perform.png" style="width: 2em; padding: 2px" /> <b> Performance</b></h4>

                    </div>

                    <div id="pointTable" style="height: 400px;  overflow: auto; ">
                        <table id="pointTableeeee" class="table table-bordered table-fixed tablee" style="height: 110px; width:95%; margin-top:2em; margin-left: 1em; font-size:1em; overflow: auto; background: linear-gradient(to bottom, #FBF4EF,  #fff);">

                            <thead style="color:#000; background-color: #92DE8D; cursor: pointer;">
                              <th style="width: 44%"><b>Staff ID</b></th>
                              <th onclick="sortTable(1,'pointTableeeee')" style="width: 14%"><b>Today Point</b></th>
                              <th onclick="sortTable(2,'pointTableeeee')" style="width: 14%"><b>This Month</b></th>
                              <th onclick="sortTable(3,'pointTableeeee')" style="width: 14%"><b>This Year</b></th>
                              <th onclick="sortTable(4,'pointTableeeee')" style="width: 14%"><b>Total</b></th>
                              <!-- <th><b>Filter Result</b></th> -->
                            </thed>
                            <tbody id="pointtableBody">


                            </tbody>

                        </table>


                    </div>

                    <!-- <div class="card-footer">
                        <div class="stats">
                            <i class="fa fa-clock-o"></i> <?php //echo "Updated At: ".date("h:i:s a") ?>
                        </div>
                    </div> -->
                </div>
            </div>

            <div class="col-md-6" >
                <div class="card">

                    <div class="card-header" style="height: 42px; background-color: #fff;">
                        <h4 class="title" style="margin-top: -.7em; color: #000"><img src="../assets/img/box.png" style="width: 2em; padding: 2px" /> <b>Last Week Ticket Stats</b>

                            <span class="pull-right" id="loadingChartDiv" style="margin-top: -.5em"></span>
                        </h4>

                    </div>

                        <div class="card-content" >
                            <p class="category">
                                <span class="text-success" style="color: green" id="countTSolveTkt"><?php //echo "<b>".$countTSolveTkt."</b>" ?> </span> Ticket Solved <br>

                                <span class="text-warning" style="color: red" id="countTPendingTkt"><?php //echo "<b>".$countTPendingTkt."</b>" ?> </span> Ticket Still Pending</p>
                        </div>

                        <div id="myfirstchart" style="height: 285px; width: 100%;"></div>

                        <div class="card-footer">
                            <div class="stats">
                                <i class="fa fa-clock-o"></i> <?php echo "Updated At: ".date("h:i:s a") ?>
                            </div>
                        </div>

                </div>
            </div>

            <div class="col-lg-6" >
                <div class="card">
                    <div class="card-header" style="height: 42px; background-color: #fff">
                        <h4 class="title" style="margin-top: -.7em; font-weight: bold; color: #000; "><img src="../assets/img/leaderboard.png" style=" width: 2em; padding: 2px" />
                            Leaderboard (Ticket)</h4>
                        <!-- <p class="category">New employees on 15th September, 2016</p> -->
                    </div>
                    <div class="card-content table-responsive scrollbartktlog" id="tktLeaderBoard" style="height: 400px;  overflow: auto; " >
                        <br>
                        <table class="table table-bordered tablee" id="ticketStatusTable" style=" background: linear-gradient(to bottom, #FBF4EF,  #fff)">
                            <thead class="text-warning" style="background-color: #92DE8D; border: 1px solid #ccc; color: #000;">
                                <!-- <tr > -->
                                    <th onclick="sortTable(0,'ticketStatusTable')" style="text-align: center; width: 3%; font-size: 14px"><b>#</b></th>
                                    <th style="text-align: center; width: 75%; font-size: 14px"><b>Staff</b></th>
                                    <th onclick="sortTable(2,'ticketStatusTable')" style="text-align: left; width: 11%; font-size: 14px"><b>Solved</b></th>
                                    <th onclick="sortTable(3,'ticketStatusTable')" style="text-align: left; width: 11%; font-size: 14px"><b>Pending</b></th>
                                <!-- </tr> -->
                            </thead>
                            <tbody id="tktStatus">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php
                }
                else{
            ?>
            <div class="col-lg-6 col-md-12" >
                <div class="card">
                    <div class="card-header" style="height: 42px; background-color: #fff">
                        <h4 class="title" style="margin-top: -.7em; font-weight: bold; color: #000; "><img src="../assets/img/leaderboard.png" style=" width: 2em; padding: 2px" />
                            Leaderboard (Ticket)</h4>
                        <!-- <p class="category">New employees on 15th September, 2016</p> -->
                    </div>
                    <div class="card-content table-responsive scrollbartktlog" id="tktLeaderBoard" style="height: 400px;  overflow: auto; " >
                        <br>
                        <table class="table table-hover table-striped table-bordered tablestyle" id="ticketStatusTable">
                            <!-- <thead class="text-warning" > -->
                                <tr style="background-color: #92DE8D; border: 1px solid #ccc; color: #000;">
                                    <th style="text-align: center; width: 3%; font-size: 14px"><b>#</b></th>
                                    <th style="text-align: center; width: 75%; font-size: 14px"><b>Staff</b></th>
                                    <th style="text-align: left; width: 11%; font-size: 14px"><b>Solved</b></th>
                                    <th style="text-align: left; font-size: 14px"><b>Pending</b></th>
                                </tr>
                            <!-- </thead> -->
                            <tbody id="tktStatus">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6" >
                <div class="card">

                    <div class="card-header" style="height: 42px; background-color: #fff;">
                        <h4 class="title" style="margin-top: -.7em; color: #000"><img src="../assets/img/box.png" style="width: 2em; padding: 2px" /> <b>Last Week Ticket Stats</b>

                            <span class="pull-right" id="loadingChartDiv" style="margin-top: -.5em"></span>
                        </h4>

                    </div>

                        <div class="card-content" >
                            <p class="category">
                                <span class="text-success" style="color: green" id="countTSolveTkt"><?php //echo "<b>".$countTSolveTkt."</b>" ?> </span> Ticket Solved <br>

                                <span class="text-warning" style="color: red" id="countTPendingTkt"><?php //echo "<b>".$countTPendingTkt."</b>" ?> </span> Ticket Still Pending</p>
                        </div>

                        <div id="myfirstchart" style="height: 285px; width: 100%;"></div>

                        <div class="card-footer">
                            <div class="stats">
                                <i class="fa fa-clock-o"></i> <?php echo "Updated At: ".date("h:i:s a") ?>
                            </div>
                        </div>

                </div>
            </div>
            <?php
                }
            ?>

        </div>

    </div>

<script src="../assets/newjs/jquery.mousewheel.js" type="text/javascript"></script>
<script src="../assets/newjs/jquery.fixedheadertable.min.js" type="text/javascript"></script>
<link href="../assets/newcss/defaultTheme.css" type="text/stylesheet" />
<script type="text/javascript">

	function openPopUp(value){
		// alert(value);
		loadTypeTkt(value);
		$("#crtTkt").fadeIn(700);
        $("#crtTkt").css("display","block"); 
	}

	
	$(document).ready( function () {
	    
	    $(document).attr("title", "PRISM Dashboard");

        var userID = $("#logintoken").val().trim();
		var userTypeToken = $("#usertypeToken").val().trim()
		// alert(userID);
        loadAllTicket(userID);
	    loadOpenTicket(userID);
	    loadSolveTicket(userID);
	    loadPendingTicket(userID);
	    loadPointTable();
	    loadChart(userID, userTypeToken);
        loadTktStaus();
        $("#hidnidname").css("display", "none");
    });

	function loadPointTable(){
		var queryString = 'token=getPoint';

	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           	$("#pointtableBody").html(response.trim());
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}


	function loadChart(adminid, type){
		// $("#generateChartDiv").css("display","none");
		
		$("#loadingChartDiv").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');

		var chartData = "";
		var queryString = 'token=generateChart&admin_id='+adminid+'&type='+type;

	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           	var result = response.split("#");
	           	$("#countTSolveTkt").html("<b>"+result[2]+"</b>");
	           	$("#countTPendingTkt").html("<b>"+result[1]+"</b>");

	           	chartData = result[0];

	           	chartData = $.parseJSON(chartData);

	           	new Morris.Line({
			  		// ID of the element in which to draw the chart.
				  element: 'myfirstchart',
				  // Chart data records -- each entry in this array corresponds to a point on
				  // the chart.
				  // data: <?php // echo $chartTkt; ?>,
				  data: chartData,
				  // The name of the data record attribute that contains x-values.
				  xkey: 'day',

				  parseTime: false,
				  // A list of names of data record attributes that contain y-values.
				  ykeys: ['solved','pending'],
				  // Labels for the ykeys -- will be displayed when you hover over the
				  // chart.
				  labels: ['Solved','Pending'],

				  lineColors: ['green','red'],
				  resize : true
				});

	           	// $("#generateChartDiv").css("display","inline");
				$("#loadingChartDiv").html('');
				$("#loadingChartDiv").css("display","inline");
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	    // return data;
	}

	function loadAllTicket(user){

		var queryString = 'token=allTicketData&user='+user;
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           // console.log(response);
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
	           // console.log(response);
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
	           // console.log(response);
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
	           // console.log(response);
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
	           // console.log(response);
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
	           // console.log(response);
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
	           // console.log(response);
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
	           // console.log(response);
	           $("#totalStoreitem").text(response.trim());
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}

	function loadTktStaus(){
		var userID = $("#logintoken").val().trim();

		var queryString = 'token=viewTktStatus&user='+userID;
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           // console.log(response);
	           $("#tktStatus").html(response);
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });


	}
	function loadTktLog(user, type){
		
		var queryString = 'token=getTktLog&user='+user+'&usertype='+type;
	    jQuery.ajax({

	        url: "../Models/dashboard_model.php",
	        data:queryString,
	        type: "POST",
	        success:function(response){
	           // console.log(response);
	           $("#tktLogdata").html(response);
	            
	        },
	        error:function (xhr, ajaxOptions, thrownError){

	        }
	    });

	}

	function autorefresh(){
		var interval= setInterval(function(){
     	

     		
	    	// $('#totalTkt').text('');
	    	// $('#totalOtkt').text('');
	    	// $('#totalPtkt').text('');
	    	// $('#totalStkt').text('');
	    	// $('#totalFtkt').text('');
	        // $("#totalMISitem").text('');
	        // $("#totalStoreitem").text('');
	        // $("#totalAsgnitem").text('');
	        $(document).attr("title", "PRISM Updating...");
	    	
	        // $('title').html("");

	    	var userID = $("#logintoken").val().trim();
			var userTypeToken = $("#usertypeToken").val().trim()

	        loadAllTicket(userID);
	        loadOpenTicket(userID);
	        loadPendingTicket(userID);
	        loadSolveTicket(userID);
		    // loadTktLog(userID,userTypeToken);
		    loadPointTable();
	        // loadForwardTicket(userID);
	     	// loadPDT();
	     	// loadStorePDT();
	     	// loadAssignPDT();
	     	// if(userTypeToken == 'Admin' || userTypeToken == 'Developer' )
			// {
				
			// }
			loadTktStaus();

			setTimeout(function() {
		    	$(document).attr("title", "PRISM Dashboard");
			}, 1500);

			clearInterval(interval);
			autorefresh();


		}, Math.floor(Math.random() * ((60000-25000)+1) + 25000));
	}

	// $(document).ready( function () {
    //
	// 	autorefresh();
    //
    // });

</script>

<script>
    function sortTable(n, ids) {
	// alert(ids);
      var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
      table = document.getElementById(ids);
      switching = true;
      // Set the sorting direction to ascending:
      dir = "asc";
      /* Make a loop that will continue until
      no switching has been done: */
      while (switching) {
        // Start by saying: no switching is done:
        switching = false;
        rows = table.getElementsByTagName("TR");
        /* Loop through all table rows (except the
        first, which contains table headers): */
        for (i = 1; i < (rows.length - 1); i++) {
          // Start by saying there should be no switching:
          shouldSwitch = false;
          /* Get the two elements you want to compare,
          one from current row and one from the next: */
          x = rows[i].getElementsByTagName("TD")[n];
          y = rows[i + 1].getElementsByTagName("TD")[n];
          /* Check if the two rows should switch place,
          based on the direction, asc or desc: */
          if (dir == "asc") {
            // if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
                // alert(parseInt(x.innerHTML))
            if (parseInt(x.innerHTML.replace(/<[^>]*>/g, "")) > parseInt(y.innerHTML.replace(/<[^>]*>/g, ""))) {
              // If so, mark as a switch and break the loop:
              shouldSwitch= true;
              break;
            }
          } else if (dir == "desc") {
            if (parseInt(x.innerHTML.replace(/<[^>]*>/g, "")) < parseInt(y.innerHTML.replace(/<[^>]*>/g, ""))) {
              // If so, mark as a switch and break the loop:
              shouldSwitch= true;
              break;
            }
          }
        }
        if (shouldSwitch) {
          /* If a switch has been marked, make the switch
          and mark that a switch has been done: */
          rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
          switching = true;
          // Each time a switch is done, increase this count by 1:
          switchcount ++;
        } else {
          /* If no switching has been done AND the direction is "asc",
          set the direction to "desc" and run the while loop again. */
          if (switchcount == 0 && dir == "asc") {
            dir = "desc";
            switching = true;
          }
        }
      }
    }
</script>

<?php
	}
?>
