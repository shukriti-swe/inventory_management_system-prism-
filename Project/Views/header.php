
<?php
if(!isset($_SESSION['login_user'])){
    header('Location:../invlogin');
} 
else{
    require_once( '../Controllers/useraction.php' );
    require_once( '../Controllers/ticket_controller.php' );
    require_once '../Controllers/Database/db_connect.php';
    require_once('../Constants/constants.php');

    $db = new DB_Connect();

    $username = "";
    $type = "";

  // $token=$_POST["token"];
    $tkt_cntrl = new ticekt_controller();
    $user_cntrl = new useraction_controller();
    // $menuarray = $user_cntrl->getmenuperm($_SESSION['login_user']);

    $admin_id = $_SESSION['login_user'];
    $admin_id = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$admin_id);


    $getUser = mysqli_query($db->connect(), "SELECT `name` as fullname, `type`  FROM `inv_r_admin` WHERE `staff_id` = '$admin_id' ");
    // echo "SELECT `fullname` FROM `inv_staff_info` WHERE `id` = '$adminid' ";
    if($getUser){
        
        if($fetch = mysqli_fetch_assoc($getUser)){
            // echo "1";
            $username = $fetch['fullname'];
            $type = $fetch['type'];

        }
        
    }

    // if($type == "User" || $type == "Common"){
    //     echo("<script>location.href = '?token=Q3JlYXRlVGlja2V0';</script>");
 
    //  // header("location: home.php");
    // }

$limit = 10;

$row = $tkt_cntrl->countPrb($admin_id);

$totalRow = $row;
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
  

$ticketData = $tkt_cntrl->openTicketInfo($admin_id, $start_from, $limit);
// while($fetch = mysqli_fetch_array($ticketData,MYSQLI_ASSOC))
//     print_r($fetch);
$tokenCreateTicket = base64_encode( "CreateTicket" );


?>

    <style type="text/css">
        .card1 {
            /*box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);*/
            max-width: 250px;

            /*margin: auto;*/
            text-align: center;
        }

        .title1 {
            color: grey;
            font-size: 18px;
        }

        .card1 #profile {
            margin-top: 5px;
            padding-left: 2px;
            border: none;
            outline: 0;
            display: inline-block;
            padding: 8px;
            color: white;
            background-color: #0C9A45;
            text-align: center;
            cursor: pointer;
            width: 40%;
            float: left;
            font-size: 15px;
        }
        .card1 #logout {
            margin-top: 5px;
            padding-right: 2px;
            border: none;
            outline: 0;
            display: inline-block;
            padding: 8px;
            color: white;
            background-color: #E54741;
            text-align: center;
            cursor: pointer;
            width: 40%;
            float: right;
            font-size: 15px;
        }
        .card1 #changpass {
            margin-top: 5px;
            padding-right: 2px;
            border: none;
            outline: 0;
            display: inline-block;
            padding: 8px;
            color: white;
            background-color: #FF7F26;
            text-align: center;
            cursor: pointer;
            width: 70%;
            align: center;
            font-size: 16px;
        }

        .card1 a {
            text-decoration: none;
            font-size: 22px;
            color: black;
        }

        .card1 button:hover, .card1 a:hover {
           /* width: 40%;*/
            opacity: 0.9;
        }
        /* The Modal (background) */
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1; /* Sit on top */
            padding-top: 100px; /* Location of the box */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgb(0,0,0); /* Fallback color */
            background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
        }

        /* Modal Content */
        .modal-contenttkt {
            background-color: #fefefe;
            margin: auto;
            padding: 20px;
            border: 1px solid #888;
            width: 45%;
        }

        /* The Close Button */
        .close {
            color: #aaaaaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: #000;
            text-decoration: none;
            cursor: pointer;
        }
        .hidden{
            display:none;
        }
        .shown{
            display:inline;
        }

        .select2-container--default {
            background-color: yellowgreen;
            color: black;
            font-size: 1.1em;
            /*font-weight: bold;*/
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #C5E6B2;
            color: black;
            font-weight: bold;
        }


    </style>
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

        #notfiPanel::-webkit-scrollbar-track
        {
            -webkit-box-shadow: inset 0 0 6px rgba(41,41,41,0.5);
            box-shadow: inset 0 0 6px rgba(41,41,41,0.5);
            background-color: #f4f4f4;
        }

        #notfiPanel::-webkit-scrollbar
        {
            width: 10px;
            background-color: #f4f4f4;
        }

        #notfiPanel::-webkit-scrollbar-thumb
        {
            background-color: #1d1d1d;
        }


    </style>

<?php 
    if(isset($_GET['tkttype'])){
?>
    <input type="hidden" id="ticketTypeText" value="<?php  echo $_REQUEST['tkttype']; ?>">
<?php
    }
?>

<div id="dialog-overlayttkt"></div>
<div id="dialog-boxtkt">
    <div>
        <div id="dialog-box-headtkt"></div>
        <div id="dialog-box-bodytkt"></div>
        <div id="dialog-box-foottkt"></div>
    </div>
</div>
<input type="hidden" name="seesion_name" id="session_name" value="<?php echo $_SESSION['login_user'] ?>">
<input type="hidden" name="tktcreatorType" id="tktcreatorType" value="<?php echo $type; ?>">
    <nav class="navbar navbar-transparent navbar-absolute" style="box-shadow: 1px 1px 1px #888 ; height: 3.9em; background-color: #fff">
        <div class="container-fluid" >
            <div class="navbar-header" >
                <button type="button" class="navbar-toggle" data-toggle="collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#" onclick="location.reload()"  > <b><font color="red" size="4"> <?php  echo $constants->getTitle(); ?> </font></b></a>
            
            </div>

            <div class="collapse navbar-collapse">


                <ul class="nav navbar-nav navbar-right" >

                    <!-- <li>
                        <a href="./home.php?token=<?php echo $tokenCreateTicket; ?>" style="height: 40px; padding: 10px; background-color: #D80505; font-size: 14px; color: white">
                            <i class="fa fa-ticket" aria-hidden="true"></i>

                            <p class="hidden-lg hidden-md" style=" background-color: #D80505; font-size: 14px; color: white"><b>Create Ticket</b></p>
                            <b><span id="ticket"> Create Ticket</span></b>

                        </a>
                    </li>  -->


                    
                    <?php 
                        if(($type !="User" && $type  != "Common" ))
                        {

                    ?>
                    <!-- <li style="margin-left: 5px; margin-top: .5em; border-radius: 5px" >
                        <b>This Month ></b> 
                    </li>
                    <li style="margin-left: 5px; margin-top: -.4em;  background:  #309B32 ; border-radius: 5px" >
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="height: 5em; margin-top: -1em; color: white">
                            <center><b style="color: #f4f4f4">Avg. Time</b><br>
                                <b><span id="avgTime" style="font-size: 1.6em;"></span></b>
                            </center>
                        </a>
                        
                    </li> -->

                     <li class="dropdown"  style="margin-left: 5px; margin-top: -.4em;  background:  #309B32 ; border-radius: 5px" >
                        <!-- <a href="#" class="dropdown-toggle" id="unseenBadgeDiv" data-toggle="dropdown">
                            <i class="fa fa-bell"></i>
                            <span class="notification" id="unseenBadge"></span>
                            <p class="hidden-lg hidden-md">Notifications</p>
                        </a> -->
                        <a href="#" id="AvgAhref" class="dropdown-toggle" data-toggle="dropdown" style="height: 5em; margin-top: -1em; color: white">
                            <center><b style="color: #f4f4f4">Today's Avg. Time</b><br>
                                <b><span id="todayAvgTime" style="font-size: 1.6em;"></span></b>
                            </center>
                        </a>
                        
                        <div class="dropdown-menu scrollbar" style=" font-size: 13px;  width: 200% ;overflow: auto;" id="pointDiv">
                            <table class="table table-striped table-hover table-bordered"  style="font-size: 1em;" >
                                
                              <!--   <tr style="background-color: #EE5E5E; color: #fff">
                                    <td><b>Today</b></td>
                                    <td style="text-align: right; font-size: 1.3em"><b><span id="totaTodayPoint">120</span></b></td>
                                </tr> -->
                                <tr>
                                    <td style="width: 25%"><b>This Month</b></td>
                                    <td style="text-align: right; font-size: 1.1em"><b><span id="totalMonthAvgTime"></span></b></td>
                                </tr>
                                <tr>
                                    <td style="width: 35%"><b>This Year</b></td>
                                    <td style="text-align: right; font-size: 1.1em"><b><span id="totalYearAvgTime"></span></b></td>
                                </tr>
                                <tr  style="background-color: #28A531; color: #fff">
                                    <td style="width: 25%"><b>Total</b></td>
                                    <td style="text-align: right; font-size: 1.3em"><b><span id="FulltotalAvgTime"></span></b></td>
                                </tr>
                            </table>
                        </div>
                     

                        

                    </li>


                     <li class="dropdown"  style="margin-left: 5px; margin-top: -.4em;  background:  #EE5E5E ; border-radius: 5px">
                        <!-- <a href="#" class="dropdown-toggle" id="unseenBadgeDiv" data-toggle="dropdown">
                            <i class="fa fa-bell"></i>
                            <span class="notification" id="unseenBadge"></span>
                            <p class="hidden-lg hidden-md">Notifications</p>
                        </a> -->
                        <a href="#" id="pointAhref" class="dropdown-toggle" data-toggle="dropdown" style="height: 5em; margin-top: -1em; color: white">
                            <center>
                                <b style="color: #f4f4f4; font-size: 1em">Today's Point</b><br>
                                <b><span id="totalpoint" style="font-size: 2em;"></span></b>
                            </center>
                        </a>
                        
                        <div class="dropdown-menu scrollbar" style=" font-size: 13px;  width: 100% ;overflow: auto;" id="pointDiv">
                            <table class="table table-striped table-hover table-bordered"  style="font-size: 1em;" >
                                
                              <!--   <tr style="background-color: #EE5E5E; color: #fff">
                                    <td><b>Today</b></td>
                                    <td style="text-align: right; font-size: 1.3em"><b><span id="totaTodayPoint">120</span></b></td>
                                </tr> -->
                                <tr>
                                    <td><b>This Month</b></td>
                                    <td style="text-align: right; font-size: 1.3em"><b><span id="totalMonthPoint"></span></b></td>
                                </tr>
                                <tr>
                                    <td><b>This Year</b></td>
                                    <td style="text-align: right; font-size: 1.3em"><b><span id="totalYearPoint"></span></b></td>
                                </tr>
                                <tr  style="background-color: #28A531; color: #fff">
                                    <td><b>Total</b></td>
                                    <td style="text-align: right; font-size: 1.5em"><b><span id="Fulltotalpoint"></span></b></td>
                                </tr>
                            </table>
                        </div>
                     

                        

                    </li>


                    <li style="margin-left: 5px;  margin-top: -.4em;">
                        <a href="#crtTkt" id="crtTktPopUP" style="height: 47px; background-color: #2C87CF; font-size: 14px; color: white;  border-radius: 5px; ">
                            <i class="fa fa-ticket" aria-hidden="true" style="font-size: 1em;"></i>

                          <!--   <p class="hidden-lg hidden-md" style=" background-color: #2C87CF; font-size: 14px; color: white"><b>Create Ticket</b></p> -->
                            <b><span id="ticket" > Create Ticket</span></b>

                        </a>
                    </li>

                    <?php 
                        }
                    ?>
                    <li class="dropdown"  style="display: inline;  margin-top: -.4em;">
                        <a href="#" class="dropdown-toggle" id="unseenBadgeDiv" data-toggle="dropdown">
                            <i class="fa fa-bell"></i>
                            <span class="notification" id="unseenBadge"></span>
                            <p class="hidden-lg hidden-md">Notifications</p>
                        </a>
                       
                            <ul class="dropdown-menu scrollbar" style=" font-size: 13px;  width: 1000% ;overflow: auto;" id="notfiPanel">
                            </ul>
                     
                            

                           <!--  <span >
                                
                            </span> -->
                            
                            <!-- <li style="background: #f3f3f3">
                                <a href="#" >
                                    <i class="fa fa-ticket" style="float: left; font-size: 40px; margin-right: 5%;" aria-hidden="true"></i>
                                     <p style="margin-top: 1%;"> 
                                        <span id="title" style="font-size: 16px;"><b>A Ticket is waiting for you. </b></span><br>
                                        <span id="subtitle" style="font-size: 14px;"> Ticket Code : T17-00018-> User: 209568.</span>
                                        <span id="showdate" class="pull-right"> 2017-12-18 10:50:09 </span>
                                    </p>
                                </a> 
                            </li>
                            <li style="background: #fff">
                                <a href="#" >
                                    <i class="fa fa-ticket" style="float: left; font-size: 40px; margin-right: 5%;" aria-hidden="true"></i>
                                     <p style="margin-top: 1%;"> 
                                        <span id="title" style="font-size: 16px;"><b>A Ticket is waiting for you. </b></span><br>
                                        <span id="subtitle" style="font-size: 14px;"> Ticket Code : T17-00018-> User: 209568.</span>
                                        <span id="showdate" class="pull-right"> 2017-12-18 10:50:09 </span>
                                    </p>
                                </a> 
                            </li> -->

                        

                    </li>

                    <li style=" margin-top: -.4em;">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" >
                            <!-- <i class="material-icons">person</i> -->
                            <i class="fa fa-user"></i>
                            <p class="hidden-lg hidden-md">Profile</p><b><span id="idprof"></span></b>
                        </a>
                        <ul class="dropdown-menu" style="width: 250px;background: #f4f4f4; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);">
                            
                        <div class="card1 " style="width: 250px; background: #f4f4f4;"  >
                           
                            <!-- <img src="http://hris.prangroup.com/Content/Employee/Emp/<?php echo $admin_id ?>/<?php echo $admin_id ?>-0.jpg"  style=" height: 120px; width:120px; border-radius: 60px; border: 1px #000 solid" id="hrisImage1" />  -->
                              <img src="../assets/img/user.png" style=" height: 120px; width:120px">
                              <!-- <img src="../assets/img/user.png" alt="ABC" style=" height: 120px; width:120px"> -->
                              <h4><span id="userfullname"></span></h4>
                              <p class="title1"><span id="idtype"></span></p>
                              <p><span id="locationuser"></span></p> 
                               <!-- <input type="text" name="txt" value="<?php if(isset($message)){ echo $message;}?>" > -->
                              <!-- <p><input type="submit" name="changpass" value="Change Password" id="changpass"> </p> -->
                              <p></p> 
                             
                              <p><input type="submit" name="profile" value="Profile" id="profile"> 
                                <input type="submit" name="logout" value="Logout" id="logout" onclick="logout();"> </p>
                              <!-- <p></p> -->
                         
                        </div>
                        </ul>
                    </li>
                   <!--  <li>
                        <a href="#pablo" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="material-icons">person</i>
                            <p class="hidden-lg hidden-md">Profile</p>
                        </a>
                    </li> -->
                </ul>

                <form class="navbar-form navbar-right" id="abc" method="post">
                   <!--  <div class="form-group is-empty">
                        <input type="text" class="form-control" placeholder="Search">
                        <span class="material-input"></span>
                    <span class="material-input"></span></div>
                    <button type="submit" class="btn btn-white btn-round btn-just-icon">
                        <i class="material-icons">search</i>
                        <div class="ripple-container"></div>
                    </button> -->
                </form>
            </div>
        </div>
    </nav>


   
<!-- The Modal -->
<div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-contenttkt " style="margin-top: -7%;">
    <span class="close" id="closeprf" style="color: #000; font-size: 22px">
        <!-- <i class="material-icons">clear</i> -->
        <i class="fa fa-close"></i>
    </span>
        <div class="card-content">
            <div class="panel panel-info">
            <div class="panel-heading">
              <h3 class="panel-title" id="username" style="font-weight: bold"></h3>
            </div>
            <div class="panel-body" >
              <div class="row">
                <div class="col-md-3 col-lg-3 " align="center">  
                   <!--  <img src="http://hris.prangroup.com/Content/Employee/Emp/<?php echo $admin_id ?>/<?php echo $admin_id ?>-0.jpg"  style=" height: 120px; width:120px; border-radius: 60px; border: 1px #000 solid" id="hrisImage" />  -->
                    <img src="../assets/img/user.png" style=" height: 120px; width:120px; display: none" id="defaultImg" /> 

                </div>

                <!--<div class="col-xs-10 col-sm-10 hidden-md hidden-lg"> <br>
                  <dl>
                    <dt>DEPARTMENT:</dt>
                    <dd>Administrator</dd>
                    <dt>HIRE DATE</dt>
                    <dd>11/12/2013</dd>
                    <dt>DATE OF BIRTH</dt>
                       <dd>11/12/2013</dd>
                    <dt>GENDER</dt>
                    <dd>Male</dd>
                  </dl>
                </div>-->
                <div class=" col-md-9 col-lg-9 "> 
                  <table class="table table-user-information">
                    <tbody>
                      <tr>
                        <td><b>ID:</b></td>
                        <td><span id="userid12"> </span></td>
                      </tr>
                      <tr>
                        <td><b>EMAIL:</b></td>
                        <td><span id="useremail"> </span></td>
                      </tr>
                      <tr>
                        <td><b>CONTACT #1:</b></td>
                        <td><span id="usercontact1"> </span></td>
                      </tr>
                   
                        <td><b>CONTACT #2:</b></td>
                        <td><span id="usercontact2"> </span></td>
                      </tr>
                      <tr>
                        <td><b>DESIGNATION:</b></td>
                        <td><span id="userdesg"> </span></td>
                      </tr>
                      <tr>
                        <td><b>USER TYPE:</b></td>
                        <td><span id="usertype"> </span></td>
                      </tr>
                      <tr>
                        <td><b>COMPANY:</b></td>
                        <td><span id="usercompany"> </span></td>
                      </tr>
                      <tr>
                        <td><b>DEPARTMENT:</b></td>
                        <td><span id="userdept"> </span></td>
                      </tr>
                      <tr>
                        <td><b>LOCATION:</b></td>
                        <td><span id="userloc">  </span></td>
                      </tr>
                      <tr>
                        <td><b>BUILDING:</b></td>
                        <td><span id="userbuilding"> </span></td>
                      </tr>
                    </tbody>
                  </table>
                  
                 
                </div>
              </div>
            </div>
                 <div class="panel-footer">
                       
                    </div>
            
          </div>
        </div>
    </p>
  </div>

</div>


<!--- CREATE TICKET MODAL -->

<div class="row modal" id="crtTkt" style="height: auto; margin-top: -7%; overflow: auto; background-color: rgba(64, 64, 64, 0.1);"> 
    <div class="col-md-4"></div>
    <div class="col-md-5 crttktdiv modal-contenttkt" style="margin-left: -4%; ">
        
        <div class="row">
            <div class="col-md-12" >

                <div class="card">
                    <div class="card-header" data-background-color="gray" style="background-color: #f4f4f4; ">
                        <span class="close" id="closeModal" style="color: #ff2000; font-size: 20px">
                            <!-- <i class="material-icons" style=" font-size: 35px">clear</i></span> -->
                            <i class="fa fa-close style=" font-size: 35px"></i></span>
                      <!-- <h4 class="title" style="color: #3D3D3D"><strong>Create Ticket By Submit Your Problem</strong></h4> -->
                      <h4 class="title" style="color: #3D3D3D">
                        <span id="info" style="display: inline; color: #3D3D3D; font-size: 14px;">
                                    Ticket Generating By 
                                    <span id='usrname' style="font-weight: bold; "><?php echo $username; ?></span> - 
                                    <span id='userid' style="font-weight: bold; "><?php echo $admin_id; ?></span>
                                <span id="hidnid" ></span> </span>

                      </h4>
                      <!-- <p class="category">Product Assign Carefully</p> -->
                  </div>
                    <div class="card-content" >
                        <form onsubmit="return false;" onkeypress="return event.keyCode != 13;">
                            <div style="text-align: center;"> 
                                <input type="hidden" id="allstaffidTkt" name="allstaffidTkt" />
                                <input type="hidden" id="allpdtcodeTkt" name="allpdtcodeTkt" />
                                <span id="hidnidname" style="display: inline;color: #E03C03; font-size: 15px;"></span>
                                

                            </div>
                            
                            <span id="hidnticketID" style="display: none;color: #E03C03; font-size: 18px;">123</span>
                            
                            <?php
                                if((isset($_REQUEST['callerid'])) && ($type !="User" && $type  != "Common" ))
                                {


                                    $getOutletInfo = mysqli_query($db->connect(), "SELECT `id`,`fullname` FROM `inv_staff_info` WHERE 
                                        `contact1` = '".$_REQUEST['callerid']."' ");

                                    if($getOutletInfo){
                                        if(mysqli_num_rows($getOutletInfo)>0)
                                        {
                                            // $c = 0;
                                            if($fetch_data = mysqli_fetch_array($getOutletInfo,MYSQLI_ASSOC)){



                                    // $_REQUEST['showroomcode'] = "O".$_REQUEST['showroomcode'];

                            ?>

                            <script type="text/javascript">
                                $(document).ready(function(){
                                  // $('#crtTktPopUP').trigger('click');
                                  $("#crtTkt").fadeIn(300);
                                  $("#crtTkt").css("display","block"); 
                                  $("#staff_idTkt").val('<?php echo $fetch_data['id'] ?>');
                                  $("#staff_idTkt").attr("disabled","disabled");

                                });
                            
                                

                            </script>

                            <?php
                                        }
                                    }
                                }
                            ?>
                            <!-- <div style="margin-top: 3%; background-color: #F5F5F5; text-align: left; padding:10px"> 
                                <span style="font-weight: bold; color: #1206F9; font-size: 16px;">Problem Information</span>
                            </div> -->

                            <div class="row">
                                
<!--                                <div class="col-md-2">
                                </div> -->
                                <div class="col-md-4">
                                    <div class="form-group label-floating">
                                        <label class="control-label" id="editcontact2" style="font-size: 13px; font-weight: bold; color: #1d1d1d">Caller ID</label>
                                        <input type="number" min="1" disabled="disabled"  id="callerid" name="callerid" value="<?php echo $_REQUEST['callerid'] ?>" class="form-control" style="font-size: 15px; font-weight: bold; color: #0C906C">
                                        <span class="material-input" id="qtywarning"></span>
                                    </div>
                                </div>
                                <!-- <div class="col-md-4">
                                    <div class="form-group label-floating">
                                        <label class="control-label" id="editcontact2" style="font-size: 13px; font-weight: bold; color: #1d1d1d">Outlet Code</label>
                                        <input type="text" disabled="disabled"  id="qty" name="qty" value="<?php echo $_REQUEST['showroomcode'] ?>" class="form-control" style="font-size: 15px; font-weight: bold; color: #0C906C">
                                        <span class="material-input" id="qtywarning"></span>
                                    </div>
                                </div> -->
                            </div>
                            <?php
                            }
                            ?>



                            <div class="row" id="staffinfoTktdiv">
                            <?php 
                                    // if($type != "User" && $type != "Common"){
                                ?> 
                                <div class="col-md-6">
                                    <div style=" background-color: #F5F5F5; text-align: left; padding:3px" id="staffheadingtkt"> 
                                        <span style="font-weight: bold; color: #1206F9; font-size: 13px;">Staff / Outlet Information</span>
                                    </div>

                                    <div class="row" id="stfinfdivtkt" >
                                        <div class="col-md-10">
                                            <div class="form-group label-floating"   style="margin-top: 5%">
                                                <label class="control-label" id="2" style="text-align: left;  font-weight: 500; 
                                                color: #626263; font-size: 14px; ">Enter Staff / Outlet ID</label>
                                                <input autofocus="autofocus" id="staff_idTkt"  name="staff_idTkt" type="text" style="font-weight: bold; color: #0F7647" autocomplete="off" class="form-control"  />
                                                <input type="submit" value="GET" id="getstafftkt" style="display: none; background-color: green; color: #fff; border-radius: 10px;">
                                                <select name="staff_id_listTkt" id="staff_id_listTkt" style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
                                               <!--  <div id="dropdowntkt" style="margin-top: -10px; ">
                                                    <select name="staff_id_listTkt" id="staff_id_listTkt" style="width:100%;background: #f4f4f4; display: none; border: 0px"></select>
                                                </div> -->
                                            
                                            </div>

                                            <a href="#stafffinffotkt" class="" id="sstaffinfoTkt" ><b><u>Show Staff Details</u></b></a>
                                            <span id="confirmstaff"></span>
                                        </div>

                                        
                                    </div>
                                 <?php
                                        // if($type == 'User' || $type == "Common"){

                                        // }
                                    
                                    ?> 
                                    <div class="row" id="cntctemaildivtkt"  style="display: none">
                                        <div class="col-md-6" id="contactshowdiv">
                                            <div class="form-group3">
                                                <label class="control-label3" id="editcontact2" style="font-size: 14px; font-weight: bold; color: #1d1d1d">Contact No :</label>
                                                <input type="text"  id="txtcontact" style="width: 60%; font-size: 15px" name="txtcontact" class="form-c3ontrol">
                                                <span class="material-input" id="txtcontactwarn"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6" id="emailshowdivtkt"  style="display: none">
                                            <div class="form-group3">
                                                <label class="control-label3" id="editcontact2" style="font-size: 14px; font-weight: bold; color: #1d1d1d">Email :</label>
                                                <input type="text" id="txtemail" style="width: 80%;  font-size: 15px" name="txtemail" class="form-control3">
                                                <span class="material-input" id="txtemailtwarn"></span>
                                            </div>
                                        </div>
                                        <span style="color: #FB8181; margin-left: 2%; font-size: 14px;" id="warnmsg">*Please add <i>Email</i> and <i>Contact No</i> for getting your ticket latest update. </span>
                                     </div>
                                    <div class="row modal" id="stafffinffotkt"  style="display: none">

                                        <div class="modal-contenttkt">
                                             <span class="close" id="closestaffinfoTkt" style="color: #000; font-size: 22px">
                                                <!-- <i class="material-icons">clear</i> -->
                                                <i class="fa fa-close"></i>
                                            </span>
                                            <table style="height: 450px">
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Staff/Outlet Name 
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                        <span id="showName" style="font-weight: bold; color: #040D4A; font-size: 14px;"></span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Contact No
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                         <input type="text" name="showContactNo" placeholder="Please Add Contact No" id="showContactNo" style="width: 250px; font-weight: bold; font-size: 14px; height: 30px">
                                                         <br><span id="msgForContact2">Press Enter For Update</span>
                                                         <span id="msgForContact"></span>
                                                      <!--   <span id="showContactno" style="font-weight: bold; color: #040D4A; font-size: 14px;"></span> -->
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Email
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                        <input type="text" name="showEmail" placeholder="Please Add Email Address" id="showEmail" style="width: 250px; font-weight: bold; font-size: 14px; height: 30px">
                                                        <br><span id="msgForEmail2">Press Enter For Update</span>
                                                        <span id="msgForEmail"></span>
                                                        <!-- <span id="showEmail" style="font-weight: bold; color: #040D4A; font-size: 14px;"> -->
                                                        <!-- <input type="text" name="showEmail" placeholder="Staff/Outlet Email Address" id="showEmail" style="width: 250px; font-weight: bold; font-size: 14px; height: 30px"> -->
                                                        
                                                    </td>

                                                </tr>
                                                <!-- <tr>
                                                    <td colspan="3"><span style="color: #FB8181; margin-left: 10%; font-size: 12px;">Please add email address for getting your ticket latest update via email. </span></td>
                                                </tr> -->
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Company
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                        <span id="showCompany" style="font-weight: bold; width: 500px; color: #040D4A; font-size: 14px;">
                                                        </span>
                                                        <input type="hidden" name="showCompany1" id="showCompany1">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Department
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                        <span id="showDept" style="font-weight: bold; width: 500px; color: #040D4A; font-size: 14px;">
                                                        </span>
                                                        <input type="hidden" name="showDept1" id="showDept1">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Location
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                        <span id="showLoc" style="font-weight: bold; width: 500px; color: #040D4A; font-size: 14px;">
                                                        </span>
                                                        <input type="hidden" name="showLoc1" id="showLoc1">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Building
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td >
                                                        <span id="showBuild" style="font-weight: bold; width: 500px; color: #040D4A; font-size: 14px;">
                                                        </span>
                                                        <input type="hidden" name="showBuild1" id="showBuild1">
                                                    </td>
                                                </tr>

                                            </table>

                                        </div>
                                    </div>
                                    
                                
                                </div>
                                <?php 
                                    // if($type != "User" && $type != "Common"){
                                ?>
                                <div class="col-md-6"  id="pdtdivtkt">
                                    <div style=" background-color: #F5F5F5; text-align: left; padding:3px"> 
                                        <span style="font-weight: bold; color: #1206F9; font-size: 13px;">Product Information</span>
                                    </div>


                                    <div class="row">
                                        <div class="col-md-8" id="productDiv" style="margin-top: -5%">

                                            <div class="form-group label-floating"   id="entPDtIDtkt">
                                                <label class="control-label" id="2" style="text-align: left;  font-weight: 500; 
                                                color: #626263;  font-size: 14px; ">Enter Product ID</label>
                                                <input id="pdt_codetkt"  name="pdt_codetkt" type="text" style="font-weight: bold; color: #0F7647"  autocomplete="off" class="form-control"  />
                                                <span id="warnPdtMSg"> </span>
                                                <div id="dropdown1" style="margin-top: -10px; ">
                                                    <select name="pdt_id_listTkt" id="pdt_id_listTkt" style="width:100%;background: #f4f4f4; display: none; border: 0px; font-size: 14px; "></select>
                                                </div>
                                            </div>
                                            <a href="#pdtinfoTkt" class="" id="productInfoTkt" style="display: none;" ><b><u>Show Product Details</u></b></a>
                                        </div>
                                        <!-- <div class="col-md-8">
                                            <div class="form-group label-floating is-empty">
                                                <select name="pdt_codeTkt" id="pdt_codeTkt" class="form-control">
                                                    <option value="null">Select Product</option>
                                                </select>
                                                <span class="material-input"></span>
                                            </div>
                                        </div> -->
                                        
                                    </div>
                                    <div class="row modal" id="pdtinfoTkt" style="display: none; overflow: auto;">
                                        <div class="modal-contenttkt">

                                            <span class="close" id="closepdtinfoTkt" style="color: #000; font-size: 22px">
                                                <!-- <i class="material-icons">clear</i> -->
                                                <i class="fa fa-close">clear</i>
                                            </span>

                                            <table style="height: 450px">
                                                <tr>
                                                    <td colspan="3">
                                                        <a class="pull-left" style="padding: 6px; border-radius: 6px; background-color: green; color: #fff" onclick="openPdtUpdate()" id="pdtDetailsUp" ><b>Update Product Details</b></a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Product ID
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                        <span id="showpdtid" style="font-weight: bold; color: #040D4A; font-size: 14px;"></span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Product Serial
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                        <span id="showpdtsl" style="font-weight: bold; color: #040D4A; font-size: 14px;"></span>
                                                        <input type="hidden" name="showpdtsl1" id="showpdtsl1">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Category
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                        <span id="showpdtcat" style="font-weight: bold; color: #040D4A; font-size: 14px;"></span>
                                                        
                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Brand
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                        <span id="showpdtbrand" style="font-weight: bold; width: 500px; color: #040D4A; font-size: 14px;">
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Model
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                        <span id="showpdtmodel" style="font-weight: bold; width: 500px; color: #040D4A; font-size: 14px;">
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Warranty
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td>
                                                        <span id="showpdtwarreanty" style="font-weight: bold; width: 500px; color: #040D4A; font-size: 14px;">
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Product Remarks
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td >
                                                        <span id="showpdtremarks" style="font-weight: bold; width: 500px; color: #040D4A; font-size: 14px;">
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="35%" style="font-weight: 500; font-size: 14px; color: #4B4B4B">
                                                        Allocation Remarks
                                                    </td>
                                                    <td width="2%">:</td>
                                                    <td >
                                                        <span id="showallocremarks" style="font-weight: bold; width: 500px; color: #040D4A; font-size: 14px;">
                                                        </span>
                                                    </td>
                                                </tr>
                                            </table>

                                            <table class="table table-striped table-hover table-bordered" id="bootstrap-table21"  data-page-length='5'>
                                                <thead class="text-primary">
                                                    <tr>
                                                        <th style="text-align: center;"><b>Item</b></th>
                                                        <th style="text-align: center;"><b>Value</b></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- <tr>
                                                        <td>Item</td>
                                                        <td>Item Value</td>
                                                    </tr> -->
                                                </tbody>
                                            </table>

                                        </div>
                                    
                                    </div>
                        

                                </div>
                                <?php
                                    // }
                                ?>
                            </div>
                            
<!-- 
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group label-floating is-empty">
                                        <select name="dept1" id="dept1" class="form-control" disabled="disabled">
                                            <option value="null">Select Department</option>
                                        </select>
                                        <span class="material-input"></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group label-floating is-empty">
                                        <select name="company" id="company" class="form-control" disabled="disabled">
                                            <option value="null">Select company</option>
                                        </select>
                                        <span class="material-input"></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group label-floating is-empty">
                                        <select name="location" id="location" class="form-control" disabled="disabled">
                                            <option value="null">Select Location</option>
                                        </select>
                                        <span class="material-input"></span>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group label-floating is-empty">
                                        <select name="building" id="building" class="form-control" >
                                            <option value="null">Select Building</option>
                                        </select>
                                        <span class="material-input"></span>
                                    </div>
                                </div>
                            </div> -->
                            <div style=" background-color: #F5F5F5; text-align: left; padding:5px" id="prblminfoDiv"> 
                                <span style="font-weight: bold; color: #1206F9; font-size: 14px;">Problem Information</span>
                            </div>
                            <div class="row" id="problemdiv" style="margin-top: -2em">

                                    <div class="col-md-3"  style="display: none;">
                                        <div class="form-group label-floating is-empty">
                                            <select name="prblmtype" id="prblmtype" class="form-control" style="width: 100%" >
                                                <option value="null">Select Problem Type</option>
                                            </select>
                                            <span class="material-input"></span>
                                        </div>
                                    </div>
                                    <div class="col-md-9" style="display: inline;">
                                        <div class="form-group label-floating is-empty">
                                            <select name="prbltopic" id="prbltopic" class="form-control" style="width: 100%; color: #000;">
                                                <option value="null">Select Problem Category</option>
                                            </select>
                                            <span class="material-input"></span>
                                        </div>
                                    </div>

                                    <div class="col-md-1 pull-right">
                                         <button type="submit" id="showProblemInfo"  class="btn btn-primary pull-right" style="margin-left:5px; background-color: green; margin-top: 1.2em; padding: 10px">
                                            <font size='1'><b>
                                                <!-- <i class="material-icons">save</i> Create Ticket</b> -->
                                               <center>Selected <br> Problems</center></b>

                                            </font>
                                        </button>
                                    </div>
                                    <div class="col-md-4" style="display: none; ">
                                        <div class="form-group label-floating is-empty">
                                            <select name="classify" id="classify" class="form-control" style="width: 100%">
                                                <option value="null">Problem Classification</option>
                                                <option value="None">None</option>
                                                <option value="Hardware">Hardware</option>
                                                <option value="Software">Software</option>
                                                <option value="Others">Others</option>
                                            </select>
                                            <span class="material-input"></span>
                                        </div>
                                    </div>
                                
                                <input type="hidden" disabled="disabled" name="putProblems" id="putProblems"> 




                            </div>
                            <div class="row" >
                                
                                
                                
                                <label class="control-label" style="text-align: left;  font-size: 15px; margin-top: -.6em; font-weight: 500; color: #1d1d1d">Write Problem Description Here...</label>
                                <div class="col-md-11" id="prbdescdiv">
                                
                                     
                                    <div class="form-group label-floating is-empty" style="margin-top: -.6em;">
                                       
                                <?php 
                                    if($type == "User" || $type == "Common"){
                                ?>
                                <textarea autofocus="autofocus" class="form-control mceEditor"  style="margin-top: -1em; box-shadow: 1px 1px 2px 1px #C2D7FA;" name="problmdesc" id="problmdesc"  rows="7" data-gramm="true"></textarea>

                                <?php
                                    }else{

                                ?>
                                    <textarea class="form-control mceEditor"  style="margin-top: -5%; box-shadow: 1px 1px 2px 1px #C2D7FA;" name="problmdesc" id="problmdesc"  rows="4" data-gramm="true"></textarea>
                                <?php 
                                    }
                                ?>
                                        
                                        <span class="material-input"></span>
                                    </div>
                                </div>

                                <div class="col-md-5" id="prioritydiv" style="margin-top: -5%;  ">
                                    <div class="form-group label-floating is-empty">
                                        <select name="priority" id="priority" class="form-control"  style="width: 100%">
                                            <option value="null">Set Priority</option>
                                            <option value="high">High</option>
                                            <option value="medium">Medium</option>
                                            <option value="low">Low</option>
                                        </select>
                                        <span class="material-input"></span>
                                    </div>
                                </div>

                                
                            </div>

                            <?php
                                if(1 == 1){
                            ?> 


                                <!-- <button type="submit" disabled="disabled" id="update1"  class="btn btn-primary pull-right" style="margin-left:5px; background-color: purple;">
                                    <font size='2'><b><i class="material-icons">edit</i> Update Ticket</b>
                                    </font>
                                </button> -->
                                <button type="submit" id="create1"  class="btn btn-primary pull-right" style="margin-left:5px; background-color: green;">
                                    <font size='2'><b>
                                        <!-- <i class="material-icons">save</i> Create Ticket</b> -->
                                        <i class="fa fa-save"></i> Create Ticket</b>

                                    </font>
                                </button>
                                
                            <?php
                                }
                            ?> 
                                
                            

                            
                            <div class="row">
                                <span id="tktMessage" ></span>
                                <span id="messageshow"></span>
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
            <!-- <div class="col-md-5">
                <div class="card">
                    <div class="card-header" data-background-color="green">
                      <h4 class="title"><strong>Selected Product Specification</strong></h4>
                  </div>
                    <div class="card-content">
                            
                            
                            <div class="row"> -->
                                <!-- <label class="control-label" style="font-size: 14px; color: #1d1d1d">Specification: </label> -->
                                
                            <!-- </div>
                    </div>
                </div>
            </div> -->

            <?php
                if(1 == 1){

            ?> 
            <div class="col-md-12" style="display: none;" id="datagridView" >
                <div class="card">
                    <div class="card-header" data-background-color="white" style="background-color: #f4f4f4; ">
                      <h4 class="title" style="color: #3D3D3D; font-size: 16px;"><strong>Ticket Generated Data (Status : Open)</strong></h4>
                      <p class="category" style="color: #3D3D3D; font-size: 13px;"><span id="rowcounttkt"><?php if(isset($totalRow)) echo $totalRow; else echo 0; ?></span> Ticket Found</p>
                    </div>
                    
                    <div class="card-content table-responsive">

                       <div class="box clearfix" style="margin-top: 0%">
                       
                        <nav>

                        <div class="col-md-8">  <span id="srchinggg" ></span>
                            <ul class="pagination" style="background-color: #f4f4f4; ">
                            <?php 
                            if(!empty($totalPages)):for($i=1; $i<=$totalPages; $i++):  
                                        if($i == 1):?>
                                        <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/ticket_model.php?token=view&from=entry&adminid=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li> 
                                        <?php else:?>
                                        <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/ticket_model.php?token=view&adminid=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li>
                                    <?php endif;?>          
                            <?php endfor;endif;?>
                            </ul>
                                

                        </div>
                

                            <div class="col-md-3 ">
                                <div class="form-group label-floating is-empty">
                                    <label class="control-label" id="editid">Search Ticket Data</label>
                                    <input type="text" id="txtsearchtkt" name="txtsearchtkt" onkeyup="loadsrcData(this)" required="" class="form-control" >
                                    <span class="material-input"></span>
                                    
                                </div>
                            </div>
                            <div class="col-md-1" style="margin-top: 1%; margin-left: -5%">
                                <span id="srching" ></span>
                            </div>
                        </nav>

                        <table class="table table-striped table-hover table-bordered" id="bootstrap-table2" >
                            <?php
                                if($type == "User" || $type == "Common"){

                            ?>
                            <thead class="text-primary">
                                <tr style='text-align: center;'>

                                    <!-- <th style="text-align: center;"><b>#</b></th> -->
                                    <th style="text-align: center;"><b>Ticket Code</b></th>
                                    <!-- <th style="text-align: center;"><b>Product Code</b></th> -->
                                    <th style="text-align: center;"><b>Problem Type</th>
                                    <th style="text-align: center;"><b>Problem Desc</b></th>
                                    <!-- <th style="text-align: center;"><b>Status</b></th> -->
                                    <th style="text-align: center;"><b>Log Date</b></th>
                                    <th style="text-align: center;"><b>Action</b></th>  
                                </tr>
                            </thead>

                            <?php
                                }
                                else{
                            ?>
                            <thead class="text-primary">
                                <tr style='text-align: center;'>

                                    <!-- <th style="text-align: center;"><b>#</b></th> -->
                                    <th style="text-align: center;"><b>Ticket Code</b></th>
                                    <th style="text-align: center;"><b>Staff</b></th> <!-- Tamjit#209567 -->
                                    <!-- <th style="text-align: center;"><b>Company</b></th>
                                    <th style="text-align: center;"><b>Dept</b></th>
                                    <th style="text-align: center;"><b>Location</b></th> -->
                                    <!-- <th style="text-align: center;"><b>Product Code</b></th> -->
                                    <th style="text-align: center;"><b>Problem</th>
                                    <!-- <th style="text-align: center;"><b>Problem Type</th>
                                    <th style="text-align: center;"><b>Problem Topic</th>
                                    <th style="text-align: center;"><b>Problem</b></th> -->
                                    <th style="text-align: center;"><b>Problem Desc</b></th>
                                    <th style="text-align: center;"><b>Priority</b></th>
                                    <!-- <th style="text-align: center;"><b>Status</b></th> -->
                                    <th style="text-align: center;"><b>Log Date</b></th>
                                    <th style="text-align: center;"><b>Updated By</b></th>  
                                    <th style="text-align: center;"><b>Action</b></th>  
                                </tr>
                            </thead>
                            <?php
                                }
                            ?>
                            

                            <tbody id="target-content">
                                <!-- <?php  
                                while ($fetch_ticketdata = mysqli_fetch_assoc($ticketData)) {
                                ?>  


                                    <tr style='text-align: center;'>
                                        <td><b><font color='red'><?php echo $fetch_ticketdata['ticketcode'];?></font></b></td>
                                        <td><b><?php echo $fetch_ticketdata['staffid']; ?></b></td>
                                        <td><?php echo $fetch_ticketdata['fullname']; ?></td>
                                        <td><?php echo $fetch_ticketdata['companyname']."<br>#<b>".$fetch_ticketdata['company']."</b>"; ?></td>
                                        <td><?php echo $fetch_ticketdata['deptname']."<br>#<b>".$fetch_ticketdata['dept']."</b>"; ?></td>
                                        <td><b><?php echo $fetch_ticketdata['locname']."</b><br>#".$fetch_ticketdata['location']; ?></td>
                                        <td><b><?php echo $fetch_ticketdata['pdtcode']; ?></td>
                                        <td><b><?php echo $fetch_ticketdata['prbType']."#".$fetch_ticketdata['prblmtype']."
                                                            <br>".$fetch_ticketdata['topic']."#".$fetch_ticketdata['prbtopic']; ?></td>
                                        <td><b><?php echo $fetch_ticketdata['problem']."#".$fetch_ticketdata['prblm']; ?></td> 
                                        <td><b><?php echo $fetch_ticketdata['prblmdesc']; ?></td> 
                                        <td><b><?php echo $fetch_ticketdata['priority']; ?></td> 
                                        <td><b><?php echo $fetch_ticketdata['status']; ?></td> 
                                        <td><b><?php echo ($fetch_ticketdata['updatedat'] == "" ? $fetch_ticketdata['createdat'] : $fetch_ticketdata['updatedat']); ?></td> 
                                        <td><b><?php echo $fetch_ticketdata['updatedby']; ?></td> 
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
                            <nav>
                                <ul class="pagination" style="background-color: #f4f4f4; ">
                                <?php 
                                if(!empty($totalPages)):for($i=1; $i<=$totalPages; $i++):  
                                            if($i == 1):?>
                                            <li class='active'   id="<?php echo $i;?>"><a style="font-size: 18px;" href='../Models/ticket_model.php?token=view&adminid=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li> 
                                            <?php else:?>
                                            <li id="<?php echo $i;?>" ><a style="font-size: 20px;"  href='../Models/ticket_model.php?token=view&adminid=<?php echo $admin_id; ?>&page=<?php echo $i; ?>'><?php echo $i;?></a></li>
                                        <?php endif;?>          
                                <?php endfor;endif;?>
                                </ul>
                            </nav>

                </div>
                    </div>
                </div>
            </div>
             <?php } ?>
        <!-- </div> -->
    </div>

    </div>
</div>

<div class="row modal" id="prblmDiv" >
    <div class="col-md-4"></div>
    <div class="col-md-4 modal-contenttkt">
        <span class="close" id="closePrblm" style="color: #000; font-size: 22px">
            <!-- <i class="material-icons">clear</i></span> -->
            <i class="fa fa-close"></i></span>

        <h4><b>Add Problems Under This Category</b></h4>
        <div class="form-group label-floating is-empty">
            <select name="problemShow" id="problemShow" class="form-control" style="width: 100%;">
                <option value="null">Select Problem</option>
            </select>
            
        </div>
        <table class="table table-bordered" id="showUpPrbByCat">
            <thead>
                <th width="10%"><b>ID</b></th>
                <th width="80%"><b>Problem</b></th>
                <!-- <th width="20%"><b>Classification</b></th> -->
                <th width="10%"><b>Action</b></th>
            </thead>

            <tbody>
<!--                 <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr> -->
            </tbody>
                

        </table>
        <button type="submit" id="submitPrblm"  class="btn btn-primary" style=" background-color: green; box-shadow: 1px 1px 5px #5c5c5c;  color: #fff;  padding: 7px">
            <font size='2'><b>
                <!-- <i class="material-icons">save</i> -->
                <i class="fa fa-save" > </i> 
                 Submit </b>
            </font>
        </button>
    </div>
</div>

<!-- <div class="row modal">
    <div class="modal-contenttkt"> 
        <span class="close" id="closepdtinfoTkt" style="color: #000; font-size: 22px"><i class="material-icons">clear</i></span>
        
        <div class="col-md-8" id="prbDiv" style="display: none;">
           <div class="form-group label-floating is-empty">
                <select name="problem" id="problem" class="form-control" style="width: 100%">
                    <option value="null">Select Problem</option>
                </select>
                <span class="material-input" id="showprblmtopic"></span>
            </div>
        </div>
        <div class="col-md-4">
            <span id="addProblems">
        </div>
</div>
 -->
<?php
                                    
    if($type == "User" || $type == "Common"){

?>
        <script type="text/javascript">
            $("#prioritydiv").hide();
            $("#pdtdivtkt").hide();
            $("#problemdiv").hide();
            $("#prblminfoDiv").hide();
            $("#prbDiv").hide();
            $("#stfinfdivtkt").hide();
            $("#staffheadingtkt").hide();
            $("#problemdiv").css("margin-left","1%");
            $("#prbdescdiv").css("margin-left","2%");
            $("#cntctemaildivtkt").css("margin-left","1%");

            $("#problmdesc").focus();

        </script>
<?php
}
?>

<input type="hidden" id="loginidtkt" name="loginidtkt" value="<?php echo $_SESSION['login_user']; ?> ">
<input type="hidden" id="usertype2tkt" name="usertype2tkt" value="<?php echo $type; ?> ">

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/4.7.9/tinymce.min.js"></script> -->
<!--<script src="../assets/newjs/tinymce/js/tinymce/tinymce.min.js"></script>-->

<script>
    // tinymce.init({
    //   selector: 'textarea#problmdesc',
    //   height: 50,
    //   menubar: false,
    //   toolbar: 'insert | undo redo |  formatselect | bold italic backcolor  | alignleft aligncenter alignjustify ',
    //
    //   plugins: [
    //     'advlist autolink lists link image charmap print preview anchor textcolor',
    //     'searchreplace visualblocks code fullscreen',
    //     'insertdatetime media table contextmenu paste code help wordcount'
    //   ],
    //   // toolbar: 'insert | undo redo |  formatselect | bold italic backcolor  | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
    //   // content_css: [
    //   //   '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
    //   //   '//www.tinymce.com/css/codepen.min.css']
    // });

</script>

<script type="text/javascript">
    $( document ).ready(function() {
          function setHeight() {
            windowHeight = $(window).innerHeight();
            $('#notfiPanel').css('max-height', windowHeight/1.3);
          };
          setHeight();
          
          $(window).resize(function() {
            setHeight();
          });

        $("#crtTktPopUP").on('click', function(){

            loadTypeTkt("null");
            $("#crtTkt").fadeIn(300);
            $("#crtTkt").css("display","block"); 
            $("#problmdesc").focus();
            
        });

        $("#closeModal").on('click', function() {
            $("#crtTkt").css("display","none"); 
        });

        $("#pointAhref").on('click', function() {

            // getTodayPoint();
            getMonthlyPoint();
            getYearlyPoint();
            getTotalPoint();
        });

        $("#AvgAhref").on('click', function() {

            getMonthAvgTime();
            getYearAvgTime();
            getTotalAvgTime();
        });

        window.onclick = function(event) {
            if (event.target == modal) {
               $("#crtTkt").css("display","none"); 
            }
        }


        if($("#staff_idTkt").val().trim() != "" &&  $("#callerid").val().trim() != "" ){
            staffinfoTkt($("#staff_idTkt").val().trim());

        }


        var userid = $("#session_name").val().trim();
        var queryString = 'token=getinfo&userid='+userid;

        var lastNotificaitonID = 0;

        jQuery.ajax({

            url: "../Models/useraction_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                // $("#dialog").dialog('open');
                // $("#profiledata").html(response);
                var obj = JSON.parse(response);
                $("#idprof").text(obj.id);
                $("#userfullname").text(obj.fullname);
                $("#idtype").text(obj.id+" ("+obj.type+")");
                $("#locationuser").text(obj.location+"/"+obj.building);
               
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });




        loadNotification(userid,0);

        getTodayRefreshingPoint();
        getTodayAvgTime();





        function loadNotification(userid, lastid){

            // var userid = $("#seesion_name").val().trim();
            // alert(userid);
            var token="count";
            var queryString = 'userid='+userid+'&token='+token;

            jQuery.ajax({
                url: "../Models/notification_model.php",
                data:queryString,
                type: "POST",
                success:function(response){
                    // console.log(response.trim());
                    $('#unseenBadge').text(response.trim());
                    if(response.trim() != "0"){
                        $("#unseenBadge").effect( "bounce", 
                                {times:3}, 500 );
                    }

                },
                error:function (xhr, ajaxOptions, thrownError){

                }
            });

            var token="notview";
            var queryString = 'userid='+userid+'&token='+token+'&lastid='+lastid;
                // alert(queryString);

            jQuery.ajax({
                url: "../Models/notification_model.php",
                data:queryString,
                type: "POST",
                success:function(response){

                    // var srchID='something';
                    // var exists=$('#myList li:contains('+searchWord+')').length;// see if element(s) exists that matches by checking length

                    // if( !exists){
                    // // code when search doesn't exist
                
                    // if($('#notfiPanel').html() != response)

                    
                    

                    $('#notfiPanel').html(response);

                    
                    var getdata = $('#notfiPanel li a:first-child').attr("href");
                    // alert($("#notfiPanel li:first-child a").text());
                    var notifIdTxt = getdata.split("&");
                    var notifyId = notifIdTxt[2].split("=");
                    // if(lastNotificaitonID == parseInt(notifyId[1])){
                    //     lastNotificaitonID = 0;
                    // //     // demo.showNotification('top','center',$('#notfiPanel li a:first-child').attr("href"),'2');
                    // }else{
                    if(notifyId[1] > lastNotificaitonID && lastNotificaitonID  > 0){
                        var link  = $('#notfiPanel li a:first-child').attr("href");
                        // demo.showNotification('bottom','left',$('#notfiPanel li a:first-child').attr("href"),'2');
                        var fullNotifyText = $('#notfiPanel li #'+notifyId[1]+'').text();
                        fullNotifyText = fullNotifyText.split(".");
                        demo.showNotification('bottom','left','<a href='+link+
                            '><b style="font-size:15px;">'+fullNotifyText[0]+
                            '</b><br><span style="font-size:13px;">'+fullNotifyText[1]+
                            '</span><br><i class="pull-right" style="font-size:11px;"> '+fullNotifyText[2]+'</i></a>','2');

                    }
                    lastNotificaitonID = parseInt(notifyId[1]);

                    // }
                },
                error:function (xhr, ajaxOptions, thrownError){

                }
            });

        


        }

 

 
// // submit form and get new records
 
// $('#comment_form').on('submit', function(event){
//  event.preventDefault();
 
//  if($('#subject').val() != '' && $('#comment').val() != '')
 
//  {
 
//   var form_data = $(this).serialize();
 
//   $.ajax({
 
//    url:"insert.php",
//    method:"POST",
//    data:form_data,
//    success:function(data)
 
//    {
 
//     $('#comment_form')[0].reset();
//     load_unseen_notification();
 
//    }
 
//   });
 
//  }
 
//  else
 
//  {   
//   alert("Both Fields are Required");
//  }
 
// });
 
// // load new notifications
 
// $(document).on('click', '.dropdown-toggle', function(){
 
//  $('.count').html('');
 
//  load_unseen_notification('yes');
 
// });
 
    // setInterval(function(){
        var getElement = document.getElementById('notfiPanel');

        if (document.activeElement === getElement) {
               
        }else{
            // alert(lastNotificaitonID);

            // $('#notfiPanel').html('<div style="background-color: rgb(18, 114, 184);  padding-top: 5px; padding-bottom: 5px; box-shadow: 1px 1px 2px #ccc; margin-bottom: 5px;" id="123"> <a href="#" > <center> <span id="title" style="font-size: 16px; color: #fff"><b> See All Notifcation </b></span> </center> </a>   </div>');
            loadNotification(userid,lastNotificaitonID);
            getTodayRefreshingPoint();
            getTodayAvgTime();
        }
        // alert($("#notfiPanel li").is(":focus"));
        // if ($("#notfiPanel").is(":focus")) {

        // }else{
        //     
        // }
        
     
    // }, 25000);
 

   });
</script>
<script>

    function logout(){

        var userid = 0;
        var queryString = 'token=logout&userid='+userid;
        jQuery.ajax({

            url: "../Models/useraction_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                // $("#datatable").html(response);
              // alert(response);
              window.location.replace(response);
              var isshow = localStorage.getItem('isshow');
              if (isshow == null) {
                // alert("null");
              }else{
                // alert("123");
                localStorage.removeItem('isshow');
              }
                
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });
    }
    function getInfo(){
        
        var userid = $("#session_name").val().trim();
        var queryString = 'token=getinfo&userid='+userid;
        jQuery.ajax({

            url: "../Models/useraction_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                // $("#dialog").dialog('open');
                // $("#profiledata").html(response);
                var obj = JSON.parse(response);
                $("#userid12").text(obj.id);
                $("#username").text(obj.fullname);
                $("#useremail").text(obj.email);
                $("#usercontact1").text(obj.contact1);
                $("#usercontact2").text(obj.contact2);
                $("#userdesg").text(obj.desg);
                $("#usertype").text(obj.type);
                $("#userloc").text(obj.location);
                $("#usercompany").text(obj.company);
                $("#userbuilding").text(obj.building);
                $("#userdept").text(obj.dept);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
    }  

    // function getTodayPoint(){


    //     var userid = $("#session_name").val().trim();
    //     var queryString = 'token=getTodayPoint&staffid='+userid;

    //     jQuery.ajax({

    //         url: "../Models/dashboard_model.php",
    //         data:queryString,
    //         type: "POST",
    //         success:function(response){
                
    //             $("#totaTodayPoint").text(response.trim());
               
    //         },
    //         error:function (xhr, ajaxOptions, thrownError){

    //         }
    //     });

    // }

    function getTodayRefreshingPoint(){


        var userid = $("#session_name").val().trim();
        var queryString = 'token=getTodayPoint&staffid='+userid;

        jQuery.ajax({

            url: "../Models/dashboard_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                
                $("#totalpoint").text(response.trim());
               
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });

    }

     function getMonthlyPoint(){


        var userid = $("#session_name").val().trim();
        var queryString = 'token=getMonthlyPoint&staffid='+userid;

        jQuery.ajax({

            url: "../Models/dashboard_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                
                $("#totalMonthPoint").text(response.trim());
               
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });

    }


     function getYearlyPoint(){


        var userid = $("#session_name").val().trim();
        var queryString = 'token=getYearPoint&staffid='+userid;

        jQuery.ajax({

            url: "../Models/dashboard_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                
                $("#totalYearPoint").text(response.trim());
               
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });

    }


     function getTotalPoint(){


        var userid = $("#session_name").val().trim();
        var queryString = 'token=getTotalPoint&staffid='+userid;

        jQuery.ajax({

            url: "../Models/dashboard_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                
                $("#Fulltotalpoint").text(response.trim());
               
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });

    }


    function getTodayAvgTime(){


        var userid = $("#session_name").val().trim();
        var queryString = 'token=getTodayAvgTime&staffid='+userid;

        jQuery.ajax({

            url: "../Models/dashboard_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                
                console.log(response.trim());
                $("#todayAvgTime").text(response.trim());
               
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });

    }

    function getMonthAvgTime(){


        var userid = $("#session_name").val().trim();
        var queryString = 'token=getMonthAvgTime&staffid='+userid;

        jQuery.ajax({

            url: "../Models/dashboard_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                
                console.log(response.trim());
                $("#totalMonthAvgTime").text(response.trim());
               
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });

    }

    function getYearAvgTime(){


        var userid = $("#session_name").val().trim();
        var queryString = 'token=getYearAvgTime&staffid='+userid;

        jQuery.ajax({

            url: "../Models/dashboard_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                console.log(response.trim());
                $("#totalYearAvgTime").text(response.trim());
               
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });

    }


    function getTotalAvgTime(){


        var userid = $("#session_name").val().trim();
        var queryString = 'token=getTotalAvgTime&staffid='+userid;

        jQuery.ajax({

            url: "../Models/dashboard_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                
                console.log(response.trim());
                $("#FulltotalAvgTime").text(response.trim());
               
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });

    }

</script>
<script type="text/javascript">
    // Get the modal
    var modal = document.getElementById('myModal');

    // Get the button that opens the modal
    // var btn = document.getElementById("myBtn");
    var btn = document.getElementById("profile");

    // Get the <span> element that closes the modal
    var span = document.getElementById("closeprf");

    // When the user clicks the button, open the modal 
    btn.onclick = function() {
        modal.style.display = "block";
        getInfo();
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>
<script>


function myFunction() {
    var x = document.getElementById("myTopnav");
    if (x.className === "topnav") {
        x.className += " responsive";
    } else {
        x.className = "topnav";
    }
}
</script>








<!-- Create Ticket JavaScript -->


<script src="../assets/js/vendor/jquery.sortelements.js" type="text/javascript"></script>
<script src="../assets/js/jquery.bdt.min.js" type="text/javascript"></script>

<script>

    function openPdtUpdate(){
        window.open("home.php?token=UHJvZHVjdFU=&pdtcode="+$("#showpdtid").text().trim(),"_blank");
        // http://172.17.107.145/PRISM/Project/Views/home.php?token=UHJvZHVjdFU=
    }

    
    $(window).resize(function(){
        $('#bootstrap-table2').css('height', $(window).height()/1.7);
        $('#bootstrap-table2').css('overflow','auto');
    });

    $( document ).ready( function () {

        $('#bootstrap-table2').css('height', $(window).height()/1.7);
        $('#bootstrap-table2').css('overflow','auto');
        $("#staff_idTkt").focus();

        $("form").submit(function(){
            //alert('Form is submitting....');
            // Or Do Something...
            return false;
        });
        $( "form" ).keypress(function() {
          return event.keyCode != 13;
        });


        $("#prblmtype").select2({
                  // data: country
        });
        $("#problemShow").select2({
                  // data: country
        });
        $("#priority").select2({
                  // data: country
        });
        $("#prbltopic").select2({
                  // data: country
        });
        $("#classify").select2({
                  // data: country
        });
        $("#prblmtype").next(".select2").find(".select2-selection").focus(function() {
            $("#prblmtype").select2("open");
        });
        $("#prbltopic").next(".select2").find(".select2-selection").focus(function() {
            $("#prbltopic").select2("open");
        });
        $("#classify").next(".select2").find(".select2-selection").focus(function() {
            $("#classify").select2("open");
        });
        $("#priority").next(".select2").find(".select2-selection").focus(function() {
            $("#priority").select2("open");
        });
        $("#problemShow").next(".select2").find(".select2-selection").focus(function() {
            $("#problemShow").select2("open");
        });
    
    
        $("#prblmtype").on("select2:select", function (e) { 
            $("#problemShow").prop('disabled', false);
            var type_id = $("#prblmtype option").filter(":selected").val().trim();
            var type = $("#prblmtype option").filter(":selected").text().trim();

            if(type_id == 1){
                $("#productDiv").hide();
            }

            // loadPrbTopicTkt(type_id);
            // loadPrblmTkt(type_id);
            loadPrbTopicTkt(type_id);
            $("#problemShow").prop('disabled', false);

        });
        $("#prbltopic").on("select2:select", function (e) { 
            $("#problemShow").prop('disabled', false);
            var topic_id = $("#prbltopic option").filter(":selected").val().trim();
            var topic = $("#prbltopic option").filter(":selected").text().trim();
            

            if(topic_id != "null"){
                // loadPrblmTkt(topic_id);

                loadPrblmbyTopicTkt(topic_id);
                // $("#putProblems").val("");
                // $('#showUpPrbByCat tbody').empty();
                $("#problemShow").prop('disabled', false);
                $('#prblmDiv').fadeIn(300);
                $("#prblmDiv").css("display","block");

            }
            

        });

        $("#closePrblm").on("click" , function(){
            $("#prblmDiv").css("display","none");
        });

        $("#problemShow").on("select2:select", function (e) { 
            // $("#problemShow"/\).prop('disabled', true);
            var prb_id = $("#problemShow option").filter(":selected").val().trim();
            var prb = $("#problemShow option").filter(":selected").text().trim();
            // loadPrbTopicTkt(prb_id);
            // $("#problemShow").prop('disabled', false);
            // <tbody id="showUpPrbByCat">                <tr>
            //         <td></td>
            //         <td></td>
            //         <td></td>
            //     </tr>
            // </tbody>
            check = true;

            $("#showUpPrbByCat tbody tr").each(function(){


                $(this).children('td:eq(0)').each(function(i){
                    var base = this;

                    if(prb_id == base.innerHTML.trim()){
                        // base.innerHTML.fadeIn(600);
                        // var getId = base.attr('id');
                        alert("Sorry!! Already Added On List");
                        $("#problemShow").select2().val("null").trigger("change");
                        check = false;
                    }
                
                
                });


            });
            if(prb_id == "null"){
                check = false;
            }


            if(check){
                var tds = '<tr id="prbCount'+prb_id+ '">';
                tds+= '<td id="id">';
                tds+= prb_id;
                tds+= '</td>';
                tds+= '<td id="prb">';
                tds+= prb;
                tds+= '</td>';
                var problems = prb_id+'#'+prb;
                tds+= "<td><a href='javascript:void(0);' onclick='removeProblem("+prb_id+");''><i class='fa fa-trash' style='font-size:24px'></i></a></td>";

                tds += '</tr>';
                if ($('#showUpPrbByCat tbody', this).length > 0) {
                    $('#showUpPrbByCat tbody', this).append(tds);
                } else {
                    $('#showUpPrbByCat tbody').append(tds);

                }
                // $("#problem option[value=" + prb_id + "]").detach();
                $("#problemShow").select2().val("null").trigger("change");
            }
            


        });
        // $("#classify").on("select2:select", function (e) { 
        //     var cllasi = $("#classify option").filter(":selected").val().trim();
        //     // alert(cllasi);
        //     if(cllasi == "Hardware")
        //         $("#pdt_code").focus().select();

        //     // $("#problemShow").prop('disabled', true);
        //     // var topic_id = $("#prbltopic option").filter(":selected").val().trim();
        //     // var topic = $("#prbltopic option").filter(":selected").text().trim();
        //     // loadPrblmTkt(topic_id);
        //     // $("#problemShow").prop('disabled', false);

        // });

        // $("#location").on("select2:select", function (e) { 
        //  loadBuildbuLoc("null");
        // });



        
    });

    function removeProblem(id) {

        // var prb = problems.split("#");
        // alert(problems);
         var x = confirm("Are you sure you want to delete ?");
         if(x){
            jQuery('#prbCount'+id).remove();
            // $("#problemShow").append(id);
            // $("#problem option[value=" + prb_id + "]").show();
            // $("#problemShow").select2('data', {id: prb[0], text: prb[1]});  
         }
    }

</script>

<script type="text/javascript">

   $( document ).ready(function(){

       // request permission on page load

        // loadData();
        $("#getstafftkt").click(function(event){
            getstafffTkt($("#staff_idTkt").val().trim());
        });

        $("#staff_id_listTkt").focusout(function(){
            $("#staff_id_listTkt").css("display","none");
        });


        $("#showContactNo").keyup(function (event) {
            if(event.keyCode == 13){

                queryString = 'token=updateStaff&user='+$("#staff_idTkt").val().trim()+'&email='+
                                '&contact='+$("#showContactNo").val().trim();
                jQuery.ajax({
                    url: "../Models/ticket_model.php",
                    data:queryString,
                    type: "POST",
                    success:function(response){
                        $("#msgForContact").html(response);
                    },
                    error:function (xhr, ajaxOptions, thrownError){

                    }
                });
            }
        });

        $("#showEmail").keyup(function (event) {
            if(event.keyCode == 13){
                queryString = 'token=updateStaff&user='+$("#staff_idTkt").val().trim()+'&contact='+
                                '&email='+$("#showEmail").val().trim();
                jQuery.ajax({
                    url: "../Models/ticket_model.php",
                    data:queryString,
                    type: "POST",
                    success:function(response){
                        $("#msgForEmail").html(response);
                    },
                    error:function (xhr, ajaxOptions, thrownError){

                    }
                });
            }
        });



    });

    function LoadTktCategoryType(){
        var token="showType";
        var queryString = '&token='+token;

        jQuery.ajax({
            url: "../Models/ticket_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                // console.log(response);

                $('#prblmtype').html(response);
                $("#prblmtype").select2().val(selectType.trim()).trigger("change")
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
        });

        $("#prioritydiv").hide();
        $("#pdtdivtkt").hide();
        $("#problemdiv").hide();
        $("#prblminfoDiv").hide();
        $("#prbDiv").hide();
        $("#stfinfdivtkt").hide();
        $("#staffheadingtkt").hide();
        $("#problemdiv").css("margin-left","1%");
        $("#prbdescdiv").css("margin-left","2%");
        $("#cntctemaildivtkt").css("margin-left","1%");

        $("#problmdesc").focus();
    }
     

    function loadTypeTkt(selectType){
        if(selectType == "")
            selectType = "null";

        var userid = $("#loginidtkt").val().trim();
        
        var usert = $("#usertype2tkt").val().trim();
        // if(selectType != "null"){
        //     $("#prioritydiv").hide();
        //     $("#pdtdivtkt").hide();
        //     $("#problemdiv").hide();
        //     $("#prblminfoDiv").hide();
        //     $("#prbDiv").hide();
        //     $("#stfinfdivtkt").hide();
        //     $("#staffheadingtkt").hide();
        //     $("#problemdiv").css("margin-left","1%");
        //     $("#prbdescdiv").css("margin-left","2%");
        //     $("#cntctemaildivtkt").css("margin-left","1%");

        //     $("#problmdesc").focus();
        // }
        if(usert == "User" || usert == "Common" ){

            LoadTktCategoryType();

        }else{
            var token="getinfo";
            var queryString = 'userid='+userid+'&token='+token;

            jQuery.ajax({
                url: "../Models/useraction_model.php",
                data:queryString,
                type: "POST",
                success:function(response){
                    // console.log(response);
                    var obj = JSON.parse(response);

                    // if(obj.deptID != selectType || selectType != "null"){
                    //     staffinfoTkt(userID);
                    //     $("#staff_idTkt").val(userID);
                    //     $("#staff_idTkt").prop('disabled', true);
                    //     loadUserDataTkt();
                    //     LoadTktCategoryType();
                    // }
                    // else{
                    //     $('#prblmtype').append("<option selected value='"+obj.deptID+"'>"+obj.dept+"</option>");
                    //     // console.log(obj.deptID);
                    //     // $('#prblmtype').html(response);
                    //     var type_id = $("#prblmtype option").filter(":selected").val().trim();
                    //     var type = $("#prblmtype option").filter(":selected").text().trim();
                    //     // alert(type);
                    //     loadPrbTopicTkt(obj.deptID);
                    //     // loadPrblmTkt(obj.deptID);
                    // }
                     $('#prblmtype').append("<option selected value='"+obj.deptID+"'>"+obj.dept+"</option>");
                        // console.log(obj.deptID);
                        // $('#prblmtype').html(response);
                        var type_id = $("#prblmtype option").filter(":selected").val().trim();
                        var type = $("#prblmtype option").filter(":selected").text().trim();
                        // alert(type);
                        loadPrbTopicTkt(obj.deptID);
                        // loadPrblmTkt(obj.deptID);
                },
                error:function (xhr, ajaxOptions, thrownError){

                }
            });
        }
        

  //       var type_id = $("#prblmtype option").filter(":selected").val().trim();
        // var type = $("#prblmtype option").filter(":selected").text().trim();
        // alert(type);
        // loadPrblmTkt(type_id);
        $("#problemShow").prop('disabled', false);

    }
    // function loadPrbTopicTkt(value){
    //  var token="showPrbTopic";
 //        var queryString = 'token='+token+"&prblm="+value;
    //      // alert(queryString);
    //  jQuery.ajax({
    //      url: "../Models/ticket_model.php",
    //      data:queryString,
    //      type: "POST",
 //            success:function(response){
 //             console.log(response);
 //             var getstring = response.split("#");
 //                // $('#showprblmtopic').html("<b> Category 1: </b>"+getstring[0]+"<br><b>Category 2: </b>"+getstring[1]);
 //            },
 //            error:function (xhr, ajaxOptions, thrownError){

 //            }
 //          });
    // }

/// After Changing . Old was Problem now by Problem Category

    function loadPrbTopicTkt(value){
        var token="showPrbTopic";
        var queryString = 'token='+token+"&type="+value;
            // alert(queryString);
        jQuery.ajax({
            url: "../Models/ticket_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                console.log(response);
                console.log('not found');
                console.log('not found');
                // var getstring = response.split("#");
                // $('#showprblmtopic').html("<b> Category 1: </b>"+getstring[0]+"<br><b>Category 2: </b>"+getstring[1]);
                $('#prbltopic').html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
    }
    function loadPrblmTkt(value){
        var token="showPrblm";
        var queryString = 'token='+token+"&type="+value;
            // alert(queryString);
        jQuery.ajax({
            url: "../Models/ticket_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                // console.log(response);
                $("#problemShow").html(response);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
    }
    function loadPrblmbyTopicTkt(value){
        var token="showPrblmbyT";
        var queryString = 'token='+token+"&topic="+value;
            // alert(queryString);
        jQuery.ajax({
            url: "../Models/ticket_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                // console.log(response);
                var optionVal = response.trim().split("#");
                var htm = optionVal[0].trim();
                // console.log(htm);
                $("#problemShow").html(htm);
                if(optionVal[1] == "Hardware"){
                    $("#pdt_codetkt").focus().select();
                    $("#warnPdtMSg").html("<font color='red' size=2>Please Confirm Product Info</font>")
                }else{
                    $("#warnPdtMSg").html("");
                }

            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
    }



// load staff
    function loadstaffTkt($data){
        var token="showstfid";
        var queryString = 'data='+$data+'&token='+token;
            // alert(queryString);
        jQuery.ajax({
            url: "../Models/ticket_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                // $("#datatable").html(response);
               
                $('#allstaffidTkt').val(response);
                // var obj = JSON.parse(response);
                // var shareInfoLen = obj.length;
    //             alert(obj[]);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
          });
    }
// load pdtcode
    function loadpdtcodeTkt($pdtcode){
        var token="allPdtCode";

        var staffid = $("#staff_idTkt").val().trim();
        // if($("#showCompany1").val().trim().length == 0 || $("#showCompany1").val().trim() == ""){
        //  aler(1);
        //  staffid = "";
        // }
        var queryString = 'pdtcode='+$pdtcode+'&staffid='+staffid+'&token='+token;
            // alert(queryString);
        jQuery.ajax({
            url: "../Models/ticket_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                console.log(response);
                $('#allpdtcodeTkt').val(response);
    //             var obj = JSON.parse(response);
                // var shareInfoLen = obj.length;
    //             alert(obj[]);
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
         });
    }

           
</script>
<!-- <script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script> -->
<script type="text/javascript">


</script>
    <script type="text/javascript">

    /// Custom Alert
function CustomAlertTkt() {
    this.show = function (dialog) {
        var winW = window.innerWidth;
        var winH = window.innerHeight;
        var dialogOverlay = document.getElementById('dialog-overlayttkt');
        var dialogBox = document.getElementById('dialog-boxtkt');

        dialogOverlay.style.display = "block";
        dialogOverlay.style.height = winH + "px";
        dialogBox.style.left = ((winW / 2) - (550 / 2)) + "px";
        dialogBox.style.top = "100px";
        dialogBox.style.display = "block";

        document.getElementById('dialog-box-headtkt').innerHTML = "<b><font color='#0DAF08'>Successfull Message.</font></b>";
        document.getElementById('dialog-box-bodytkt').innerHTML = dialog;
        document.getElementById('dialog-box-foottkt').innerHTML = '<button onclick="Alert.ok()">OK</button>';
    }
    this.ok = function () {
        this.hide();
        location.reload();
    }
    this.hide = function () {
        document.getElementById('dialog-boxtkt').style.display = "none";
        document.getElementById('dialog-overlayttkt').style.display = "none";
    }
}

var Alerttkt = new CustomAlertTkt();


</script>
<script src="../assets/newjs/jquery-2.1.1.min.js" type="text/javascript"></script>
<script type="text/javascript">
/// On page start


    $( document ).ready(function() {
        if ($('#ticketTypeText').length > 0) { 
            loadTypeTkt($("#ticketTypeText").val().trim());
        }else{
            loadTypeTkt("null");
        }
        // // loadTypeTkt($("#ticketTypeText").val().trim());
        // var a = $("#ticketTypeText").val().trim();
        // loadTypeTkt(a);

        $("#txtcontact").focus().select();

        
        var userID = $("#loginidtkt").val().trim();
        var userType = $("#usertype2tkt").val().trim();
        // alert(userID);

        // staffinfoTkt(userID);
        // $("#staff_idTkt").val(userID);

        loadDataSelTkt(userID,userType);

        // laodlocation();
        // loadbuilding();
        // loadcompany();
        
         // loadpdtcodeTkt();
        // loadstaffTkt();
        $("#hidnidname").css("display", "none");
        $("#loading").css("display", "none");
        // $("#loading").fadeOut("slow");
        // $("#loading").css("display", "none");

    });

    function loadDataSelTkt(userID,userType){
        if(userType == "User" || userType == "Common"){
            staffinfoTkt(userID);
            $("#staff_idTkt").val(userID);
            $("#staff_idTkt").prop('disabled', true);
            loadUserDataTkt();
        }
        else{
            loadData();
        }
    }
    // function loadsrcData(srctext){
    //     var adminid=$("#loginidtkt").val().trim();

    //     var userT = $("#usertype2tkt").val().trim();
    //     if(userT == "User" || userT == "Common"){
    //         var token="srcviewu";
    //         var queryString = 'token='+token+'&adminid='+adminid+'&srcvalue='+srctext.value.trim();
    //         console.log("../Models/product_assign_model.php?"+queryString);
    //         $("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
    //         $("#bootstrap-table2 #target-content").load("../Models/ticket_model.php?"+queryString );

    //         $("#srching").html('');

    //     }
    //     else{
    //         var token="srcview";
    //         var queryString = 'token='+token+'&adminid='+adminid+'&srcvalue='+srctext.value.trim();
    //         console.log("../Models/product_assign_model.php?"+queryString);
    //         $("#srching").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
    //         $("#bootstrap-table2 #target-content").load("../Models/ticket_model.php?"+queryString );

    //         $("#srching").html('');
    //     }
        
    // }
    function loadData(){
        var adminid=$("#loginidtkt").val().trim();

        // $("#staff_idTkt").parent().removeClass("label-floating");
        $('.pagination').pagination({
            items: <?php echo $totalRow;?>,
            itemsOnPage: <?php echo $limit;?>,
            cssStyle: 'light-theme',
            currentPage : 1,
            onPageClick : function(pageNumber) {
                // if(pageNumber <=0 )
                //  pageNumber = 0;
                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                $("#bootstrap-table2 #target-content").load("../Models/ticket_model.php?token=view&adminid="+adminid+"&page=" + pageNumber);
                $("#srchinggg").html('');
                $('#target-content > td:nth-child(10)').hide();

            },
            onInit :function() {
                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                $("#bootstrap-table2 #target-content").load("../Models/ticket_model.php?token=view&adminid="+adminid+"&page=" + 1);
                $("#srchinggg").html('');
                $('#target-content > td:nth-child(10)').hide();
            }
        });
    }
    function loadUserDataTkt(){
        var adminid=$("#loginidtkt").val().trim();
        $('.pagination').pagination({
            items: <?php echo $totalRow;?>,
            itemsOnPage: <?php echo $limit;?>,
            cssStyle: 'light-theme',
            currentPage : 1,
            onPageClick : function(pageNumber) {
                // if(pageNumber <=0 )
                //  pageNumber = 0;
                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                $("#bootstrap-table2 #target-content").load("../Models/ticket_model.php?token=viewu&adminid="+adminid+"&page=" + pageNumber);
                $("#srchinggg").html('');
                $('#target-content > td:nth-child(10)').hide();

            },
            onInit :function() {
                $("#srchinggg").html('<svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg>');
                $("#bootstrap-table2 #target-content").load("../Models/ticket_model.php?token=viewu&adminid="+adminid+"&page=" + 1);
                $("#srchinggg").html('');
                $('#target-content > td:nth-child(10)').hide();
            }
        });
    }





</script>


<?php
    // if($is_update){
?>
<script type="text/javascript">
    /// Data EDIT Delete
    $( document ).ready(function(){

        $("#bootstrap-table2").on('click','.edit',function(){

            $("#bootstrap-table2 tr:even").css("background-color", "#fff");
            $("#bootstrap-table2 tr:odd").css("background-color", "#f4f4f4");
            var currentRow=$(this).closest("tr"); 
            var userType = $("#usertype2tkt").val().trim();


            if(userType == "User" || userType == "Common"){

                var userID = $("#loginidtkt").val().trim();
                $("#problmdesc").focus();
                var ticketcodeID=currentRow.find("td:eq(0)").text();
                var brkTktIdCode = ticketcodeID.split("#");
                $("#hidnticketID").text(brkTktIdCode[0]);
                // var staff_id=currentRow.find("td:eq(2)").text();
                // staffinfoTkt(userID);

                var prbtype=currentRow.find("td:eq(2)").text();
                var prblmdesc = currentRow.find("td:eq(3)").text();

                var problem=currentRow.find("td:eq(8)").text();

                var prbtt = prbtype.split("#");
                // alert(prbtt[1]);

                currentRow.css("background","#D9FAA5");

                $("#prblmtype").show();
                $("#prblmtype").select2().val(prbtt[1].trim()).trigger("change");

                $("#problmdesc").val(prblmdesc);
                $("#problmdesc").parent().removeClass("label-floating");

                $("#create1").prop('disabled', true);
                $("#update1").prop('disabled', false);

            }
            else{

                $("#staff_idTkt").focus();
                var ticketcodeID=currentRow.find("td:eq(0)").text();
                var brkTktIdCode = ticketcodeID.split("#");
                $("#hidnticketID").text(brkTktIdCode[0]);

                var staff_id=currentRow.find("td:eq(1)").text();
                // alert(staff_id);
                $("#staff_idTkt").val(staff_id);
                // alert(staff_id);
                staffinfoTkt(staff_id);
                // var product_code=currentRow.find("td:eq(3)").text().trim();
                // alert(product_code);
                // if(product_code!="")
                //      pdtinfoTkt(product_code);
                // else
                //     $("#pdt_code").val("");
                // $("#entPDtIDtkt").removeClass("label-floating");

                var prblmdesc = currentRow.find("td:eq(3)").text();
                // var priority=currentRow.find("td:eq(9)").text().trim();
                $("#problmdesc").val(prblmdesc);
                $("#problmdesc").parent().removeClass("is-empty");

                var prbtype=currentRow.find("td:eq(2)").text();
                // var prbtopic=currentRow.find("td:eq(5)").text();
                // var problem=currentRow.find("td:eq(6)").text();
                // alert(prbtype);
                //       var problemtopic=currentRow.find("td:eq(6)").text();

                // var pdtcode_break = product_code.split("#");
                var example = prbtype;
                var tokens = example.split(/\n+/);
                // console.log(tokens.length);
                var count = 0;
                for(var x = 0; x < tokens.length; x++){
                    if(tokens[x].trim() != ""){
                        // alert(tokens[x]); 
                        count ++;
                        var getToken = tokens[x].split(":");
                        var finalTkn = getToken[1].trim();

                        if(getToken[0].trim() == 'P.T'){
                            var prbtype = finalTkn.split("#");
                            // alert(prbtype[1]);
                            $("#prblmtype").select2().val(prbtype[1].trim()).trigger("change");
                        }
                        // else if(getToken[0].trim() == 'P'){
                            
                        //     var problem = finalTkn.split("#");
                        //     // alert(problem[1]);
                        //     if(problem[1] == 0)
                        //         $("#problemShow").select2().val("null").trigger("change");
                        //     else
                        //         $("#problemShow").select2().val(problem[1].trim()).trigger("change");
                        // } 
                        else if(getToken[0].trim() == 'P.TO'){
                            
                            var problemTopic = finalTkn.split("#");
                            // alert(problem[1]);
                            if(problemTopic[1] == 0)
                                $("#prbtopic").select2().val("null").trigger("change");
                            else
                                $("#prbtopic").select2().val(problemTopic[1].trim()).trigger("change");
                        }
                        else if(getToken[0].trim() == 'PDT'){
                            alert(getToken[1].trim());
                            // if(getToken[1].trim() == "")
                            //      pdtinfoTkt(getToken[1].trim());
                            // else
                            //     $("#pdt_code").val("");

                            $("#entPDtIDtkt").removeClass("label-floating");
                        }
                        // else if(getToken[0].trim() == 'P'){
                        //  var prbtype = tokens[x].trim().split("#");
                        //  alert(prblmtype[1]);
                        //  $("#prblmtype").select2().val(prbtype[1].trim()).trigger("change");
                        // }
                    }
                }
                 // var prbtype = prbtype.split("#");
                 // var prbtopic = prbtopic.split("#");
                 // var prb = problem.split("#");
                 // alert(prbtt[1]);
                 // alert(priority.trim());
                currentRow.css("background","#D9FAA5");
                // $("#priority").select2().val("high").trigger("change");
                // $("#prblmtype").select2().val(prbtt[1].trim()).trigger("change");
                // $("#showprblmtopic").select2().text(prbtt[2]).trigger("change");
                // $("#problemShow").select2().val(prb[1]).trigger("change");
               

                // $("#assignid").val(id);
                // $("#pdtidserial").val(pdtcode_break[0]);
                // $("#staff_idTkt").val(staff_id);
                // $("#staff_idTkt").focus().select();
                // $("#problmdesc").val(remarks);

                //       var pdtidserial = document.getElementById('pdtidserial');
                // var pdtTktOptionVal = document.getElementById('pdt_id_list');

                $("#create1").prop('disabled', true);
                $("#update1").prop('disabled', false);

            }
            

             

             
             
             

        });

        $("#bootstrap-table2").on('click','.view',function(){
            $("#bootstrap-table2 tr:even").css("background-color", "#fff");
             $("#bootstrap-table2 tr:odd").css("background-color", "#f4f4f4");
             var currentRow=$(this).closest("tr"); 


             
             var ticketcodeID=currentRow.find("td:eq(0)").text();
             var brkTktIdCode = ticketcodeID.split("#");
             var ticketID=brkTktIdCode[1];
             var ticketcode=brkTktIdCode[0];
             // var staff_id=currentRow.find("td:eq(2)").text();


                window.open("home.php?token=Vmlld1RpY2tldA==&tid="+ticketcode+"&id="+ticketID+"","_self");
             // <a href="'">
             

        });
    });

  </script>
 <?php
    // }
    // else{
?> 
<!-- <script type="text/javascript">
    $(document).ready(function(){

        $("#bootstrap-table2").on('click','.edit',function(){
             demo.showNotification('top','center','<b>You have no permission to update data.</b>','3');
        });
    }); 
</script> -->
<?php
    // }
    // if($is_delete){
?>
   <script type="text/javascript">
    // var check_dlt = false;
    function DeleteConfirmTkt() {
        this.show23 = function (dialog, queryString) {
            var winW = window.innerWidth;
            var winH = window.innerHeight;
            var dialogOverlay = document.getElementById('dialog-overlayttkt');
            var dialogBox = document.getElementById('dialog-boxtkt');

            dialogOverlay.style.display = "block";
            dialogOverlay.style.height = winH + "px";
            dialogBox.style.left = ((winW / 2) - (550 / 2)) + "px";
            dialogBox.style.top = "100px";
            dialogBox.style.display = "block";

            document.getElementById('dialog-box-headtkt').innerHTML = "<b><font color='#E5250A'>Delete Warning !!!</font></b>  ";
            document.getElementById('dialog-box-bodytkt').innerHTML = dialog;
            document.getElementById('dialog-box-foottkt').innerHTML =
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
                url: "../Models/ticket_model.php",
                data:queryString,
                type: "POST",
                success:function(response){
                    // console.log(response);
                    if (response.trim() == "true") {
                        // $("#outputMessage").html("<font color='green' size='3'>Brand Deleted Successfully</font>");
                        demo.showNotification('top','center','Ticket Successfully Removed.','3');
                        loadData();
                        
                    }else{
                        // $("#outputMessage").html("<font color='red' size='3'>Brand Deleted Unsccessfully</font>");
                        demo.showNotification('top','center','Couldnot Remove this Ticket! Okease Try Again','4');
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
            document.getElementById('dialog-boxtkt').style.display = "none";
            document.getElementById('dialog-overlayttkt').style.display = "none";
        }
        // return check_dlt;
    }

    var delConfirm = new DeleteConfirmTkt();

    $( document ).ready(function(){
        $("#bootstrap-table2").on('click','.delete',function(){

             
             var currentRow=$(this).closest("tr"); 


             var tktcode=currentRow.find("td:eq(1)").text();

            
             // var x = confirm("Are you sure want to restore this product <"+product_code+"> from this Staff : "+staff_name+" ?");
             var token="delete";

             var queryString = 'tkt='+tktcode+'&token='+ token;

             // alert(queryString);
             
                
            delConfirm.show23("Are you sure want to delete this <b>Ticket: "+tktcode+" </b>?",queryString);
                

        });
});
</script>
<?php
    // }
    // else{

?>
<!-- <script type="text/javascript">
    $(document).ready(function(){

        $("#bootstrap-table2").on('click','.delete',function(){
             demo.showNotification('top','center','<b>You have no permission to delete data.</b>','3');
        });
    }); 
</script> -->
<?php
    // }
?>

<script type="text/javascript">
   $( document ).ready(function(){

        // var imgcheck = $("#hrisImage").width;    

        // if (imgcheck==0) {
        //   alert("You have a zero size image");
        // } else { 
        //   //execute the rest of code here 
        // }

        // var imgurl = 'http://hris.prangroup.com/Content/Employee/Emp/<?php echo $admin_id ?>/<?php echo $admin_id ?>-0.jpg';
        // // alert(imgurl);
        // $('#hrisImage').load(imgurl, function(response, status, xhr) {
        //     if (status == "error") 
        //         $(this).attr('src', '../assets/img/user.png');
        //     else
        //         $(this).attr('src', imgurl);
        // });
       
        // $("#hrisImage").error(function () { 
        //     alert(13);
        //     $(this).hide();            
        //     $(this).style("display","none");       
        //     $("#defaultImg").style("display","inline");       
        // });

        $("#create1").on('keyup', function (e) {
            if (e.keyCode == 13) {
                tinyMCE.triggerSave();
                savetktdata();
            }
        });
        $("#update1").on('keyup', function (e) {
            if (e.keyCode == 13) {
                updatedata();
            }
        });

        $("#create1").click(function(event){

            tinyMCE.triggerSave();
            savetktdata();
        });
        $("#update1").click(function(event){
            updatedata();
        });
        $("#submitPrblm").click(function(event){
            var problems = [];

            $(tinymce.get('problmdesc').getBody()).html("<b>Problems</b>");
           
            $('#showUpPrbByCat tbody tr').each(function() {
                var $this = $(this);

                $(tinymce.get('problmdesc').getBody()).append("<li>"+$this.find('#prb').text()+"</li>");
                // $("#problmdesc").val($("#problmdesc").val()+"<br>"+$this.find('#prb').text());

                problems.push({
                  'id' : $this.find('#id').text(),
                  'prblm' : $this.find('#prb').text()
                  
                });
            });

            var prblms = JSON.stringify(problems);
            // alert(prblms);
            $("#putProblems").val(prblms);

            $("#prblmDiv").css("display","none");

        });
        $("#showProblemInfo").click(function(event){
            $('#prblmDiv').fadeIn(300);
            $("#prblmDiv").css("display","block");
        });
   });
  
 function UpdateConfirmTkt() {
        this.show23 = function (dialog, queryString, check) {
            var winW = window.innerWidth;
            var winH = window.innerHeight;
            var dialogOverlay = document.getElementById('dialog-overlayttkt');
            var dialogBox = document.getElementById('dialog-boxtkt');

            dialogOverlay.style.display = "block";
            dialogOverlay.style.height = winH + "px";
            dialogBox.style.left = ((winW / 2) - (550 / 2)) + "px";
            dialogBox.style.top = "100px";
            dialogBox.style.display = "block";

            document.getElementById('dialog-box-headtkt').innerHTML = "<b><font color='#E5250A'>Update Warning !!!</font></b>";
            document.getElementById('dialog-box-bodytkt').innerHTML = dialog;
            document.getElementById('dialog-box-foottkt').innerHTML =  
                '<button onclick="upConfirm.yes(\'' + queryString + '\',\'' + check + '\');">Yes</button> <button onclick="upConfirm.no();">No</button>';

        }
        this.no = function () {
            $(".bubbles-wrapper").css("display", "none");
            this.hide();

            // return false;
        }
        this.yes = function (queryString, check) {
            // alert(queryString);
            this.hide();
            var checkdelete = "false";
            
         }
        this.hide = function () {
            document.getElementById('dialog-boxtkt').style.display = "none";
            document.getElementById('dialog-overlayttkt').style.display = "none";
        }
        // return check_dlt;
    }

    var upConfirm = new UpdateConfirmTkt();
/// Save Method
 function savetktdata(){
        $(".bubbles-wrapper").css("display", "inline");

        var pdtcode=$("#pdt_codetkt").val().trim();
        var pdtsl=$("#showpdtsl1").val().trim();
        var staffid=$("#staff_idTkt").val().trim();
        var email=$("#txtemail").val().trim();
        var contact=$("#txtcontact").val().trim();
        var compnayName=$("#showCompany").text().trim();
        var company=$("#showCompany1").val().trim();
        var deptName=$("#showDept").text().trim();
        var dept=$("#showDept1").val().trim();
        var locationName=$("#showLoc").text().trim();
        var location=$("#showLoc1").val().trim();
// alert(1);
        var Classification=$("#classify option").filter(":selected").val().trim();
        var prblmtypeText=$("#prblmtype option").filter(":selected").text().trim();
        var prblmtype=$("#prblmtype option").filter(":selected").val().trim();
        var prbtopicText=$("#prbltopic option").filter(":selected").text().trim();
        var prbtopic=$("#prbltopic option").filter(":selected").val().trim();
        // var prblmText=$("#problem option").filter(":selected").text().trim();
        // var prblm=$("#problem option").filter(":selected").val().trim();
        var prblmdesc=$("#problmdesc").serialize();
        prblmdesc = prblmdesc.replace("problmdesc=", "");
        var priority=$("#priority option").filter(":selected").val().trim();
        var status='O';
        var createdby=$("#loginidtkt").val().trim();

        var prblm = $("#putProblems").val().trim();

        var token="insert";
        var tktcreatorType = $("#tktcreatorType").val().trim();


        if((staffid.length <= 0 || staffid == "") && (company.length <= 0 || company == "") && (dept.length <= 0 || dept == "")) {

            demo.showNotification('bottom','center','Please Take Valid Staff','3');
            $("#tktMessage").fadeIn(300);
            $("#tktMessage").html("<font color='red' size='3'><b>Warning! :</b> Please Take Valid Staff </font> ");
            $(".bubbles-wrapper").css("display", "none");
            $("#staff_idTkt").focus().select();

        }else if(prblmtype == "") {

            demo.showNotification('bottom','center','Please Select Valid Problem Type','3');
            $("#tktMessage").fadeIn(300);
            $("#tktMessage").html("<font color='red' size='3'><b>Warning! :</b>  Please Select Valid Problem Type </font> ");
            $(".bubbles-wrapper").css("display", "none");
            $("#prblmtype").focus().select();

        }else if(prblmdesc == "" || prblmdesc.length <= 0) {

            demo.showNotification('bottom','center','Please Type Problem Description','3');
            $("#tktMessage").fadeIn(300);
            $("#tktMessage").html("<font color='red' size='3'><b>Warning! :</b>  Please Type Problem Description </font> ");
            $(".bubbles-wrapper").css("display", "none");
            $("#problmdesc").focus().select();

        }else{



            // var queryString = 'pdtcode='+pdtcode+'&staffid='+ staffid+'&email='+ email+'&contact='+ contact+'&compnayName='+ compnayName+'&company='+ company+'&deptName='+ deptName+'&dept='+ dept+'&locationName='+ locationName+'&location='+ location+'&prblmtypeText='+ prblmtypeText+'&prblmtype='+ prblmtype+'&prbtopicText='+ prbtopicText+'&prbtopic='+ prbtopic+'&prblmText='+ prblmText+'&prblm='+ prblm+'&prblmdesc='+ prblmdesc+'&priority='+ priority+'&status='+ status+'&createdby='+ createdby+'&token='+ token;
            var queryString = 'pdtcode='+pdtcode+'&staffid='+ staffid+'&email='+ email+'&contact='+ contact+'&compnayName='+ compnayName+'&company='+ company+'&deptName='+ deptName+'&dept='+ dept+'&locationName='+ locationName+'&location='+ location+'&prblmtypeText='+ prblmtypeText+'&prblmtype='+ prblmtype+'&prbtopicText='+ prbtopicText+'&prbtopic='+ prbtopic+'&prblm='+ prblm+'&prblmdesc='+ prblmdesc+'&priority='+ priority+'&status='+ status+'&createdby='+ createdby+'&token='+ token+
                '&tktcreType='+tktcreatorType;
            // alert(queryString);
            $("#hidnidname").css("display", "none");
            jQuery.ajax({
                url: "../Models/ticket_model.php",
                data:queryString,
                type: "POST",
                success:function(response){
                   console.log(response);
                   var responseStr = response.trim();
                   var getdata = responseStr.split(";");
                   // console.log(getdata[0]);
                    if (getdata[0].trim() == "true") {

                        demo.showNotification('bottom','center',"Ticket Successfully Generated. Your Ticket id is: <b>"+getdata[1]+"</b>",'2');
                        $("#tktMessage").fadeIn(300);
                        $("#tktMessage").html("<font color='green' size='3'><b>Success :</b> Ticket Successfully Generated. Your Ticket id is: <b>"+getdata[1]+"</b> </font> ");
                         // alert(response);
                        // loadData();

                        $(".bubbles-wrapper").css("display", "none");
                        $("#pdt_code").val("");

                        $("#prblmtype").select2().val("null").trigger("change");
                        $("#prbltopic").select2().val("null").trigger("change");
                        $("#problemShow").select2().val("null").trigger("change");
                        $("#priority").select2().val("null").trigger("change");

                        
                        $("#showpdtid").text("");
                        $("#showpdtsl").text("");
                        $("#showpdtcat").text("");
                        $("#showpdtbrand").text("");
                        $("#showpdtmodel").text("");
                        $("#showpdtwarreanty").text("");
                        $("#showpdtremarks").text("");
                        $("#problmdesc").val("");
                        $("#staff_idTkt").val("");
                        $("#putProblems").val("");
                        $("#confirmstaff").text("");


                        $("#bootstrap-table21 > tbody").empty();
                        var prstRow = parseInt($("#rowcounttkt").text().trim());
                        prstRow ++;
                        $("#rowcounttkt").text(prstRow);

                        var userID = $("#loginidtkt").val().trim();
                        var userType = $("#usertype2tkt").val().trim();

                        loadDataSelTkt(userID,userType);
                        // alert(createdby);
                        // loadNotification(userID);
                        $('#showprblmtopic').html("");
                        // loadData();
                        if(tktcreatorType == "User" || tktcreatorType == "Common"){
                            window.open("home.php?token=Q3JlYXRlVGlja2V0","_self");

                        }else{
                            window.open("home.php?token=Q3JlYXRlVGlja2V0&tag=pending","_self");

                        }



                    }else{
                        $("#tktMessage").html("<font color='red' size='3'> Ticket Could not Generate!! Please Try Again. </font> ");
                        demo.showNotification('bottom','center','Ticket Could not Generate!! Please Try Again.','4');
                        $("#staff_idTkt").focus().select();
                    }

                    $(".bubbles-wrapper").css("display", "none");

                },
                error:function (xhr, ajaxOptions, thrownError){

                    demo.showNotification('bottom','center','<i>There is an error !! Please Try Again</i>','4');
                    $("#tktMessage").html("<font color='red' size='3'> <i>There is an error !! Please Try Again</i> </font> ");
                    $(".bubbles-wrapper").css("display", "none");
                }
            });
        }
    }
/// Update Method
 function updatedata(){
        $(".bubbles-wrapper").css("display", "inline");

        var tktCode=$("#hidnticketID").text().trim();
        var pdtcode=$("#pdt_code").val().trim();
        var pdtsl=$("#showpdtsl1").val().trim();
        var staffid=$("#staff_idTkt").val().trim();
        var email=$("#txtemail").val().trim();
        var contact=$("#txtcontact").val().trim();
        var compnayName=$("#showCompany").text().trim();
        var company=$("#showCompany1").val().trim();
        var deptName=$("#showDept").text().trim();
        var dept=$("#showDept1").val().trim();
        var locationName=$("#showLoc").text().trim();
        var location=$("#showLoc1").val().trim();
// alert(1);
        var Classification=$("#classify option").filter(":selected").val().trim();
        var prblmtypeText=$("#prblmtype option").filter(":selected").text().trim();
        var prblmtype=$("#prblmtype option").filter(":selected").val().trim();
        var prbtopicText=$("#prbltopic option").filter(":selected").text().trim();
        var prbtopic=$("#prbltopic option").filter(":selected").val().trim();
        var prblmText=$("#problem option").filter(":selected").text().trim();
        var prblm=$("#problem option").filter(":selected").val().trim();
        var prblmdesc=$("#problmdesc").val().trim();
        var priority=$("#priority option").filter(":selected").val().trim();
        var status='O';
        var updatedby=$("#loginidtkt").val().trim();

        // alert(1);
        var token="update";

        if((staffid.length <= 0 || staffid == "") && (company.length <= 0 || company == "") && (dept.length <= 0 || dept == "")) {

            demo.showNotification('bottom','center','Please Take Valid Staff','3');
            $(".bubbles-wrapper").css("display", "none");
            $("#staff_idTkt").focus().select();

        }else if(prblmtype == "") {

            demo.showNotification('bottom','center','Please Select Valid Problem Type','3');
            $(".bubbles-wrapper").css("display", "none");
            $("#prblmtype").focus().select();

        }else if(prblmdesc == "" || prblmdesc.length <= 0) {

            demo.showNotification('bottom','center','Please Type Problem Description','3');
            $(".bubbles-wrapper").css("display", "none");
            $("#problmdesc").focus().select();

        }else{

            var queryString = 'tktCode='+tktCode+'&pdtcode='+pdtcode+'&staffid='+ staffid+'&email='+ email+'&contact='+ contact+'&compnayName='+ compnayName+'&company='+ company+'&deptName='+ deptName+'&dept='+ dept+'&locationName='+ locationName+'&location='+ location+'&prblmtypeText='+ prblmtypeText+'&prblmtype='+ prblmtype+'&prbtopicText='+ prbtopicText+'&prbtopic='+ prbtopic+'&prblmText='+ prblmText+'&prblm='+ prblm+'&prblmdesc='+ prblmdesc+'&priority='+ priority+'&status='+ status+'&updatedby='+ updatedby+'&token='+ token;
            // alert(queryString);

            $("#hidnidname").css("display", "none");
            jQuery.ajax({
                url: "../Models/ticket_model.php",
                data:queryString,
                type: "POST",
                success:function(response){
                   // console.log(response);
                   // var responseStr = response.trim();
                   // console.log(response.trim());
                    if (response.trim() == "true") {

                        demo.showNotification('bottom','center',"Ticket Successfully Updated. </b>",'2');
                         // alert(response);
                        // loadData();
                        $("#pdt_code").val("");

                        $("#prblmtype").select2().val("null").trigger("change");
                        $("#prbltopic").select2().val("null").trigger("change");
                        $("#problemShow").select2().val("null").trigger("change");
                        $("#priority").select2().val("null").trigger("change");

                        
                        $("#showpdtid").text("");
                        $("#showpdtsl").text("");
                        $("#showpdtcat").text("");
                        $("#showpdtbrand").text("");
                        $("#showpdtmodel").text("");
                        $("#showpdtwarreanty").text("");
                        $("#showpdtremarks").text("");
                        $("#problmdesc").val("");


                        $("#bootstrap-table21 > tbody").empty();
                        var userID = $("#loginidtkt").val().trim();
                        var userType = $("#usertype2tkt").val().trim();

                        loadDataSelTkt(userID,userType);

                        $('#showprblmtopic').html("");

                    }else{
                        
                        demo.showNotification('bottom','center','Couldnot Update the Ticket! Please Try Again.','4');
                        $("#staff_idTkt").focus().select();
                    }

                    $(".bubbles-wrapper").css("display", "none");

                },
                error:function (xhr, ajaxOptions, thrownError){

                    demo.showNotification('bottom','center','<i>There is an error !! Please Try Again</i>','4');
                    $(".bubbles-wrapper").css("display", "none");
                }
            });
        }
    }

    



</script>

<!---   Product ID AutoComplete -->
<script type="text/javascript">
    var stafffidCheck = document.getElementById('staff_idTkt');
    stafffidCheck.addEventListener('keyup', checkStaff);

    function checkStaff(){
        if($("#loginidtkt").val().trim() == $("#staff_idTkt").val().trim()){
            if($("#usertype2tkt").val().trim() == "User" || $("#usertype2tkt").val().trim() == "Common" ){
                $("#priority").select2().val("null").trigger("change");
                $("#prioritydiv").hide();
            }
            else{
                $("#priority").select2().val("null").trigger("change");
                $("#prioritydiv").show();
            }
        }else{
            $("#priority").select2().val("null").trigger("change");
            $("#prioritydiv").show();
        }

    }
    

</script>

<script type="text/javascript">
    // var qty12 = document.getElementById('qty');
    // qty12.addEventListener('keyup', checkqty);
    // function checkqty(){

    //  if( parseInt($("#qty").val()) > parseInt($("#availableqty").text().trim()) ){
    //      $("#qty").val(1);
    //      $("#qtywarning").html("<font color='red'>Quantity will be: <b>"+ (parseInt($("#availableqty").text().trim())-parseInt($("#qty").val())) +"<b> </font>");
    //  }
    //  else{
    //      $("#qtywarning").html("<font color='red'>Quantity will be: <b>"+ (parseInt($("#availableqty").text().trim())-parseInt($("#qty").val())) +"</b> </font>");
    //  }
    // }
    
var pdtTktInput = document.getElementById('pdt_codetkt');
var pdtTktOptionVal = document.getElementById('pdt_id_listTkt');
    // console.log(pdtTktInput.value)
    // if(pdtTktInput.length < 3)

    pdtTktInput.addEventListener('keyup', function(event) {
        if (event.keyCode == 13) {
            showPdtTkt()
        }
    });

// pdtTktInput.addEventListener('change', showPdtTkt);
pdtTktOptionVal.onclick = function () {

    pdtsetVal1(this);
};


//shows the list
function showPdtTkt() {
    if(pdtTktInput.value !== "" ){
        console.log(pdtTktInput.value.length)
        $("#productInfoTkt").hide();
        $("#pdt_id_listTkt").css("display","inline");
        loadpdtcodeTkt(pdtTktInput.value);
        if(pdtTktInput.value == ""){
            $("#pdt_codetkt").val("");
            $("#showpdtid").text("");
            $("#showpdtsl").text("");
            $("#showpdtsl1").val("");
            $("#showpdtcat").text("");
            $("#showpdtbrand").text("");
            $("#showpdtmodel").text("");
            $("#showpdtwarreanty").text("");
            $("#showpdtremarks").text("");
            $('#bootstrap-table21 tbody').empty();
        }
        var value1 = $("#allpdtcodeTkt").val();
        var arr1 = JSON.parse(value1);
        // alert(arr[1]);
        var dropdown1 = document.getElementById('dropdown1');
        dropdown1.style.display = 'none';
        var assignStaff = null;
        pdtTktOptionVal.options.length = 0;

        if (pdtTktInput.value) {
            dropdown1.style.display = 'block';
            pdtTktOptionVal.size = 5;
            var pdtid = pdtTktInput.value;

            for (var i = 0; i < arr1.length; i++) {
                if (arr1[i].includes(pdtid)) {

                    $("#pdt_id_listTkt").css("display","inline");
                    assignStaff = arr1[i].split(",");
                    pdtaddValue1(arr1[i],arr1[i]);

                }else{
                    $("#pdt_id_listTkt").css("display","none");
                }
            }
            
            var size1 = dropdown1.children[0].children;
            if (size1.length > 0)
            {
               var defaultSize1 = 16;
               if (size1.length < 10)
               {
                  defaultSize1 *= size1.length;
               }
               else
               {
                  defaultSize1 *= 10;
               }
               dropdown1.children[0].style.height = defaultSize1 + "px";
            }
            
        }
    }
    
}

function pdtaddValue1(text, val) {
    var createOptions1 = document.createElement('option');
    pdtTktOptionVal.appendChild(createOptions1);
    createOptions1.text = text;
    createOptions1.value = val;
}

//Settin the value in the box by firing the click event
function pdtsetVal1(selectedVal) {
    pdtTktInput.value = selectedVal.value
    document.getElementById('dropdown1').style.display = 'none';
    pdtinfoTkt(pdtTktInput.value);
    $(".label-floating").removeClass("is-empty");
}
</script>

<!---   Staff ID AutoComplete -->
<script type="text/javascript">

    
var input = document.getElementById('staff_id');
var staffOptionVal = document.getElementById('staff_id_listTkt');


// input.addEventListener('keyup', show);


$("#staff_idTkt").keyup(function (event) {
    
    $("#staff_idTkt").css("color","black");
    $("#confirmstaff").fadeOut(500);
    $("#confirmstaff").html("");

    $("#pdt_id_listTkt").css("display","none");
    $("#pdt_codetkt").val("");
    $("#showpdtid").text("");
    $("#showpdtsl").text("");
    $("#showpdtsl1").val("");
    $("#showpdtcat").text("");
    $("#showpdtbrand").text("");
    $("#showpdtmodel").text("");
    $("#showpdtwarreanty").text("");
    $("#showpdtremarks").text("");
    $('#bootstrap-table21 tbody').empty();

    if($("#staff_idTkt").val().trim() == ""){
        $("#getstafftkt").css("display","none");
        $("#getstafftkt").fadeOut(500);
        $("#confirmstaff").fadeOut(500);
        $("#confirmstaff").html("");

        
    }

    if(event.keyCode == 13){
        // alert(1);
        // loadstaffTkt($("#staff_idTkt").val().trim());
        // showStaffTkt();
        staffinfoTkt($("#staff_idTkt").val().trim());
    }
});



$("#staff_idTkt").keydown(function (event) {
    if($("#staff_idTkt").val().trim() == ""){
        $("#getstafftkt").css("display","none");
        $("#getstafftkt").fadeOut(500);
        $("#confirmstaff").fadeOut(500);
        $("#confirmstaff").html("");
    }
    if( event.keyCode == 9 ) {
        if($("#staff_idTkt").val().trim() != ""){
            // showStaffTkt();
            staffinfoTkt($("#staff_idTkt").val().trim());
        }
        
        
    }

});

$("#staff_id_listTkt").keyup(function (event) {

    
    if(event.keyCode == 13){
        staffinfoTkt($("#staff_id_listTkt option:selected").val().trim());
    }

});
$("#staff_id_listTkt").click(function (event) {
            
    // if(event.keyCode == 13){
        staffinfoTkt($("#staff_id_listTkt option:selected").val().trim());
    // }
});

// staffOptionVal.onclick = function () {

//     setVal(this);
// };


//shows the list
function showStaffTkt() {

    $("#staff_id_listTkt").empty();

    

    if($("#staff_idTkt").val().trim() == ""){
        $("#showName").text("");
        $("#showContactNo").val("");
        $("#showEmail").val("");
        $("#showCompany").text("");
        $("#showCompany1").val("");
        $("#showDept").text("");
        $("#showDept1").val("");
        $("#showBuild").text("");
        $("#showBuild1").val("");
        $("#showLoc").text("");
        $("#showLoc1").val("");
    }else{
        $("#staff_id_listTkt").css("display","inline");
        // $("#pdt_id_list option").remove();
        $("#pdt_id_listTkt").css("display","none");
        $("#pdt_codetkt").val("");
        $("#showpdtid").text("");
        $("#showpdtsl").text("");
        $("#showpdtsl1").val("");
        $("#showpdtcat").text("");
        $("#showpdtbrand").text("");
        $("#showpdtmodel").text("");
        $("#showpdtwarreanty").text("");
        $("#showpdtremarks").text("");
        $('#bootstrap-table21 tbody').empty();


        var data = $("#staff_idTkt").val().trim();
        var token="showstfid";
        var queryString = 'data='+data+'&token='+token;
            // alert(queryString);
        jQuery.ajax({
            url: "../Models/ticket_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                // $("#datatable").html(response);
               
                $('#allstaffidTkt').val(response);
                var arr = JSON.parse(response);
                // alert(arr);
                var dropdown = document.getElementById('dropdown');
                dropdown.style.display = 'none';

                staffOptionVal.options.length = 0;
                if(arr.length>0){
                    dropdown.style.display = 'block';
                    staffOptionVal.size = 5;
                    var textCountry = input.value;

                    for (var i = 0; i < arr.length; i++) {
                        // var testableRegExp = new RegExp(RegExp.escape(textCountry), "i");
                        if (arr[i].includes(input.value)) {
                            addValue(arr[i], arr[i]);
                            $("#getstafftkt").css("display","none");
                            // alert(arr[i]);
                        }
                    }
                }else{
                    $("#staff_id_listTkt").css("display","none");

                    $("#getstafftkt").fadeIn(400);
                    $("#getstafftkt").css("display","inline");
                    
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
                   $("#staff_id_listTkt option:first").attr('selected','selected');
                   dropdown.children[0].style.height = defaultSize + "px";
                }
                // if ($("#staff_idTkt").val().trim()) {
                   
                    
                // }
            },
            error:function (xhr, ajaxOptions, thrownError){

            }
         });


    }
    

}

// function addValue(text, val) {
//     var createOptions = document.createElement('option');
//     staffOptionVal.appendChild(createOptions);
//     createOptions.text = text;
//     createOptions.value = val;

// }

// //Settin the value in the box by firing the click event
// function setVal(selectedVal) {
//     input.value = selectedVal.value;
//     document.getElementById('dropdown').style.display = 'none';

    
//     staffinfoTkt(selectedVal);
//     $(".label-floating").removeClass("is-empty");
// }


/// fetch staff name loca

    function staffinfoTkt(staffid){
        var id = staffid;
        var token="indstaff";
        var queryString = 'id='+id+'&token='+token;
            // alert(queryString);
        jQuery.ajax({
            url: "../Models/ticket_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
   
                    if($("#loginidtkt").val().trim() == id){

                    if($("#usertype2tkt").val().trim() == "User" || $("#usertype2tkt").val().trim() == "Common" ){
                        $("#priority").select2().val("null").trigger("change");
                        $("#prioritydiv").hide();
                    }
                    else{
                        $("#priority").select2().val("null").trigger("change");
                        $("#prioritydiv").show();
                    }

              //    $("#priority").select2().val("null").trigger("change");
                    // $("#prioritydiv").hide();
                    }

                    var nameloc = response.split(";");
                    // console.log(nameloc);

                    // if(nameloc[2] == "")
                    //  $("#emailshowdivtkt").show();
                    // else
                    //  $("#emailshowdivtkt").hide();


                    // if(nameloc[1] == "")
                    //  $("#contactshowdiv").show();
                    // else
                    //  $("#contactshowdiv").hide();

                    // console.log(id);
                    // $("#staff_idTkt").val(id);
                    if(nameloc[0].trim() != ""){
                        $("#staff_idTkt").css("color","green");
                        $("#getstafftkt").css("display","none");
                        $("#confirmstaff").fadeIn(500);
                        $("#confirmstaff").html("<b><font color=green>Found</font></b>");
                        $("#showName").html(nameloc[0]+" <i><font color='red'><"+id.trim()+"></font></i>");
                        $("#showContactNo").val(nameloc[1]);
                        $("#txtcontact").val(nameloc[1]);
                        $("#showEmail").val(nameloc[2]);
                        $("#txtemail").val(nameloc[2]);
                        $("#showCompany").text(nameloc[3]);
                        $("#showCompany1").val(nameloc[4]);
                        $("#showDept").text(nameloc[5]);
                        $("#showDept1").val(nameloc[6]);
                        $("#showBuild").text(nameloc[7]);
                        $("#showBuild1").val(nameloc[8]);
                        $("#showLoc").text(nameloc[9]);
                        $("#showLoc1").val(nameloc[10]);
                        $("#staff_id_listTkt").css("display","none");
                    }
                    else{
                        $("#staff_idTkt").css("color","red");
                        $("#confirmstaff").fadeIn(500);
                        $("#confirmstaff").html("<b><font color=red>Not Found</font></b>");
                        $("#getstafftkt").fadeIn(500);
                        $("#getstafftkt").css("display","inline");


                        $("#showName").text("");
                        $("#showContactNo").val("");
                        $("#showEmail").val("");
                        $("#showCompany").text("");
                        $("#showCompany1").val("");
                        $("#showDept").text("");
                        $("#showDept1").val("");
                        $("#showBuild").text("");
                        $("#showBuild1").val("");
                        $("#showLoc").text("");
                        $("#showLoc1").val("");
                        $("#staff_id_listTkt").css("display","none");
                        // $("#pdt_id_list option").remove();
                        $("#pdt_id_listTkt").css("display","none");
                        $("#pdt_codetkt").val("");
                        $("#showpdtid").text("");
                        $("#showpdtsl").text("");
                        $("#showpdtsl1").val("");
                        $("#showpdtcat").text("");
                        $("#showpdtbrand").text("");
                        $("#showpdtmodel").text("");
                        $("#showpdtwarreanty").text("");
                        $("#showpdtremarks").text("");
                        $('#bootstrap-table21 tbody').empty();
                    }
                
            },
            error:function (xhr, ajaxOptions, thrownError){
                alert(thrownError);

            }
          });
    }   
 
/// fetch Product Info

    function pdtinfoTkt(pdtid){

        var id = pdtid;
        var token="pdtinfo";
        var queryString = 'id='+id+'&token='+token;
            // alert(queryString);
        jQuery.ajax({
            url: "../Models/ticket_model.php",
            data:queryString,
            type: "POST",
            success:function(response){

                // console.log("123"+response);
                var pdtinfoTkt = response.split(";");
                
                
                $("#pdt_codeTkt").val(pdtinfoTkt[0]);
                // $("#alltimeid").val(pdtinfoTkt[0]);
                $("#availableqty").text(pdtinfoTkt[8]);
                $("#showpdtid").text(pdtinfoTkt[0]);
                $("#showpdtsl").text(pdtinfoTkt[1]);
                $("#showpdtsl1").val(pdtinfoTkt[1]);
                $("#showpdtcat").text(pdtinfoTkt[2]);
                $("#showpdtbrand").text(pdtinfoTkt[3]);
                $("#showpdtmodel").text(pdtinfoTkt[4]);
                $("#showpdtwarreanty").text(pdtinfoTkt[5]);
                $("#showpdtremarks").text(pdtinfoTkt[6]);
                $("#showallocremarks").text(pdtinfoTkt[9]);

                $("#staff_idTkt").val(pdtinfoTkt[8]);
                $("#showName").html(pdtinfoTkt[10]+" <i><font color='red'><"+pdtinfoTkt[8]+"></font></i>");
                // $("#showName").text(pdtinfoTkt[10]);
                $("#showContactNo").val(pdtinfoTkt[11]);
                $("#showEmail").val(pdtinfoTkt[12]);
                $("#showCompany").text(pdtinfoTkt[13]);
                $("#showCompany1").val(pdtinfoTkt[14]);
                $("#showDept").text(pdtinfoTkt[15]);
                $("#showDept1").val(pdtinfoTkt[16]);
                $("#showBuild").text(pdtinfoTkt[17]);
                $("#showBuild1").val(pdtinfoTkt[18]);
                $("#showLoc").text(pdtinfoTkt[19]);
                $("#showLoc1").val(pdtinfoTkt[20]);

                var specObj = JSON.parse(pdtinfoTkt[7]);

                $("#bootstrap-table21 > tbody").html("");
                var tr = "<tr>";
                for (var i = 0; i < specObj.length; i++) {
                    tr = $('<tr/>');
                    tr.append("<td style='text-align:center'> <b>" + specObj[i]["item"] + "</b></td>");
                    tr.append("<td style='text-align:center'>" + specObj[i]["value"] + "</td>");
                    $('#bootstrap-table21 tbody').append(tr);
                }
                $("#productInfoTkt").show();
                // $("#location").val(nameloc[1]).attr("selected","selected");
            },
            error:function (xhr, ajaxOptions, thrownError){
                alert(thrownError);
            }
        });
    } 


/// getstaff

    function getstafffTkt(staffid){
        $("#getstafftkt").attr("disabled",true);
        var id = staffid;
        var token="staffhr";
        var queryString = 'id='+id+'&token='+token;
            // alert(queryString);
        jQuery.ajax({
            url: "../Models/product_assign_model.php",
            data:queryString,
            type: "POST",
            success:function(response){
                // console.log(response);
                    // alert(name loc);
                    if(response.trim() == "nouser"){
                        // alert(1);
                        demo.showNotification('bottom','center','<i>No User Found</i>','4');
                        $("#getstafftkt").attr("disabled",false);
                        $("#getstafftkt").fadeOut(500);
                        $("#getstafftkt").css("display","none");
                    }else{
                        // var nameloc = response.trim().split(";");
                        // alert(nameloc);
                        staffinfoTkt(id);
                        $("#getstafftkt").fadeOut(500);
                        $("#getstafftkt").css("display","none");
                        $("#getstafftkt").attr("disabled",false);
                        // $("#name").val(nameloc[0]);
                        // $("#contactno").val(nameloc[1]);
                        // $("#dept1").select2().val(nameloc[3]).trigger("change");
                        // $("#company").select2().val(nameloc[2]).trigger("change");
                        // $("#building").select2().val(nameloc[4]).trigger("change");
                        // $("#location").select2().val(nameloc[5]).trigger("change");
                        // $("#location").val(nameloc[1]).attr("selected","selected");
                    }
                
                // $("#location").val(nameloc[1]).attr("selected","selected");
            },
            error:function (xhr, ajaxOptions, thrownError){
                alert(thrownError);
            }
          });
    } 
</script>

<script type="text/javascript">
    // Get the modal
    var staffModal = document.getElementById('stafffinffotkt');

    // Get the button that opens the modal
    // var btn = document.getElementById("myBtn");
    var btnStaff = document.getElementById("sstaffinfoTkt");

    // Get the <span> element that closes the modal
    var closeStaff = document.getElementById("closestaffinfoTkt");

    // When the user clicks the button, open the modal 
    btnStaff.onclick = function() {
        if($("#staff_idTkt").val().trim() == ""){

            $("#staff_idTkt").focus().select();
            demo.showNotification('bottom','center','<i>Please Input Staff ID</i>','4');
            $("#showName").text("");
            $("#showContactNo").val("");
            $("#showEmail").val("");
            $("#showCompany").text("");
            $("#showCompany1").val("");
            $("#showDept").text("");
            $("#showDept1").val("");
            $("#showBuild").text("");
            $("#showBuild1").val("");
            $("#showLoc").text("");
            $("#showLoc1").val("");
        }else{

            staffModal.style.display = "block";
        }
    }

    // When the user clicks on <span> (x), close the modal
    closeStaff.onclick = function() {
        staffModal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == staffModal) {

            staffModal.style.display = "none";
        }
    }
</script>
<script type="text/javascript">
    // Get the modal
    var pdtModal = document.getElementById('pdtinfoTkt');

    // Get the button that opens the modal
    // var btn = document.getElementById("myBtn");
    var btnOpnPdt = document.getElementById("productInfoTkt");

    // Get the <span> element that closes the modal
    var clsPdtModal = document.getElementById("closepdtinfoTkt");

    // When the user clicks the button, open the modal 
    btnOpnPdt.onclick = function() {
        // $("#pdtinfoTkt").load("http://172.17.107.145/PRISM/Project/Views/home.php?token=UHJvZHVjdFU= #productUpdate");
        pdtModal.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    clsPdtModal.onclick = function() {
        pdtModal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == pdtModal) {
            pdtModal.style.display = "none";
        }
    }
</script>
<?php
}
?>
