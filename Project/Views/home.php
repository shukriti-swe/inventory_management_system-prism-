<?php
session_start();


  // require('./header.php');

// include('../Controllers/session.php');

  require_once('../Constants/constants.php');
  require_once '../Controllers/Database/db_connect.php';
    // connecting to database
  $db = new DB_Connect();

  $admin_id = $_SESSION['login_user'];
  $admin_id = mysqli_real_escape_string($db->connect() ,$admin_id);


  $username = "";
  $type = "";

  if (isset($_GET["token"]))
  {
    $token = $_GET['token'];
  }
  else{
    $token = "";
  }

  if(isset($_SESSION['login_user']))
  {

    $getUser = mysqli_query($db->connect(), "SELECT `name` as fullname, `type`  FROM `inv_r_admin` WHERE `staff_id` = '$admin_id' ");
    // echo "SELECT `fullname` FROM `inv_staff_info` WHERE `id` = '$adminid' ";
    if($getUser){
      
      if($fetch = mysqli_fetch_assoc($getUser)){
        // echo "1";
        $username = $fetch['fullname'];
        $type = $fetch['type'];

      }
  }
?>
  
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/logo.png" />
    <link rel="icon" type="image/png" href="../assets/img/logo.png" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title> PRISM </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap core CSS     -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet" />
    <!--  Material Dashboard CSS    -->
    <link href="../assets/css/material-dashboard.css?v=1.2.0" rel="stylesheet" />
    <!--  CSS for Demo Purpose, don't include it in your project     -->
    <link href="../assets/css/demo.css" rel="stylesheet" />
    <!--     Fonts and icons     -->
    <link href="../assets/newcss/font-awesome.min.css" rel="stylesheet" />
    <link href="../assets/newcss/material-icon-css.css" rel="stylesheet" />
    <!-- <link href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet"> -->
    <!-- <link href='http://fonts.googleapis.com/css?family=Roboto:400,700,300|Material+Icons' rel='stylesheet' type='text/css'> -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script> -->


    <!--    <link href="../assets/css/vendor/bootstrap.min.css" type="text/css" rel="stylesheet">-->
    <!--    <link href="../assets/css/vendor/font-awesome.min.css" type="text/css" rel="stylesheet">-->
    <!--    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>-->
    <link href="../assets/css/jquery.bdt.css" type="text/css" rel="stylesheet">
    <link href="../assets/css/style.css" type="text/css" rel="stylesheet">


    <link href="../assets/newcss/tagsinput/bootstrap-tagsinput.css" rel="stylesheet" />
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/css/select2.min.css" rel="stylesheet" /> -->
    <link href="../assets/newcss/select2.min.css" rel="stylesheet" />


    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" /> -->
    <!--

     <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.43/css/bootstrap-datetimepicker-standalone.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.7.14/css/bootstrap-datetimepicker.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker-standalone.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.css" />
    -->
    <!--
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/build/jquery.datetimepicker.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/jquery.datetimepicker.css" />
    -->
    <link href="../assets/newcss/jquery.datetimepicker.min.css" rel="stylesheet" />
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/jquery.datetimepicker.min.css" /> -->

    <!--      <link href='maxcdn.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap.min.css' rel='stylesheet' type='text/css'>-->
    <!--  <link href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/3.1.3/css/bootstrap-datetimepicker.min.css' rel='stylesheet' type='text/css'>-->
    <!--  <link href='maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css' rel='stylesheet' type='text/css'>-->
    <!--
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
    -->

    <link href="../assets/newcss/simplePagination.css">
    <!-- <script src="../assets/newjs/tinymce/js/tinymce/tinymce.min.js"></script> -->

    <!-- <script src="../assets/newjs/tinymce.min.js"></script> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/4.7.9/tinymce.min.js"></script> -->

    <link href="../assets/css/sidebar_custom.css" type="text/css" rel="stylesheet">
    <link href="../assets/css/header_custom.css" type="text/css" rel="stylesheet">
    <link href="../assets/css/home_custom.css" type="text/css" rel="stylesheet">

</head>

<body>
    <div id="loading" style="vertical-align: center; margin-top: 10%;">
    <center>
        <!-- <svg version="1.1" id="loader-1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="120px" height="120px" viewBox="0 0 50 50" style="enable-background:new 0 0 50 50;" xml:space="preserve"><path fill="#000" d="M25.251,6.461c-10.318,0-18.683,8.365-18.683,18.683h4.068c0-8.071,6.543-14.615,14.615-14.615V6.461z"><animateTransform attributeType="xml"attributeName="transform"type="rotate"from="0 25 25"to="360 25 25"dur="0.6s"repeatCount="indefinite"/></path></svg> -->
        <img src="../assets/img/logo.png" id="loadingimg" width="220px" />
        <h3>Loading...</h3>
    </center>
</div>

    <input type="hidden" name="userid" id="userid" value="<?php echo $_SESSION['login_user']; ?>">
    <input type="hidden" name="username" id="username" value="<?php echo $username; ?>">

    <div class="wrapper"  style="height: 100%;">
        <?php
          include("sidenavbar.php");
        ?>
        <div class="main-panel" style="margin-top: 0; ">

        <!-- /* Add Header Section */ -->
            <?php
            $constants = new constants();
              // echo "<pre>";print_r(base64_decode($token));die();
              switch (base64_decode($token)) {
                case 'Brand':
                  $constants->setTitle("PRISM / Brand");
                  // echo $constants->getTitle();
                  include("header.php");
              ?>
              <div class="content">
                <?php
                  include("brand_entry.php");
                 ?>

              </div>
              <?php
                  break;
                  case 'Category':
                    $constants->setTitle("PRISM / Category");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("category_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'Product':
                    $constants->setTitle("PRISM / Product");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("product_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'extPDT':
                    $constants->setTitle("PRISM / External Product");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("extPdt_entry.php");
                   ?>

                </div>
                <?php
                    break;

            case 'ProductU':
                    $constants->setTitle("PRISM / Product Update");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("product_update.php");
                   ?>

                </div>
                <?php
                    break;
            case 'PDTLabel':
                    $constants->setTitle("PRISM / Product Label Report");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("pdtlabelprint_report.php");
                   ?>

                </div>
                <?php
                    break;

            case 'CategorySpec':
                    $constants->setTitle("PRISM / Category Specification");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("category_role.php");
                   ?>

                </div>
                <?php
                    break;
            case 'Location':
                    $constants->setTitle("PRISM / Location");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("location_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'Country':
                    $constants->setTitle("PRISM / Country");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("country_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'Building':
                    $constants->setTitle("PRISM / Building");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("building_entry.php");
                   ?>

                </div>
                <?php
                    break;

            case 'Supplier':
                    $constants->setTitle("PRISM / Supplier");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("supplier_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'Department':
                    $constants->setTitle("PRISM / Department");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("department_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'Group':
                    $constants->setTitle("PRISM / Group");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("group_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'Company':
                    $constants->setTitle("PRISM / Company");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("company_entry.php");
                   ?>

                </div>
                <?php
                    break;

            case 'Company':
                    $constants->setTitle("PRISM / Company");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("company_entry.php");
                   ?>

                </div>
                <?php
                    break;

            case 'Admin':
                    $constants->setTitle("PRISM / Create Admin");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("admin_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'AdminRole':
                    $constants->setTitle("PRISM / Set Admin Roke");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("userrole_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'Staff':
                    $constants->setTitle("PRISM / Staff");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("staff_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'Assign':
                    $constants->setTitle("PRISM / Product Assign");
                    // echo $constants->getTitle();
                    include("header.php");
                    
                ?>
                <div class="content">
                  <?php
                    include("new_pdtassign_entry.php");
                   ?>

                </div>
                <?php
                    break;

            case 'Menu':
                    $constants->setTitle("PRISM / Menu");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("add_menu.php");
                   ?>

                </div>
                <?php
                    break;
            case 'AssignU':
                    $constants->setTitle("PRISM / Assign Update-Delete");
                    // echo $constants->getTitle();
                    include("header.php");
                    
                ?>
                <div class="content">
                  <?php
                    include("pdt_assign_update.php");
                   ?>

                </div>
                <?php
                    break;
            case 'EngrType':
                    $constants->setTitle("PRISM / Engineer Type");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("engrtype_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'UserGroup':
                    $constants->setTitle("PRISM / Group Head Entry");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("usergroup_entry.php");
                   ?>

                </div>
                <?php
                    break;
            case 'Model':
                    $constants->setTitle("PRISM / Model");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("model_entry.php");
                   ?>

                </div>
                <?php
                    break;

            case 'CreateTicket':
                    $constants->setTitle("PRISM / Ticket Info");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("create_ticket_new.php");
                   ?>

                </div>
                <?php
                    break;

            case 'ViewTicket':
                    $constants->setTitle("PRISM / View Ticket");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("view_ticket.php");
                   ?>

                </div>
                <?php
                    break;

            case 'ProblemT':
                    $constants->setTitle("PRISM / Problem Type");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("prblm_type.php");
                   ?>

                </div>
                <?php
                    break;

            case 'Problem':
                    $constants->setTitle("PRISM / Problem/Service Entry");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("prblm_entry.php");
                   ?>

                </div>
                <?php
                    break;

            case 'Treports':
                    $constants->setTitle("PRISM / Ticketing Statistics");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("report_ticket_individual.php");
                   ?>

                </div>
                <?php
                    break;

            case 'materialIO':
                    $constants->setTitle("PRISM / Material In Out Form");
                    // echo $constants->getTitle();
                    include("header.php");
                ?>
                <div class="content">
                  <?php
                    include("material_inout.php");
                   ?>

                </div>
                <?php
                    break;
                              
                default:
                  $constants->setTitle("Dashboard");
                  // echo $constants->getTitle();

                  include("header.php");
              ?>
              <div class="content">
                <?php
                  if($type == "User" || $type == "Common" )
                    include("user_dashboard.php");
                  else
                    include("dashboard.php");

                 ?>

               <!--   <center>
                   
                    <img src="../assets/img/dashboard.png" height="20%" width="70%" style="padding-right: 100px">
                 </center> -->
                 
                 <!-- <h2></h2> -->

              </div>
              <?php
                  break;
              }

            ?>

        <!-- /* Add Footer Section */ -->
            <?php

              include("footer.php")
            ?>

        </div>
    </div>

    <!--   Core JS Files   -->
    <script src="../assets/js/jquery-3.2.1.min.js" type="text/javascript"></script>
    <script src="../assets/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="../assets/js/material.min.js" type="text/javascript"></script>
    <!--  Charts Plugin -->
    <script src="../assets/js/chartist.min.js"></script>
    <!--  Dynamic Elements plugin -->
    <script src="../assets/js/arrive.min.js"></script>
    <!--  PerfectScrollbar Library -->
    <script src="../assets/js/perfect-scrollbar.jquery.min.js"></script>
    <!--  Notifications Plugin    -->
    <script src="../assets/js/bootstrap-notify.js"></script>
    <!--  Google Maps Plugin    -->
    <!-- <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script> -->
    <!-- Material Dashboard javascript methods -->
    <script src="../assets/js/material-dashboard.js?v=1.2.0"></script>
    <!-- Material Dashboard DEMO methods, don't include it in your project! -->
    <script src="../assets/js/demo.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js"></script> -->

    <script type="text/javascript">
        $(document).ready(function() {

            // Javascript method's body can be found in assets/js/demos.js
            //demo.initDashboardPageCharts();

        });
    </script>

    <!--
    <script src="http://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
    <script src="../assets/js/vendor/bootstrap.min.js" type="text/javascript"></script>
    -->
    <script type="text/javascript" src="../assets/js/tabletojson.min.js"></script>

    <script src="../assets/newjs/datepicker/jquery.datetimepicker.full.min.js" type="text/javascript"></script>
    <script src="../assets/newjs/rainbow-custom.min.js" type="text/javascript"></script>


    <script src="../assets/js/custom-select/jquery-customselect.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/build/jquery.datetimepicker.full.min.js"></script> -->
    <!-- <script src="http://cdn.craig.is/js/rainbow-custom.min.js"></script> -->

    <!-- <link rel="stylesheet" href="//code.jquery.com/ui/1.10.4/themes/smoothness/jquery-ui.css"> -->
    <link rel="stylesheet" href="../assets/newcss/jquery-ui.css">
    <!-- <script src="//code.jquery.com/jquery-1.9.1.js"></script> -->
    <!-- <script src="//code.jquery.com/ui/1.10.4/jquery-ui.js"></script> -->
    <script src="../assets/js/jquery-ui.js"></script>
      <script src="../assets/newjs/jquery.simplePagination.js"></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/js/select2.min.js"></script> -->
    <script src="../assets/js/select2.min.js"></script>
    <script src="../assets/js/html2canvas.js"></script>
    <script src="../assets/newjs/tinymce/js/tinymce/tinymce.min.js"></script>

    <script>
        tinymce.init({
            selector: 'textarea#problmdesc',
            height: 50,
            menubar: false,
            toolbar: 'insert | undo redo |  formatselect | bold italic backcolor  | alignleft aligncenter alignjustify ',

            plugins: [
                'advlist autolink lists link image charmap print preview anchor textcolor',
                'searchreplace visualblocks code fullscreen',
                'insertdatetime media table contextmenu paste code help wordcount'
            ],
            // toolbar: 'insert | undo redo |  formatselect | bold italic backcolor  | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            // content_css: [
            //   '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
            //   '//www.tinymce.com/css/codepen.min.css']
        });

    </script>

    <script type="text/javascript">
        $(window).load(function() {
            $("#loading").css("display", "none");
        });
    </script>

    <?php

    // $(document).ready(function() {
    //     var isshow = localStorage.getItem('isshow');
    //     if (isshow == null) {
    //         localStorage.setItem('isshow', 1);

    //         // Show popup here
    //         $('#myModal').modal('show');
    //     }
    //     else{
    //     alert('else part');
    //   }
    // });
      echo '<script language="javascript">';
      // echo '$(document).ready(function() {';
      // echo 'var isshow = localStorage.getItem("isshow");';
      // echo 'if (isshow == null) {';
      // echo 'localStorage.setItem("isshow", 1);';
      // echo "demo.showNotification('top','center','<h4>Welcome ".$_SESSION['login_user']."</h4>','3');";
      // echo 'else{alert("else part");}';
      // echo '});';
        // echo 'demo.showNotification("top","center','Welcome".."','2')';
        echo '</script>';
    ?>
    <!--- Scrolling Title -->
    <script type="text/javascript">

      $(document).ready(function() {
            var id = $("#userid").val().trim();
            var name = $("#username").val().trim();
            var isshow = localStorage.getItem('isshow');
            if (isshow == null) {
                localStorage.setItem('isshow', 1);
                var idName = name+" ("+id+")";
                demo.showNotification('top','center','<h4>Welcome '+idName+'</h4>','3');
            }
            else{
            // alert('else part');
             // demo.showNotification('top','center','<font size="4">Welcome '+id+'</font>','2');
          }
      });
      // encrypted
      // var _0xe52e=["\x74\x65\x78\x74","\x74\x69\x74\x6C\x65","\x6C\x65\x6E\x67\x74\x68","\x73\x75\x62\x73\x74\x72\x69\x6E\x67","\x73\x63\x72\x6C\x73\x74\x73\x28\x29"];var scrl=$(_0xe52e[1])[_0xe52e[0]]();function scrlsts(){scrl= scrl[_0xe52e[3]](1,scrl[_0xe52e[2]])+ scrl[_0xe52e[3]](0,1);document[_0xe52e[1]]= scrl;setTimeout(_0xe52e[4],100)}scrlsts()

        // var scrl = $('title').text();
        // function scrlsts() {
        //      scrl = scrl.substring(1, scrl.length) + scrl.substring(0, 1);
        //      document.title = scrl;
        //      setTimeout("scrlsts()", 500);
        //   }
        // scrlsts();
    </script>
    <?php
        }
        else{
          $page = $_SERVER["REQUEST_URI"];
          $_SESSION['page'] = $page;
          $redirect = "http://".$_SERVER['SERVER_NAME'].$_SESSION['page'];

          echo '<script language="javascript">';
          echo 'alert("You have no permission to access this")';
          echo '</script>';

          header("location: ../invlogin/index.php?ref=".base64_encode($redirect));
        }
    ?>
</body>
</html>

