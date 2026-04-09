<?php

	require_once( '../Controllers/product_controller.php' );
	// $token=$_POST["token"];
  	$pdt_cntrl = new product_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($pdt_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;


  	if($token == "insert"){
  		$category=$_POST["category"];
  		$supplier=$_POST["supplier"];
  		$brand=$_POST["brand"];
  		$modelno=$_POST["modelno"];
  		$purchasedate=$_POST["purchasedate"];
  		$warrenty=$_POST["warrenty"];
  		$qty=$_POST["qty"];
  		$uprice=$_POST["uprice"];
  		$tprice=$_POST["tprice"];
  		$pdtremarks=$_POST["pdtremarks"];
  		$purremarks=$_POST["purremarks"];
  		$spec=$_POST["spec"];
  		$pdt_sl=$_POST["pdt_sl"];
      $user=$_POST["user"];
      $userid=$_POST["userid"];

		  $category = mysqli_real_escape_string($pdt_cntrl->db->connect() , $category);
		  $supplier = mysqli_real_escape_string($pdt_cntrl->db->connect() , $supplier);
	  	$brand = mysqli_real_escape_string($pdt_cntrl->db->connect() , $brand);
	  	$modelno = mysqli_real_escape_string($pdt_cntrl->db->connect() , $modelno);
	  	$purchasedate = mysqli_real_escape_string($pdt_cntrl->db->connect() , $purchasedate);
	  	$warrenty = mysqli_real_escape_string($pdt_cntrl->db->connect() , $warrenty);
	  	$qty = mysqli_real_escape_string($pdt_cntrl->db->connect() , $qty);
	  	$uprice = mysqli_real_escape_string($pdt_cntrl->db->connect() , $uprice);
	  	$tprice = mysqli_real_escape_string($pdt_cntrl->db->connect() , $tprice);
	  	$pdtremarks = mysqli_real_escape_string($pdt_cntrl->db->connect() , $pdtremarks);
	  	$purremarks = mysqli_real_escape_string($pdt_cntrl->db->connect() , $purremarks);
	  	$spec = mysqli_real_escape_string($pdt_cntrl->db->connect() , $spec);
	  	$pdt_sl = mysqli_real_escape_string($pdt_cntrl->db->connect() , $pdt_sl);
      $user = mysqli_real_escape_string($pdt_cntrl->db->connect() , $user);
      $userid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $userid);

	  	// decode json

      $pdt_sl = str_replace('\\', '', $pdt_sl);

	  	$specjson = json_decode($spec);
	  	$pdt_sljson = json_decode($pdt_sl, true);

	  	// $purchasedate = '2017-09-28 06:10:03';
		  $tz = 'Asia/Dhaka';
	    $timestamp = time();
	    $dt = new DateTime($purchasedate, new DateTimeZone($tz)); //first argument "must" be a strin

	    if($warrenty=="6m"){
        	$dt->modify('+6 months');
	    }
        else if($warrenty=="1y"){
        	$dt->modify('+1 years');
        }
        else if($warrenty=="1.6y"){
        	$dt->modify('+1 years');
        	$dt->modify('+6 months');
        }
        else if($warrenty=="2y"){
        	$dt->modify('+2 years');
        }
        else if($warrenty=="3y"){
        	$dt->modify('+3 years');
        }
        else if($warrenty=="0"){
        	$dt->modify('+0 days');
        }
        else{
        	$dt->modify('+0 days');
        }

        $warrenty = $dt->format("Y-m-d H:i:s") . PHP_EOL;
		// echo ($pdt_sljson);

  		// for($i = 0; $i < count($pdt_sljson); $i++){
  		    // if($pdt_cntrl->insertPdt($pdt_sl[$i]['slno'], $category, $supplier, $brand, $modelno, $purchasedate, $warrenty, $qty, $uprice, $tprice, $pdtremarks, $purremarks, $spec, $user, $userid)){
        //    echo "true";
        //   }else{
        //     echo "false";
        //   }
      //   echo $pdt_sljson.[$i]['slno']."<br>";
        
      // }
      $chek = "false";
      foreach($pdt_sljson as $a){
          foreach($a as $key => $value){
              // echo $key . " : " . $value . "<br />";
              if($value == ""){
                  if($pdt_cntrl->insertPdt("", $category, $supplier, $brand, $modelno, $purchasedate, $warrenty, $qty, $uprice, $tprice, $pdtremarks, $purremarks, $spec, $user, $userid)){
                    $chek = "true";
                }else{
                   $chek = "false";
                }
              }else{
                if($pdt_cntrl->insertPdt($value, $category, $supplier, $brand, $modelno, $purchasedate, $warrenty, $qty, $uprice, $tprice, $pdtremarks, $purremarks, $spec, $user, $userid)){
                  $chek = "true";
                }else{
                   $chek = "false";
                }
              }
          }
      }
      echo $chek;
		}
  	

  	if($token == "update"){

      $pdtid=$_POST["pdtid"];
      $category=$_POST["category"];
      $supplier=$_POST["supplier"];
      $brand=$_POST["brand"];
      $modelno=$_POST["modelno"];
      $purchasedate=$_POST["purchasedate"];
      $warrenty=$_POST["warrenty"];
      $qty=$_POST["qty"];
      $uprice=$_POST["uprice"];
      $tprice=$_POST["tprice"];
      $pdtremarks=$_POST["pdtremarks"];
      $purremarks=$_POST["purremarks"];
      $spec=$_POST["spec"];
      $pdt_sl=$_POST["pdt_sl"];
      $user=$_POST["user"];
      $userid=$_POST["userid"];
      $pdtstatus=$_POST["pdtstatus"];

      $pdtid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $pdtid);
      $category = mysqli_real_escape_string($pdt_cntrl->db->connect() , $category);
      $supplier = mysqli_real_escape_string($pdt_cntrl->db->connect() , $supplier);
      $brand = mysqli_real_escape_string($pdt_cntrl->db->connect() , $brand);
      $modelno = mysqli_real_escape_string($pdt_cntrl->db->connect() , $modelno);
      $purchasedate = mysqli_real_escape_string($pdt_cntrl->db->connect() , $purchasedate);
      $warrenty = mysqli_real_escape_string($pdt_cntrl->db->connect() , $warrenty);
      $qty = mysqli_real_escape_string($pdt_cntrl->db->connect() , $qty);
      $uprice = mysqli_real_escape_string($pdt_cntrl->db->connect() , $uprice);
      $tprice = mysqli_real_escape_string($pdt_cntrl->db->connect() , $tprice);
      $pdtremarks = mysqli_real_escape_string($pdt_cntrl->db->connect() , $pdtremarks);
      $purremarks = mysqli_real_escape_string($pdt_cntrl->db->connect() , $purremarks);
      $spec = mysqli_real_escape_string($pdt_cntrl->db->connect() , $spec);
      $pdt_sl = mysqli_real_escape_string($pdt_cntrl->db->connect() , $pdt_sl);
      $user = mysqli_real_escape_string($pdt_cntrl->db->connect() , $user);
      $userid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $userid);
      $pdtstatus = mysqli_real_escape_string($pdt_cntrl->db->connect() , $pdtstatus);

      // decode json

      $pdt_sl = str_replace('\\', '', $pdt_sl);

      $specjson = json_decode($spec);
      $pdt_sljson = json_decode($pdt_sl, true);

      // $purchasedate = '2017-09-28 06:10:03';
      $tz = 'Asia/Dhaka';
      $timestamp = time();
      $dt = new DateTime($purchasedate, new DateTimeZone($tz)); //first argument "must" be a strin

      if($warrenty=="6m"){
          $dt->modify('+6 months');
      }
        else if($warrenty=="1y"){
          $dt->modify('+1 years');
        }
        else if($warrenty=="1.6y"){
          $dt->modify('+1 years');
          $dt->modify('+6 months');
        }
        else if($warrenty=="2y"){
          $dt->modify('+2 years');
        }
        else if($warrenty=="3y"){
          $dt->modify('+3 years');
        }
        else if($warrenty=="0"){
          $dt->modify('+0 days');
        }
        else{
          $dt->modify('+0 days');
        }

        $warrenty = $dt->format("Y-m-d H:i:s") . PHP_EOL;
    // echo ($pdt_sljson);

      // for($i = 0; $i < count($pdt_sljson); $i++){
          // if($pdt_cntrl->insertPdt($pdt_sl[$i]['slno'], $category, $supplier, $brand, $modelno, $purchasedate, $warrenty, $qty, $uprice, $tprice, $pdtremarks, $purremarks, $spec, $user, $userid)){
        //    echo "true";
        //   }else{
        //     echo "false";
        //   }
      //   echo $pdt_sljson.[$i]['slno']."<br>";
        
      // }
      $chek = "false";
      foreach($pdt_sljson as $a){
          foreach($a as $key => $value){
              // echo $key . " : " . $value . "<br />";
              if($value == ""){
                  if($pdt_cntrl->updatepdt($pdtid,"", $category, $supplier, $brand, $modelno, $purchasedate, $warrenty, $qty, $uprice, $tprice, $pdtremarks, $purremarks, $spec, $user, $userid, $pdtstatus)){
                    $chek = "true";
                }else{
                   $chek = "false";
                }
              }else{
                if($pdt_cntrl->updatepdt($pdtid, $value, $category, $supplier, $brand, $modelno, $purchasedate, $warrenty, $qty, $uprice, $tprice, $pdtremarks, $purremarks, $spec, $user, $userid, $pdtstatus)){
                  $chek = "true";
                }else{
                   $chek = "false";
                }
              }
          }
      }
      echo $chek;
    }

  	elseif ($token == "delete") {
  		$pdtid=$_POST["pdtid"];
	  	$pdtid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $pdtid);

  		$delete_data = $pdt_cntrl->deletedata($pdtid);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}
  	elseif($token == "123")
  	{
  		echo $admin_data = $pdt_cntrl->abc();
  	}

  elseif($token == "showpdtid"){
      $data = $_POST["data"];

      $data = mysqli_real_escape_string($pdt_cntrl->db->connect() , $data);

      $pdt_ids = $pdt_cntrl->allpdtid($data);
     
      $ids = array();
      if($pdt_ids != false){
        if(mysqli_num_rows($pdt_ids)>0)
        {
          while($fetch_pdtid = mysqli_fetch_array($pdt_ids,MYSQLI_ASSOC)){
            $ids[] = $fetch_pdtid['id'];

          
          }
        }
      }
       echo json_encode($ids);
    }
    elseif($token == "indpdt"){
      $id = $_POST["id"];

      $id = mysqli_real_escape_string($pdt_cntrl->db->connect() , $id);

      $pdtinfo = $pdt_cntrl->indpdtinfo($id);
     
      $info = "";
      if($pdtinfo != false){
        if(mysqli_num_rows($pdtinfo)>0)
        {
//           `id`,`serialno`,`cat_id`,`brand`,`modelno`,`spec`,`warranty`,`inv_p_pdt_info`.
// `remarks` AS pdt_rem,`recived_date`,`inv_p_stock`.`qty`,`pur_id`,`purchase_date`,
// `sup_id`,`unit_price`,`t_ammount`,`inv_p_pdt_purchase`.`remarks`  AS pur_rem

          

          // echo $d4."<br>";
          if($fetch_pdtinfo = mysqli_fetch_array($pdtinfo,MYSQLI_ASSOC)){
            $d1 = new DateTime(trim($fetch_pdtinfo['warranty']));
            $d2 = new DateTime(trim($fetch_pdtinfo['recived_date']));
            $d3 = $d1->diff($d2);
            $d4 = ($d3->y*12)+$d3->m;
            if($d4 > 5 && $d4 < 12){
              $d = "6m";
            }else if($d4 > 11 && $d4 < 18){
              $d = "1y";
            }else if($d4 > 17 && $d4 < 24){
              $d = "1.6y";
            }else if($d4 > 23 && $d4 < 36){
              $d = "2y";
            }else if($d4 > 35){
              $d = "3y";
            }
            else{
              $d = "0";
            }
            $info = $fetch_pdtinfo['id'].";".$fetch_pdtinfo['serialno'].";".$fetch_pdtinfo['cat_id'].";".$fetch_pdtinfo['brand'].";".$fetch_pdtinfo['modelno'].";".$fetch_pdtinfo['spec'].";".$fetch_pdtinfo['warranty'].";".$fetch_pdtinfo['pdt_rem'].";".$fetch_pdtinfo['recived_date'].";".$fetch_pdtinfo['qty'].";".$fetch_pdtinfo['pur_id'].";".$fetch_pdtinfo['purchase_date'].";".$fetch_pdtinfo['sup_id'].";".$fetch_pdtinfo['unit_price'].";".$fetch_pdtinfo['t_ammount'].";".$fetch_pdtinfo['pur_rem'].";".$d.
              ";".$fetch_pdtinfo['brandName'].";".$fetch_pdtinfo['modelname'].";".$fetch_pdtinfo['pdtstatus'];

          }
        }
      }
       echo $info;
    }

  	elseif ($token == "afInsview") {
  		$cat_id=$_POST["cat_id"];
      $sl=$_POST["sl"];

  		$data = $pdt_cntrl->afterins($cat_id, $sl);
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$tds = "";
  		if($data != false){
  			if(mysqli_num_rows($data)>0)
  			{
          $c = 0;
  				while($fetch_data = mysqli_fetch_array($data,MYSQLI_ASSOC)){
            $c ++;
              $tds = '<tr id="rowCount'.$c.'">';
              $tds.= "<td bgcolor='#FADA75'><b>";
              $tds.= $fetch_data['id'];
              $tds.= '</b></td>';
              $tds.= '<td id="slno">';
              $tds.= $fetch_data['serialno'];
              $tds.= '</td>';
              $tds.= '<td id="category">';
              $tds.= $fetch_data['cat_name'];
              $tds.= '</td>';
              $tds.= '<td>';
              $tds.= $fetch_data['modelno'];
              $tds.= '</td>';
              $tds.= '<td><a href="javascript:void(0);"><i class="material-icons">delete_forever</i></a></td>';

              $tds .= '</tr>';
  				}
  			}
  		}
		
		
		echo $tds;
  	}
  	elseif($token == "showloc"){

  		$loc_data = $pdt_cntrl->allLocation();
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
  	elseif($token == "showCategory"){

  		$cat_data = $pdt_cntrl->allCategory();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$option = "";
  		if($cat_data != false){
  			if(mysqli_num_rows($cat_data)>0)
			{
				$option .= "<option value='null'>Select Category</option>";
				while($fetch_cat = mysqli_fetch_array($cat_data,MYSQLI_ASSOC)){
					$option .= "<option value='";
					$option .= $fetch_cat['cat_id'];
					$option .= "'>";
					$option .= $fetch_cat['cat_name'];
					$option .= "</option>";
				
				}
			}
  		}
  		echo $option;
  	}

    elseif($token == "showModel"){
      $catid=$_POST["catid"];
      $brandid=$_POST["brandid"];

      $catid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $catid);
      $brandid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $brandid);

      $model_data = $pdt_cntrl->allModel($brandid,$catid);
      $option = "";
      if($model_data != false){
        if(mysqli_num_rows($model_data)>0)
        {
          $option .= "<option value='null'>Select Model</option>";
          while($fetch_model = mysqli_fetch_array($model_data,MYSQLI_ASSOC)){
            $option .= "<option value='";
            $option .= $fetch_model['model'];
            $option .= "'>";
            $option .= $fetch_model['model'];
            $option .= "</option>";
          
          }
        }
        else{
          $option .= "<option value='null'>Select Model</option>";
        }
      }else{
        $option .= "<option value='null'>Select Model</option>";
      }
      echo $option;
    }

  	elseif($token == "showSupp"){

  		$sup_data = $pdt_cntrl->allSupplier();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$option = "";
  		if($sup_data != false){
  			if(mysqli_num_rows($sup_data)>0)
			{
				$option .= "<option value='null'>Select Supplier</option>";
				while($fetch_sup = mysqli_fetch_array($sup_data,MYSQLI_ASSOC)){
					$option .= "<option value='";
					$option .= $fetch_sup['id'];
					$option .= "'>";
					$option .= $fetch_sup['name'];
					$option .= "</option>";
				
				}
			}
  		}
  		echo $option;
  	}
  	elseif($token == "showBrand"){

  		$brand_data = $pdt_cntrl->allBrand();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$option = "";
  		if($brand_data != false){
  			if(mysqli_num_rows($brand_data)>0)
			{
				$option .= "<option value='null'>Select Brand</option>";
				while($fetch_brand = mysqli_fetch_array($brand_data,MYSQLI_ASSOC)){
					$option .= "<option value='";
					$option .= $fetch_brand['id'];
					$option .= "'>";
					$option .= $fetch_brand['brand'];
					$option .= "</option>";
				
				}
			}
  		}
  		echo $option;
  	}
  	elseif($token == "serialCheck"){
		  $cat_id=$_POST["cat_id"];
  		$chksl = $pdt_cntrl->serialCheck($cat_id);

  		if($chksl != false){
  			if(mysqli_num_rows($chksl)>0)
			{
				$isSerial = mysqli_fetch_array($chksl,MYSQLI_ASSOC);
				if($isSerial['catserial'] == "1"){
					echo "true";
				}else{
		  			echo "false";
		  		}
			}
  		}
  	}
	elseif ($token == "catspec") {
  		$cat_id=$_POST["cat_id"];

  		$cat_spec_data = $pdt_cntrl->categorySpec($cat_id);
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($cat_spec_data != false){
  			if(mysqli_num_rows($cat_spec_data)>0)
  			{
  				while($fetch_spec = mysqli_fetch_array($cat_spec_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td id='item'><b>";
  				$table .= $fetch_spec['cat_item'];
  				$table .= "</b></td>";

  				$value = explode(',', $fetch_spec['cat_item_value'] );
				  $table .= "<td>";
				  $table .= "<select name='itvalue' id='itvalue' style='height:30px; width: 200px; font-size: 16px; '>";
  				for($i = 0; $i < count($value); $i++){
  					if($value[$i]!=""){
  						$table .= "<option value='";
  						$table .= $value[$i];
  						$table .= "'>";
  						$table .= $value[$i];
  						$table .= "</option>";
  					}
	  					
					
  				}
  				$table .= "</select>";
				$table .= "</td></tr>";

  		
  	// onclick="return onEdit(this)";
  				}
  			}
  		}
		
		// $table .= "</tbody></table>";

		// $script = "<script> $(document).ready( function () {
  //       					$('#bootstrap-table').bdt({
		// 			            showEntriesPerPageField: 1,
		// 						showSearchForm: 1,
		// 			        	});
		// 			    	});</script>";
		echo $table;
  	}

    elseif ($token == "check") {
      $cat_id=$_POST["cat_id"];
      $sl=$_POST["sl"];
      // echo $sl;
      $chk = $pdt_cntrl->isExistSl($cat_id,$sl);

      if($chk != false){
        if(mysqli_num_rows($chk)>0)
            echo "true";
        else
            echo "false";
        }
    }
    elseif ($token == "pdtlabel") {
      $startCode=$_POST["startCode"];
      $endCode=$_POST["endCode"];

      $startCode = mysqli_real_escape_string($pdt_cntrl->db->connect() , $startCode);
      $endCode = mysqli_real_escape_string($pdt_cntrl->db->connect() , $endCode);

      $data = $pdt_cntrl->getPdtLabel($startCode, $endCode);
   
      $tds = "";
      if($data != false){
        if(mysqli_num_rows($data)>0)
        {
          $c = 0;
          while($fetch_data = mysqli_fetch_array($data,MYSQLI_ASSOC)){

              $staffarray = json_decode($fetch_data['spec'], true);
              $spec = " ";
              // print_r($staffarray);
              foreach ($staffarray as $key => $value) {

                  if(strpos($value['item'], 'Email') !== false){

                  }else if(strpos($value['item'], 'Office') !== false){

                  }else if(strpos($value['item'], 'Operating System') !== false){

                  }else if(strpos($value['item'], 'OS') !== false){

                  }else if(strpos($value['item'], 'DVD') !== false){

                  }else{
                    $spec.=$value['item'].':'.$value['value']." ";
                  }
                  
                  

              }
              // if($staffarray['StaffResult'] != "[]"){
              //   $stfinf = json_decode($staffarray['StaffResult'], true);
              // if($stfinf[0]['ID'] != ""){

              //   // print_r ($stfinf);
              //   $sta = "0";
              //   $id = $stfinf[0]['ID'];
              //   $name = $stfinf[0]['NAME'];
              //   $contactno = $stfinf[0]['CONTACTNO'];
              //   $email = $stfinf[0]['EMAIL'];
              //   $company = $stfinf[0]['COMPANY'];
              //   $group = $stfinf[0]['GROUPNAME'];
              //   $dept = $stfinf[0]['DEPARTMENT'];
              //   $locname = $stfinf[0]['LOCATIONNAME'];
              //   $desg = $stfinf[0]['DESIGNATION'];
              //   $status = $stfinf[0]['STATUS'];

              //   if($status == "Active")
              //   {
              //     $sta = "1";
              //   }
              //   if($contactno == ""){
              //     $contactno = "000";
              $c ++;
              $tds.= '<tr>';
              $tds.= "<td>";
              $tds.= $fetch_data['info'].$spec." ".$fetch_data['serialno'];
              $tds.= '</td>';
              $tds.= '<td><b>';
              $tds.= $fetch_data['id'];
              $tds.= '</b></td>';
              // $tds.= '<td id="category">';
              // $tds.= $fetch_data['cat_name'];
              // $tds.= '</td>';
              $tds.= '<td>';
              $tds.= $fetch_data['serialno'];
              $tds.= '</td>';
            

              $tds .= '</tr>';
          }
        }
      }
    
    
    echo $tds;
    }
    elseif($token == "ChangeStatus"){
      $pdtcode=$_POST["pdtcode"];
      $status=$_POST["status"];
      // echo $sl;
      $chk = $pdt_cntrl->setPdtStatus($pdtcode, $status);

      if($chk != false)
          echo "true";
      else
          echo "false";
      
    }
  	else{
  		return false;
  	}
?>

