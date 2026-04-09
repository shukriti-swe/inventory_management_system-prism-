<?php

	require_once( '../Controllers/extpdt_controller.php' );
	// $token=$_POST["token"];
  	$pdt_cntrl = new extproduct_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($pdt_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;


  	if($token == "insert"){
  		$category=$_POST["category"];
  		$brand=$_POST["brand"];
  		$modelno=$_POST["modelno"];
  		$spec=$_POST["spec"];
  		$qty=$_POST["qty"];
  		
	    $user=$_POST["user"];
	    $userid=$_POST["userid"];

		$category = mysqli_real_escape_string($pdt_cntrl->db->connect() , $category);
	  	$brand = mysqli_real_escape_string($pdt_cntrl->db->connect() , $brand);
	  	$modelno = mysqli_real_escape_string($pdt_cntrl->db->connect() , $modelno);
	  	$spec = mysqli_real_escape_string($pdt_cntrl->db->connect() , $spec);
	  	$qty = mysqli_real_escape_string($pdt_cntrl->db->connect() , $qty);
	  	
        $user = mysqli_real_escape_string($pdt_cntrl->db->connect() , $user);
        $userid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $userid);

        $checkdata = $pdt_cntrl->insertPdt($category, $brand, $modelno, $spec, $qty,  $userid);
	  
      	if($checkdata == "false"){
            echo "false";
        }else{
           echo $checkdata;
        }

	}
  	else if($token == "insExt"){
  		$category=$_POST["category"];
  		$categoryid=$_POST["categoryid"];
  		
		$category = mysqli_real_escape_string($pdt_cntrl->db->connect() , $category);
		$categoryid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $categoryid);

	  
      	if($pdt_cntrl->insextPdtCat($category, $categoryid)){
            echo "true";
        }else{
           echo "false";
        }

	}

  	else if($token == "update"){
  		$category=$_POST["category"];
  	
      	$pdtid=$_POST["pdtid"];
      	$category=$_POST["category"];
  		$brand=$_POST["brand"];
  		$modelno=$_POST["modelno"];
  		
	    $user=$_POST["user"];
	    $userid=$_POST["userid"];

  		$category = mysqli_real_escape_string($pdt_cntrl->db->connect() , $category);
		
      	$pdtid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $pdtid);
      	$category = mysqli_real_escape_string($pdt_cntrl->db->connect() , $category);
	  	$brand = mysqli_real_escape_string($pdt_cntrl->db->connect() , $brand);
	  	$modelno = mysqli_real_escape_string($pdt_cntrl->db->connect() , $modelno);
	  	
        $user = mysqli_real_escape_string($pdt_cntrl->db->connect() , $user);
        $userid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $userid);
                  
        if($pdt_cntrl->updatepdt($pdtid, $category, $brand, $modelno, $userid)){
           echo "true";
        }else{
           echo "false";
        }
              

    }
    else if($token == "upExt"){
  		$category=$_POST["category"];
  		$categoryid=$_POST["categoryid"];
    	
  		$category = mysqli_real_escape_string($pdt_cntrl->db->connect() , $category);
		$categoryid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $categoryid);
        

        if($pdt_cntrl->upextPdtCat($category, $categoryid)){
           echo "true";
        }else{
           echo "false";
        }
              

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
  	elseif ($token == "delExt") {
  		$catid=$_POST["catid"];
	  	$catid = mysqli_real_escape_string($pdt_cntrl->db->connect() , $catid);

  		$delete_data = $pdt_cntrl->delExtCat($catid);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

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
  	elseif($token == "showECategory"){

  		$cat_data = $pdt_cntrl->extCatInfo();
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
					$option .= $fetch_cat['category'];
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
  	elseif ($token == "view") {


  		$pdt_data = $pdt_cntrl->extPDTInfo();

  		$table = "";
  		if($pdt_data != false){
  			if(mysqli_num_rows($pdt_data)>0)
  			{
  				while($fetch_pdt = mysqli_fetch_array($pdt_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td bgcolor='yellow'><b>";
  				$table .= $fetch_pdt['id'];
  				$table .= "</b></td>";
  				$table .= "<td>";
  				$table .= $fetch_pdt['cat_id'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_pdt['brand'];
  				$table .= "</td>";
  				$table .= "<td>";
  				$table .= $fetch_pdt['modelno'];
  				$table .= "</td><td  style='text-align: right;'>";
  			$table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
                  <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
  				}
  			}
  		}
		

		echo $table;
  	}
  	elseif ($token == "viewExt") {


  		$pdt_data = $pdt_cntrl->extCatInfo();

  		$table = "";
  		if($pdt_data != false){
  			if(mysqli_num_rows($pdt_data)>0)
  			{
  				while($fetch_pdt = mysqli_fetch_array($pdt_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td ><b>";
  				$table .= $fetch_pdt['cat_id'];
  				$table .= "</b></td>";
  				$table .= "<td>";
  				$table .= $fetch_pdt['category'];
  				$table .= "</td><td  style='text-align: right;'>";
  				$table .= "<button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
  				}
  			}
  		}
		

		echo $table;
  	}else{
  		return false;
  	}
  
?>

