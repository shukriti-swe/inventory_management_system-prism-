<?php

	require_once( '../Controllers/brand_controller.php' );
	$brand=$_POST["brand"];
  	$token=$_POST["token"];

  	$brand_cntrl = new brand_controller();

  	$brand = mysqli_real_escape_string($brand_cntrl->db->connect() , $brand);
  	$token = mysqli_real_escape_string($brand_cntrl->db->connect() , $token);

  	if($token == "insert"){
  		if($brand_cntrl->insertBrand($brand)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
  		$crnt_brand = $_POST["crntbrand"];
  		$crnt_brand = mysqli_real_escape_string($brand_cntrl->db->connect() , $crnt_brand);
  		if($brand_cntrl->updateBrand($brand, $crnt_brand)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$delete_data = $brand_cntrl->deleteBrand($brand);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {
  		$brand_data = $brand_cntrl->BrandInfo();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($brand_data != false){
  			if(mysqli_num_rows($brand_data)>0)
			{
				while($fetch_brand = mysqli_fetch_array($brand_data,MYSQLI_ASSOC)){
				$table .= "<tr style='text-align: center;'>";
				$table .= "<td>";
				$table .= $fetch_brand['id'];
				$table .= "</td>";
				$table .= "<td><b>";
				$table .= $fetch_brand['brand'];
				$table .= "</b></td><td  style='text-align: right;'>";
				$table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
						    <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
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
  	else{
  		return false;
  	}
?>

