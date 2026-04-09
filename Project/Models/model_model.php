<?php

	require_once( '../Controllers/model_controller.php' );
	// $token=$_POST["token"];
  	$model_cntrl = new model_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($model_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;

  	if($token == "insert"){
  		$cat_id = $_POST["cat_id"];
  		$brandid = $_POST["brandid"];
  		$model = $_POST["model"];
  		$user = $_POST["user"];

		$cat_id = mysqli_real_escape_string($model_cntrl->db->connect() , $cat_id);
	  	$brandid = mysqli_real_escape_string($model_cntrl->db->connect() , $brandid);
	  	$model = mysqli_real_escape_string($model_cntrl->db->connect() , $model);
	  	$user = mysqli_real_escape_string($model_cntrl->db->connect() , $user);

  		if($model_cntrl->insertModel($brandid, $cat_id, $model, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
  		$modelid = $_POST["modelid"];
  		$cat_id = $_POST["cat_id"];
  		$brandid = $_POST["brandid"];
  		$model = $_POST["model"];
  		$user = $_POST["user"];
  		
	  	$modelid = mysqli_real_escape_string($model_cntrl->db->connect() , $modelid);
		$cat_id = mysqli_real_escape_string($model_cntrl->db->connect() , $cat_id);
	  	$brandid = mysqli_real_escape_string($model_cntrl->db->connect() , $brandid);
	  	$model = mysqli_real_escape_string($model_cntrl->db->connect() , $model);
	  	$user = mysqli_real_escape_string($model_cntrl->db->connect() , $user);

  		if($model_cntrl->updateModel($modelid, $brandid, $cat_id, $model, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$modelid=$_POST["modelid"];

	  	$modelid = mysqli_real_escape_string($model_cntrl->db->connect() , $modelid);

  		$delete_data = $model_cntrl->deleteModel($modelid);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {


  		$model_data = $model_cntrl->modelInfo();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($model_data != false){
  			if(mysqli_num_rows($model_data)>0)
			{
				while($fetch_model = mysqli_fetch_array($model_data,MYSQLI_ASSOC)){
				$table .= "<tr style='text-align: center;'>";
				$table .= "<td>";
				$table .= $fetch_model['id'];
				$table .= "</td>";
				$table .= "<td>";
				$table .= "<b>".$fetch_model['cat_name']."</b>#".$fetch_model['catid'];
				$table .= "</td>";
				$table .= "<td>";
				$table .= "<b>".$fetch_model['brand']."</b>#".$fetch_model['brand_id'];
				$table .= "</td>";
				$table .= "<td>";
				$table .= $fetch_model['model'];
				$table .= "</td>";
				$table .= "<td  style='text-align: right;'>";
				$table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
                  <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
				}
			}
  		}

		echo $table;
  	}
  	elseif($token == "showcategory"){

  		$cate_data = $model_cntrl->allCategory();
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
  	elseif($token == "showbrand"){

  		$cate_data = $model_cntrl->allBrand();
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$option = "";
  		if($cate_data != false){
  			if(mysqli_num_rows($cate_data)>0)
			{
				$option .= "<option value='null'>Select Brand</option>";
				while($fetch_cate = mysqli_fetch_array($cate_data,MYSQLI_ASSOC)){
					$option .= "<option value='";
					$option .= $fetch_cate['id'];
					$option .= "'>";
					$option .= $fetch_cate['brand'];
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

