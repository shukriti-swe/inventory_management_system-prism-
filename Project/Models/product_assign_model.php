<?php

  require_once( '../Controllers/product_assign_controller.php' );
  require_once( '../Controllers/extpdt_controller.php' );
  // $token=$_POST["token"];
    $assign_cntrl = new assign_controller();
    $extpdt_cntrl = new extproduct_controller();
    if(isset($_REQUEST["token"]))
      $token = mysqli_real_escape_string($assign_cntrl->db->connect() , $_REQUEST["token"]);
    // echo $token;

    if($token == "insert"){
      $alloc_to = $_POST["alloc_to"];
      $staffid = $_POST["staffid"];
      $deptid = $_POST["deptid"];
      $dept = $_POST["dept"];
      $companyid = $_POST["companyid"];
      $company = $_POST["company"];
      $buildingid = $_POST["buildingid"];
      $building = $_POST["building"];
      $locationid = $_POST["locationid"];
      $location = $_POST["location"];
      // $pdt_code = $_POST["pdt_code"];
      // $qty = $_POST["qty"];
      $pdt_code_qty = $_POST["pdt_code_qty"];
      $remarks = $_POST["remarks"];
      $allocated_by = $_POST["allocated_by"];
      $allocated_by_id = $_POST["allocated_by_id"];
    
      $alloc_to = mysqli_real_escape_string($assign_cntrl->db->connect() ,$alloc_to);
      $staffid = mysqli_real_escape_string($assign_cntrl->db->connect() ,$staffid);
      $deptid = mysqli_real_escape_string($assign_cntrl->db->connect() ,$deptid);
      $dept = mysqli_real_escape_string($assign_cntrl->db->connect() ,$dept);
      $companyid = mysqli_real_escape_string($assign_cntrl->db->connect() ,$companyid);
      $company = mysqli_real_escape_string($assign_cntrl->db->connect() ,$company);
      $buildingid= mysqli_real_escape_string($assign_cntrl->db->connect() ,$buildingid);
      $building= mysqli_real_escape_string($assign_cntrl->db->connect() ,$building);
      $locationid= mysqli_real_escape_string($assign_cntrl->db->connect() ,$locationid);
      $location= mysqli_real_escape_string($assign_cntrl->db->connect() ,$location);
      $pdt_code_qty= mysqli_real_escape_string($assign_cntrl->db->connect() ,$pdt_code_qty);
      // $pdt_code= mysqli_real_escape_string($assign_cntrl->db->connect() ,$pdt_code);
      // $qty= mysqli_real_escape_string($assign_cntrl->db->connect() ,$qty);
      $remarks= mysqli_real_escape_string($assign_cntrl->db->connect() ,$remarks);
      $allocated_by= mysqli_real_escape_string($assign_cntrl->db->connect() ,$allocated_by);
      $allocated_by_id= mysqli_real_escape_string($assign_cntrl->db->connect() ,$allocated_by_id);

      $pdt_code_qty = str_replace('\\', '', $pdt_code_qty);
      $pdt_code_qtyjson = json_decode($pdt_code_qty, true);

      // echo "asd".$pdt_code_qty;
      $chek = "false";
      foreach($pdt_code_qtyjson as $code_qty){
            $pdtcode = $code_qty["pdtcode"];
            // echo " ";
            $qty = $code_qty["qty"];
            if($assign_cntrl->assignPDT($alloc_to, $staffid, $deptid, $dept, $companyid, $company, $buildingid, $building, $locationid, $location, $pdtcode, $qty, $remarks, $allocated_by, $allocated_by_id)){
              
              $chek = "true";
            }else{
              $chek = "false";
            }

          // foreach($code_qty as $key => $value){
          //   echo $key . " : " . $value . "<br />";
          //   // echo $pdtcode = $key[$value];
          //   // echo $qty = $key[$value];
          // }
      }
      echo $chek;
     
    }
   elseif ($token == "check") {
      $assign_cntrl->check();
   }

    elseif($token == "getinfo"){
      $pdt_code=$_POST["pdt_code"];
      $get = $assign_cntrl->getAssignedInfo($pdt_code);
      if($get != false){
        if(mysqli_num_rows($get)>0){

          $fetch = mysqli_fetch_array($get,MYSQLI_ASSOC);
          // echo $fetch_country['id'].$fetch_country['country'];
          echo $fetch['staff_id'];

        }
      }
      
    } 
    elseif ($token == "update") {
      $id = $_POST["id"];
      $alloc_to = $_POST["alloc_to"];
      $staffid = $_POST["staffid"];
      $deptid = $_POST["deptid"];
      $dept = $_POST["dept"];
      $companyid = $_POST["companyid"];
      $company = $_POST["company"];
      $buildingid = $_POST["buildingid"];
      $building = $_POST["building"];
      $locationid = $_POST["locationid"];
      $location = $_POST["location"];
      $pdt_code = $_POST["pdt_code"];
      $qty = $_POST["qty"];
      $remarks = $_POST["remarks"];
      $allocated_by = $_POST["allocated_by"];
      $allocated_by_id = $_POST["allocated_by_id"];
      
      $id = mysqli_real_escape_string($assign_cntrl->db->connect() ,$id);
      $alloc_to = mysqli_real_escape_string($assign_cntrl->db->connect() ,$alloc_to);
      $staffid = mysqli_real_escape_string($assign_cntrl->db->connect() ,$staffid);
      $deptid = mysqli_real_escape_string($assign_cntrl->db->connect() ,$deptid);
      $dept = mysqli_real_escape_string($assign_cntrl->db->connect() ,$dept);
      $companyid = mysqli_real_escape_string($assign_cntrl->db->connect() ,$companyid);
      $company = mysqli_real_escape_string($assign_cntrl->db->connect() ,$company);
      $buildingid = mysqli_real_escape_string($assign_cntrl->db->connect() ,$buildingid);
      $building = mysqli_real_escape_string($assign_cntrl->db->connect() ,$building);
      $locationid = mysqli_real_escape_string($assign_cntrl->db->connect() ,$locationid);
      $location = mysqli_real_escape_string($assign_cntrl->db->connect() ,$location);
      $pdt_code = mysqli_real_escape_string($assign_cntrl->db->connect() ,$pdt_code);
      $qty = mysqli_real_escape_string($assign_cntrl->db->connect() ,$qty);
      $remarks = mysqli_real_escape_string($assign_cntrl->db->connect() ,$remarks);
      $allocated_by = mysqli_real_escape_string($assign_cntrl->db->connect() ,$allocated_by);
      $allocated_by_id = mysqli_real_escape_string($assign_cntrl->db->connect() ,$allocated_by_id);

      $assign_data = $assign_cntrl->restoreAssign($id,$pdt_code);

      if($assign_data){

        if($assign_cntrl->assignPDT($alloc_to, $staffid, $deptid, $dept, $companyid, $company, $buildingid, $building, $locationid, $location, $pdt_code, $qty, $remarks, $allocated_by, $allocated_by_id)){

          echo "true";
        }
        else{
          echo "false";
        }

      }
      else{
        echo "false";
      }
    

    if($assign_cntrl->isExisted($uname)){
        if($assign_cntrl->updateAdmin($adm_id, $uname, $name, $contact1, $contact2, $email, $type, $location, $department, $status, $user, $userid)){
          echo "true";
        }else{
          echo "false";
        }
      }else{
        echo "exits";
      }
    }

    elseif ($token == "delete") {
        $id=$_POST["id"];
        $pdtid=$_POST["pdtid"];
        $assign_data = $assign_cntrl->restoreAssign($id,$pdtid);
        if($assign_data){
          echo "true";
        }
        else{
          echo "false";
        }
    }

    elseif ($token == "view") {
      $adminid = $_REQUEST["adminid"];
      $from = $_REQUEST["from"];
      $limit = 15;
      if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
      $start_from = ($page-1) * $limit;  

      $adminid = mysqli_real_escape_string($assign_cntrl->db->connect() ,$adminid);

      $assign_data = $assign_cntrl->assignInfo($adminid, $start_from,$limit);
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $table = "";
      if($assign_data != false){
        if(mysqli_num_rows($assign_data)>0)
        {
          while($fetch_assigndata = mysqli_fetch_array($assign_data,MYSQLI_ASSOC)){
          $table .= "<tr style='text-align: center;'>";
          $table .= "<td>";
          $table .= $fetch_assigndata['id'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['staff_id'];
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_assigndata['fullname'];
          $table .= "</b></td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['location']."<br>#<b>".$fetch_assigndata['locid']."</b>";
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['building']."<br>#<b>".$fetch_assigndata['buildid']."</b>";
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_assigndata['pdt_code']."</b><br>#".$fetch_assigndata['cat_name'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['serialno'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['qty'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['alloation_date'];
          $table .= "</td>";
          $table .= "<td>";
          if($fetch_assigndata['status'] == "Damage" || $fetch_assigndata['status'] == 'Lost'){
            $table .= $fetch_assigndata['remarks']."<br><b style='color: red'>#".$fetch_assigndata['status'];          
          }else if($fetch_assigndata['status'] == "Repair"){
            $table .= $fetch_assigndata['remarks']."<br><b style='color: #FEF3CE'>#".$fetch_assigndata['status'];
          }else{
            $table .= $fetch_assigndata['remarks']."<br><b>#".$fetch_assigndata['status'];     
          }
          
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_assigndata['allocated_by_id']."</b><br>".$fetch_assigndata['allocated_by'];
          $table .= "</td>";
          if($from != "entry"){
              $table .= "<td  style='text-align: right;'>";
              $table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
                  <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
          }
         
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
      $from = $_REQUEST["from"];

      $adminid = mysqli_real_escape_string($assign_cntrl->db->connect() ,$adminid);
      $srcvalue = mysqli_real_escape_string($assign_cntrl->db->connect() ,$srcvalue);

      $assign_data = $assign_cntrl->srchAssigndata($adminid, $srcvalue);
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $table = "";
      if($assign_data != false){
        if(mysqli_num_rows($assign_data)>0)
        {
          while($fetch_assigndata = mysqli_fetch_array($assign_data,MYSQLI_ASSOC)){
          $table .= "<tr style='text-align: center;'>";
          $table .= "<td>";
          $table .= $fetch_assigndata['id'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['staff_id'];
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_assigndata['fullname'];
          $table .= "</b></td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['location']."<br>#<b>".$fetch_assigndata['locid']."</b>";
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['building']."<br>#<b>".$fetch_assigndata['buildid']."</b>";
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_assigndata['pdt_code']."</b><br>#".$fetch_assigndata['cat_name'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['serialno'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['qty'];
          $table .= "</td>";
          $table .= "<td>";
          $table .= $fetch_assigndata['alloation_date'];
          $table .= "</td>";
          $table .= "<td>";
          if($fetch_assigndata['status'] == "Damage" || $fetch_assigndata['status'] == 'Lost'){
            $table .= $fetch_assigndata['remarks']."<br><b style='color: red'>#".$fetch_assigndata['status'];          
          }else if($fetch_assigndata['status'] == "Repair"){
            $table .= $fetch_assigndata['remarks']."<br><b style='color: #FEF3CE'>#".$fetch_assigndata['status'];
          }else{
            $table .= $fetch_assigndata['remarks']."<br><b>#".$fetch_assigndata['status'];     
          }
          $table .= "</td>";
          $table .= "<td><b>";
          $table .= $fetch_assigndata['allocated_by_id']."</b><br>".$fetch_assigndata['allocated_by'];
          $table .= "</td>";
          if($from != "entry"){
              $table .= "<td  style='text-align: right;'>";
              $table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
                  <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
          }
         
          // <td  style='text-align: right;'>";
          // $table .= "<button type='button' class='edit' title='Edit'  style='margin-left:5px; width: 35px; height: 25px;' ><i class='material-icons' style='color:#000; font-size: 20px'>mode_edit</i></button>
          //         <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='material-icons' style='color:red; font-size: 20px'>delete_forever</i></button></td></tr>";
    // onclick="return onEdit(this)";
          }
        }
      }

    echo $table;
    }
    
    elseif($token == "showloc"){

      $loc_data = $assign_cntrl->allLocation();
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $option = "";
      if($loc_data != false){
        if(mysqli_num_rows($loc_data)>0)
      {
        $option .= "<option value='null'>Select Location</option>";
        while($fetch_loc = mysqli_fetch_array($loc_data,MYSQLI_ASSOC)){
          $option .= "<option value='";
          $option .= $fetch_loc['id'];
          $option .= "'>";
          $option .= $fetch_loc['location'];
          $option .= "</option>";
        
        }
      }
      }
      echo $option;
    }
    elseif($token == "showdept"){

      $dept_data = $assign_cntrl->allDept();
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $option = "";
      if($dept_data != false){
        if(mysqli_num_rows($dept_data)>0)
        {
          $option .= "<option value='null'>Select Department</option>";
          while($fetch_dept = mysqli_fetch_array($dept_data,MYSQLI_ASSOC)){
            $option .= "<option value='";
            $option .= $fetch_dept['id'];
            $option .= "'>";
            $option .= $fetch_dept['dept'];
            $option .= "</option>";
          
          }
        }
      }
      echo $option;
    }
    elseif($token == "showcompany"){

      $com_data = $assign_cntrl->allCompany();
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $option = "";
      if($com_data != false){
        if(mysqli_num_rows($com_data)>0)
        {
          $option .= "<option value='null'>Select Company</option>";
          while($fetch_com = mysqli_fetch_array($com_data,MYSQLI_ASSOC)){
            $option .= "<option value='";
            $option .= $fetch_com['id'];
            $option .= "'>";
            $option .= $fetch_com['company'];
            $option .= "</option>";
          
          }
        }
      }
      echo $option;
    }
    elseif($token == "showbuild"){

      $build_data = $assign_cntrl->allBuilding();
      // $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
      $option = "";
      if($build_data != false){
        if(mysqli_num_rows($build_data)>0)
        {
          $option .= "<option value='null'>Select Building</option>";
          while($fetch_build = mysqli_fetch_array($build_data,MYSQLI_ASSOC)){
            $option .= "<option value='";
            $option .= $fetch_build['id'];
            $option .= "'>";
            $option .= $fetch_build['building'];
            $option .= "</option>";
          
          }
        }
      }
      echo $option;
    }
    elseif($token == "showbuildloc"){
      $id = $_POST["id"];

      $id = mysqli_real_escape_string($assign_cntrl->db->connect() , $id);

      $buildloc_data = $assign_cntrl->buildinglocation($id);
      $option = "";
      if($buildloc_data != false){
        $option .= "<option value='null'>Select Building</option>";
        if(mysqli_num_rows($buildloc_data)>0)
        {
          while($fetch_buildloc = mysqli_fetch_array($buildloc_data,MYSQLI_ASSOC)){
            $option .= "<option value='";
            $option .= $fetch_buildloc['id'];
            $option .= "'>";
            $option .= $fetch_buildloc['building'];
            $option .= "</option>";
          
          }
        }
      }
      echo $option;
    }
  
    elseif($token == "showstfid"){
      $data = $_POST["data"];

      $data = mysqli_real_escape_string($assign_cntrl->db->connect() , $data);

      $stff_ids = $assign_cntrl->allStaff($data);
     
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
    elseif($token == "staffhr"){
      $id = $_POST["id"];

      $id = mysqli_real_escape_string($assign_cntrl->db->connect() , $id);

      $staffinfo = $assign_cntrl->staffhrm($id);
     
      $nameloc = "";
      if($staffinfo != false){
        if(mysqli_num_rows($staffinfo)>0)
        {

          if($fetch_staffinfo = mysqli_fetch_array($staffinfo,MYSQLI_ASSOC)){
            $nameloc = $fetch_staffinfo['fullname'].";".$fetch_staffinfo['contact1'].";".$fetch_staffinfo['company'].";".$fetch_staffinfo['dept'].";".$fetch_staffinfo['building'].";".$fetch_staffinfo['location'].";".$fetch_staffinfo['email'].";";

          }
        }
      }
       echo $nameloc;
    }
    elseif($token == "indstaff"){
      $id = $_POST["id"];

      $id = mysqli_real_escape_string($assign_cntrl->db->connect() , $id);

      $staffinfo = $assign_cntrl->indstaff($id);
     
      $nameloc = "";
      if($staffinfo != false){
        if(mysqli_num_rows($staffinfo)>0)
        {

          if($fetch_staffinfo = mysqli_fetch_array($staffinfo,MYSQLI_ASSOC)){
            $nameloc = $fetch_staffinfo['fullname'].";".$fetch_staffinfo['contact1'].";".$fetch_staffinfo['company'].";".$fetch_staffinfo['dept'].";".$fetch_staffinfo['building'].";".$fetch_staffinfo['location'].";";

          }
        }
      }
       echo $nameloc;
    }

    elseif($token == "pdtinfo"){
      $pdtid = $_POST["id"];

      $pdtid = mysqli_real_escape_string($assign_cntrl->db->connect() , $pdtid);

      $pdtinfo = $assign_cntrl->indPdtinfo($pdtid);
     
      $pdtdata = "";
      if($pdtinfo != false){
        if(mysqli_num_rows($pdtinfo)>0)
 // t1.`id`,t1.`serialno`,t1.`modelno`,t1.`spec`,t1.`warranty`,t1.`remarks`, t2.`cat_name`, t3.`brand`, t4.`qty`
        {
          if($fetch_pdtinfo = mysqli_fetch_array($pdtinfo,MYSQLI_ASSOC)){
            $pdtdata = $fetch_pdtinfo['id'].";".$fetch_pdtinfo['serialno'].";".$fetch_pdtinfo['cat_name'].";".$fetch_pdtinfo['brand'].";".$fetch_pdtinfo['modelno'].";".$fetch_pdtinfo['warranty'].";".$fetch_pdtinfo['remarks'].";".$fetch_pdtinfo['spec'].";".$fetch_pdtinfo['qty'].";";

          }
        }
      }
      echo $pdtdata;
    }

    elseif($token == "showpdtcode"){
      $data = $_POST["data"];

      $data = mysqli_real_escape_string($assign_cntrl->db->connect() , $data);

      $pdt_codes = $assign_cntrl->allPdtCodeSl($data);
     
      $pdtcode = array();
      if($pdt_codes != false){
        if(mysqli_num_rows($pdt_codes)>0)
        {
          while($fetch_pdtcode = mysqli_fetch_array($pdt_codes,MYSQLI_ASSOC)){
            $pdtcode[] = $fetch_pdtcode['id'];
            // $pdtcode[] = $fetch_pdtcode['serialno'];
          
          }
        }
      }
       echo json_encode($pdtcode);
    }

    elseif($token == "reassignLog"){
      $staffid = $_POST["staffid"];
      $pdtcode = $_POST["pdtcode"];

      $pdtcode = mysqli_real_escape_string($assign_cntrl->db->connect() , $pdtcode);
      $staffid = mysqli_real_escape_string($assign_cntrl->db->connect() , $staffid);

      $reassignLog = $assign_cntrl->updateLog($staffid,$pdtcode);
      
      if($reassignLog)
        echo "true";
      else
        echo "false";
      
    }

    elseif($token == "reStoreLog"){
      $staffid = $_POST["staffid"];
      $pdtcode = $_POST["pdtcode"];
      // $action = $_POST["action"];

      $pdtcode = mysqli_real_escape_string($assign_cntrl->db->connect() , $pdtcode);
      $staffid = mysqli_real_escape_string($assign_cntrl->db->connect() , $staffid);
      // $action = mysqli_real_escape_string($assign_cntrl->db->connect() , $action);

      $reStoreLog = $assign_cntrl->updateLog1($staffid,$pdtcode,"Re-Store");
      
      if($reStoreLog)
        echo "true";
      else
        echo "false";
      
    }

    else{
      return false;
    }
?>

