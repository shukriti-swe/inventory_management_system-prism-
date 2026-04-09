<?php

	require_once( '../Controllers/category_role_controller.php' );
	// $token=$_POST["token"];
  	$cate_cntrl = new category_role_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($cate_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;

  	if($token == "insert"){
  		$cat_id = $_POST["cat_id"];
  		$cat_item = $_POST["cat_item"];
  		$item_value = $_POST["itemvalue"];
  		$user = $_POST["user"];

		$cat_id = mysqli_real_escape_string($cate_cntrl->db->connect() , $cat_id);
	  	$cat_item = mysqli_real_escape_string($cate_cntrl->db->connect() , $cat_item);
	  	$item_value = mysqli_real_escape_string($cate_cntrl->db->connect() , $item_value);
	  	$user = mysqli_real_escape_string($cate_cntrl->db->connect() , $user);

  		if($cate_cntrl->insertCateRole($cat_id, $cat_item, $item_value, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
  		$cat_id = $_POST["cat_id"];
  		$cat_new_item = $_POST["cat_new_item"];
  		$cat_item = $_POST["cat_item"];
  		$item_value = $_POST["itemvalue"];
  		$user = $_POST["user"];
  		
		$cat_id = mysqli_real_escape_string($cate_cntrl->db->connect() , $cat_id);
	  	$cat_new_item = mysqli_real_escape_string($cate_cntrl->db->connect() , $cat_new_item);
	  	$cat_item = mysqli_real_escape_string($cate_cntrl->db->connect() , $cat_item);
	  	$item_value = mysqli_real_escape_string($cate_cntrl->db->connect() , $item_value);
	  	$user = mysqli_real_escape_string($cate_cntrl->db->connect() , $user);

  		if($cate_cntrl->updateCateRole($cat_id, $cat_item ,$cat_new_item, $item_value, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$cat_id=$_POST["cat_id"];
  		$item_name=$_POST["item_name"];

	  	$cat_id = mysqli_real_escape_string($cate_cntrl->db->connect() , $cat_id);
	  	$item_name = mysqli_real_escape_string($cate_cntrl->db->connect() , $item_name);


  		$delete_data = $cate_cntrl->deleteCateRole($cat_id, $item_name);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {


  		$cate_data = $cate_cntrl->categoryRoleInfo();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($cate_data != false){
  			if(mysqli_num_rows($cate_data)>0)
			{
				while($fetch_cate = mysqli_fetch_array($cate_data,MYSQLI_ASSOC)){
				$table .= "<tr style='text-align: center;'>";
				$table .= "<td>";
				$table .= $fetch_cate['cat_id'];
				$table .= "</td>";
				$table .= "<td><b>";
				$table .= $fetch_cate['cat_name'];
				$table .= "</b></td>";
				$table .= "<td>";
				$table .= $fetch_cate['cat_item'];
				$table .= "</td>";
				$table .= "<td>";
				$table .= $fetch_cate['cat_item_value'];
				$table .= "</td>";
				$table .= "<td  style='text-align: right;'>";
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
  	elseif($token == "showcategory"){

  		$cate_data = $cate_cntrl->allCategory();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$option = "";
  		if($cate_data != false){
  			if(mysqli_num_rows($cate_data)>0)
			{
				$option .= "<option value='null'>Select Category</option>";
				while($fetch_cate = mysqli_fetch_array($cate_data,MYSQLI_ASSOC)){
					$option .= "<option value='";
					$option .= $fetch_cate['cat_id'];
					$option .= "'>";
					$option .= $fetch_cate['cat_name'];
					$option .= "</option>";
				
				}
			}
  		}
  		echo $option;
  	}
  	else{
  		return false;
  	}
?>

