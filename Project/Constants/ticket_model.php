<?php

  require_once( '../Controllers/ticket_controller.php' );
  // $token=$_POST["token"];
    $tkt_cntrl = new ticekt_controller();

    if(isset($_REQUEST["token"]))

      $token = mysqli_real_escape_string($tkt_cntrl->db->connect() , $_REQUEST["token"]);
    // echo $token;

    if($token == "insert"){
      $pdtcode = $_POST["pdtcode"];
      $staffid = $_POST["staffid"];
      $email = $_POST["email"];
      $contact = $_POST["contact"];
      $compnayName = $_POST["compnayName"];
      $company = $_POST["company"];
      $deptName = $_POST["deptName"];
      $dept = $_POST["dept"];
      $locationName = $_POST["locationName"];
      $location = $_POST["location"];
      $prblmtypeText = $_POST["prblmtypeText"];
      $prblmtype = $_POST["prblmtype"];
      $prbtopicText = $_POST["prbtopicText"];
      $prbtopic = $_POST["prbtopic"];
      // $prblmText = $_POST["prblmText"];
      $prblm = $_POST["prblm"];
      $prblmdesc = $_POST["prblmdesc"];
      $priority = $_POST["priority"];
      $status = $_POST["status"];
      $createdby = $_POST["createdby"];
    
      $pdtcode = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$pdtcode);
      $staffid = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$staffid);
      $email = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$email);
      $contact = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$contact);
      $compnayName = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$compnayName);
      $company = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$company);
      $deptName = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$deptName);
      $dept= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$dept);
      $locationName= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$locationName);
      $location= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$location);
      $prblmtypeText= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prblmtypeText);
      $prblmtype= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prblmtype);
      $prbtopicText= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prbtopicText);
      $prbtopic= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prbtopic);
      // $prblmText= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prblmText);
      $prblm= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prblm);
      $prblmdesc= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prblmdesc);
      $priority= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$priority);
      $status= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$status);
      $createdby= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$createdby);

      // $getData = $tkt_cntrl->insertTicket($pdtcode, $staffid, $email, $compnayName, $company, $deptName, $dept, $locationName, $location, $prblmtypeText, $prblmtype, $prblmText, $prblm, $prblmdesc, $prbtopicText, $prbtopic, $priority, $status,$createdby, $contact);
      $getData = $tkt_cntrl->insertTicket($pdtcode, $staffid, $email, $compnayName, $company, $deptName, $dept, $locationName, $location, $prblmtypeText, $prblmtype, $prblm, $prblmdesc, $prbtopicText, $prbtopic, $priority, $status,$createdby, $contact);
      if($getData != "false"){
        echo $getData;
      }else{
        echo false;
      }
     
    }
   elseif ($token == "check") {
      $tkt_cntrl->check();
   }

    elseif($token == "getinfo"){
      $pdt_code=$_POST["pdt_code"];
      $get = $tkt_cntrl->getAssignedInfo($pdt_code);
      if($get != false){
        if(mysqli_num_rows($get)>0){

          $fetch = mysqli_fetch_array($get,MYSQLI_ASSOC);
          // echo $fetch_country['id'].$fetch_country['country'];
          echo $fetch['staff_id'];

        }
      }
      
    } 
    elseif($token == "update"){
      
      $tktCode = $_POST["tktCode"];
      $pdtcode = $_POST["pdtcode"];
      $staffid = $_POST["staffid"];
      $email = $_POST["email"];
      $contact = $_POST["contact"];
      $compnayName = $_POST["compnayName"];
      $company = $_POST["company"];
      $deptName = $_POST["deptName"];
      $dept = $_POST["dept"];
      $locationName = $_POST["locationName"];
      $location = $_POST["location"];
      $prblmtypeText = $_POST["prblmtypeText"];
      $prblmtype = $_POST["prblmtype"];
      $prbtopicText = $_POST["prbtopicText"];
      $prbtopic = $_POST["prbtopic"];
      $prblmText = $_POST["prblmText"];
      $prblm = $_POST["prblm"];
      $prblmdesc = $_POST["prblmdesc"];
      $priority = $_POST["priority"];
      $status = $_POST["status"];
      $updatedby = $_POST["updatedby"];
    
      $tktCode = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$tktCode);
      $pdtcode = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$pdtcode);
      $staffid = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$staffid);
      $email = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$email);
      $contact = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$contact);
      $compnayName = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$compnayName);
      $company = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$company);
      $deptName = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$deptName);
      $dept= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$dept);
      $locationName= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$locationName);
      $location= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$location);
      $prblmtypeText= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prblmtypeText);
      $prblmtype= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prblmtype);
      $prbtopicText= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prbtopicText);
      $prbtopic= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prbtopic);
      $prblmText= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prblmText);
      $prblm= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prblm);
      $prblmdesc= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$prblmdesc);
      $priority= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$priority);
      $status= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$status);
      $updatedby= mysqli_real_escape_string($tkt_cntrl->db->connect() ,$updatedby);

      $getData = $tkt_cntrl->updateTicket($tktCode, $pdtcode, $staffid, $email, $compnayName, $company, $deptName, $dept, $locationName, $location, $prblmtypeText, $prblmtype, $prblmText, $prblm, $prblmdesc, $prbtopicText, $prbtopic, $priority, $status, $updatedby,  $contact);

      if($getData != "false"){
        echo $getData;
      }else{
        echo false;
      }
     
    }
   elseif ($token == "check") {
      $tkt_cntrl->check();
   }

    elseif($token == "getinfo"){
      $pdt_code=$_POST["pdt_code"];
      $get = $tkt_cntrl->getAssignedInfo($pdt_code);
      if($get != false){
        if(mysqli_num_rows($get)>0){

          $fetch = mysqli_fetch_array($get,MYSQLI_ASSOC);
          // echo $fetch_country['id'].$fetch_country['country'];
          echo $fetch['staff_id'];

        }
      }
      
    } 

    elseif ($token == "delete") {
        $tkt=$_POST["tkt"];
        $delete = $tkt_cntrl->deleteTicket($tkt);
        if($delete){
          echo "true";
        }
        else{
          echo "false";
        }
    }
    elseif ($token == "countOpndata") {
        $user=$_POST["user"];
        $user = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$user);
        $countrow = $tkt_cntrl->countOpenTicket($user);
        if($countrow > 0){
          echo $countrow;
        }
        else{
          echo $countrow;
        }
    }
    elseif ($token == "updateStaff") {
        $user=$_POST["user"];
        $email=$_POST["email"];
        $contact=$_POST["contact"];

        $user = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$user);
        $email = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$email);
        $contact = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$contact);

        $update = $tkt_cntrl->updateEmail($user,$email,$contact);
        if($update){
          echo "<font color=green><b>Updated</b></font>";
        }
        else{
          echo "<font color=red><b>Couldn't Update</b></font>";
        }
    }


    elseif ($token == "view") {
      $adminid = $_REQUEST["adminid"];
      $limit = 10;
      if (isset($_GET["pagetkt"])) { $page  = $_GET["pagetkt"]; } else { $page=1; };  
      $start_from = ($page-1) * $limit;  

      $adminid = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$adminid);

      $ticket_data = $tkt_cntrl->openTicketInfo($adminid, $start_from,$limit);
                      //    ____
  // Open ------ O |   Pending
  // Receive --- R |____ 
  // Warranty -- W  ____
  // Repairing - R |   Working
  // Servicing - S |____
  // Close ----- C
  // Damaged --- D
      $table = "";
      $c = 0;
      if($ticket_data != false){
        if(mysqli_num_rows($ticket_data)>0)
        { 

          while($fetch_ticketdata= mysqli_fetch_array($ticket_data,MYSQLI_ASSOC)){

              if($adminid == $fetch_ticketdata['createdby']){
                // echo mysqli_num_rows($ticket_data)."Found";
      ?>
              <table class="table table-responsive testtable1"  style="background-color: #F7EFEF; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
      <?php 
              }else{
      ?>
              <table class="table table-responsive testtable1"  style="background-color: #fff; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
      <?php

              }
      ?>

            <tr>
              <td width="10%" style=" border-right: 1px solid #ccc;">

                <span style="font-size: 12px;" id="tktcode"><b><?php echo $fetch_ticketdata['ticketcode'] ?></b></span>
                <Br>
                <span id="showStatusTkt" style='padding:3px 10px 3px 10px; text-transform: uppercase;    font-size:11px; background-color:#D85858; color:white; margin-left: -8px'><b>OPEN</b>
                </span><br>
                <?php  echo ($adminid == $fetch_ticketdata['createdby']) ? "<b style='font-size:12px'>Created By You</b>" : ""; ?>
              </td>

              <td colspan="5" style="vertical-align: top; border-right: 1px solid #ccc;">
                <span style="font-size: 13px; font-weight: bold;"> <?php echo $fetch_ticketdata['prblmdesc'] ?></span>
              </td>

              <td><span style="font-size: 12px; font-weight: bold;"">Last Updated </span><br>
                <span id="showLastUpdateDate" style="font-size: 11px; "> 

                  <?php echo date('d M, Y', strtotime($fetch_ticketdata['updatedat'])); ?></span>
              </td>
            </tr>
            
            <tr  style=" background-color: #F6FBFF;">

              <td width="10%" style="border-right: 1px solid #ccc; border-bottom-left-radius: 20px; ">
                <center>

            <?php

              $checkSupport = mysqli_query($tkt_cntrl->db->connect(), "SELECT `headid`,`participants` FROM `tsk_team` 
                WHERE `issupport` = '1' ");

                if($checkSupport){
                  if(mysqli_num_rows($checkSupport)>0)
                      {
                        $a = array();
                        $check = false;
                        while($checkData= mysqli_fetch_array($checkSupport,MYSQLI_ASSOC)){
                            $a[] = $checkData['headid'];
                            $prtipantsJson = json_decode($checkData['participants'], true); 
                            foreach ($prtipantsJson as $objs) {
                              // print_r($objs['i']);
                              // if($admin_id != $objs['i'])
                              $a[] = $objs['i'];
                              if (in_array($adminid, $a) || $adminid == '209567' || $adminid == '16490' || $adminid == '13856')
                              {

                                $check = true;


            ?>
            <input title="Accept" alt="Accept" src="../assets/img/accept.png" height="35" width="35" type="image"  id="accept<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 5px; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; padding-left: 5px; padding-right: 5px; padding: 7px" >
            <?php                    
                              }
                            }
                            if($check)
                              break;
                          }
                      }
                }


            ?>
                


              <!--  <input title="Reply" alt="Reply" src="../assets/img/reply.png" height="35" width="35" type="image"  id="reply<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 5px; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; padding-left: 5px; padding-right: 5px; padding: 7px" > -->
                
               <!--  <button type="submit" title="Reply" id="reply<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 5px; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; width: 40%; padding: 7px">
                  <font size='2'><b><b><i class="material-icons">reply</i></b> </b>
                  </font>
                </button> -->
               <!--  <button type="submit" title="Accept" id="accept<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 5px; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; width: 40%; padding: 7px">
                  <font size='2'><b><b><i class="fa fa-check-square-o" aria-hidden="true"></i></b> </b>
                  </font>
                </button> -->

                </center>
              </td>

              <td width="16%" style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; ">

                <b style="font-size: 12px;" >User</b>
                <br>
                <span id="showtktUser" >
                  <?php 
                   
                    if($adminid == $fetch_ticketdata['staffid']){
                      echo "<b style='color:red'>Your Ticket</b>";
                    }else{
                       echo $fetch_ticketdata['fullname']. "(".$fetch_ticketdata['staffid'].")"; 
                    }
                  ?> </span>

              </td>

              <td width="20%" id="chageAssignePer<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;  ">

                <b style="font-size: 12px;">Assign To</b>
                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;">
-->
                <br>
                <span id="showAssigneduser" >
                  <?php 
                      echo ($fetch_ticketdata['assignto'] != "") ?  $fetch_ticketdata['name']. "(".$fetch_ticketdata['assignto'].")" 
                        :  "<font color=red>Not Yet Asssign.</font>"; ?></span>
                
              </td>
              <?php
                if(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "m"){

              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#51AA46; color:white'><b>
                  MEDIUM
                </b></span>&nbsp;&nbsp;

              </td>
              <?php 
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "h"){

              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#DC5757; color:white'><b>
                  HIGH
                </b></span>&nbsp;&nbsp;

              </td>
              <?php 
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "l"){
              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#B5BD0C; color:white'><b>
                  LOW
                </b></span>&nbsp;&nbsp;

              </td>
              <?php
              
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "n"){
              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#5B5B5B; color:white'><b>
                  NONE
                </b></span>&nbsp;&nbsp;

              </td>
              <?php
                }

              ?>
             

              <td width="18%" id="chagePrblmCat<?php echo $fetch_ticketdata['ticketcode'] ?>" style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">
                <b style="font-size: 12px;">Category</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;">
-->
                <br>
                <span id="showPrblmCatUp" style='padding:5px; margin-top: 5px; border-radius:4px; '>
                <?php echo ($fetch_ticketdata['topic'] != "") ? $fetch_ticketdata['topic'] : "Not Found" ?>
                <br>
                <span id="pdtCode" style='padding:5px; margin-top: 5px; border-radius:4px; '>
                  <b><?php echo ($fetch_ticketdata['pdtcode'] != "") ? $fetch_ticketdata['pdtcode'] : "" ?></b>
                </span>&nbsp;&nbsp;

              </td>

              <td width="18%" id="chagePrblm<?php echo $fetch_ticketdata['ticketcode'] ?>" style="vertical-align: top; border-right: 1px solid #ccc; cursor: pointer;">
                <b style="font-size: 12px;">Problems</b>
                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>







<!--                 <div class="prbcontainer">
                  <div class="prbheader"><span>Show Problems</span>

                  </div>
                  <div class="prbcontent"> -->
                <?php

                  $prb = mysqli_query($tkt_cntrl->db->connect(), "SELECT t1.`prblmid`, t2.`porblem` FROM `tkt_prblm_set` t1
                            INNER JOIN `tkt_prb_cost` t2 ON t2.`id` = t1.`prblmid` 
                            WHERE t1.`ticket` = '".$fetch_ticketdata['ticketcode']."' ");

                  if($prb != false){
                    if(mysqli_num_rows($prb)>0)
                    {
                      if($fetch_prbdata= mysqli_fetch_array($prb,MYSQLI_ASSOC)){
                  ?>
                      <span id="showPrblmUp<?php echo $fetch_prbdata['prblmid'] ?>" style='padding:5px; margin-top: 5px; border-radius:4px; font-size:11px;'>
                         <?php echo $fetch_prbdata['porblem'] ?>
                      </span>

                  <?php
                                        
                      }
                    }
                    else{
                  ?>
                    <span id="showPrblmUp<?php echo $fetch_prbdata['prblmid'] ?>" style='padding:5px; margin-top: 5px; border-radius:4px; font-size:11px;'> Not Found
                      </span>
                  <?php 
                    }
                  }


                ?>
                  <!-- </div>
              </div> -->

              </td>

              <td style="vertical-align: top; text-align: center; font-size: 12px; border-bottom-right-radius: 20px;">
                <span id="showDueDate" >
                  <b><?php print_r(getTimeDiff($fetch_ticketdata['tktCrtDate'] )); ?> </b> to go
                </span>
              </td>
            </tr>
          </table>


      <?php 


            
         
          // <td  style='text-align: right;'>";
          // $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
          //         <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button></td></tr>";
    // onclick="return onEdit(this)";
          }
        }else{

          ?>
          <table class="table table-responsive testtable1"  style="background-color: #fff; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
            <tr>
              <td style="color: red; font-size: 18px; font-weight: bold;"> <center> No Open Ticket Found</center> </td>
            </tr>

          </table>
            
          <?php 
        }
      }

    }


    elseif ($token == "viewF") {
      $adminid = $_REQUEST["adminid"];
      $limit = 10;
      if (isset($_GET["pagetktF"])) { $page  = $_GET["pagetktF"]; } else { $page=1; };  
      $start_from = ($page-1) * $limit;  

      $adminid = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$adminid);

      $ticket_data = $tkt_cntrl->forwardTicketInfo($adminid, $start_from,$limit);
                      //    ____
  // Open ------ O |   Pending
  // Receive --- R |____ 
  // Warranty -- W  ____
  // Repairing - R |   Working
  // Servicing - S |____
  // Close ----- C
  // Damaged --- D
      $table = "";
      if($ticket_data != false){
        if(mysqli_num_rows($ticket_data)>0)
        {
          while($fetch_ticketdata= mysqli_fetch_array($ticket_data,MYSQLI_ASSOC)){

            if($adminid == $fetch_ticketdata['createdby']){
                        // echo mysqli_num_rows($ticket_data)."Found";
        ?>
              <table class="table table-responsive testtable1"  style="background-color: #F7EFEF; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
        <?php 
            }else{
        ?>
                <table class="table table-responsive testtable1"  style="background-color: #fff; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
        <?php

            }
        ?>
            <tr>
              <td width="10%" style=" border-right: 1px solid #ccc;">

                <span style="font-size: 12px;" id="tktcode"><b><?php echo $fetch_ticketdata['ticketcode'] ?></b></span>
                <Br>
                <span id="showStatusTkt" style='padding:3px 10px 3px 10px; text-transform: uppercase;    font-size:11px; background-color:#0E88CA; color:white; margin-left: -8px'><b>FORWARD</b>
                </span>
              </td>

              <td colspan="5" style="vertical-align: top; border-right: 1px solid #ccc;">
                <span style="font-size: 13px; font-weight: bold;"> <?php echo $fetch_ticketdata['prblmdesc'] ?></span>
              </td>

              <td><span style="font-size: 12px; font-weight: bold;"">Last Updated </span><br>
                <span id="showLastUpdateDate" style="font-size: 11px; "> 

                  <?php echo date('d M, Y', strtotime($fetch_ticketdata['updatedat'])); ?></span>
              </td>
            </tr>
            
            <tr  style=" background-color: #F6FBFF;">

              <td width="10%" style="border-right: 1px solid #ccc; border-bottom-left-radius: 20px; ">
                <center>

                <input title="Accept" alt="Accept" src="../assets/img/accept.png" height="35" width="35" type="image"  id="accept<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 5px; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; padding-left: 5px; padding-right: 5px; padding: 7px" >

               <input title="Reply" alt="Reply" src="../assets/img/reply.png" height="35" width="35" type="image"  id="reply<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 5px; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; padding-left: 5px; padding-right: 5px; padding: 7px" >

               <!--  <button type="submit" title="Reply" id="reply<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 5px; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; width: 40%; padding: 7px">
                  <font size='2'><b><b><i class="material-icons">reply</i></b> </b>
                  </font>
                </button>
                <button type="submit" title="Accept" id="accept<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 5px; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; width: 40%; padding: 7px">
                  <font size='2'><b><b><i class="fa fa-check-square-o" aria-hidden="true"></i></b> </b>
                  </font>
                </button> -->

                </center>
              </td>

              <td width="16%" style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; ">

                <b style="font-size: 12px;" >User</b>
                <br>
                <span id="showtktUser" >
                  <?php 
                   
                    if($adminid == $fetch_ticketdata['staffid']){
                      echo "<b style='color:red'>Your Ticket</b>";
                    }else{
                       echo $fetch_ticketdata['fullname']. "(".$fetch_ticketdata['staffid'].")"; 
                    }
                  ?> </span>

              </td>

              <td width="20%" id="chageAssignePer<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;  ">

                <b style="font-size: 12px;">Assign To</b>
                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;">
-->
                <br>
                <span id="showAssigneduser" >
                  <?php 
                      echo ($fetch_ticketdata['assignto'] != "") ?  $fetch_ticketdata['name']. "(".$fetch_ticketdata['assignto'].")" 
                        :  "<font color=red>Not Yet Asssign.</font>"; ?></span>
                
              </td>
              <?php
                if(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "m"){

              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#51AA46; color:white'><b>
                  MEDIUM
                </b></span>&nbsp;&nbsp;

              </td>
              <?php 
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "h"){

              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#DC5757; color:white'><b>
                  HIGH
                </b></span>&nbsp;&nbsp;

              </td>
              <?php 
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "l"){
              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#B5BD0C; color:white'><b>
                  LOW
                </b></span>&nbsp;&nbsp;

              </td>
              <?php
              
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "n"){
              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#5B5B5B; color:white'><b>
                  NONE
                </b></span>&nbsp;&nbsp;

              </td>
              <?php
                }

              ?>
             

              <td width="18%" id="chagePrblmCat<?php echo $fetch_ticketdata['ticketcode'] ?>" style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">
                <b style="font-size: 12px;">Category</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;">
-->
                <br>
                <span id="showPrblmCatUp" style='padding:5px; margin-top: 5px; border-radius:4px; '>
                <?php echo ($fetch_ticketdata['topic'] != "") ? $fetch_ticketdata['topic'] : "Not Found" ?>
                <br>
                <span id="pdtCode" style='padding:5px; margin-top: 5px; border-radius:4px; '>
                  <b><?php echo ($fetch_ticketdata['pdtcode'] != "") ? $fetch_ticketdata['pdtcode'] : "" ?></b>
                </span>&nbsp;&nbsp;

              </td>

              <td width="18%" id="chagePrblm<?php echo $fetch_ticketdata['ticketcode'] ?>" style="vertical-align: top; border-right: 1px solid #ccc; cursor: pointer;">
                <b style="font-size: 12px;">Problems</b>
                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>

<!--                 <div class="prbcontainer">
                  <div class="prbheader"><span>Show Problems</span>

                  </div>
                  <div class="prbcontent"> -->
                <?php

                  $prb = mysqli_query($tkt_cntrl->db->connect(), "SELECT t1.`prblmid`, t2.`porblem` FROM `tkt_prblm_set` t1
                            INNER JOIN `tkt_prb_cost` t2 ON t2.`id` = t1.`prblmid` 
                            WHERE t1.`ticket` = '".$fetch_ticketdata['ticketcode']."' ");

                  if($prb != false){
                    if(mysqli_num_rows($prb)>0)
                    {
                      if($fetch_prbdata= mysqli_fetch_array($prb,MYSQLI_ASSOC)){
                  ?>
                      <span id="showPrblmUp<?php echo $fetch_prbdata['prblmid'] ?>" style='padding:5px; margin-top: 5px; border-radius:4px; font-size:11px;'>
                         <?php echo $fetch_prbdata['porblem'] ?>
                      </span>

                  <?php
                                        
                      }
                    }
                    else{
                  ?>
                    <span id="showPrblmUp<?php echo $fetch_prbdata['prblmid'] ?>" style='padding:5px; margin-top: 5px; border-radius:4px; font-size:11px;'> Not Found
                      </span>
                  <?php 
                    }
                  }


                ?>
                  <!-- </div>
              </div> -->

              </td>

              <td style="vertical-align: top; text-align: center; font-size: 12px; border-bottom-right-radius: 20px;">
                <span id="showDueDate" >
                  <b><?php print_r(getTimeDiff($fetch_ticketdata['tktCrtDate'])); ?> </b> to go
                </span>
              </td>
            </tr>
          </table>


      <?php 


            
         
          // <td  style='text-align: right;'>";
          // $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
          //         <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button></td></tr>";
    // onclick="return onEdit(this)";
          }

        }else{

          ?>
          <table class="table table-responsive testtable1"  style="background-color: #fff; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
            <tr>
              <td style="color: red; font-size: 18px; font-weight: bold;"> <center> No Forward Ticket Found</center> </td>
            </tr>

          </table>
            
          <?php 
        }

      }


    }

    elseif ($token == "viewP") {
      $adminid = $_REQUEST["adminid"];
      $limit = 10;
      if (isset($_GET["pagetktP"])) { $page  = $_GET["pagetktP"]; } else { $page=1; };  
      $start_from = ($page-1) * $limit;  

      $adminid = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$adminid);

      $ticket_data = $tkt_cntrl->pendingTicketInfo($adminid, $start_from,$limit);
                      //    ____
  // Open ------ O |   Pending
  // Receive --- R |____ 
  // Warranty -- W  ____
  // Repairing - R |   Working
  // Servicing - S |____
  // Close ----- C
  // Damaged --- D
      $table = "";
      if($ticket_data != false){
        if(mysqli_num_rows($ticket_data)>0)
        {
          while($fetch_ticketdata= mysqli_fetch_array($ticket_data,MYSQLI_ASSOC)){

            // echo $fetch_ticketdata['ticketcode']."<br>";
            if($adminid == $fetch_ticketdata['createdby']){
                        // echo mysqli_num_rows($ticket_data)."Found";
          ?>
              <table class="table table-responsive testtable1"  style="background-color: #F7EFEF; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
          <?php 

            }else{
          ?>
              <table class="table table-responsive testtable1"  style="background-color: #fff; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
          <?php

            }
          ?>
            <tr>
              <td width="10%" style=" border-right: 1px solid #ccc;">

                <span style="font-size: 12px;" id="tktcode"><b><?php echo $fetch_ticketdata['ticketcode']; ?></b></span>
                <Br>
                <span id="showStatusTkt" style='padding:3px 10px 3px 10px; text-transform: uppercase;    font-size:11px; background-color:orange; color:white; margin-left: -8px'><b>PENDING</b>
                </span>
              </td>

              <td colspan="5" style="vertical-align: top; border-right: 1px solid #ccc;">
                <span style="font-size: 13px; font-weight: bold;"> <?php echo $fetch_ticketdata['prblmdesc']; ?></span>
              </td>

              <td><span style="font-size: 12px; font-weight: bold;"">Last Updated </span><br>
                <span id="showLastUpdateDate" style="font-size: 11px; "> 

                  <?php echo date('d M, Y', strtotime($fetch_ticketdata['updatedat'])); ?></span>
              </td>
            </tr>
            
            <tr  style=" background-color: #F6FBFF;">

              <td width="10%" style="border-right: 1px solid #ccc; border-bottom-left-radius: 20px; ">
                <center>
                
               <input title="Reply" alt="Reply" src="../assets/img/reply.png" height="35" width="35" type="image"  id="reply<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 5px; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; padding-left: 5px; padding-right: 5px; padding: 7px" >
                
             <!--    <button type="submit" title="Reply" id="reply<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 10%; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; width: 40%; padding: 7px">
                  <font size='2'><b><b><i class="material-icons">reply</i></b> </b>
                  </font>
                </button> -->
                
                </center>
              </td>

              <td width="16%" style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; ">

                <b style="font-size: 12px;" >User</b>
                <br>
                <span id="showtktUser" >
                  <?php 
                   
                    if($adminid == $fetch_ticketdata['staffid']){
                      echo "<b style='color:red'>Your Ticket</b>";
                    }else{
                       echo $fetch_ticketdata['fullname']. "(".$fetch_ticketdata['staffid'].")"; 
                    }
                  ?> 
                </span>

              </td>

              <td width="20%" id="chageAssignePer<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;  ">

                <b style="font-size: 12px;">Assign To</b>
                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;">
-->
                <br>
                <span id="showAssigneduser" >
                  <?php 
                    if($fetch_ticketdata['assignto'] != ""){
                      echo $fetch_ticketdata['name']. "(".$fetch_ticketdata['assignto'].")";
                      // echo ($fetch_ticketdata['assignto'] != "") ?  $fetch_ticketdata['name']. "(".$fetch_ticketdata['assignto'].")" 
                      //   :  "<font color=red>Not Yet Asssign.</font>";
                    }
                    else{
                      "<font color=red>Not Yet Asssign.</font>";
                    }

                   ?>
                    
                </span>
                
              </td>
              <?php
                if(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "m"){

              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#51AA46; color:white'><b>
                  MEDIUM
                </b></span>&nbsp;&nbsp;

              </td>
              <?php 
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "h"){

              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#DC5757; color:white'><b>
                  HIGH
                </b></span>&nbsp;&nbsp;

              </td>
              <?php 
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "l"){
              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#B5BD0C; color:white'><b>
                  LOW
                </b></span>&nbsp;&nbsp;

              </td>
              <?php
              
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "n"){
              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#5B5B5B; color:white'><b>
                  NONE
                </b></span>&nbsp;&nbsp;

              </td>
              <?php
                }

              ?>
             

              <td width="18%" id="chagePrblmCat<?php echo $fetch_ticketdata['ticketcode'] ?>" style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">
                <b style="font-size: 12px;">Category</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;">
-->
                <br>
                <span id="showPrblmCatUp" style='padding:5px; margin-top: 5px; border-radius:4px; '>
                <?php echo ($fetch_ticketdata['topic'] != "") ? $fetch_ticketdata['topic'] : "Not Found"; ?>
                <br>
                <span id="pdtCode" style='padding:5px; margin-top: 5px; border-radius:4px; '>
                  <b><?php echo ($fetch_ticketdata['pdtcode'] != "") ? $fetch_ticketdata['pdtcode'] : ""; ?></b>
                </span>&nbsp;&nbsp;

              </td>

              <td width="18%" id="chagePrblm<?php echo $fetch_ticketdata['ticketcode'] ?>" style="vertical-align: top; border-right: 1px solid #ccc; cursor: pointer;">
                <b style="font-size: 12px;">Problems</b>
                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>

      <!--           <div class="prbcontainer">
                  <div class="prbheader"><span>Show Problems</span>

                  </div>
                  <div class="prbcontent"> -->
                <?php

                  $prb = mysqli_query($tkt_cntrl->db->connect(), "SELECT t1.`prblmid`, t2.`porblem` FROM `tkt_prblm_set` t1
                            INNER JOIN `tkt_prb_cost` t2 ON t2.`id` = t1.`prblmid` 
                            WHERE t1.`ticket` = '".$fetch_ticketdata['ticketcode']."' ");

                  if($prb != false){
                    if(mysqli_num_rows($prb)>0)
                    {
                      if($fetch_prbdata= mysqli_fetch_array($prb,MYSQLI_ASSOC)){
                  ?>
                      <span id="showPrblmUp<?php echo $fetch_prbdata['prblmid'] ?>" style='padding:5px; margin-top: 5px; border-radius:4px; font-size:11px;'>
                         <?php echo $fetch_prbdata['porblem'] ?>
                      </span>

                  <?php
                                        
                      }
                    }
                    else{
                  ?>
                    <span id="showPrblmUp<?php echo $fetch_prbdata['prblmid'] ?>" style='padding:5px; margin-top: 5px; border-radius:4px; font-size:11px;'> Not Found
                      </span>
                  <?php 
                    }
                  }


                ?>
                <!--   </div>
              </div> -->

              </td>

              <td style="vertical-align: top; text-align: center; font-size: 12px; border-bottom-right-radius: 20px;">
                <span id="showDueDate" >
                  <b><?php print_r(getTimeDiff($fetch_ticketdata['tktCrtDate'])); ?> </b> to go
                </span>
              </td>
            </tr>
          </table>


      <?php 


            
         
          // <td  style='text-align: right;'>";
          // $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
          //         <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button></td></tr>";
    // onclick="return onEdit(this)";
          }
        }else{

          ?>
          <table class="table table-responsive testtable1"  style="background-color: #fff; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
            <tr>
              <td style="color: red; font-size: 18px; font-weight: bold;"> <center> No Pending Ticket Found</center> </td>
            </tr>

          </table>
            
          <?php 
        }
      }

    }

    elseif ($token == "viewS") {
      $adminid = $_REQUEST["adminid"];
      $limit = 10;
      if (isset($_GET["pagetktS"])) { $page  = $_GET["pagetktS"]; } else { $page=1; };  
      $start_from = ($page-1) * $limit;  

      $adminid = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$adminid);

      $ticket_data = $tkt_cntrl->solvingTicketInfo($adminid, $start_from,$limit);
                      //    ____
  // Open ------ O |   Pending
  // Receive --- R |____ 
  // Warranty -- W  ____
  // Repairing - R |   Working
  // Servicing - S |____
  // Close ----- C
  // Damaged --- D
      $table = "";
      if($ticket_data != false){
        if(mysqli_num_rows($ticket_data)>0)
        {
          while($fetch_ticketdata= mysqli_fetch_array($ticket_data,MYSQLI_ASSOC)){
                        // echo mysqli_num_rows($ticket_data)."Found";
            if($adminid == $fetch_ticketdata['createdby']){
          ?>
              <table class="table table-responsive testtable1"  style="background-color: #F7EFEF; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
          <?php 
          
            }else{
          ?>
              <table class="table table-responsive testtable1"  style="background-color: #fff; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
          <?php

            }
          ?>

            <tr>
              <td width="10%" style=" border-right: 1px solid #ccc;">

                <span style="font-size: 12px;" id="tktcode"><b><?php echo $fetch_ticketdata['ticketcode'] ?></b></span>
                <Br>
                <span id="showStatusTkt" style='padding:3px 10px 3px 10px; text-transform: uppercase;    font-size:11px; background-color:#0A971B; color:white; margin-left: -8px'><b>SOLVED</b>
                </span>
              </td>

              <td colspan="5" style="vertical-align: top; border-right: 1px solid #ccc;">
                <span style="font-size: 13px; font-weight: bold;"> <?php echo $fetch_ticketdata['prblmdesc'] ?></span>
              </td>

              <td><span style="font-size: 12px; font-weight: bold;"">Last Updated </span><br>
                <span id="showLastUpdateDate" style="font-size: 11px; "> 

                  <?php echo date('d M, Y', strtotime($fetch_ticketdata['updatedat'])); ?></span>
              </td>
            </tr>
            
            <tr  style=" background-color: #F6FBFF;">

              <td width="10%" style="border-right: 1px solid #ccc; border-bottom-left-radius: 20px; ">
                <center>


                    <input title="Reply" alt="Reply" src="../assets/img/reply.png" height="35" width="35" type="image"  id="reply<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 5px; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; padding-left: 5px; padding-right: 5px; padding: 7px" >

                <!-- <button type="submit" title="Reply" id="reply<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 10%; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; width: 40%; padding: 7px">
                  <font size='2'><b><b><i class="material-icons">reply</i></b> </b>
                  </font>
                </button> -->
                <!-- <button type="submit" title="Accept" id="accept<?php echo $fetch_ticketdata['ticketcode'] ?>"  class="btn btn-primary pull-left" style="background-color: #fff; margin-left: 5px; box-shadow: 1px 1px 5px #5c5c5c;  color: #000; width: 40%; padding: 7px">
                  <font size='2'><b><b><i class="fa fa-check-square-o" aria-hidden="true"></i></b> </b>
                  </font>
                </button> -->

                </center>
              </td>

              <td width="16%" style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; ">

                <b style="font-size: 12px;" >User</b>
                <br>
                <span id="showtktUser" >
                  <?php 
                   
                    if($adminid == $fetch_ticketdata['staffid']){
                      echo "<b style='color:red'>Your Ticket</b>";
                    }else{
                       echo $fetch_ticketdata['fullname']. "(".$fetch_ticketdata['staffid'].")"; 
                    }
                  ?> </span>

              </td>

              <td width="20%" id="chageAssignePer<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;  ">

                <b style="font-size: 12px;">Assign To</b>
                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;">
-->
                <br>
                <span id="showAssigneduser" >
                  <?php 
                      echo ($fetch_ticketdata['assignto'] != "") ?  $fetch_ticketdata['name']. "(".$fetch_ticketdata['assignto'].")" 
                        :  "<font color=red>Not Yet Asssign.</font>"; ?></span>
                
              </td>
              <?php
                if(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "m"){

              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#51AA46; color:white'><b>
                  MEDIUM
                </b></span>&nbsp;&nbsp;

              </td>
              <?php 
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "h"){

              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#DC5757; color:white'><b>
                  HIGH
                </b></span>&nbsp;&nbsp;

              </td>
              <?php 
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "l"){
              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#B5BD0C; color:white'><b>
                  LOW
                </b></span>&nbsp;&nbsp;

              </td>
              <?php
              
                }
                elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "n"){
              ?>
              <td width="10%" id="chagePriority<?php echo $fetch_ticketdata['ticketcode'] ?>"  style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">

                <b style="font-size: 12px;">Priority</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>
                <span id="showPriority" style=' padding:1px 10px 1px 10px; border-radius:7px; font-size:10px; text-transform: uppercase; background-color:#5B5B5B; color:white'><b>
                  NONE
                </b></span>&nbsp;&nbsp;

              </td>
              <?php
                }

              ?>
             

              <td width="18%" id="chagePrblmCat<?php echo $fetch_ticketdata['ticketcode'] ?>" style="vertical-align: top; font-size: 11px; border-right: 1px solid #ccc; cursor: pointer;">
                <b style="font-size: 12px;">Category</b>

                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;">
-->
                <br>
                <span id="showPrblmCatUp" style='padding:5px; margin-top: 5px; border-radius:4px; '>
                <?php echo ($fetch_ticketdata['topic'] != "") ? $fetch_ticketdata['topic'] : "Not Found" ?>
                <br>
                <span id="pdtCode" style='padding:5px; margin-top: 5px; border-radius:4px; '>
                  <b><?php echo ($fetch_ticketdata['pdtcode'] != "") ? $fetch_ticketdata['pdtcode'] : "" ?></b>
                </span>&nbsp;&nbsp;

              </td>

              <td width="18%" id="chagePrblm<?php echo $fetch_ticketdata['ticketcode'] ?>" style="vertical-align: top; border-right: 1px solid #ccc; cursor: pointer;">
                <b style="font-size: 12px;">Problems</b>
                <!-- <input class="pull-right" type="submit" value="Change" style=" background-color: gray; font-weight:bold; color: #fff; border-radius: 5px;"> -->
                <br>

      <!--           <div class="prbcontainer">
                  <div class="prbheader"><span>Show Problems</span>

                  </div>
                  <div class="prbcontent"> -->
                <?php

                  $prb = mysqli_query($tkt_cntrl->db->connect(), "SELECT t1.`prblmid`, t2.`porblem` FROM `tkt_prblm_set` t1
                            INNER JOIN `tkt_prb_cost` t2 ON t2.`id` = t1.`prblmid` 
                            WHERE t1.`ticket` = '".$fetch_ticketdata['ticketcode']."' ");

                  if($prb != false){
                    if(mysqli_num_rows($prb)>0)
                    {
                      if($fetch_prbdata= mysqli_fetch_array($prb,MYSQLI_ASSOC)){
                  ?>
                      <span id="showPrblmUp<?php echo $fetch_prbdata['prblmid'] ?>" style='padding:5px; margin-top: 5px; border-radius:4px; font-size:11px;'>
                         <?php echo $fetch_prbdata['porblem'] ?>
                      </span>

                  <?php
                                        
                      }
                    }
                    else{
                  ?>
                    <span id="showPrblmUp<?php echo $fetch_prbdata['prblmid'] ?>" style='padding:5px; margin-top: 5px; border-radius:4px; font-size:11px;'> Not Found
                      </span>
                  <?php 
                    }
                  }


                ?>
                <!--   </div>
              </div> -->

              </td>

              <td style="vertical-align: top; text-align: center; font-size: 12px; border-bottom-right-radius: 20px;">
                <span id="showDueDate" >
                  <b>Need <?php print_r(solvingTime($fetch_ticketdata['tktCrtDate'],$fetch_ticketdata['update'])); ?></b>.
                </span>
              </td>
            </tr>
          </table>


      <?php 


            
         
          // <td  style='text-align: right;'>";
          // $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
          //         <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button></td></tr>";
    // onclick="return onEdit(this)";
          }
        }else{

          ?>
          <table class="table table-responsive testtable1"  style="background-color: #fff; border-radius: 20px; box-shadow: 1px 1px 5px #8A8A8A; border: none; margin-top: 15px; " id="<?php echo $fetch_ticketdata['ticketcode'] ?>" >
            <tr>
              <td style="color: red; font-size: 18px; font-weight: bold;"> <center> No Solved Ticket Found</center> </td>
            </tr>

          </table>
            
          <?php 
        }
      }

    }




  //   elseif ($token == "view") {
  //     $adminid = $_REQUEST["adminid"];
  //     $limit = 10;
  //     if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
  //     $start_from = ($page-1) * $limit;  

  //     $adminid = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$adminid);

  //     $ticket_data = $tkt_cntrl->openTicketInfo($adminid, $start_from,$limit);

  //     $table = "";
  //     if($ticket_data != false){
  //       if(mysqli_num_rows($ticket_data)>0)
  //       {
  //         while($fetch_ticketdata= mysqli_fetch_array($ticket_data,MYSQLI_ASSOC)){

  //           $table .= "<tr style='text-align: center;'>";
  //           // $table .= "<td>";
  //           // $table .= $fetch_ticketdata['id'];
  //           // $table .= "</td>";
  //           $table .= "<td><b>";
  //           $table .= $fetch_ticketdata['ticketcode']."</b><span style='display:none'>#".$fetch_ticketdata['id']."</span>";
  //           $table .= "</td>";
  //           $table .= "<td><b>";
  //           $table .= $fetch_ticketdata['staffidd'];
  //           $table .= "</b></td>"; 
           
  //           // $table .= "<td>";
  //           // $table .= $fetch_ticketdata['companyname']."<br><span style='display:none'>#<b>".$fetch_ticketdata['company']."</b></span>";
  //           // $table .= "</td>";
  //           // $table .= "<td>";
  //           // $table .= $fetch_ticketdata['deptname']."<br><span style='display:none'>#<b>".$fetch_ticketdata['dept']."</b></span>";
  //           // $table .= "</td>";
  //           // $table .= "<td><b>";
  //           // $table .= $fetch_ticketdata['locname']."</b><br><span style='display:none'>#".$fetch_ticketdata['location']."</span>";
  //           // $table .= "</td>";
  //           // $table .= "<td>";
  //           // $table .= $fetch_ticketdata['pdtcode'];
  //           // $table .= "</td>";
  //           $table .= "<td align='left'>";

  //           $var = "<b>P.T:</b>".$fetch_ticketdata['prbType']."</b><br><span style='display:none'>#".$fetch_ticketdata['prblmtype']."
  //                 </span>\n<b>P.TO:</b>".$fetch_ticketdata['topic']."</b><br><span style='display:none'>#".$fetch_ticketdata['prbtopic']."
  //                 </span>\n<b>P:</b>".$fetch_ticketdata['problem']."</b><br><span style='display:none'>#".$fetch_ticketdata['prblm']."</span>\n<b>PDT:</b>".$fetch_ticketdata['pdtcode']."</b>";
  //           $table .= $var;
  //           $table .= "</td>";
  //           // $table .= "<td>";
  //           // $table .= $fetch_ticketdata['prbType']."<br><span style='display:none'>#".$fetch_ticketdata['prblmtype']."
  //           //           </span><br>";
  //           // $table .= "</td>";
  //           // $table .= "<td>";
  //           // $table .= "<b>".$fetch_ticketdata['problem']."</b><br><span style='display:none'>#".$fetch_ticketdata['prblm']."</span>";
  //           // $table .= "</td>";
  //           $table .= "<td>";
  //           $table .= $fetch_ticketdata['prblmdesc'];
  //           $table .= "</td>";
  //           $table .= "<td>";
  //           $status = "";
  //           if(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "m"){
  //             $status = "<span style='padding:8px; border-radius:12px; font-size:11px; background-color:green; color:white'><b>".strtoupper($fetch_ticketdata['priority'])."</b></span>";
  //           }
  //           elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "h"){
  //             $status = "<span style='padding:8px; border-radius:12px; font-size:11px; background-color:red; color:white'><b>".strtoupper($fetch_ticketdata['priority'])."</b></span>";
  //           }
  //           elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "l"){
  //             $status = "<span style='padding:8px; border-radius:12px; font-size:11px; background-color:yellow; color:black'><b>".strtoupper($fetch_ticketdata['priority'])."</b></span>";
  //           }
  //           elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "n"){
  //             $status = "<span style='padding:8px; border-radius:12px; font-size:11px;  background-color:#1e1e1e; color:white'><b>".strtoupper($fetch_ticketdata['priority'])."</b></span>";
  //           }
  //           $table .= $status;
  //           $table .= "</td>";
  //               //    ____
  // // Open ------ O |   Pending
  // // Receive --- R |____ 
  // // Warranty -- W  ____
  // // Repairing - R |   Working
  // // Servicing - S |____
  // // Close ----- C
  // // Damaged --- D
  //           // $table .= "<td><b><font color='#1686CE'>";
  //           // $table .= "Open";
  //           // $table .= "</font></b></td>";
  //           $table .= "<td>";
  //           $table .= "<b>C:</b>".$fetch_ticketdata['createdat']."<br><b>U:</b>".$fetch_ticketdata['updatedat'];
  //           $table .= "</td>";
  //           $table .= "<td><b>";
  //           $table .= $fetch_ticketdata['updatedby'];
  //           $table .= "</td>";
  //           $table .= "<td  style='text-align: right;'>";
  //           $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
  //               <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button><button type='button' class='view' title='View' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-eye' aria-hidden='true'></i></button></td></tr>";
        
         
  //         // <td  style='text-align: right;'>";
  //         // $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
  //         //         <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button></td></tr>";
  //   // onclick="return onEdit(this)";
  //         }
  //       }
  //     }

  //     echo $table;
  //   }
    elseif ($token == "viewu") {
      $adminid = $_REQUEST["adminid"];
      $limit = 15;
      if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
      $start_from = ($page-1) * $limit;  

      $adminid = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$adminid);

      $ticket_data = $tkt_cntrl->openTicketInfo($adminid, $start_from,$limit);

      $table = "";
      if($ticket_data != false){
        if(mysqli_num_rows($ticket_data)>0)
        {
          while($fetch_ticketdata= mysqli_fetch_array($ticket_data,MYSQLI_ASSOC)){

            $table .= "<tr style='text-align: center;'>";
            // $table .= "<td>";
            // $table .= $fetch_ticketdata['id'];
            // $table .= "</td>";
            $table .= "<td><b>";
            $table .= $fetch_ticketdata['ticketcode']."</b><span style='display:none'>#".$fetch_ticketdata['id']."</span>";
            $table .= "</td>";
            // $table .= "<td>";
            // $table .= $fetch_ticketdata['pdtcode'];
            // $table .= "</td>";
            $table .= "<td>";
            $table .= $fetch_ticketdata['prbType']."<br><span style='display:none'>#".$fetch_ticketdata['prblmtype']."</span>";
            $table .= "</td>";
            // $table .= "<td>";
            // $table .= "<b>".$fetch_ticketdata['problem']."</b><br>#".$fetch_ticketdata['prblm'];
            // $table .= "</td>";
            // $table .= "<td>";
            // $table .= "<b>".$fetch_ticketdata['topic']."</b><br><span style='display:none'>#".$fetch_ticketdata['prbtopic']."</span>";
            // $table .= "</td>";
            $table .= "<td>";
            $table .= $fetch_ticketdata['prblmdesc'];
            $table .= "</td>";
            // $table .= "<td>";
            // $table .= $fetch_ticketdata['priority'];
            // $table .= "</td>";
                //    ____
  // Open ------ O |   Pending
  // Receive --- R |____ 
  // Warranty -- W  ____
  // Repairing - R |   Working
  // Servicing - S |____
  // Close ----- C
  // Damaged --- D
            // $table .= "<td><b><font color='#1686CE'>";
            // $table .= "Open";
            // $table .= "</font></b></td>";
            $table .= "<td>";
            $table .= "<b>C:</b>".$fetch_ticketdata['createdat']."<br><b>U:</b>".$fetch_ticketdata['updatedat'];
            $table .= "</td>";
            // $table .= "<td><b>";
            // $table .= $fetch_ticketdata['updatedby'];
            // $table .= "</td>";
            $table .= "<td  style='text-align: right;'>";
            $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
                <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button>
                <button type='button' class='view' title='View' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:#000; font-size: 20px'>visibility</i></button></td></tr>";
        
         
          // <td  style='text-align: right;'>";
          // $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
          //         <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button></td></tr>";
    // onclick="return onEdit(this)";
          }
        }
      }

      echo $table;
    }
    elseif ($token == "srcview") {
      $adminid = $_REQUEST["adminid"];
      $srcvalue = $_REQUEST['srcvalue'];

      $adminid = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$adminid);
      $srcvalue = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$srcvalue);

      $ticket_data = $tkt_cntrl->srcOpnTktInfo($adminid, $srcvalue);
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $table = "";
      if($ticket_data != false){
        if(mysqli_num_rows($ticket_data)>0)
        {
          while($fetch_ticketdata= mysqli_fetch_array($ticket_data,MYSQLI_ASSOC)){
            $table .= "<tr style='text-align: center;'>";
            // $table .= "<td>";
            // $table .= $fetch_ticketdata['id'];
            // $table .= "</td>";
            $table .= "<td><b>";
            $table .= $fetch_ticketdata['ticketcode']."</b><span style='display:none'>#".$fetch_ticketdata['id']."</span>";
            $table .= "</td>";
            $table .= "<td><b>";
            $table .= $fetch_ticketdata['staffid'];
            $table .= "</b></td>";
            // $table .= "<td>";
            // $table .= $fetch_ticketdata['companyname']."<br><span style='display:none'>#<b>".$fetch_ticketdata['company']."</b></span>";
            // $table .= "</td>";
            // $table .= "<td>";
            // $table .= $fetch_ticketdata['deptname']."<br><span style='display:none'>#<b>".$fetch_ticketdata['dept']."</b></span>";
            // $table .= "</td>";
            // $table .= "<td><b>";
            // $table .= $fetch_ticketdata['locname']."</b><br><span style='display:none'>#".$fetch_ticketdata['location']."</span>";
            // $table .= "</td>";
            // $table .= "<td>";
            // $table .= $fetch_ticketdata['pdtcode'];
            // $table .= "</td>";
            $table .= "<td align='left'>";
            $var = "<b>P.T:</b>".$fetch_ticketdata['prbType']."</b><br><span style='display:none'>#".$fetch_ticketdata['prblmtype']."
                  </span>\n<b>P.TO:</b>".$fetch_ticketdata['topic']."</b><br><span style='display:none'>#".$fetch_ticketdata['prbtopic']."
                  </span>\n<b>P:</b>".$fetch_ticketdata['problem']."</b><br><span style='display:none'>#".$fetch_ticketdata['prblm']."</span>\n<b>PDT:</b>".$fetch_ticketdata['pdtcode']."</b>";
            $table .= $var;
            $table .= "</td>";
            $table .= "<td>";
            $table .= "<b>".$fetch_ticketdata['problem']."</b><br><span style='display:none'>#".$fetch_ticketdata['prblm']."</span>";
            $table .= "</td>";
            $table .= "<td>";
            $table .= $fetch_ticketdata['prblmdesc'];
            $table .= "</td>";
            $table .= "<td>";
            $status = "";
            if(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "m"){
              $status = "<span style='padding:8px; border-radius:12px; font-size:11px; background-color:green; color:white'><b>".strtoupper($fetch_ticketdata['priority'])."</b></span>";
            }
            elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "h"){
              $status = "<span style='padding:8px; border-radius:12px; font-size:11px; background-color:red; color:white'><b>".strtoupper($fetch_ticketdata['priority'])."</b></span>";
            }
            elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "l"){
              $status = "<span style='padding:8px; border-radius:12px; font-size:11px; background-color:yellow; color:black'><b>".strtoupper($fetch_ticketdata['priority'])."</b></span>";
            }
            elseif(substr( $fetch_ticketdata['priority'] , 0, 1 ) === "n"){
              $status = "<span style='padding:8px; border-radius:12px; font-size:11px;  background-color:#1e1e1e; color:white'><b>".strtoupper($fetch_ticketdata['priority'])."</b></span>";
            }
            $table .= $status;
            $table .= "</td>";
                //    ____
  // Open ------ O |   Pending
  // Receive --- R |____ 
  // Warranty -- W  ____
  // Repairing - R |   Working
  // Servicing - S |____
  // Close ----- C
  // Damaged --- D
            // $table .= "<td><b><font color='#1686CE'>";
            // $table .= "Open";
            // $table .= "</font></b></td>";
            $table .= "<td>";
            $table .= "<b>C:</b>".$fetch_ticketdata['createdat']."<br><b>U:</b>".$fetch_ticketdata['updatedat'];
            $table .= "</td>";
            $table .= "<td><b>";
            $table .= $fetch_ticketdata['updatedby'];
            $table .= "</td>";
            $table .= "<td  style='text-align: right;'>";
            $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
                <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button><button type='button' class='view' title='View' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-eye' aria-hidden='true'></i></button></td></tr>";
        
         
          // <td  style='text-align: right;'>";
          // $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
          //         <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button></td></tr>";
    // onclick="return onEdit(this)";
          }
        }
      }

      echo $table;
    }
    elseif ($token == "srcviewu") {
      $adminid = $_REQUEST["adminid"];
      $srcvalue = $_REQUEST['srcvalue'];

      $adminid = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$adminid);
      $srcvalue = mysqli_real_escape_string($tkt_cntrl->db->connect() ,$srcvalue);

      $ticket_data = $tkt_cntrl->srcOpnTktInfo($adminid, $srcvalue);
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $table = "";
      if($ticket_data != false){
        if(mysqli_num_rows($ticket_data)>0)
        {
          while($fetch_ticketdata= mysqli_fetch_array($ticket_data,MYSQLI_ASSOC)){
            $table .= "<tr style='text-align: center;'>";
            // $table .= "<td>";
            // $table .= $fetch_ticketdata['id'];
            // $table .= "</td>";
            $table .= "<td><b>";
            $table .= $fetch_ticketdata['ticketcode']."</b><span style='display:none'>#".$fetch_ticketdata['id']."</span>";
            $table .= "</td>";
            // $table .= "<td>";
            // $table .= $fetch_ticketdata['pdtcode'];
            // $table .= "</td>";
            $table .= "<td>";
            $table .= $fetch_ticketdata['prbType']."<br><span style='display:none'>#".$fetch_ticketdata['prblmtype']."</span>";
            $table .= "</td>";
            // $table .= "<td>";
            // $table .= "<b>".$fetch_ticketdata['problem']."</b><br>#".$fetch_ticketdata['prblm'];
            // $table .= "</td>";
            // $table .= "<td>";
            // $table .= "<b>".$fetch_ticketdata['topic']."</b><br><span style='display:none'>#".$fetch_ticketdata['prbtopic']."</span>";
            // $table .= "</td>";
            $table .= "<td>";
            $table .= $fetch_ticketdata['prblmdesc'];
            $table .= "</td>";
            // $table .= "<td>";
            // $table .= $fetch_ticketdata['priority'];
            // $table .= "</td>";
                //    ____
  // Open ------ O |   Pending
  // Receive --- R |____ 
  // Warranty -- W  ____
  // Repairing - R |   Working
  // Servicing - S |____
  // Close ----- C
  // Damaged --- D
            // $table .= "<td><b><font color='#1686CE'>";
            // $table .= "Open";
            // $table .= "</font></b></td>";
            $table .= "<td>";
            $table .= "<b>C:</b>".$fetch_ticketdata['createdat']."<br><b>U:</b>".$fetch_ticketdata['updatedat'];
            $table .= "</td>";
            // $table .= "<td><b>";
            // $table .= $fetch_ticketdata['updatedby'];
            // $table .= "</td>";
            $table .= "<td  style='text-align: right;'>";
            $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
                <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button>
                <button type='button' class='view' title='View' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:#000; font-size: 20px'>visibility</i></button></td></tr>";
        
         
         
          // <td  style='text-align: right;'>";
          // $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
          //         <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button></td></tr>";
    // onclick="return onEdit(this)";
          }
        }
      }

      echo $table;
    }
    elseif($token == "showType"){
      // $selectType = $_POST['selectType'];
      $dept_data = $tkt_cntrl->allDept();
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $option = "";
      if($dept_data != false){
        if(mysqli_num_rows($dept_data)>0)
        {
          $c = 0; 
          $option .= "<option value='null'>Select Problem Type</option>";
          while($fetch_dept = mysqli_fetch_array($dept_data,MYSQLI_ASSOC)){
            // if($c == 0){
              $option .= "<option value='";
              $option .= $fetch_dept['id'];
              $option .= "' selected>";
              $option .= $fetch_dept['dept'];
              $option .= "</option>";


              // }
              $c++;
          }
          
            
          
          
        }
      }
      echo $option;
    }
    // elseif($token == "showPrbTopic"){
    //   $prblm = $_POST["prblm"];

    //   $prblm = mysqli_real_escape_string($tkt_cntrl->db->connect() , $prblm);

    //   $topic_data = $tkt_cntrl->getTopic($prblm);
    //   // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
    //   $option = "";
    //   if($topic_data != false){
    //     if(mysqli_num_rows($topic_data)>0)
    //     {
    //       // $option .= "<option value='null'>Select Problem Topic</option>";
    //       if($fetch_topic = mysqli_fetch_array($topic_data,MYSQLI_ASSOC)){
    //         // $option = $fetch_topic['id']."#".$fetch_topic['topic'];
    //         $option = $fetch_topic['topic']."#".$fetch_topic['classify'];

          
    //       }
    //   }
    //   }
    //   echo $option;
    // }
    elseif($token == "showPrbTopic"){
      $type = $_POST["type"];

      $type = mysqli_real_escape_string($tkt_cntrl->db->connect() , $type);

      $topic_data = $tkt_cntrl->allPrblmTopic($type);
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $option = "";
      if($topic_data != false){
        if(mysqli_num_rows($topic_data)>0)
        {
          $option .= "<option value='null'>Select Problem Category</option>";
          while($fetch_prblm = mysqli_fetch_array($topic_data,MYSQLI_ASSOC)){
            $option .= "<option value='";
            $option .= $fetch_prblm['id'];
            $option .= "'>";
            $option .= $fetch_prblm['topic'];
            $option .= "</option>";
          
          }
      }
      }
      echo $option;
    }
    elseif($token == "showPrblm"){
      $type = $_POST["type"];
      // echo $tupe;
      $type = mysqli_real_escape_string($tkt_cntrl->db->connect() , $type);

      $prblm_data = $tkt_cntrl->allPrblm($type);
      $option = "";
     
      if($prblm_data != false){
        if(mysqli_num_rows($prblm_data)>0)
        {
          $option .= "<option value='null'>Select Problem</option>";
          while($fetch_prblm = mysqli_fetch_array($prblm_data,MYSQLI_ASSOC)){
            $option .= "<option value='";
            $option .= $fetch_prblm['id'];
            $option .= "'>";
            $option .= $fetch_prblm['problem'];
            $option .= "</option>";
          
          }
        }
      }
      echo $option;
    }

    elseif($token == "showPrblmbyT"){
      $topic = $_POST["topic"];
      // echo $tupe;
      $topic = mysqli_real_escape_string($tkt_cntrl->db->connect() , $topic);
      $classify = "";
      $prblm_data = $tkt_cntrl->getPrbByTopic($topic);
      $option = "";
      if($prblm_data != false){
        if(mysqli_num_rows($prblm_data)>0)
        {
          $option .= "<option value='null'>Select Problem</option>";
          while($fetch_prblm = mysqli_fetch_array($prblm_data,MYSQLI_ASSOC)){
            $option .= "<option value='";
            $option .= $fetch_prblm['prbID'];
            $option .= "'>";
            $option .= $fetch_prblm['problem'];
            $option .= "</option>";
            
            $classify = $fetch_prblm['classify'];
          }
        }
      }
      echo $option."#".$classify;
    }
    elseif($token == "showstfid"){
      $data = $_POST["data"];

      $data = mysqli_real_escape_string($tkt_cntrl->db->connect() , $data);

      $stff_ids = $tkt_cntrl->allStaff($data);
     
      $ids = array();
      if($stff_ids != false){
        if(mysqli_num_rows($stff_ids)>0)
        {
          while($fetch_dept = mysqli_fetch_array($stff_ids,MYSQLI_ASSOC)){
            $ids[] = $fetch_dept['id'];

          
          }
        }
      }
       echo json_encode($ids);
    }

    elseif($token == "indstaff"){
      $id = $_POST["id"];

      $id = mysqli_real_escape_string($tkt_cntrl->db->connect() , $id);

      $staffinfo = $tkt_cntrl->indstaff($id);
     
      $nameloc = "";
      if($staffinfo != false){
        if(mysqli_num_rows($staffinfo)>0)
        {

          if($fetch_staffinfo = mysqli_fetch_array($staffinfo,MYSQLI_ASSOC)){
            $nameloc = $fetch_staffinfo['fullname'].";".$fetch_staffinfo['contact1'].";".$fetch_staffinfo['email'].";".$fetch_staffinfo['company'].";".$fetch_staffinfo['com_id'].";".$fetch_staffinfo['dept'].";".$fetch_staffinfo['dept_id'].";".$fetch_staffinfo['building'].";".$fetch_staffinfo['buil_id'].";".$fetch_staffinfo['location'].";".$fetch_staffinfo['loc_id'].";".$id.";";

          }
        }
      }
      echo $nameloc;
    }

    elseif($token == "pdtinfo"){
      $pdtid = $_POST["id"];

      $pdtid = mysqli_real_escape_string($tkt_cntrl->db->connect() , $pdtid);

      $pdtinfo = $tkt_cntrl->indPdtinfo($pdtid);
     
      $pdtdata = "";
      $nameloc = "";
      if($pdtinfo != false){
        if(mysqli_num_rows($pdtinfo)>0)
 // t1.`id`,t1.`serialno`,t1.`modelno`,t1.`spec`,t1.`warranty`,t1.`remarks`, t2.`cat_name`, t3.`brand`, t4.`qty`
        {
          if($fetch_pdtinfo = mysqli_fetch_array($pdtinfo,MYSQLI_ASSOC)){

              $pdtdata = $fetch_pdtinfo['id'].";".$fetch_pdtinfo['serialno'].";".$fetch_pdtinfo['cat_name'].";".$fetch_pdtinfo['brand'].";".$fetch_pdtinfo['modelno'].";".$fetch_pdtinfo['warranty'].";".$fetch_pdtinfo['remarks'].";".$fetch_pdtinfo['spec'].";".$fetch_pdtinfo['staff_id'].";".$fetch_pdtinfo['alloc_remarks'].";";

              $staff = $tkt_cntrl->indstaff($fetch_pdtinfo['staff_id']);
     
              
              if($staff != false){
                if(mysqli_num_rows($staff)>0)
                {

                  if($fetch_staff = mysqli_fetch_array($staff,MYSQLI_ASSOC)){
                     $nameloc = $fetch_staff['fullname'].";".$fetch_staff['contact1'].";".$fetch_staff['email'].";".$fetch_staff['company'].";".$fetch_staff['com_id'].";".$fetch_staff['dept'].";".$fetch_staff['dept_id'].";".$fetch_staff['building'].";".$fetch_staff['buil_id'].";".$fetch_staff['location'].";".$fetch_staff['loc_id'].";";

                  }
                }
              }
             

          }
        }
      }
      echo $pdtdata.$nameloc;      // echo $nameloc;
    }

    elseif($token == "allPdtCode"){
      $pdtcode = $_POST["pdtcode"];
      $staffid = $_POST["staffid"];

      $pdtcode = mysqli_real_escape_string($tkt_cntrl->db->connect() , $pdtcode);
      $staffid = mysqli_real_escape_string($tkt_cntrl->db->connect() , $staffid);

      $pdt_codes = $tkt_cntrl->allPdtCode($pdtcode,$staffid);
     
      $pdtcode = array();
      if($pdt_codes != false){
        if(mysqli_num_rows($pdt_codes)>0)
        {
          while($fetch_pdtcode = mysqli_fetch_array($pdt_codes,MYSQLI_ASSOC)){
            // $pdtcode[] = $fetch_pdtcode['pdt_code'].",".$fetch_pdtcode['staff_id'];
            $pdtcode[] = $fetch_pdtcode['pdt_code'];
            // $pdtcode[] = $fetch_pdtcode['serialno'];
          
          }
        }
      }
       echo json_encode($pdtcode);
    }
    elseif ($token == "getMember"){
        $user = $_POST["user"];

        $user = mysqli_real_escape_string($tkt_cntrl->db->connect() , $user);

        $member = $tkt_cntrl->getMember($user);
        $option = "<option value='null'>Select Staff </option>";

        for($i = 0; $i < count($member); $i++){
           // echo $member[$i]."<br>";
          $option .= "<option value='";
          $option .= $member[$i];
          $option .= "'>";
          $option .= $member[$i];
          $option .= "</option>";
          
          // $classify = $fetch_prblm['classify'];
        }
        echo $option;
        
       
    }

    elseif ($token == "accept"){
        $assign = $_POST["assign"];
        $admin = $_POST["admin"];
        $tktcode = $_POST["tktcode"];

        $assign = mysqli_real_escape_string($tkt_cntrl->db->connect() , $assign);
        $admin = mysqli_real_escape_string($tkt_cntrl->db->connect() , $admin);
        $tktcode = mysqli_real_escape_string($tkt_cntrl->db->connect() , $tktcode);

        $accept = $tkt_cntrl->acceptTicekt($admin,$assign,$tktcode);
        if($accept)
          echo "true";
        else
          echo "false";
        
       
    }
    elseif ($token == "close"){
        $assign = $_POST["assign"];
        $admin = $_POST["admin"];
        $tktcode = $_POST["tktcode"];

        $assign = mysqli_real_escape_string($tkt_cntrl->db->connect() , $assign);
        $admin = mysqli_real_escape_string($tkt_cntrl->db->connect() , $admin);
        $tktcode = mysqli_real_escape_string($tkt_cntrl->db->connect() , $tktcode);

        $accept = $tkt_cntrl->closeTicket($admin,$assign,$tktcode);
        if($accept)
          echo "true";
        else
          echo "false";
        
       
    }
    else{
      return false;
    }

    function getTimeDiff($openDate) {
      date_default_timezone_set("Asia/Dhaka");
        // $then = new DateTime(date('Y-m-d H:i:s', $inputSeconds));
        $then = new DateTime($openDate);
        $now = new DateTime(date('Y-m-d H:i:s', time()));
          // print_r($then);


        $diff = $then->diff($now);
        $date = "";

        $fullDate = array(
          $diff->y, 
          $diff->m, 
          $diff->d, 
          $diff->h,
          $diff->i,
          $diff->s
        );

        // print_r($fullDate); 
        if($fullDate[0] > 0){
          $date = $fullDate[0]. " Years";
        }
        else if($fullDate[1] > 0){
          $date = $fullDate[1]. " Months";
        }
        else if($fullDate[2] > 0){
          $date = $fullDate[2]. " Days";
        }
        else if($fullDate[3] > 0){
          $date = $fullDate[3]. " Hours";
        }
        else if($fullDate[4] > 0){
          $date = $fullDate[4]. " Minutes";
        }
        else if($fullDate[5] > 0){
          $date = $fullDate[5]. " Seconds";
        }

        return $date;
       
    }

    function solvingTime($openDate, $closeDate) {
        date_default_timezone_set("Asia/Dhaka");
        $then = new DateTime($openDate);
        $now = new DateTime($closeDate);
        

        $diff = $then->diff($now);
        $date = "";

        $fullDate = array(
          $diff->y, 
          $diff->m, 
          $diff->d, 
          $diff->h,
          $diff->i,
          $diff->s
        );

        // print_r($fullDate); 
        if($fullDate[0] > 0){
          $date = $fullDate[0]. " Years";
        }
        else if($fullDate[1] > 0){
          $date = $fullDate[1]. " Months";
        }
        else if($fullDate[2] > 0){
          $date = $fullDate[2]. " Days";
        }
        else if($fullDate[3] > 0){
          $date = $fullDate[3]. " Hours";
        }
        else if($fullDate[4] > 0){
          $date = $fullDate[4]. " Minutes";
        }
        else if($fullDate[5] > 0){
          $date = $fullDate[5]. " Seconds";
        }
       
        return $date;
       
    }

    
?>

